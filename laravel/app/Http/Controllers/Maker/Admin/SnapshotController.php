<?php
	/**
	 * Controller genrated using LaraAdmin
	 * Help: http://laraadmin.com
	 */

namespace App\Http\Controllers\Maker\Admin;

	use App\Http\Controllers\Controller;
	use Auth;
	use DB;
	use Illuminate\Http\Request;
	use Validator;
	use Datatables;
	use Mail;
	use Log;
	use App\Models\HR\Snapshot\ClosingDate;
	use App\Models\HR\Employee;
	use DateTime;
	use Carbon\Carbon;

	class SnapshotController extends Controller
	{
		public $show_action = true;
		public $listing_cols = ['id', 'closing_date'];
		public $listing_column_label = [
			'id' => 'Id',
			'closing_date' => 'Closing Date'
		];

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
			return View('hr.admin.snapshot.closingDate.index', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}

		public function addDate()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.snapshot.closingDate.addDate');
		}

		public function editDate($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$date = ClosingDate::find($id);
			if (!$date) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotClosingDates")->with('error', 'This closing date no longer exist.');
			}
			return View('hr.admin.snapshot.closingDate.addDate'
			)->with('closingDate', $date);
		}

		public function closingDateSubmit(Request $request)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('snapshot')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$postData = $request->all();
			$dateId = $request->get('id');
			if ($dateId) {
				$date = ClosingDate::find($dateId);
				if (!$date) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotClosingDates")->with('error', 'This closing date no longer exist.');
				}
				if ($request->closing_date != $date->closing_date && $this->isClosingDateExist($request->closing_date)) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshot/editDate/" . $dateId)->with('error', 'Closing date already exist.');
				}
				$date->closing_date = $request->closing_date;
				$date->save();
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotClosingDates")->with('success', 'Successfully updated.');
			} else {
				if ($this->isClosingDateExist($request->closing_date)) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshot/addDate")->with('error', 'Closing date already exist.');
				}
				$date = new ClosingDate();
				$date->closing_date = $request->closing_date;
				$date->save();
				// $this->sendEmailToManagersToSubmitSnapshot();
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotClosingDates")->with('success', 'Successfully added.');
			}
		}

		private function isClosingDateExist($closingDate)
		{
			$dates = ClosingDate::where('closing_date', '=', $closingDate)->get();
			if (count($dates))
				return true;
			return false;
		}

		public function sendEmailToManagers()
		{
			$this->sendEmailToManagersToSubmitSnapshot();
			return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotClosingDates")->with('success', 'Successfully mail sent.');
		}

		private function sendEmailToManagersToSubmitSnapshot()
		{
			$details = [
				'subject' => 'Snapshot Notification'
			];

			$job = (new \App\Jobs\SendBulkQueueEmail($details))
				->delay(Carbon::now()->addSeconds(2));

			dispatch($job);

			echo "Bulk mail send successfully in the background...";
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
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/snapshot/editDate/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-edit"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		private function sendEmailToManagersToSubmitSnapshotbkp()
		{

			if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
				$managers = Employee::where('is_manager', '=', 1)->get();
				if (count($managers)) {
					$checkCount = 0;
					foreach ($managers as $manager) {
						$assignedEmployee = Employee::where('manager_emp_code', '=', $manager->emp_code)->get();


						Mail::send(
							'hr.emails.snapshot.notifyManager',
							['all_employess' => $assignedEmployee, 'manager_name' => $manager->name,],
							function ($message) use ($manager) {
								$message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
								$message->to('magentotomcooper@gmail.com', $manager->name)->subject('Snapshot Notification');
							}
						);

						die("out");
						if (($checkCount % 10) == 0) {
							sleep(5);
						}

						$checkCount++;

						/*if (count($assignedEmployee)) {
							foreach($assignedEmployee as $employee) {
								$emailData = [
									'employee_name' => $employee->name,
									'emp_code' => $employee->emp_code,
									'manager_name' => $manager->name,
									'snapshot_url' => url('/hr/employee/viewSnapshotByMail') . '/'. $employee->emp_code
								];
								Mail::send('hr.emails.snapshot.notifyManager', $emailData, function ($message) use ($employee){
									$message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
									$message->to($manager->email, $manager->name)->subject('Snapshot Notification');
								});
							}
						}*/
					}
				}
				return true;
			}
			return false;
		}
	}