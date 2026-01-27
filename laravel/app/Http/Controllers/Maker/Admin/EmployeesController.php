<?php
/**
 * Controller genrated using LaraAdmin
 * Help: http://laraadmin.com
 */

namespace App\Http\Controllers\Maker\Admin;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Controller;
use App\Models\HR\EmployeeObjective;
use App\Models\HR\Objective;
use App\Models\HR\Suggestion;
use App\Models\HR\Survey\ClosingDate;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Validator;
use Datatables;
use Mail;
use Log;
use App\Models\HR\Employee;

class EmployeesController extends Controller
{
    public $show_action = true;
    public $listing_cols = ['id', 'emp_code', 'name', 'email', 'job_title', 'department', 'section', 'company_bu', 'work_location', 'is_active'];
    public $listing_column_label = [
        'id' => 'Id',
        'emp_code' => 'Employee Code',
        'name' => 'Name',
        'email' => 'Email',
        'job_title' => 'Job Title',
        'department' => 'Department',
        'section'=> 'Section',
        'company_bu' => 'Company/BU',
        'work_location' => 'Work Location',
        'is_active' => 'Is Active'
    ];

    public $objective_listing_cols = ['id', 'emp_code', 'name', 'gender','email', 'manager_emp_code', 'rp_token'];
    public $objective_listing_column_label = [
        'id' => 'Id',
        'emp_code' => 'Employee Code',
        'name' => 'Emp Name ',
        'gender' => 'Gender ',
        'email' => 'Email',
        'manager_emp_code' => 'Manager',
        'rp_token' => 'View',
    ];

    /**
     * Display a listing of the Employees.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        return View('hr.admin.employees.index', [
            'show_actions' => $this->show_action,
            'listing_cols' => $this->listing_cols,
            'listing_column_label' => $this->listing_column_label
        ]);
    }

    public function addEmployee() {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        return View('hr.admin.employees.addEmployee',[
            'managers' => $this->getManagerOptions()
        ]);
    }

    public function editEmployee($id) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $employee = Employee::find($id);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('error', 'This employee no longer exist.');
        }
        return View('hr.admin.employees.addEmployee',
            [
                'managers' => $this->getManagerOptions()
            ]
        )->with('employee', $employee);
    }

    public function employeeSubmit(Request $request) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $postData = $request->all();
        $employeeId = $request->get('id');
        if ($employeeId) {
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('error', 'This user no longer exist.');
            }
            $validationText = [];
            if ($request->email != $employee->email && $this->isEmailExist($request->email)) {
                $validationText[] = 'Email';
            }
            if ($request->emp_code != $employee->emp_code && $this->isEmpCodeExist($request->emp_code)) {
                $validationText[] = 'Employee Id';
            }
            if (count($validationText)) {
                return redirect(config('laraadmin.adminRoute') . "/hr/admin/editEmployee/" . $employeeId)->with('error', 'Employee with same '. implode(', ' , $validationText).' already exist.');
            }
            $employee->emp_code = $request->emp_code;
            $employee->name = $request->name;
            $employee->email = $request->email;
            $employee->job_title = $request->job_title;
            $employee->date_hire = $request->date_hire;
            $employee->work_location = $request->work_location;
            $employee->company_bu = $request->company_bu;
            $employee->department = $request->department;
            $employee->section = $request->section;
            $employee->manager_emp_code = $request->manager_emp_code;
            $employee->is_active = $request->is_active;
            $employee->save();
            return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('success', $employee->name . ' successfully updated.');
        } else {
            $validationText = [];
            if ($this->isEmailExist($request->email)) {
                $validationText[] = 'Email';
            }
            if ($this->isEmpCodeExist($request->emp_code)) {
                $validationText[] = 'Employee Id';
            }
            if (count($validationText)) {
                return redirect(config('laraadmin.adminRoute')."/hr/admin/addEmployee")->with('error', 'Employee with same '. implode(', ' , $validationText).' already exist.');
            }
            Employee::create($postData);
            $this->sendCredentialByEmailToEmployee($postData);
            return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('success', 'Successfully created.');
        }
    }

    private function sendCredentialByEmailToEmployee($data) {
        try{
            if(env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
                $emailData = [
                    'employee_name' => $data['name'],
                    'emp_code' => $data['emp_code'],
                    'password' => $data['password'],
                    'login_url' => url('/login')
                ];

                if (strpos($data['email'], 'example.com') === false) {
                    Mail::send('hr.emails.newEmployee', $emailData, function ($message) use ($data){
                        $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                        $message->to($data['email'], $data['name'])->subject('Employee Registration');
                    });
                }
                return true;
            }
        }catch(\Exception $e){

        }

        return false;
    }

    public function importEmployee() {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        return View('hr.admin.employees.importEmployee');
    }

    public function downloadImportSample() {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $filename = 'import_employee_sample.csv';
        $handle = fopen($filename, 'w+');
        $csvHeaders = [
            'employee_code',
            'name',
            'email',
            'job_title',
            'hiring_date',
            'work_location',
            'company_bu',
            'department',
            'section',
            'manager_employee_code',
            'password',
            'is_active'
        ];
        fputcsv($handle, $csvHeaders);
        $csvdata = [
            'EMPCODE123',
            'Firstname Lastname',
            'employee.email@example.com',
            'Sales Person',
            '2020-01-01',
            'Qatar',
            'Company Name',
            'Sales Department',
            'Sales Operations',
            'MANEMPCODE123',
            'Password@123',
            1
        ];
        fputcsv($handle, $csvdata);
        fclose($handle);
        $headers = array(
            'Content-Type' => 'text/csv',
        );
        return response()->download($filename, $filename, $headers);
    }

    public function importEmployeeSubmit(Request $request) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        if ($request->hasFile('import_file')) {
            $fileName = 'employee_import_'. date('Y-m-d H:i:s').'.csv';
            $destinationPath = 'csv/import/';
            $uploader = $request->file('import_file')->move($destinationPath, $fileName);
            $csvData = array_map('str_getcsv', file($uploader->getRealPath()));
            if (count($csvData) <= 1) {
                return redirect(config('laraadmin.adminRoute')."/hr/admin/importEmployee")->with('error', 'No data available.');
            }
            $headerData = [];
            $managerEmployeeCode = [];
            foreach ($csvData as $key => $rowData) {
                if ($key == 0) {
                    $headerData = array_flip($rowData);
                } else {

                    if (isset($rowData[$headerData['employee_code']])) {
                        if ($this->isEmpCodeExist($rowData[$headerData['employee_code']])) {

                            $employee = Employee::where('emp_code', '=', $rowData[$headerData['employee_code']])->first();

                            if ($employee) {
                                if (isset($headerData['name']) && $rowData[$headerData['name']] &&
                                    $rowData[$headerData['name']] != $employee->name
                                ) {
                                    $employee->name = $rowData[$headerData['name']];
                                }


                                if (isset($headerData['email']) && $rowData[$headerData['email']] &&
                                    $rowData[$headerData['email']] != $employee->email &&
                                    $this->isEmailExist($rowData[$headerData['email']])
                                ) {
                                    $employee->email = $rowData[$headerData['email']];
                                }


                                if (isset($headerData['job_title']) && $rowData[$headerData['job_title']] &&
                                    $rowData[$headerData['job_title']] != $employee->job_title
                                ) {
                                    $employee->job_title = $rowData[$headerData['job_title']];
                                }

                                if (isset($headerData['hiring_date']) && $rowData[$headerData['hiring_date']] &&
                                    $rowData[$headerData['hiring_date']] != $employee->date_hire
                                ) {
                                    $employee->date_hire = $rowData[$headerData['hiring_date']];
                                }

                                if (isset($headerData['work_location']) && $rowData[$headerData['work_location']] &&
                                    $rowData[$headerData['work_location']] != $employee->work_location
                                ) {
                                    $employee->work_location = $rowData[$headerData['work_location']];
                                }

                                if (isset($headerData['company_bu']) && $rowData[$headerData['company_bu']] &&
                                    $rowData[$headerData['company_bu']] != $employee->company_bu
                                ) {
                                    $employee->company_bu = $rowData[$headerData['company_bu']];
                                }

                                if (isset($headerData['department']) && $rowData[$headerData['department']] &&
                                    $rowData[$headerData['department']] != $employee->department
                                ) {
                                    $employee->department = $rowData[$headerData['department']];
                                }


                                if (isset($headerData['section']) && $rowData[$headerData['section']] &&
                                    $rowData[$headerData['section']] != $employee->section
                                ) {
                                    $employee->section = $rowData[$headerData['section']];
                                }

                                if (isset($headerData['manager_employee_code']) && $rowData[$headerData['manager_employee_code']] &&
                                    $rowData[$headerData['manager_employee_code']] != $employee->manager_emp_code
                                ) {
                                    $employee->manager_emp_code = $rowData[$headerData['manager_employee_code']];
                                    $managerEmployeeCode[] = $rowData[$headerData['manager_employee_code']];
                                }

                                if (isset($headerData['password']) && $rowData[$headerData['password']])
                                    $employee->password = $rowData[$headerData['password']];


                                if (isset($headerData['is_active']) && $rowData[$headerData['is_active']] != $employee->is_active
                                ) {
                                    $employee->is_active = $rowData[$headerData['is_active']];

                                }

                                $employee->save();
                            }
                        } else {
						  if(1){
                              try {
							  $employee = new Employee();
							  $employee->emp_code = $rowData[$headerData['employee_code']];
							  $employee->name = (isset($headerData['name']))?$rowData[$headerData['name']]:"";
							  $employee->email = $rowData[$headerData['email']];
							  $employee->job_title = $rowData[$headerData['job_title']];
							  $employee->date_hire = $rowData[$headerData['hiring_date']];

							  if(isset($headerData['work_location'])){
								  $employee->work_location = $rowData[$headerData['work_location']];
							  }

							  $employee->company_bu = $rowData[$headerData['company_bu']];
							  $employee->department = $rowData[$headerData['department']];
							  $employee->section = $rowData[$headerData['section']];
							  $employee->manager_emp_code = $rowData[$headerData['manager_employee_code']];
							  if ($rowData[$headerData['manager_employee_code']]) {
								  $managerEmployeeCode[] = $rowData[$headerData['manager_employee_code']];
							  }
							  $employee->password = $rowData[$headerData['password']];
							  $employee->is_active = $rowData[$headerData['is_active']];
							  $employee->save();

                                  $mailData = [
                                      'name' => $rowData[$headerData['name']],
                                      'email' => $rowData[$headerData['email']],
                                      'emp_code' => $rowData[$headerData['employee_code']],
                                      'password' => $rowData[$headerData['password']]
                                  ];
                                  $this->sendCredentialByEmailToEmployee($mailData);

                              } catch (QueryException $e) {
                                  if ($e->getCode() == 23000) { // 23000 is the SQLSTATE code for integrity constraint violation
                                 //     return back()->with('error', 'Duplicate email entry detected.');
                                      return redirect(config('laraadmin.adminRoute')."/hr/admin/importEmployee")->with('error', 'Duplicate email entry detected.');
                                  }
                                  //return back()->with('error', 'Something went wrong.');
                                  return redirect(config('laraadmin.adminRoute')."/hr/admin/importEmployee")->with('error', 'Something went wrong.');


                              }


						  }
                        }
                    }
                }
            }
            if (count($managerEmployeeCode)) {
                foreach (array_unique($managerEmployeeCode) as $empCode) {
                    Employee::where('emp_code', '=', $empCode)->update(['is_manager' => 1]);
                }
            }
            return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('success', 'Successfully Imported.');
        }
        return redirect(config('laraadmin.adminRoute')."/hr/admin/importEmployee")->with('error', 'Please upload file.');
    }

    private function isEmpCodeExist($emp_code) {
        $employee = Employee::where('emp_code', '=', $emp_code)->get();
        if (count($employee))
            return true;
        return false;
    }

    private function isEmailExist($email) {
        $employee = Employee::where('email', '=', $email)->get();
        if (count($employee))
            return true;
        return false;
    }

    public function deleteEmployee($id) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $employee = Employee::find($id);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('error', 'This employee no longer exist.');
        }
        $employee->delete();
        return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('success', 'Successfully deleted.');
    }

    private function getManagerOptions() {
        $managerOptions = [];
        $managerOptions[""] = "-- Select Manager --";
        //$values = DB::table('employees')->select(['emp_code', 'name'])->where('is_manager', '=', 1);
        $values = DB::table('employees')->select(['emp_code', 'name']);
        $out = Datatables::of($values)->make();
        $managers = $out->getData();
        for($i=0; $i < count($managers->data); $i++) {
            $managerOptions[$managers->data[$i][0]] = $managers->data[$i][1];
        }
        return $managerOptions;
    }

    /**
     * Datatable Ajax fetch
     *
     * @return
     */
    public function dataAjax()
    {
        $values = DB::table('employees')->select($this->listing_cols);
        $out = Datatables::of($values)->make();
        $data = $out->getData();
        for($i=0; $i < count($data->data); $i++) {
            for ($j=0; $j < count($this->listing_cols); $j++) {
                $col = $this->listing_cols[$j];
                $data->data[$i][$j] = $data->data[$i][$j];
            }
            if($this->show_action) {
                $output = '';
                $output .= '<a href="'.url(config('laraadmin.adminRoute') . '/hr/admin/editEmployee/'.$data->data[$i][0]).'" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-edit"></i></a>';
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

                $output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/passwordEmployee/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-key"></i></a>';
                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }

    public function objectiveIndex()
    {
         $resource = new Resource();
         if (!$resource->allowedAdminResource('objective')) {
             return redirect($resource->getDefaultRedirectUrl());
         }

        return View('hr.admin.employees.objectives.index', [
            'show_actions' => $this->show_action,
            'listing_cols' => $this->objective_listing_cols,
            'listing_column_label' => $this->objective_listing_column_label
        ]);
    }

    private function getEmpCodesOfallSubmittedObjectives() {
        return EmployeeObjective::pluck('emp_code')->toArray();
    }

    private function getObjectiveStatusByEmployeeId($empId) {
        $employee = Employee::find($empId);
        if (!$employee)
            return '';
        $objective = $this->getEmployeeObjectives($employee->emp_code);
        $submittedBy = 0;
        if ($objective) {
            $submittedBy = $objective->submitted_by;
        }
        return $this->getObjectiveStatus($submittedBy);
    }

    public function emailNotificationObjectiveAll($id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('error', 'This employee no longer exist.');
        }

        $values = DB::table('employees')->whereIn('submitted_by', [0,1,2, 4])->where('is_active', '=', 1)->select(['emp_code', 'name', 'email']);
        $out = Datatables::of($values)->make();
        $dataArray = json_decode(json_encode($out->getData()->data), true);

        for($i=0; $i < count($dataArray); $i++) {


            if (strpos($dataArray[$i][1], 'example.com') === false) {
                \Illuminate\Support\Facades\Mail::raw("Dear {$employee->name},\n\nThis is a reminder to complete your objective setting for FY 2025 in the Performance System. Please ensure your objectives are submitted at your earliest convenience to meet the necessary deadlines.\n\nIf you need any assistance, feel free to reach out.\n\nBest regards,\nTalent Development Team",function ($message) use ($dataArray, $i) {
                        $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                        $message->to($dataArray[2])->subject('Reminder: Complete Your FY 2025 Objective Setting');
                    });

            }

        }

        return redirect('/login')->with('success', 'You will receive an email, if your account is associated with this email.');

    }

    public function emailNotificationObjective()
    {

    }
    public function objectiveDataAjax()
    {
        $managers = $this->getManagerOptions();
        $employeeCodes = $this->getEmpCodesOfallSubmittedObjectives();
        $values = DB::table('employees')->whereIn('emp_code', $employeeCodes)->where('is_active', 1)->select($this->objective_listing_cols);
        $out = Datatables::of($values)->make();
        $data = $out->getData();
        for($i=0; $i < count($data->data); $i++) {
            for ($j=0; $j < count($this->objective_listing_cols); $j++) {
                $col = $this->objective_listing_cols[$j];
                if ($col == 'manager_emp_code' && $data->data[$i][$j]) {
                    $data->data[$i][$j] = isset($managers[$data->data[$i][$j]]) ? $managers[$data->data[$i][$j]] : '';
                } elseif ($col == 'rp_token') {
                    $output = '<a href="'.url(config('laraadmin.adminRoute') . '/hr/admin/employees/viewObjective/'.$data->data[$i][0]).'" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
                    $output .= '<span class="objective-status">(' . $this->getObjectiveStatusByEmployeeId($data->data[$i][0]). ')</span>';
                    $data->data[$i][$j] = $output;
                }else {
                    $data->data[$i][$j] = $data->data[$i][$j];
                }
            }
            if($this->show_action) {
                $output = '';
                $output .= '<button class="btn btn-primary" onclick="unlockObjective(\'' .$data->data[$i][0] . '\', \'employee\')" ><span>Employee</span></button>';
                $output .= '<button class="btn btn-primary" style="margin-left:5px;" onclick="unlockObjective(\'' .$data->data[$i][0] . '\', \'manager\')"><span>Manager</span></button>';
                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }

    public function viewEmployeeObjective($id) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $employee = Employee::find($id);
        if (!$employee) {
            return redirect('hr/employee/objectives')->with('error', 'This employee no longer exist.');
        }
        $viewParameterArray = [];
        $viewParameterArray['employee'] = $employee;
        $viewParameterArray['manager'] = '';
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            $viewParameterArray['manager'] = $lineManager;
        }
        $objectivesSubmittedby = 0;
        $ismanager = $employee->is_manager ? (int)$employee->is_manager : 0;
        $employeeObjectivesComment = $this->getEmployeeObjectives($employee->emp_code);
        if($employeeObjectivesComment && $employeeObjectivesComment->submitted_by){
            $objectivesSubmittedby = $employeeObjectivesComment->submitted_by;
        }
        if ($employeeObjectivesComment && $employeeObjectivesComment->assigned_objectives) {
            $objectiveIds = json_decode($employeeObjectivesComment->assigned_objectives, true);
            $objectives = Objective::whereIn('objective_id', $objectiveIds)->get();
            $viewParameterArray['employeeObjectives'] = $objectives;
        }
        $viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
        $viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;
        $viewParameterArray['ismanager'] = $ismanager;
        return View('hr.admin.employees.manager.objective.view', $viewParameterArray);
    }

    public function printObjective($id) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $employee = Employee::find($id);
        if (!$employee) {
            return redirect('hr/employee/objectives')->with('error', 'This employee no longer exist.');
        }
        $viewParameterArray = [];
        $viewParameterArray['employee'] = $employee;
        $viewParameterArray['manager'] = '';
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            $viewParameterArray['manager'] = $lineManager;
        }
        $objectivesSubmittedby = 0;
        $ismanager = $employee->is_manager ? (int)$employee->is_manager : 0;
        $employeeObjectivesComment = $this->getEmployeeObjectives($employee->emp_code);
        if($employeeObjectivesComment && $employeeObjectivesComment->submitted_by){
            $objectivesSubmittedby = $employeeObjectivesComment->submitted_by;
        }
        if ($employeeObjectivesComment && $employeeObjectivesComment->assigned_objectives) {
            $objectiveIds = json_decode($employeeObjectivesComment->assigned_objectives, true);
            $objectives = Objective::whereIn('objective_id', $objectiveIds)->get();
            $viewParameterArray['employeeObjectives'] = $objectives;
        }
        $viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
        $viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;
        $viewParameterArray['ismanager'] = $ismanager;
        return View('hr.admin.employees.objectives.print', $viewParameterArray);
    }

    public function importAssignManagerSubmit(Request $request)
    {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }

        if ($request->hasFile('import_file')) {
            $fileName = 'MANAGER_ASSING_import_' . date('Y-m-d_H-i-s') . '.csv';
            $destinationPath = 'uploads/csv/import/';

            $file = $request->file('import_file');

            $file->move(public_path($destinationPath), $fileName);


            if (($handle = fopen(public_path($destinationPath . $fileName), 'r')) !== false) {
                $csvData = [];


                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    $csvData[] = array_map('trim', $data);
                }
                fclose($handle);

            }

            if (count($csvData) <= 1) {
                return redirect(config('laraadmin.adminRoute') . "/hr/admin/employees")->with('error', 'No data available.');
            }

            $headerData = array_flip($csvData[0]);

            foreach ($csvData as $key => $rowData) {
                if ($key == 0) continue; // Skip header row

                $employee = employee::where('emp_code', '=', $rowData[0])->first();

                if (!$employee) {
                    $employee = new Employee();
                }

                if (!empty($rowData[0])) {

                    $employee->is_manager = $rowData[1];
                    $employee->save();
                }


            }
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/employees")->with('success', 'Successfully available.');
        }
        //
    }

    public function importAssignAdminManager()
    {
        $resource = new Resource();

        return View('hr.admin.employees.importAssignAdminManager');

        /*   if (!$resource->allowedAdminResource('employee')) {
               return redirect($resource->getDefaultRedirectUrl());
           }*/

    }
    public function objectiveSubmit(Request $request) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $postData = $request->all();
        if (!$request->get('emp_code')) {
            return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('error', 'Something wents wrong.');
        }
        $employee = Employee::where([
            ['emp_code', '=', $request->get('emp_code')]
        ])->first();
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('error', 'This employee no longer exist.');
        }
        if (!isset($postData['manager_objectives_comment']) && empty($postData['manager_objectives_comment'])) {
            return redirect(config('laraadmin.adminRoute') . '/hr/admin/employees/viewObjective/' . $employee->id)->with('error', 'Please enter comment.');
        }


        if ($postData &&
            isset($postData['objectives']) &&
            is_array($postData['objectives']) &&
            count($postData['objectives'])
        ) {
            if (!$this->checkSurveyWeightSum($postData['objectives'])) {
                return redirect(config('laraadmin.adminRoute') . '/hr/admin/employees/viewObjective/' . $employee->id)->with('error', 'Total of measures must be exactly equal to 100%, Please check and try to resubmit.');
            }
            $employeeObjectives = $this->getEmployeeObjectives($employee->emp_code);
            if ($employeeObjectives && count($employeeObjectives)) {
                //delete already assigned objective
/*                $objectiveIds = [];
                if ($employeeObjectives->assigned_objectives) {
                    $objectiveIds = json_decode($employeeObjectives->assigned_objectives, true);
                }
                if ($objectiveIds && count($objectiveIds)) {
                    Objective::whereIn('objective_id', $objectiveIds)->delete();
                }*/
                //updation
                $newbjectiveIds = [];
                foreach ($postData['objectives'] as $data) {
                    $objectiveModel = new Objective();
                    $objectiveModel->objective = $data['objective'];
                    $objectiveModel->measure = $data['measure'];
                    $objectiveModel->weight = $data['weight'];
                    $objectiveModel->save();
                    $newbjectiveIds[] = $objectiveModel->id;
                }
                $submittedBy = 2;
                $employeeObjectives->met_employee = $request->get('met_employee') ? $request->get('met_employee') : 0;
                $employeeObjectives->admin_comment = $request->get('manager_objectives_comment');
                $employeeObjectives->assigned_objectives = json_encode($newbjectiveIds);
                $employeeObjectives->submitted_by = $submittedBy;
                $employeeObjectives->save();
                $this->sendReviewEmailToEmployee($employee);
                return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('success', 'Objective updated successfully.');
            } else {
                //insertion
                $newbjectiveIds = [];
                foreach ($postData['objectives'] as $data) {
                    $objectiveModel = new Objective();
                    $objectiveModel->objective = $data['objective'];
                    $objectiveModel->measure = $data['measure'];
                    $objectiveModel->weight = $data['weight'];
                    $objectiveModel->save();
                    $newbjectiveIds[] = $objectiveModel->id;
                }
                $employeeObjectives = new EmployeeObjective();
                $submittedBy = 2;
                $employeeObjectives->met_employee = $request->get('met_employee') ? $request->get('met_employee') : 0;
                $employeeObjectives->admin_comment = $request->get('manager_objectives_comment');
                $employeeObjectives->emp_code = $employee->emp_code;
                $employeeObjectives->assigned_objectives = json_encode($newbjectiveIds);
                $employeeObjectives->submitted_by = $submittedBy;
                $employeeObjectives->save();
                $this->sendReviewEmailToEmployee($employee);
                return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('success', 'Objective submitted successfully.');
            }
        }
        return redirect(config('laraadmin.adminRoute') . '/hr/admin/employees/viewObjective/' . $employee->id)->with('error', 'Something wents wrong.');
    }

    private function sendReviewEmailToEmployee($employee) {
        if(env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
            $emailData = [
                'employee_name' => $employee->name
            ];

            if (strpos($employee->email, 'example.com') === false) {
                Mail::send('hr.emails.objective.managerReview', $emailData, function ($message) use ($employee){
                    $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                    $message->to($employee->email, $employee->name)->subject('Objectives Submission');
                });
            }
            return true;
        }
        return false;
    }

    public function lockObjective(){
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        DB::table('employee_objectives')->update(['submitted_by' => 3]);
        return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('success', 'Objectives has been locked successfully.');
    }

    public function unlockObjective($id, $unlockLevel) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $employee = Employee::find($id);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('error', 'This employee no longer exist.');
        }

        $performanceClosingDate = $this->getPerformanceLastClosingDate();

        if($performanceClosingDate->closing_date){
            $performanceClosingDate = (new \DateTime($performanceClosingDate->closing_date))->format('Y-m-d');
        }

        $currentDate =  (new \DateTime())->format('Y-m-d');

        $performanceActive = true;

        if(strtotime($currentDate) > strtotime($performanceClosingDate)){
            $performanceActive = false;
        }

        if ($unlockLevel == 'manager') {
            $submittedBy = 2;
            if(!$performanceActive){
                $submittedBy = 4;
            }
            DB::table('employee_objectives')->where('emp_code', '=', $employee->emp_code)->update(['submitted_by' => $submittedBy]);
            return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('success', 'Objectives has been unlocked successfully.');
        } elseif ($unlockLevel == 'employee') {
            $submittedBy = 0;
            if(!$performanceActive){
                $submittedBy = 5;
            }
            DB::table('employee_objectives')->where('emp_code', '=', $employee->emp_code)->update(['submitted_by' => $submittedBy]);
            return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('success', 'Objectives has been unlocked successfully.');
        }
        return redirect(config('laraadmin.adminRoute') . '/hr/admin/objectives')->with('error', 'Somethings went wrong.');
    }

    private function getPerformanceLastClosingDate() {
        $performanceClosinDate = \App\Models\HR\Performance\ClosingDate::orderBy('id','desc')->first();
        if ($performanceClosinDate) {
            return $performanceClosinDate;
        }
        return '';
    }

    public function exportEmployee() {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $closingDateId = '';
        $closingDate = $this->getPerformanceLastClosingDate();
        if ($closingDate) {
            $closingDateId = $closingDate->id;
        }
        $exportQuery = "SELECT `emp`.*, 
                                `formres`.admin_submit, 
                                `formres`.emp_submit, 
                                `formres`.form_response, 
                                `formres`.suggestion, 
                                `formres`.others 
                        FROM `employees` As `emp` 
                        LEFT JOIN `form_response` As `formres` 
                        ON (`emp`.`emp_code` = `formres`.`emp_code` AND `closing_date_id` = '" . $closingDateId . "');";
        $exportData = DB::select($exportQuery);
        $path = 'csv/export';
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }
        $filename = 'employee_export_'.date('YmdHis').'.csv';
        $handle = fopen('csv/export/' . $filename, 'w+');
        $csvHeaders = [
            'Employee ID',
            'Employee Name',
            'Department',
            'Section',
            'Line Manager',
            'Job Title',
            'Hiring date',
            'Company/BU',
            'Work Location',
            'Status',
            'Self Rating',
            'Manager Rating',
            'Training needs',
            'Is Active'
        ];
        fputcsv($handle, $csvHeaders);
        foreach($exportData as $data) {
            $lineManager = '';
            if ($data->manager_emp_code) {
                $lineManager = $this->getLineManager($data->manager_emp_code);
            }
            $suggestion = $this->getSuggestion($data);
            $status = $this->getPerformanceStatus($data);
            $rating = $this->getPerformanceRatings($data);
            $csvdata = [
                $data->emp_code,
                $data->name,
                $data->department,
                $data->section,
                $lineManager,
                $data->job_title,
                $data->date_hire,
                $data->company_bu,
                $data->work_location,
                $status,
                $rating['self_rating'],
                $rating['manager_rating'],
                $suggestion,
                $data->is_active,
            ];
            fputcsv($handle, $csvdata);
        }
        fclose($handle);
        $headers = array(
            'Content-Type' => 'text/csv',
        );
        return response()->download('csv/export/'.$filename, $filename, $headers);
    }

    private function getSuggestionOptions(){
        $suggestion = [];
        $suggestions = Suggestion::all();
        if ($suggestions) {
            foreach ($suggestions as $data) {
                $suggestion[$data->suggestion_key] = $data->suggestion_value;
            }
        }
        return $suggestion;
    }

    private function getSuggestion($data) {
        $suggestion = 'N/A';
        $suggestionOptions = $this->getSuggestionOptions();
        if ($data->suggestion) {
            if ($data->suggestion == 'others') {
                if ($data->others) {
                    $suggestion = $data->others;
                }
            } else {
                $suggestion = isset($suggestionOptions[$data->suggestion]) ? $suggestionOptions[$data->suggestion] : '';
            }
        }
        return $suggestion;
    }

    private function getPerformanceRatings($data){
        $endyearsum = 0;
        $finalyearsum = 0;
        $totalsection = 1;
        if ($data->form_response) {
            $form_response = json_decode($data->form_response, true);
            if (count($form_response) > 0) {
                $totalsection = 0;
                foreach ($form_response as $key => $value){
                    $endyearsum += $value['end_year_rating'];
                    $finalyearsum += $value['final_year_rating'];
                    $totalsection +=1;
                }
            }
        }
        $endyearavg = ($endyearsum/$totalsection);
        $finalyearavg = ($finalyearsum/$totalsection);
        return ['self_rating' => ceil($endyearavg), 'manager_rating' => ceil($finalyearavg)];
    }

    public function exportBulkObjective() {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }


        try {
          //  $fp = fopen('objectives.csv', 'w');

         //   $sql = "SELECT employees.name,employees.email,employees.emp_code, employee_objectives.assigned_objectives, employee_objectives.updated_at  FROM employees  JOIN employee_objectives ON employees.emp_code = employee_objectives.emp_code where employee_objectives.updated_at >='2024-01-01'";
            $currentYearDate = date('Y') . '-01-01';
            $exportQuery = "SELECT employees.name,employees.email,employees.emp_code, employee_objectives.assigned_objectives, max(employee_objectives.updated_at) as updated FROM employees JOIN employee_objectives ON employees.emp_code = employee_objectives.emp_code where employee_objectives.updated_at >='".$currentYearDate."' group by(employees.emp_code) ORDER BY `updated` DESC";
            $exportData = DB::select($exportQuery);
            $path = 'csv/export';
            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
            $filename = 'employee_Bulk_objectives_'.date('YmdHis').'.csv';
            $handle = fopen('csv/export/' . $filename, 'w+');
            $csvHeaders = [
                'Employee Name',
                'Email ID',
                'Employee Code',
                'Objective Code',
                'Date Time',
                'Objective',
                'Measure',
                'Weightage'

            ];
            fputcsv($handle, $csvHeaders);

            for ($i=0 ; $i < count($exportData); $i++) {
                // var_dump($row);

                $array = json_decode($exportData[$i]->assigned_objectives);

                foreach ($array as $ojective_id) {

                    $sql = " select `measure`,`objective`,`weight` from objectives where objective_id= $ojective_id ";
                    $result2 = DB::select($sql);

                    if (count($result2) > 0) {

                        $exportData[$i]->measure =$result2[0]->measure;
                        $exportData[$i]->objective =$result2[0]->objective;
                        $exportData[$i]->weight =$result2[0]->weight;
                    }

                    /*echo json_encode($res);*/
                    fputcsv($handle, array( $exportData[$i]->name,$exportData[$i]->email,$exportData[$i]->emp_code,$exportData[$i]->assigned_objectives,$exportData[$i]->updated,$exportData[$i]->measure,$exportData[$i]->objective,$exportData[$i]->weight ));
                   /* exit();*/
                }
            }
            fclose($handle);
            $headers = array(
                'Content-Type' => 'text/csv',
            );
            return response()->download('csv/export/'.$filename, $filename, $headers);

        } catch (PDOException $exception) {

            return json_encode(["res" => 0, "msg" => "Connection error: " . $exception->getMessage()]);

        }

    }
    public function exportObjective() {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $exportQuery = "SELECT `emp`.*, 
                                `empobj`.`submitted_by` 
                        FROM `employees` As `emp` 
                        LEFT JOIN `employee_objectives` As `empobj` 
                        ON (`emp`.`emp_code` = `empobj`.`emp_code`);";
        $exportData = DB::select($exportQuery);
        $path = 'csv/export';
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }
        $filename = 'employee_objectives_'.date('YmdHis').'.csv';
        $handle = fopen('csv/export/' . $filename, 'w+');
        $csvHeaders = [
            'Employee ID',
            'Employee Name',
            'Department',
            'Line Manager',
            'Job Title',
            'Hiring date',
            'Status'
        ];
        fputcsv($handle, $csvHeaders);
        foreach($exportData as $data) {
            $lineManager = '';
            if ($data->manager_emp_code) {
                $lineManager = $this->getLineManager($data->manager_emp_code);
            }
            $status = $this->getObjectiveStatus($data->submitted_by);
            $csvdata = [
                $data->emp_code,
                $data->name,
                $data->department,
                $lineManager,
                $data->job_title,
                $data->date_hire,
                $status
            ];
            fputcsv($handle, $csvdata);
        }
        fclose($handle);
        $headers = array(
            'Content-Type' => 'text/csv',
        );
        return response()->download('csv/export/'.$filename, $filename, $headers);
    }

    private function getLineManager($managerEmpCode) {
        $lineManager = '';
        $managerEmployee = Employee::where('emp_code', '=', $managerEmpCode)->first();
        if ($managerEmployee) {
            $lineManager = $managerEmployee->name;
        }
        return $lineManager;
    }

    private function getEmployeeObjectives($empCode) {
        $employeeObjectives = [];
        $objectives = EmployeeObjective::where('emp_code', '=', $empCode)->first();
        if ($objectives) {
            $employeeObjectives = $objectives;
        }
        return $employeeObjectives;
    }

    private function checkSurveyWeightSum($objectives) {
        $weightSum = 0;
        foreach ($objectives as $data) {
            $weightSum += $data['weight'];
        }
        if ($weightSum == 100) {
            return true;
        }
        return false;
    }

    private function getObjectiveStatus($submittedBy){
        $status = 'Not submitted';
        if($submittedBy){
            if($submittedBy == 1){
                $status = 'Self submitted';
            } elseif ($submittedBy > 1){
                $status = 'Complete';
            }
        }
        return $status;
    }

    private function getPerformanceStatus($data){
        $empsubmitted = 0;
        $adminsubmitted = 0;
        $status = '';
        if($data->emp_submit){
            $empsubmitted = 1;
        }

        if($data->admin_submit){
            $adminsubmitted = 1;
        }
        if(!$empsubmitted && !$adminsubmitted){
            $status = 'Started';
        }else if($empsubmitted && !$adminsubmitted){
            $status = 'Self Rated';
        }else if( $empsubmitted && $adminsubmitted){
            $status = 'Completed';
        }
        return $status;
    }


    public function importObjective() {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        return View('hr.admin.employees.objectives.importObjective');
    }

    public function importObjectiveSubmit(Request $request) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('objective')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        if ($request->hasFile('import_file')) {
            $fileName = 'objective_import_'. date('Y-m-d H:i:s').'.csv';
            $destinationPath = 'csv/import/';
            $uploader = $request->file('import_file')->move($destinationPath, $fileName);

            /*            $csvData = array_map('str_getcsv', file($uploader->getRealPath() , FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
                        echo '<pre>';
                        print_r($csvData);die(__FILE__);*/

            $csvData = [];
            if (($handle = fopen($uploader->getRealPath(), "r")) !== FALSE) {
              while (($data = fgetcsv($handle)) !== FALSE) {
                  $num = count($data);
                $rowData = [];
                for ($c=0; $c < $num; $c++) {
                    $rowData[]= preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', trim($data[$c]));
                }
                $csvData[] = $rowData;
              }
            }


            fclose($handle);

            if (count($csvData) <= 1) {
                return redirect(config('laraadmin.adminRoute')."/hr/admin/importObjective")->with('error', 'No data available.');
            }
            $headerData = [];

            $newbjectiveIds = [];

            foreach ($csvData as $key => $rowData) {
                if ($key == 0) {
                    $headerData = array_flip($rowData);
                } else {
                    if (isset($rowData[$headerData['employee_code']])) {
                        if ($this->isEmpCodeExist($rowData[$headerData['employee_code']])) {
                            $employee = Employee::where('emp_code', '=', $rowData[$headerData['employee_code']])->first();

                            if ($employee) {

                                $employeeObjectives = $this->getEmployeeObjectives($employee->emp_code);

     /*                           if ($employeeObjectives && $employeeObjectives->assigned_objectives) {
                                    continue;
                                }*/

                                $objectiveModel = new Objective();
                                if (isset($headerData['objective']) && $rowData[$headerData['objective']]) {
                                     $objectiveModel->objective = $rowData[$headerData['objective']];
                                }

                                if (isset($headerData['measure']) && $rowData[$headerData['measure']]) {
                                    $objectiveModel->measure = $rowData[$headerData['measure']];
                                }


                                if (isset($headerData['weight']) && isset($rowData[$headerData['weight']]) && $rowData[$headerData['weight']]) {
                                   $objectiveModel->weight = str_replace('%', '', $rowData[$headerData['weight']]);
                                }

                                if($objectiveModel->objective && $objectiveModel->measure && $objectiveModel->weight){
                                    $objectiveModel->save();
                                    $newbjectiveIds[$employee->emp_code][] = $objectiveModel->id;
                                }


                            }
                        }
                    }
                }
            }

            if (!empty($newbjectiveIds)) {
                foreach ($newbjectiveIds as $employeeCode => $obj) {

                    $employeeObjectives = EmployeeObjective::where('emp_code', '=', $employeeCode)->first();
                    if (!$employeeObjectives) {
                        $employeeObjectives = new EmployeeObjective();
                    }

                    $employeeObjectives->emp_code = $employeeCode;
                    $employeeObjectives->assigned_objectives = json_encode($obj);
                    $employeeObjectives->admin_comment = 'Objectives as agreed for FY - 2022';
                    $employeeObjectives->emp_comment = 'Objectives as agreed for FY - 2022';
                    $employeeObjectives->submitted_by = 2;
                    $employeeObjectives->save();

                }
           }


            return redirect(config('laraadmin.adminRoute')."/hr/admin/objectives")->with('success', 'Successfully Imported.');
        }
        return redirect(config('laraadmin.adminRoute')."/hr/admin/importObjective")->with('error', 'Please upload file.');
    }


    public function setEmployeePassword($id) {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $employee = Employee::find($id);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('error', 'This employee no longer exist.');
        }
        return View('hr.admin.employees.setPassword')->with('employee', $employee);
    }


    public function employeePasswordSubmit(Request $request)
    {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('employee')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $postData = $request->all();

        $employeeId = $request->get('id');
        if ($employeeId) {
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('error', 'This user no longer exist.');
            }
            $employee->password = $postData['password'];
            $employee->save();
            return redirect(config('laraadmin.adminRoute')."/hr/admin/employees")->with('success', $employee->name . ' password successfully updated.');
        }

        return redirect(config('laraadmin.adminRoute')."/hr/admin/employees");
    }
}
