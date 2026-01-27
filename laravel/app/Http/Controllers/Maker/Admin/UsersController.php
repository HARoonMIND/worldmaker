<?php
	/**
	 * Controller genrated using LaraAdmin
	 * Help: http://laraadmin.com
	 */

namespace App\Http\Controllers\Maker\Admin;

	use App\Http\Controllers\Controller;
	use Illuminate\Http\Request;
	use App\Http\Requests;
	use Auth;
	use DB;
	use Illuminate\View\View;
	use Validator;
	use Datatables;
	use Collective\Html\FormFacade as Form;
	use Dwij\Laraadmin\Models\Module;
	use Dwij\Laraadmin\Models\ModuleFields;

	use App\User;

	class UsersController extends Controller
	{
		public $show_action = true;
		public $listing_cols = ['id', 'name', 'username', 'email', 'status', 'allowed_resource'];
		public $listing_column_label = [
			'id' => 'Id',
			'name' => 'Name',
			'username' => 'Username',
			'email' => 'Email',
			'status' => 'Account Status',
			'allowed_resource' => 'Allowed Resource'
		];

		/**
		 * Display a listing of the Users.
		 *
		 * @return \Illuminate\Http\Response
		 */
		public function index()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('users')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.users.index', [
				'show_actions' => $this->show_action,
				'listing_cols' => $this->listing_cols,
				'listing_column_label' => $this->listing_column_label
			]);
		}

		public function addUser()
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('users')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			return View('hr.admin.users.addUser',
				[
					'status_options' => $this->getAccountStatusOptions(),
					'resource_options' => $this->getAllowedResourceOptions()
				]
			);
		}

		private function getAccountStatusOptions()
		{
			return [
				'1' => 'Active',
				'0' => 'Inactive'
			];
		}

		private function getAllowedResourceOptions()
		{
			return [
				'users' => 'Users',
				'performance' => 'Performace',
				'objective' => 'Objective',
				'survey' => 'Survey',
				'appeal' => 'Appeal',
				'snapshot' => 'Snapshot'
			];
		}

		public function editUser($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('users')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$user = User::find($id);
			if (!$user) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/users")->with('error', 'This user no longer exist.');
			}
			return View('hr.admin.users.addUser',
				[
					'status_options' => $this->getAccountStatusOptions(),
					'resource_options' => $this->getAllowedResourceOptions()
				]
			)->with('user', $user);
		}

		public function userSubmit(Request $request)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('users')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$postData = $request->all();
			$userId = $request->get('id');
			if ($userId) {
				$user = User::find($userId);
				if (!$user) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/users")->with('error', 'This user no longer exist.');
				}
				$validationText = [];
				if ($request->email != $user->email && $this->isEmailExist($request->email)) {
					$validationText[] = 'Email';
				}
				if ($request->username != $user->username && $this->isUsernameExist($request->username)) {
					$validationText[] = 'Username';
				}
				if (count($validationText)) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/editUser/" . $userId)->with('error', 'User with same ' . implode(', ', $validationText) . ' already exist.');
				}
				if ($request->password) {
					$user->password = $request->password;
				}
				$user->name = $request->name;
				$user->username = $request->username;
				$user->email = $request->email;
				$user->allowed_resource = $request->allowed_resource;
				$user->status = $request->status;
				$user->save();
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/users")->with('success', $user->username . ' successfully updated.');
			} else {
				$validationText = [];
				if ($this->isEmailExist($request->email)) {
					$validationText[] = 'Email';
				}
				if ($this->isUsernameExist($request->username)) {
					$validationText[] = 'Username';
				}
				if (count($validationText)) {
					return redirect(config('laraadmin.adminRoute') . "/hr/admin/addUser")->with('error', 'User with same ' . implode(', ', $validationText) . ' already exist.');
				}
				$user = User::create($postData);
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/users")->with('success', 'Successfully created.');
			}
		}

		private function isEmailExist($email)
		{
			$users = User::where('email', '=', $email)->get();
			if (count($users))
				return true;
			return false;
		}

		private function isUsernameExist($username)
		{
			$users = User::where('username', '=', $username)->get();
			if (count($users))
				return true;
			return false;
		}

		public function deleteUser($id)
		{
			$resource = new Resource();
			if (!$resource->allowedAdminResource('users')) {
				return redirect($resource->getDefaultRedirectUrl());
			}
			$currentLoginUserId = Auth::user()->id;
			if ($id == $currentLoginUserId) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/users")->with('error', 'You can not delete yourself.');
			}
			$user = User::find($id);
			if (!$user) {
				return redirect(config('laraadmin.adminRoute') . "/hr/admin/users")->with('error', 'This user no longer exist.');
			}
			$user->delete();
			return redirect(config('laraadmin.adminRoute') . "/hr/admin/users")->with('success', 'Successfully deleted.');
		}

		/**
		 * Datatable Ajax fetch
		 *
		 * @return
		 */
		public function dataAjax()
		{
			$values = DB::table('users')->select($this->listing_cols)->whereNull('deleted_at');
			$out = Datatables::of($values)->make();
			$data = $out->getData();
			$accountStatusOptions = $this->getAccountStatusOptions();
			$allowedResourceOptions = $this->getAllowedResourceOptions();
			for ($i = 0; $i < count($data->data); $i++) {
				for ($j = 0; $j < count($this->listing_cols); $j++) {
					$col = $this->listing_cols[$j];
					if ($col == 'status') {
						$data->data[$i][$j] = isset($accountStatusOptions[$data->data[$i][$j]]) ? $accountStatusOptions[$data->data[$i][$j]] : '';
					} elseif ($col == 'allowed_resource') {
						$resources = explode(',', $data->data[$i][$j]);
						$resourceLabels = [];
						foreach ($resources as $value) {
							$resourceLabels[] = isset($allowedResourceOptions[$value]) ? $allowedResourceOptions[$value] : '';
						}
						$data->data[$i][$j] = implode(', ', $resourceLabels);
					} else {
						$data->data[$i][$j] = $data->data[$i][$j];
					}
				}
				if ($this->show_action) {
					$output = '';
					$output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/editUser/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-edit"></i></a>';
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
                                            Are you sure, you want to delete user?
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" type="button"
                                                    data-dismiss="modal">Cancel
                                            </button>
                                            <a class="btn btn-primary"
                                               onclick="deleteUser(' . $data->data[$i][0] . ')">Delete</a>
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
	}
