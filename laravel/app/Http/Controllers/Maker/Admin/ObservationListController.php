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
	use App\Models\HR\Observation\ObservationList;
	use App\Models\HR\Observation\ObservationPoints;
	use App\Models\HR\Employee;
	use DateTime;
	use Carbon\Carbon;

	class ObservationListController extends Controller
	{
		public $show_action = true;
		public $listing_cols = ['id', 'list_name'];


		public $listing_column_label = [
			'id' => 'Id',
			'list_name' => 'List Name'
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
			return View('hr.admin.observation.observationList.index', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}


		public function show()
		{
			return $this->addObservationList();

		}

		public function addObservationList()
		{


			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {

				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.observation.observationList.addList', [
				'managers' => $this->getManagerOptions(),
				'assigned_points' => [],
				'assigned_managers' => []
			]);
		}

		private function getManagerOptions()
		{
			$managerOptions = [];
			$managerOptions[""] = "-- Select Manager --";

			$values = DB::table('employees')->select(['id', 'name'])->where('is_manager', '=', 1);
			$out = Datatables::of($values)->make();
			$managers = $out->getData();
			for ($i = 0; $i < count($managers->data); $i++) {
				$managerOptions[$managers->data[$i][0]] = $managers->data[$i][1];
			}
			return $managerOptions;
		}

		public function editList($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$list = ObservationList::find($id);
			if (!$list) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationList")->with('error', 'This list no longer exist.');
			}

			return View('hr.admin.observation.observationList.addList', [
					'managers' => $this->getManagerOptions(),
					'assigned_points' => $this->getObservationListPoints($list->assigned_list),
					'assigned_managers' => explode(',', $list->assigned_managers)
				]
			)->with('observationList', $list);
		}

		private function getObservationListPoints($listIds)
		{
			$observationListPoints = [];
			$observationPoints = ObservationPoints::whereIn('id', explode(',', $listIds))->get();
			foreach ($observationPoints as $point) {
				$observationListPoints[$point->id] = $point->name;
			}
			return $observationListPoints;
		}

		public function observationListSubmit(Request $request)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$postData = $request->all();

			$listId = $request->get('id');
			if ($listId) {
				$list = ObservationList::find($listId);
				if (!$list) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationList")->with('error', 'This list no longer exist.');
				}

				$list->list_name = $request->list_name;

				$allPointIds = [];
				if (isset($postData['points'])) {
					foreach ($postData['points'] as $pointId => $pointValue) {
						DB::table('observation_list_names')->where('id', '=', $pointId)->update(['name' => $pointValue]);
						$allPointIds[] = $pointId;
					}
				}

				if (isset($postData['other_points'])) {
					foreach ($postData['other_points'] as $data) {
						$observationPointsModel = new ObservationPoints();
						$observationPointsModel->name = $data;
						$observationPointsModel->save();
						$allPointIds[] = $observationPointsModel->id;
					}
				}

				$list->assigned_list = implode(',', $allPointIds);
				$list->assigned_managers = implode(',', $postData['assigned_managers']);

				$list->save();
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationList")->with('success', 'Successfully updated.');
			} else {
				$list = new ObservationList();
				$list->list_name = $request->list_name;
				$allPointIds = [];
				if (isset($postData['other_points'])) {
					foreach ($postData['other_points'] as $data) {
						$observationPointsModel = new ObservationPoints();
						$observationPointsModel->name = $data;
						$observationPointsModel->save();
						$allPointIds[] = $observationPointsModel->id;
					}
				}

				$list->assigned_list = implode(',', $allPointIds);
				$list->assigned_managers = implode(',', $postData['assigned_managers']);

				$list->save();
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationList")->with('success', 'Successfully added.');
			}
		}

		public function dataAjax()
		{
			$values = DB::table('observation_list')->where('status', '=', '1')->select($this->listing_cols);
			$out = Datatables::of($values)->make();
			$data = $out->getData();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->listing_cols); $j++) {
					$col = $this->listing_cols[$j];
					$data->data[$i][$j] = $data->data[$i][$j];
				}
				if ($this->show_action) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/observationList/editList/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-edit"></i></a>';

					$output .= '<a data-toggle="modal" data-target="#delete-user-' . $data->data[$i][0] . '" class="btn btn-danger btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px">
                                <i style="cursor: pointer" class="fa fa-times"
                                   aria-hidden="true"></i></a>
                            <div class="modal fade" id="delete-user-' . $data->data[$i][0] . '"
                                 tabindex="-1" role="dialog"
                                 aria-labelledby="exampleModalLabel"
                                 aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel">Attention!</h5>
                                            <button class="close" type="button" data-dismiss="modal"
                                                    aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure, you want to delete list?
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" type="button"
                                                    data-dismiss="modal">Cancel
                                            </button>
                                            <a class="btn btn-primary"
                                               onclick="deleteList(' . $data->data[$i][0] . ')">Delete</a>
                                        </div>
                                    </div>
                                </div>
                            </div>';
					$data->data[$i][] = (string)$output;
				}
			}
			$out->setData($data);
			return $out;
		}

		public function deleteList($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('observation')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$list = ObservationList::find($id);
			if (!$list) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationList")->with('error', 'This list no longer exist.');
			}
			$list->status = 0;
			$list->save();
			return redirect(config('laraadmin.adminRoute') . "/hr/admin/observationList")->with('success', 'Successfully deleted.');
		}
	}