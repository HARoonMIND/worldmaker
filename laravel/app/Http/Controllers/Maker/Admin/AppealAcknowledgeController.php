<?php

namespace App\Http\Controllers\Maker\Admin;

	use App\Http\Controllers\Controller;
	use App\Models\HR\AppealAcknowledge;
	use App\Models\HR\Employee;
	use DB;
	use Datatables;
	use Illuminate\View\View;

	class AppealAcknowledgeController extends Controller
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

		/**
		 * Display a listing of the Employees.
		 *
		 * @return \Illuminate\Http\Response
		 */
		public function acknowledge()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('appeal')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.appeal.acknowledge', [
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}

		public function acknowledgeDataAjax()
		{
			$values = DB::table('employees')->whereIn('emp_code', $this->getEmployeeCodes('ack'))->where('is_active', 1)->select($this->listing_cols);
			$out = Datatables::of($values)->make();
			$data = $out->getData();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->listing_cols); $j++) {
					$col = $this->listing_cols[$j];
					$data->data[$i][$j] = $data->data[$i][$j];
				}
			}
			$out->setData($data);
			return $out;
		}

		private function getEmployeeCodes($type)
		{
			$appealAck = ($type == 'appeal') ? 1 : 2;
			return AppealAcknowledge::where('appeal_ack', '=', $appealAck)->pluck('emp_code')->toArray();
		}

		public function appeal()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('appeal')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.appeal.appeal', [
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label,
				'show_actions' => true
			]);
		}

		public function appealDataAjax()
		{
			$values = DB::table('employees')->whereIn('emp_code', $this->getEmployeeCodes('appeal'))->where('is_active', 1)->select($this->listing_cols);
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
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/appeal/view/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		public function viewAppeal($empCode)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('appeal')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$employee = Employee::where('emp_code', $empCode)->first();
			if (!$employee) {
				return redirect('/hr/admin/appeal/appeal')->with('error', 'This employee no longer exist.');
			}
			$appealData = AppealAcknowledge::where([
				['emp_code', '=', $empCode],
				['appeal_ack', '=', '1']
			])->first();
			if (!$appealData) {
				return redirect('/hr/admin/appeal/appeal')->with('error', 'This employee not submitted appeal.');
			}
			return View('hr.admin.appeal.view', [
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

		public function download($file)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('appeal')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$file = base64_decode($file);
			return response()->download($file);
		}
	}
