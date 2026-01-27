<?php

namespace App\Http\Controllers\Maker\Admin;

	use App\Models\HR\Employee;
	use App\Models\HR\Survey\ClosingDate;
	use App\Models\HR\Survey\EmployeeSurvey;
	use Illuminate\Support\Facades\File;
	use Validator;
	use Datatables;
	use Mail;
	use Log;
	use Auth;
	use DB;
	use App\Http\Controllers\Controller;

	class SurveyReportController extends Controller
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
		private $notIncoudeEmployeesInSurvey = ['1408', '1357', '1192', '1428', '1370', '1062', '1186', '102', 'ID-01'];

		/**
		 * Display a listing of the Employees.
		 *
		 * @return \Illuminate\Http\Response
		 */
		public function index()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('survey')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.survey.report.index', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}

		public function lockSurvey()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('survey')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			ClosingDate::where('is_lock', '=', 0)->update(['is_lock' => 1]);
			return redirect(config('laraadmin.adminRoute') . "/hr/admin/surveyReport")->with('success', 'Survey has been locked successfully.');
		}

		public function dataAjax()
		{
			$values = DB::table('survey_closing_dates')->select($this->listing_cols);
			$out = Datatables::of($values)->make();
			$data = $out->getData();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->listing_cols); $j++) {
					$col = $this->listing_cols[$j];
					$data->data[$i][$j] = $data->data[$i][$j];
				}
				if ($this->show_action) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/surveyReport/view/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/surveyReport/download/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px;"><i class="fa fa fa-download"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		public function viewReport($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('survey')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($id);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/surveyReport")->with('error', 'This report no longer exist.');
			}
			return View('hr.admin.survey.report.view', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->report_view_listing_cols,
				'listing_column_label' => $this->report_view_listing_column_label,
				'reportId' => $id
			]);
		}

		public function viewReportDataAjax($reportId)
		{

			$lastClosingId = DB::table('survey_closing_dates')->select('id')->latest('id')->first();
			if ($reportId == $lastClosingId->id) {
				$values = DB::table('employees')->whereNotIn('emp_code', $this->notIncoudeEmployeesInSurvey)->where('is_active', 1)->select($this->report_view_listing_cols);

			} else {
				$values = DB::table('employees')->whereNotIn('emp_code', $this->notIncoudeEmployeesInSurvey)->select($this->report_view_listing_cols);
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
					if ($this->isEmployeeSubmittedSurvey($reportId, $data->data[$i][0])) {
						$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/surveyReport/viewEmployeeSurvey/' . $reportId . '/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
					}
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		private function isEmployeeSubmittedSurvey($surveyId, $employeeId)
		{
			$employeeSurveyData = EmployeeSurvey::where('employee_id', '=', $employeeId)->where('survey_closing_date_id', '=', $surveyId)->get();
			if (count($employeeSurveyData)) {
				return true;
			}
			return false;
		}

		public function viewEmployeeSurvey($reportId, $employeeId)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('survey')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/surveyReport")->with('error', 'This report no longer exist.');
			}
			$employee = Employee::find($employeeId);
			if (!$employee) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/surveyReport")->with('error', 'This employee no longer exist.');
			}
			if (!$this->isEmployeeSubmittedSurvey($reportId, $employeeId)) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/surveyReport/view/" . $reportId)->with('error', 'This employee dosn\'t submitted survey.');
			}
			$employeeSurvey = EmployeeSurvey::where('employee_id', '=', $employeeId)->where('survey_closing_date_id', '=', $reportId)->first();
			$employeeSurveyId = $employeeSurvey->id;
			$numberOfMonthlyLoadQueryPart = "(`avg_completion_time_per_task` * `number_of_daily_load` * 22)";
			$surveyDataQuery = "SELECT *, 
                              (" . $numberOfMonthlyLoadQueryPart . ") AS `number_of_monthly_load`, 
                              ( " . $numberOfMonthlyLoadQueryPart . "/ 60) AS `number_of_hours_needed_to_complete_task` 
                              FROM `employee_survey_data` 
                              WHERE `employee_survey_id` = '" . $employeeSurveyId . "';";
			//echo $surveyDataQuery;die;
			$employeeSurveyData = DB::select($surveyDataQuery);
			return View('hr.admin.survey.report.employee.view', [
				'employee' => $employee,
				'employeeSurveyData' => $employeeSurveyData
			]);
		}

		public function downloadReport($reportId)
		{

			$lastClosingId = DB::table('survey_closing_dates')->select('id')->latest('id')->first();

			$resource = new Resource();
			if (!$resource->allowedAdminResource('survey')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$report = ClosingDate::find($reportId);
			if (!$report) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/surveyReport")->with('error', 'This report no longer exist.');
			}
			$employeeExcludeQueryPart = "(`employees`.`emp_code` NOT IN ('" . implode("', '", $this->notIncoudeEmployeesInSurvey) . "'))";
			$exportQueryPart = "((`avg_completion_time_per_task` * `number_of_daily_load` * 22)/ 60)";
			$totalHours = 176;


			if ($reportId == $lastClosingId->id) {

				$exportQuery = "SELECT 
						`employees`.`id` AS `employee_id`, 
						`employee_survey_result`.`total_number_of_hours_worked_per_month`, 
						`employee_survey_result`.`monthly_utilization`,
						CASE
					    	WHEN (`employee_survey`.`id` IS NOT NULL) THEN 'Submitted'
					        ELSE 'Not Submitted'
					    END AS `survey_status`
					FROM `employees` 
					LEFT JOIN `employee_survey` 
					ON (`employees`.`id` = `employee_survey`.`employee_id` AND 
						`employee_survey`.`survey_closing_date_id` = '" . $reportId . "') 
					LEFT JOIN (
						SELECT *, 
							SUM(ROUND(" . $exportQueryPart . ", 2)) AS `total_number_of_hours_worked_per_month`, 
							((SUM(ROUND(" . $exportQueryPart . ", 2)) / " . $totalHours . ") * 100) AS `monthly_utilization` 
						FROM `employee_survey_data` GROUP BY `employee_survey_id`) AS `employee_survey_result` 
					ON (`employee_survey`.`id` = `employee_survey_result`.`employee_survey_id`)
					WHERE " . $employeeExcludeQueryPart . " AND `is_active`=1;";
			} else {
				$exportQuery = "SELECT 
						`employees`.`id` AS `employee_id`, 
						`employee_survey_result`.`total_number_of_hours_worked_per_month`, 
						`employee_survey_result`.`monthly_utilization`,
						CASE
					    	WHEN (`employee_survey`.`id` IS NOT NULL) THEN 'Submitted'
					        ELSE 'Not Submitted'
					    END AS `survey_status`
					FROM `employees` 
					LEFT JOIN `employee_survey` 
					ON (`employees`.`id` = `employee_survey`.`employee_id` AND 
						`employee_survey`.`survey_closing_date_id` = '" . $reportId . "') 
					LEFT JOIN (
						SELECT *, 
							SUM(ROUND(" . $exportQueryPart . ", 2)) AS `total_number_of_hours_worked_per_month`, 
							((SUM(ROUND(" . $exportQueryPart . ", 2)) / " . $totalHours . ") * 100) AS `monthly_utilization` 
						FROM `employee_survey_data` GROUP BY `employee_survey_id`) AS `employee_survey_result` 
					ON (`employee_survey`.`id` = `employee_survey_result`.`employee_survey_id`)
					WHERE " . $employeeExcludeQueryPart . ";";
			}


			$exportData = DB::select($exportQuery);
			$path = 'csv/export';
			if (!File::isDirectory($path)) {
				File::makeDirectory($path, 0777, true, true);
			}
			$filename = 'survey_report_' . date('YmdHis') . '.csv';
			$handle = fopen('csv/export/' . $filename, 'w+');
			$csvHeaders = [
				'Employee ID',
				'Total No. of Hours Worked per Month',
				'No. of Working Hours per Month',
				'Monthly Utilization %',
				'Interpretation',
				'Status'
			];
			fputcsv($handle, $csvHeaders);
			foreach ($exportData as $data) {
				$monthlyUtilization = $data->monthly_utilization ? round($data->monthly_utilization, 2) : 0;
				if ($monthlyUtilization <= 75) {
					$interpretation = "Under-utilized";
				} elseif ($monthlyUtilization > 75 && $monthlyUtilization <= 100) {
					$interpretation = "Utilized";
				} else {
					$interpretation = "Over-utilized";
				}
				$csvdata = [
					$data->employee_id,
					round($data->total_number_of_hours_worked_per_month, 2),
					'176',
					$monthlyUtilization . '%',
					$interpretation,
					$data->survey_status
				];
				fputcsv($handle, $csvdata);
			}
			fclose($handle);
			$headers = array(
				'Content-Type' => 'text/csv',
			);
			return response()->download('csv/export/' . $filename, $filename, $headers);
		}
	}
