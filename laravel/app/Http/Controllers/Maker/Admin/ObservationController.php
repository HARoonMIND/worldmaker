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
	use App\Models\HR\Observation\ClosingDate;
	use App\Models\HR\Employee;
	use DateTime;
	use Carbon\Carbon;

	class ObservationController extends Controller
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
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.observation.closingDate.index', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}

		public function addDate()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.observation.closingDate.addDate');
		}

		public function editDate($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$date = ClosingDate::find($id);
			if (!$date) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationClosingDates")->with('error', 'This closing date no longer exist.');
			}
			return View('hr.admin.observation.closingDate.addDate'
			)->with('closingDate', $date);
		}

		public function closingDateSubmit(Request $request)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$postData = $request->all();
			$dateId = $request->get('id');
			if ($dateId) {
				$date = ClosingDate::find($dateId);
				if (!$date) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationClosingDates")->with('error', 'This closing date no longer exist.');
				}
				if ($request->closing_date != $date->closing_date && $this->isClosingDateExist($request->closing_date)) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/observation/editDate/" . $dateId)->with('error', 'Closing date already exist.');
				}
				$date->closing_date = $request->closing_date;
				$date->save();
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationClosingDates")->with('success', 'Successfully updated.');
			} else {
				if ($this->isClosingDateExist($request->closing_date)) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/observation/addDate")->with('error', 'Closing date already exist.');
				}
				$date = new ClosingDate();
				$date->closing_date = $request->closing_date;
				$date->save();
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationClosingDates")->with('success', 'Successfully added.');
			}
		}


		private function isClosingDateExist($closingDate)
		{
			$dates = ClosingDate::where('closing_date', '=', $closingDate)->get();
			if (count($dates))
				return true;
			return false;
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
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/observation/editDate/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-edit"></i></a>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}
	}