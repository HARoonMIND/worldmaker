<?php
	/**
	 * Controller genrated using LaraAdmin
	 * Help: http://laraadmin.com
	 */

namespace App\Http\Controllers\Maker\Admin;

	use App\Http\Controllers\Controller;
	use App\Models\HR\AuthLevel;
	use App\Models\HR\Employee;
	use App\Models\HR\EmployeeObjective;
	use App\Models\HR\FormResponse;
	use App\Models\HR\Objective;
	use App\Models\HR\Snapshot\ClosingDate;
	use App\Models\HR\Snapshot\SnapshotData;
	use App\Models\HR\SectionName;
	use App\Models\HR\Suggestion;
	use Auth;
	use DB;
	use Illuminate\Http\Request;
	use Validator;
	use Datatables;
	use Mail;
	use Log;
	use Illuminate\Support\Facades\File;

	class SnapshotReportController extends Controller
	{
		public $show_action = true;
		public $listing_cols = ['id', 'closing_date'];
		public $listing_column_label = [
			'id' => 'Id',
			'closing_date' => 'Closing Date'
		];
		public $report_view_listing_cols = ['id', 'emp_code', 'name', 'email', 'job_title', 'department', 'company_bu', 'work_location'];
		public $report_view_listing_column_label = [
			'id' => 'Id',
			'emp_code' => 'Employee Code',
			'name' => 'Name',
			'email' => 'Email',
			'job_title' => 'Job Title',
			'department' => 'Department',
			'company_bu' => 'Company/BU',
			'work_location' => 'Work Location'
		];
		private $currentReport;

		/**
		 * Display a listing of the Employees.
		 *
		 * @return \Illuminate\Http\Response
		 */
		public function index()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.snapshot.report.index', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}

		public function dataAjax()
		{
			$values = DB::table('snapshot_closing_dates')->select($this->listing_cols);
			$out = Datatables::of($values)->make();
			$data = $out->getData();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->listing_cols); $j++) {
					$col = $this->listing_cols[$j];
					$data->data[$i][$j] = $data->data[$i][$j];
				}
				if ($this->show_action) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/snapshotReport/view/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-right: 5px;"><i class="fa fa-eye"></i></a>';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/snapshotReport/download/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px;"><i class="fa fa fa-download"></i></a>';


					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		public function viewRecentEmployeeSnapshot($employeeId)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$employee = Employee::find($employeeId);
			if (!$employee) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This employee no longer exist.');
			}
			$viewParameterArray = [];
			$viewParameterArray['employee'] = $employee;
			$viewParameterArray['manager'] = '';
			$viewParameterArray['emp_submitted'] = false;
			if ($employee->manager_emp_code) {
				$lineManager = $this->getLineManager($employee->manager_emp_code);
				$viewParameterArray['manager'] = $lineManager;
			}
			$formResponse = $this->getFormResponse($employee);
			$viewParameterArray['emp_comment'] = '';
			$viewParameterArray['admin_comment'] = '';
			$viewParameterArray['disabled'] = 'readonly';
			$viewParameterArray['manager_disable'] = '';
			$viewParameterArray['closing_date_id'] = '';
			if (!$employee->is_manager) {
				$viewParameterArray['manager_disable'] = 'disabled';
			}
			$viewParameterArray['is_manager_submit'] = true;
			$viewParameterArray['suggestion'] = '';
			$viewParameterArray['others'] = '';
			$viewParameterArray['suggestion_options'] = $this->getSuggestionOptions();
			if ($formResponse) {
				if ($formResponse->emp_submit) {
					$viewParameterArray['emp_submitted'] = true;
				}
				$viewParameterArray['emp_comment'] = $formResponse->emp_comment;
				$viewParameterArray['admin_comment'] = $formResponse->admin_comment;
				$viewParameterArray['suggestion'] = $formResponse->suggestion;
				$viewParameterArray['others'] = $formResponse->others;
				$closingDate = $this->getSnapshotLastClosingDate();
				if ($closingDate) {
					if ($closingDate->closing_date < date('Y-m-d')) {
						$viewParameterArray['manager_disable'] = 'disabled';
					}
				}
			}
			$viewParameterArray['performancearray'] = $this->prepareDefaultConfiguration($employee);
			return View('hr.admin.snapshot.report.employee.view', $viewParameterArray);
		}

		private function getLineManager($managerEmpCode)
		{
			$lineManager = '';
			$managerEmployee = Employee::where('emp_code', '=', $managerEmpCode)->first();
			if ($managerEmployee) {
				$lineManager = $managerEmployee->name;
			}
			return $lineManager;
		}

		private function getFormResponse($employee)
		{
			$closingDate = $this->getSnapshotLastClosingDate();
			if ($closingDate) {
				$formResponse = FormResponse::where([
					['emp_code', '=', $employee->emp_code],
					['closing_date_id', '=', $closingDate->id]
				])->first();
				if ($formResponse) {
					return $formResponse;
				}
			}
			return '';
		}

		private function getSnapshotLastClosingDate()
		{
			if ($this->currentReport) {
				return $this->currentReport;
			}
			$performanceClosinDate = ClosingDate::orderBy('id', 'desc')->first();
			if ($performanceClosinDate) {
				return $performanceClosinDate;
			}
			return '';
		}

		private function getSuggestionOptions()
		{
			$suggestion = [];
			$suggestions = Suggestion::all();
			if ($suggestions) {
				foreach ($suggestions as $data) {
					$suggestion[$data->suggestion_key] = $data->suggestion_value;
				}
			}
			return $suggestion;
		}

		private function prepareDefaultConfiguration($employee)
		{
			$preparedConfiguration = [];
			$sectionIdPoints_arr = [];
			$sectionIdKey_arr = [];
			$sectionIdHeading_arr = [];
			$getbasicConfiguration = $this->getbasicConfiguration($employee);
			$getObjectiveConfiguration = $this->getObjectiveConfiguration($employee);
			foreach ($getbasicConfiguration as $sectionpoint) {
				$sectionpointkey = $sectionpoint->section_key;
				$sectionpointId = $sectionpoint->section_id;
				$sectionpointHeading = $sectionpoint->section_heading;
				$sectionpointValue = $sectionpoint->section_description;

				if (isset($sectionIdPoints_arr[$sectionpointId])) {
					if (!in_array($sectionpointValue, $sectionIdPoints_arr[$sectionpointId])) {
						$sectionIdPoints_arr[$sectionpointId][] = $sectionpointValue;
					}
				} else {
					$sectionIdPoints_arr[$sectionpointId][] = $sectionpointValue;
				}

				$sectionIdKey_arr[$sectionpointId] = $sectionpointkey;
				$sectionIdHeading_arr[$sectionpointId] = $sectionpointHeading;

			}
			foreach ($sectionIdPoints_arr as $key => $value) {
				$preparedConfiguration[] = [
					'heading' => $sectionIdHeading_arr[$key],
					'key' => $sectionIdKey_arr[$key],
					'end_year_rating' => 0,
					'final_year_rating' => 0,
					'points' => $this->getPointsArray($value)
				];
			}

			if (count($getObjectiveConfiguration)) {
				$goalKey = $getObjectiveConfiguration[0]['section_key'];
				$goalHeading = $getObjectiveConfiguration[0]['section_heading'];
				$goalPoints = [];
				foreach ($getObjectiveConfiguration as $key => $eachgoalArr) {
					$goalPoints[] = [
						'serial' => chr(65 + $key),
						'eval_point' => $eachgoalArr['section_description'],
						'measure' => isset($eachgoalArr['measure']) ? $eachgoalArr['measure'] : '',
						'weight' => isset($eachgoalArr['weight']) ? $eachgoalArr['weight'] : '',
						'objective_id' => $eachgoalArr['id'],
						'end_year_rating' => 0,
						'final_year_rating' => 0];
				}
				$preparedConfiguration[] = [
					'key' => $goalKey,
					'heading' => $goalHeading,
					'end_year_rating' => 0,
					'final_year_rating' => 0,
					'points' => $goalPoints
				];
			}
			$preparedConfiguration = $this->setSnapshotFormValues($preparedConfiguration, $employee);
			return $preparedConfiguration;
		}

		private function getbasicConfiguration($employee)
		{
			$getLevelofAuth = $this->getAuthLevel($employee);
			$basicConf_query = "SELECT 
                                `si`.*, 
                                `sn`.`section_heading`, 
                                `sn`.`section_key` 
                            FROM `section_information` as `si`, 
                                `section_name` as `sn`
                            WHERE `sn`.`id` = `si`.`section_id` 
                            AND `sn`.`auth_level` <= '" . $getLevelofAuth . "'";
			$allowedSection = DB::select($basicConf_query);
			return $allowedSection;
		}

		private function getAuthLevel($employee)
		{
			$authLevel = 'employee';
			if ($employee->is_manager && $employee->is_manager == 1) {
				$authLevel = 'manager';
			}
			return $this->getAuthLevelDb($authLevel);
		}

		function getAuthLevelDb($emptype)
		{
			$authLevel = AuthLevel::where('role', '=', $emptype)->first();
			if ($authLevel) {
				return $authLevel->level;
			}
			return 1;
		}

		private function getObjectiveConfiguration($employee)
		{
			$employeeObjectives = EmployeeObjective::where('emp_code', $employee->emp_code)->first();
			$getSectionInfo = $this->getSectionDetails('objectives');
			if (!$getSectionInfo)
				return [];
			$section_id = $getSectionInfo->id;
			$section_heading = $getSectionInfo->section_heading;
			$section_key = $getSectionInfo->section_key;
			if ($employeeObjectives && $employeeObjectives->assigned_objectives) {
				$assignedObjectives = json_decode($employeeObjectives->assigned_objectives, true);
				$objectives = Objective::whereIn('objective_id', $assignedObjectives)->get();
				if ($objectives) {
					foreach ($objectives as $objective) {
						$objectiveConfiguration[] = [
							'id' => $objective->objective_id,
							'section_id' => $section_id,
							'section_heading' => $section_heading,
							'section_key' => $section_key,
							'section_description' => $objective->objective,
							'measure' => $objective->measure,
							'weight' => $objective->weight
						];
					}
					return $objectiveConfiguration;
				}
			}
			return [];
		}

		function getSectionDetails($section_key)
		{
			$sectionName = SectionName::where('section_key', $section_key)->first();
			if ($sectionName) {
				return $sectionName;
			}
			return '';
		}

		private function getPointsArray($points)
		{
			$pointsPrepared = [];
			foreach ($points as $key => $value) {
				$pointsPrepared[] = ['serial' => chr(65 + $key), 'eval_point' => $value];
			}
			return $pointsPrepared;
		}

		private function setSnapshotFormValues($preparedConfiguration, $employee)
		{
			$formResponse = $this->getFormResponse($employee);
			if ($formResponse && $formResponse->form_response) {
				$formResponseArray = json_decode($formResponse->form_response, true);
				$finalData = [];
				foreach ($preparedConfiguration as $key => $data) {
					$sectionData = $data;
					$end_year_rating = 0;
					$final_year_rating = 0;
					$sectionName = SectionName::where('section_key', $data['key'])->first();
					if ($sectionName) {
						if ($data['key'] == 'objectives') {
							$formPoints = [];
							foreach ($formResponseArray as $formData) {
								if ($formData['id'] == $sectionName->id) {
									$end_year_rating = $formData['end_year_rating'];
									$final_year_rating = $formData['final_year_rating'];
									$formPoints = $formData['points'];
									break;
								}
							}
							if (isset($data['points']) && count($data['points']) && count($formPoints)) {
								foreach ($data['points'] as $posKey => $pointsVal) {
									foreach ($formPoints as $fv) {
										if ($pointsVal['objective_id'] == $fv['id']) {
											$sectionData['points'][$posKey]['end_year_rating'] = $fv['end_year_rating'];
											$sectionData['points'][$posKey]['final_year_rating'] = $fv['final_year_rating'];
											break;
										}
									}
								}
							}
						} else {
							foreach ($formResponseArray as $formData) {
								if ($formData['id'] == $sectionName->id) {
									$end_year_rating = $formData['end_year_rating'];
									$final_year_rating = $formData['final_year_rating'];
									break;
								}
							}
						}
					}
					$sectionData['end_year_rating'] = $end_year_rating;
					$sectionData['final_year_rating'] = $final_year_rating;
					$finalData[] = $sectionData;
				}
				return $finalData;
			}
			return $preparedConfiguration;
		}

		public function viewEmployeeSnapshot($reportId, $employeeId)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This report no longer exist.');
			}
			$this->currentReport = $report;
			$employee = Employee::find($employeeId);
			if (!$employee) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This employee no longer exist.');
			}
			$viewParameterArray = [];
			$viewParameterArray['employee'] = $employee;
			$viewParameterArray['manager'] = '';
			if ($employee->manager_emp_code) {
				$lineManager = $this->getLineManager($employee->manager_emp_code);
				$viewParameterArray['manager'] = $lineManager;
			}
			$objectivesSubmittedby = 0;
			$employeeObjectivesComment = $this->getEmployeeObjectives($employee->emp_code);
			$viewParameterArray['snapshot_status'] = '';
			$viewParameterArray['manager_comment'] = '';
			$viewParameterArray['is_met_employee'] = '';
			$viewParameterArray['employeeObjectives'] = '';
			$snapshot = SnapshotData::where([
				['employee_id', '=', $employeeId],
				['closing_date_id', '=', $reportId]
			])->first();

			if ($snapshot && $snapshot->submitted_by) {
				$objectivesSubmittedby = $snapshot->submitted_by;
				$viewParameterArray['snapshot_status'] = $snapshot->status;
				$viewParameterArray['manager_comment'] = $snapshot->manager_comment;
				$viewParameterArray['is_met_employee'] = $snapshot->is_met_employee;
				$snapshotObjectives = array_keys(json_decode($snapshot->status, true));
				$objectives = Objective::whereIn('objective_id', $snapshotObjectives)->get();
			} else {

				$employeeObjectives = EmployeeObjective::where('emp_code', $employee->emp_code)->first();
				$assignedObjectives = json_decode($employeeObjectives->assigned_objectives, true);
				$objectives = Objective::whereIn('objective_id', $assignedObjectives)->get();
			}

			$viewParameterArray['employeeObjectives'] = $objectives;

			$viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
			$viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;

			if (isset($_GET['print'])) {
				return View('hr.admin.snapshot.report.employee.print', $viewParameterArray);
			}
			return View('hr.admin.snapshot.report.employee.view', $viewParameterArray);
		}

		private function getEmployeeObjectives($empCode)
		{
			$employeeObjectives = [];
			$objectives = EmployeeObjective::where('emp_code', '=', $empCode)->first();
			if ($objectives) {
				$employeeObjectives = $objectives;
			}
			return $employeeObjectives;
		}

		public function employeeSnapshotSubmit(Request $request)
		{
			$employeeId = $request->get('emp_id');
			$closing_date_id = $request->get('closing_date_id');
			$postData = $request->all();
			$employee = Employee::find($employeeId);
			if ($closing_date_id) {
				$redirectUrl = "/hr/admin/snapshotReport";
			} else {
				$redirectUrl = "/hr/admin/employees";
			}
			if (!$employee) {
				return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'This employee no longer exist.');
			}
			if (!isset($postData['performance']) || !isset($postData['admin_comment']) || !isset($postData['suggestion']))
				return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'Please fill all values.');
			if (!$this->checkRatingValidation($postData['performance'], 'final_year_rating'))
				return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'Please fill all values.');
			if ($closing_date_id) {
				$report = ClosingDate::find($closing_date_id);
				if (!$report) {
					return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'This report no longer exist.');
				}
				$this->currentReport = $report;
			}
			$closingDate = $this->getSnapshotLastClosingDate();
			$formResponse = $this->prepareFormResponse($postData['performance']);
			$formResponseObject = FormResponse::where([
				['emp_code', '=', $employee->emp_code],
				['closing_date_id', '=', $closingDate->id]
			])->first();
			Log::useFiles(public_path() . '/logs/admin/employeeSnapshote.log');
			Log::info("==employeeSnapshotSubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
			Log::info("postData : " . json_encode($postData));
			if ($formResponseObject) {
				Log::info("If ");
				$formResponseObject->form_response = json_encode($formResponse);
				$formResponseObject->admin_comment = $postData['admin_comment'];
				$formResponseObject->admin_submit = 1;
				$formResponseObject->suggestion = $postData['suggestion'];
				$formResponseObject->others = $postData['other'];
				$formResponseObject->save();
			} else {
				Log::info("else ");
				$formResponseObject = new FormResponse();
				$formResponseObject->form_response = json_encode($formResponse);
				$formResponseObject->emp_code = $employee->emp_code;
				$formResponseObject->closing_date_id = $closingDate->id;
				$formResponseObject->admin_comment = $postData['admin_comment'];
				$formResponseObject->admin_submit = 1;
				$formResponseObject->suggestion = $postData['suggestion'];
				$formResponseObject->others = $postData['other'];
				$formResponseObject->save();
			}
			return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('success', 'Successfully Submitted.');
		}

		private function checkRatingValidation($ratingArray = [], $checkIndex)
		{
			$valid = true;
			foreach ($ratingArray as $key => $value) {
				if ($key == 'objectives') {
					$objectiveFlag = true;
					foreach ($value['points'] as $pos => $posValue) {
						if ($posValue[$checkIndex] <= 0) {
							$objectiveFlag = false;
							break;
						}
					}
					if (!$objectiveFlag) {
						$valid = false;
						break;
					}
					if ($objectiveFlag && $value[$checkIndex] <= 0) {
						$valid = false;
						break;
					}
				} else {
					if ($value[$checkIndex] <= 0) {
						$valid = false;
						break;
					}
				}
			}
			return $valid;
		}

		private function prepareFormResponse($ratingArray = [])
		{
			$formResponse = [];
			foreach ($ratingArray as $sectionKey => $value) {
				$sectionName = SectionName::where('section_key', $sectionKey)->first();
				if (!$sectionName)
					continue;
				$data = [
					'id' => $sectionName->id,
					'end_year_rating' => (isset($value['end_year_rating']) && $value['end_year_rating'] > 0) ? $value['end_year_rating'] : 0,
					'final_year_rating' => (isset($value['final_year_rating']) && $value['final_year_rating'] > 0) ? $value['final_year_rating'] : 0,
				];
				if ($sectionKey == 'objectives') {
					$points = [];
					foreach ($value['points'] as $pos => $posValue) {
						$points[] = [
							'id' => $pos,
							'end_year_rating' => (isset($posValue['end_year_rating']) && $posValue['end_year_rating'] > 0) ? $posValue['end_year_rating'] : 0,
							'final_year_rating' => (isset($posValue['final_year_rating']) && $posValue['final_year_rating'] > 0) ? $posValue['final_year_rating'] : 0,
						];
					}
					$data['points'] = $points;
				}
				$formResponse[] = $data;
			}
			return $formResponse;
		}

		public function viewReport($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($id);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This report no longer exist.');
			}
			return View('hr.admin.snapshot.report.view', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->report_view_listing_cols,
				'listing_column_label' => $this->report_view_listing_column_label,
				'reportId' => $id
			]);
		}

		public function viewReportDataAjax($reportId)
		{


			$lastClosingId = DB::table('snapshot_closing_dates')->select('id')->latest('id')->first();
			if ($reportId == $lastClosingId->id) {
				$values = DB::table('employees')->where('is_active', 1)->select($this->report_view_listing_cols);

			} else {
				$values = DB::table('employees')->select($this->report_view_listing_cols);
			}


			$out = Datatables::of($values)->make();
			$data = $out->getData();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->report_view_listing_cols); $j++) {
					$col = $this->report_view_listing_cols[$j];
					$data->data[$i][$j] = $data->data[$i][$j];
				}
				if ($this->show_action
				) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/snapshot/view/' . $reportId . '/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-right: 5px;"><i class="fa fa-eye"></i></a>';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/snapshot/reset/' . $reportId . '/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-undo"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}


		public function downloadReport($reportId)
		{
			$lastClosingId = DB::table('snapshot_closing_dates')->select('id')->latest('id')->first();

			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This report no longer exist.');
			}

			if ($reportId == $lastClosingId->id) {

				$exportQuery = "SELECT `employees`.emp_code, `employees`.`name`, `employees`.`department`,`employees`.`job_title`,`employees`.`manager_emp_code`, `employees`.`date_hire`, `snapshot_data`.status,
           CASE WHEN (`snapshot_data`.`submitted_by` IS NOT NULL) THEN 'Submitted' ELSE 'Not Submitted' END AS `snapshot_status` 
           FROM `employees` 
           LEFT JOIN `snapshot_data` ON (`employees`.`id` = `snapshot_data`.`employee_id` AND `snapshot_data`.`closing_date_id` = '" . $reportId . "') WHERE `is_active`=1";
			} else {
				$exportQuery = "SELECT `employees`.emp_code, `employees`.`name`, `employees`.`department`,`employees`.`job_title`,`employees`.`manager_emp_code`, `employees`.`date_hire`, `snapshot_data`.status,
           CASE WHEN (`snapshot_data`.`submitted_by` IS NOT NULL) THEN 'Submitted' ELSE 'Not Submitted' END AS `snapshot_status` 
           FROM `employees` 
           LEFT JOIN `snapshot_data` ON (`employees`.`id` = `snapshot_data`.`employee_id` AND `snapshot_data`.`closing_date_id` = '" . $reportId . "')";
			}

			$exportData = DB::select($exportQuery);
			$path = 'csv/export';
			if (!File::isDirectory($path)) {
				File::makeDirectory($path, 0777, true, true);
			}
			$filename = 'snapshot_report_' . date('YmdHis') . '.csv';
			$handle = fopen('csv/export/' . $filename, 'w+');
			$csvHeaders = [
				'Employee ID',
				'Name',
				'Department',
				'Line Manager',
				'Job Title',
				'Hire Date',
				'Status',
				'ON TRACK',
				'OFF TRACK'
			];
			fputcsv($handle, $csvHeaders);


			foreach ($exportData as $data) {
				$onTrack = 0;
				$offTrack = 0;

				$snapshot_status = json_decode($data->status, true);
				if ($data->snapshot_status == 'Submitted') {
					foreach ($snapshot_status as $key => $value) {
						$query = "Select weight from objectives where objective_id =" . $key;
						$result = DB::Table('objectives')->select('weight')->where('objective_id', $key)->first();
						if ($result && $result = $result->weight) {
							if ($value == 'on_track') {
								$onTrack += $result;
							} else {
								$offTrack += $result;
							}
						}

					}
				}

				$csvdata = [
					$data->emp_code,
					$data->name,
					$data->department,
					$this->getLineManager($data->manager_emp_code),
					$data->job_title,
					$data->date_hire,
					$data->snapshot_status,
					'ON TRACK(' . $onTrack . '%)',
					'OFF TRACK(' . $offTrack . '%)'
				];
				fputcsv($handle, $csvdata);
			}
			fclose($handle);
			$headers = array(
				'Content-Type' => 'text/csv',
			);

			return response()->download('csv/export/' . $filename, $filename, $headers);
		}


		public function resetEmployeeSnapshot($reportId, $employeeId)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This report no longer exist.');
			}
			$this->currentReport = $report;
			$employee = Employee::find($employeeId);
			if (!$employee) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This employee no longer exist.');
			}

			$snapshot = SnapshotData::where([
				['employee_id', '=', $employeeId],
				['closing_date_id', '=', $reportId]
			])->delete();

			return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('success', 'Snapshot reset successfully .');
		}


	}
