<?php
	/**
	 * Controller genrated using LaraAdmin
	 * Help: http://laraadmin.com
	 */

namespace App\Http\Controllers\Maker\Admin;

	use App\Http\Controllers\Controller;
	use App\Models\HR\Employee;

	use App\Models\HR\Observation\ClosingDate;
	use App\Models\HR\Observation\ObservationData;
	use Auth;
	use DB;
	use Illuminate\Http\Request;
	use Validator;
	use Datatables;
	use Mail;
	use Log;
	use Illuminate\Support\Facades\File;
	use App\Models\HR\Observation\ObservationList;
	use App\Models\HR\Observation\ObservationPoints;
	use App\Models\HR\Observation\ObservationComments;
	use ZipArchive;


	class ObservationReportController extends Controller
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
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.observation.report.index', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}

		public function dataAjax()
		{
			$values = DB::table('observation_closing_dates')->select($this->listing_cols);
			$out = Datatables::of($values)->make();
			$data = $out->getData();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->listing_cols); $j++) {
					$col = $this->listing_cols[$j];
					$data->data[$i][$j] = $data->data[$i][$j];
				}
				if ($this->show_action) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/observationReport/view/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/observationReport/download/' . $data->data[$i][0]) . '?v=' . rand() . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px;"><i class="fa fa fa-download"></i></a>';
					// $output .= '<a href="'.url(config('laraadmin.adminRoute') . '/hr/admin/observationPointReport/download/'.$data->data[$i][0]).'" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px;"><i class="fa fa fa-download"></i>Points</a>';

					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		public function viewEmployeeObservation($reportId, $employeeId)
		{

			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationReport")->with('error', 'This report no longer exist.');
			}
			$this->currentReport = $report;
			$employee = Employee::find($employeeId);
			if (!$employee) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationReport")->with('error', 'This employee no longer exist.');
			}
			$viewParameterArray = [];
			$viewParameterArray['employee'] = $employee;
			$viewParameterArray['manager'] = '';
			if ($employee->manager_emp_code) {
				$lineManager = $this->getLineManager($employee->manager_emp_code);
				$viewParameterArray['manager'] = $lineManager;
			}


			$managerEmployee = Employee::where('emp_code', '=', $employee->manager_emp_code)->first();

			$managerId = $managerEmployee->id;

			$allObservationList = [];

			$assignedList = DB::table('observation_list')
				->whereRaw("FIND_IN_SET($managerId, assigned_managers)")
				->get();

			$assignedListDetails = [];
			foreach ($assignedList as $list) {

				$observationPoints = ObservationPoints::whereIn('id', explode(',', $list->assigned_list))->get();
				$observationListPoints = [];
				foreach ($observationPoints as $point) {

					$observationData = ObservationData::where('employee_id', '=', $employeeId)
						->where('observation_id', '=', $point->id)
						->where('closing_date_id', '=', $reportId)->first();

					if ($observationData) {
						$observationListPoints[$point->id] = [
							'label' => $point->name,
							'count' => $observationData->points
						];
					} else {
						$observationListPoints[$point->id] = [
							'label' => $point->name,
							'count' => 0
						];
					}
				}


				$observationCommentData = ObservationComments::where('employee_id', '=', $employeeId)
					->whereIn('observation_id', explode(',', $list->assigned_list))
					->where('closing_date_id', '=', $reportId)->get();


				$assignedListDetails[$list->id] = [
					'name' => $list->list_name,
					'points' => $observationListPoints,
					'comments' => $observationCommentData
				];
			}


			$viewParameterArray['closingDate'] = $reportId;
			$viewParameterArray['employeeObservations'] = $assignedListDetails;

			return View('hr.admin.observation.report.employee.view', $viewParameterArray);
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

		public function viewReport($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($id);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationReport")->with('error', 'This report no longer exist.');
			}
			return View('hr.admin.observation.report.view', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->report_view_listing_cols,
				'listing_column_label' => $this->report_view_listing_column_label,
				'reportId' => $id
			]);
		}

		public function viewReportDataAjax($reportId)
		{

			$observationSubmitterEmployees = ObservationData::where('closing_date_id', '=', $reportId)->pluck('employee_id')->all();

			$observationSubmitterEmployeesIds = array_unique($observationSubmitterEmployees);


			$values = DB::table('employees')->select($this->report_view_listing_cols)->whereIn('id', $observationSubmitterEmployeesIds);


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
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/observation/view/' . $reportId . '/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		public function downloadReport($reportId)
		{

			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationReport")->with('error', 'This report no longer exist.');
			}

			$allList = DB::table('observation_list')
				->get();


			$zip = new ZipArchive();

			$zipName = "observation_list.zip";

			if (file_exists("csv/export/" . $zipName)) {
				unlink("csv/export/" . $zipName);
			}

			if ($zip->open("csv/export/" . $zipName, ZIPARCHIVE::CREATE) != TRUE) {
				die ("Could not open archive");
			}


			//foreach($allList as $list){

			$path = 'csv/export';
			if (!File::isDirectory($path)) {
				File::makeDirectory($path, 0777, true, true);
			}
			//$filename = 'observation_report_'.str_replace(' ', '_', $list->list_name).date('YmdHis').'.csv';

			$filename = 'observation_report.csv';
			$handle = fopen('csv/export/' . $filename, 'w+');
			$csvHeaders = [
				'Date',
				'Name',
				'Employee Id',
				'Store',
				'Obervation Type',
				'Manager Name',
				'Manager Comment',
				'Points'
			];

			/* $observationPoints = ObservationPoints::whereIn('id', explode(',', $list->assigned_list))->get();
			 $allPoints = [];
			 foreach($observationPoints as $point){
				  $csvHeaders[] = $point->name;
				  $allPoints[] = $point->id;
			 }*/

			fputcsv($handle, $csvHeaders);

			/** Point wise Report
			 * $exportQuery = "SELECT `employee_observation`.`employee_id`, `employees`.emp_code, `employees`.`name`, `employees`.`department` FROM `employee_observation` LEFT JOIN `employees` ON (`employees`.`id` = `employee_observation`.`employee_id`) group by `employee_observation`.`employee_id`";
			 *
			 * $exportData = DB::select($exportQuery);
			 *
			 * foreach($exportData as $data) {
			 *
			 * $csvdata = [
			 * $data->emp_code,
			 * $data->name,
			 * $data->department
			 * ];
			 *
			 * foreach($allPoints as $temp){
			 *
			 * $observationData = ObservationData::where('employee_id', '=', $data->employee_id)
			 * ->where('observation_id', '=', $temp)
			 * ->where('closing_date_id', '=', $reportId)->first();
			 *
			 *
			 *
			 * $csvdata[] = $observationData ? $observationData->points: 0;
			 *
			 * }
			 *
			 * fputcsv($handle, $csvdata);
			 * }
			 **/

			$exportQuery = "SELECT `employee_observation_comments`.`created_at`,`employee_observation_comments`.`observation_id`,`employee_observation_comments`.`comment`, `employees`.`emp_code`,`employees`.manager_emp_code, `employees`.`name`,`employees`.`work_location`, `observation_list_names`.`name` observation_name FROM `employee_observation_comments` LEFT JOIN `employees` ON (`employees`.`id` = `employee_observation_comments`.`employee_id`) LEFT JOIN `observation_list_names` ON (`employee_observation_comments`.`observation_id` = `observation_list_names`.`id`) where closing_date_id=" . $reportId;


			$exportData = DB::select($exportQuery);

			foreach ($exportData as $data) {
				$point = 1;
				if ($data->observation_id == '10') {
					$point = 5;
				}

				$csvdata = [
					$data->created_at,
					$data->name,
					$data->emp_code,
					$data->work_location,
					$data->observation_name,
					$this->getLineManager($data->manager_emp_code),
					$data->comment,
					$point

				];

				fputcsv($handle, $csvdata);
			}

			fclose($handle);


			//$zip->addFile('csv/export/'.$filename, $filename);
			//}

			$zip->close();
			$headers = [
				'Content-Type' => 'text/csv'
			];


			//return response()->download('csv/export/'.$zipName, $zipName, $headers);
			return response()->download('csv/export/' . $filename, $filename, $headers);
			return;
		}

		public function downloadObservationPointsReport($reportId)
		{

			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationReport")->with('error', 'This report no longer exist.');
			}

			$list = DB::table('observation_list')->first();


			$path = 'csv/export';
			if (!File::isDirectory($path)) {
				File::makeDirectory($path, 0777, true, true);
			}

			$filename = 'observation_point_report.csv';
			$handle = fopen('csv/export/' . $filename, 'w+');
			$csvHeaders = [
				'Name',
				'Employee Id',
				'Manager Name',
				'Store'
			];

			$observationPoints = ObservationPoints::whereIn('id', explode(',', $list->assigned_list))->get();
			$allPoints = [];
			foreach ($observationPoints as $point) {
				$csvHeaders[] = $point->name;
				$allPoints[] = $point->id;
			}

			fputcsv($handle, $csvHeaders);

			$exportQuery = "SELECT `employee_observation`.`employee_id`, `employees`.emp_code, `employees`.`name`, `employees`.`department`, `employees`.manager_emp_code FROM `employee_observation` LEFT JOIN `employees` ON (`employees`.`id` = `employee_observation`.`employee_id`) group by `employee_observation`.`employee_id`";

			$exportData = DB::select($exportQuery);


			foreach ($exportData as $data) {

				$csvdata = [
					$data->name,
					$data->emp_code,
					$this->getLineManager($data->manager_emp_code),
					$data->department,
				];

				foreach ($allPoints as $temp) {
					$observationData = ObservationData::where('employee_id', '=', $data->employee_id)
						->where('observation_id', '=', $temp)
						->where('closing_date_id', '=', $reportId)->first();

					$csvdata[] = $observationData ? $observationData->points : 0;

				}
				fputcsv($handle, $csvdata);
			}

			fclose($handle);


			$headers = [
				'Content-Type' => 'text/csv'
			];

			return response()->download('csv/export/' . $filename, $filename, $headers);
		}

		public function observationSubmit(Request $request)
		{

			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}

			$postData = $request->all();
			$observationData = ObservationData::where('employee_id', '=', $postData['employee_id'])
				->where('observation_id', '=', $postData['point_id'])
				->where('closing_date_id', '=', $postData['closing_date'])->first();

			$observationData->points = $postData['points'];
			$observationData->save();

			return redirect()->back()->with('success', 'Observation saved successfully.');

		}

		private function getObservationLastClosingDate()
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

	}
