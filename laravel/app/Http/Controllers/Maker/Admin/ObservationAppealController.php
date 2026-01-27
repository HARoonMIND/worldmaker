<?php

namespace App\Http\Controllers\Maker\Admin;

	use App\Http\Controllers\Controller;
	use App\Models\HR\Observation\ObservationComments;
	use App\Models\HR\Employee;
	use DB;
	use Datatables;
	use Illuminate\View\View;
	use Illuminate\Http\Request;

	use Illuminate\Support\Facades\File;
	use App\Models\HR\Observation\ObservationData;

	class ObservationAppealController extends Controller
	{
		public $show_action = true;
		public $listing_cols = ['emp_code', 'email', 'name', 'department', 'job_title'];
		public $listing_column_label = [
			'emp_code' => 'Employee Id',
			'email' => 'Email',
			'name' => 'Name',
			'department' => 'Department',
			'job_title' => 'Job Title'
		];


		public $comments_listing_cols = ['employee_observation_comments.id', 'created_at', 'observation_id', 'comment'];

		public $comments_listing_column_label = [
			'id' => 'ID',
			'created_at' => 'Date',
			'observation_id' => 'Observation Type',
			'comment' => 'Manager Comments'
		];

		public function appeal()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.observation.appeal', [
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label,
				'show_actions' => true,
			]);
		}

		public function appealComments($empCode)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$employee = Employee::where('emp_code', $empCode)->first();
			if (!$employee) {
				return redirect('/hr/admin/observation/appeal')->with('error', 'This employee no longer exist.');
			}

			return View('hr.admin.observation.appealcomments', [
				'listing_cols' => $this->comments_listing_cols,
				'listing_column_label' => $this->comments_listing_column_label,
				'show_actions' => true,
				'employeeId' => $employee->id
			]);
		}


		public function appealDataAjax()
		{
			$values = DB::table('employees')->whereIn('id', $this->getEmployeeIds('appeal'))->select($this->listing_cols);
			$out = Datatables::of($values)->make();
			$data = $out->getData();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->listing_cols); $j++) {
					$col = $this->listing_cols[$j];
					$data->data[$i][$j] = $data->data[$i][$j];
				}
				if ($this->show_action
				) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/observation/appealComments/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		private function getEmployeeIds($type)
		{
			return ObservationComments::where('employee_id', '!=', '')->where('is_resolved', '=', 0)->where('employee_comment', '!=', NULL)->pluck('employee_id')->toArray();
		}

		public function appealCommentDataAjax($employeeId)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$employee = Employee::where('id', $employeeId)->first();
			if (!$employee) {
				return redirect('/hr/admin/observation/appeal')->with('error', 'This employee no longer exist.');
			}

			$values = DB::table('employee_observation_comments')
				->leftJoin('observation_list_names', 'employee_observation_comments.observation_id', '=', 'observation_list_names.id')
				->where('employee_id', $employee->id)->whereRaw('employee_comment IS NOT NULL')->select(['employee_observation_comments.id', 'created_at', 'observation_list_names.name', 'comment']);

			$out = Datatables::of($values)->make();
			$data = $out->getData();


			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->comments_listing_cols); $j++) {
					$col = $this->comments_listing_cols[$j];


					$data->data[$i][$j] = $data->data[$i][$j];
				}
				if ($this->show_action
				) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/observation/appealView/' . $data->data[$i][0]) . '/' . $employeeId . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		public function viewAppeal($appealId, $employeeId)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$employee = Employee::where('id', $employeeId)->first();
			if (!$employee) {
				return redirect('/hr/admin/observation/appeal')->with('error', 'This employee no longer exist.');
			}

			$appealData = ObservationComments::where([
				['id', '=', $appealId]
			])->first();

			if (!$appealData) {
				return redirect('/hr/admin/observation/appeal')->with('error', 'This employee not submitted appeal.');
			}
			return View('hr.admin.observation.appealview', [
				'appeal_data' => $appealData,
				'employee' => $employee,
				'manager' => $this->getLineManager($employee->manager_emp_code)
			]);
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

		public function appealResponseSubmit(Request $request)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$postData = $request->all();
			$appealId = $request->get('appeal_id');


			if ($appealId) {
				$appeal = ObservationComments::find($appealId);
				if (!$appeal) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/observation/appeal")->with('error', 'This appeal is no longer exist.');
				}


				$appeal->is_resolved = 1;
				$appeal->action = $postData['action'];

				if (isset($postData['admin_comment'])) {
					$appeal->admin_comment = $postData['admin_comment'];
				}


				$appeal->save();

				if (isset($postData['action']) && $postData['action'] == 'accept') {
					$observationData = ObservationData::where('employee_id', '=', $postData['employee_id'])
						->where('observation_id', '=', $appeal->observation_id)
						->where('closing_date_id', '=', $appeal->closing_date_id)
						->first();

					if ($observationData) {
						if ($observationData->observation_id == '10') {
							$observationData->points = $observationData->points - 5;
						} else {
							$observationData->points = $observationData->points - 1;
						}
						$observationData->save();
					}


				}


				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observation/appeal")->with('success', 'Appeal is successfully saved..');

			}
			return redirect(config('laraadmin.adminRoute') . "/hr/admin/observation/appeal")->with('error', 'This appeal is no longer exist.');


			return redirect('/hr/admin/observation/appeal')->with('error', 'This appeal is no longer exist.');
		}


		public function appealExport()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}

			$exportQuery = "SELECT `employee_observation_comments`.`employee_comment`, `employee_observation_comments`.`created_at`, `employee_observation_comments`.`is_resolved`, `employees`.emp_code, `employees`.`name`, `employees`.`department`,`employees`.`job_title`,`employees`.`manager_emp_code`, `employees`.`date_hire` FROM `employee_observation_comments` LEFT JOIN `employees` ON (`employees`.`id` = `employee_observation_comments`.`employee_id`) where `employee_observation_comments`.`employee_comment` IS NOT NULL";

			$exportData = DB::select($exportQuery);

			$path = 'csv/export';
			if (!File::isDirectory($path)) {
				File::makeDirectory($path, 0777, true, true);
			}
			$filename = 'observation_appeal_report_' . date('YmdHis') . '.csv';
			$handle = fopen('csv/export/' . $filename, 'w+');
			$csvHeaders = [
				'Employee ID',
				'Name',
				'Department',
				'Line Manager',
				'Job Title',
				'Hire Date',
				'Comment',
				'Is Resolved',
				'Created At'
			];

			fputcsv($handle, $csvHeaders);

			foreach ($exportData as $data) {
				$csvdata = [
					$data->emp_code,
					$data->name,
					$data->department,
					$this->getLineManager($data->manager_emp_code),
					$data->job_title,
					$data->date_hire,
					$data->employee_comment,
					$data->is_resolved ? 'Yes' : 'No',
					$data->created_at,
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
