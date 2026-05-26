<?php
/**
 * Controller genrated using LaraAdmin
 * Help: http://laraadmin.com
 */

namespace App\Http\Controllers\Maker;

use App\CorporateObjective;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Maker\Admin\Resource;
use App\Models\HR\AppealAcknowledge;
use App\Models\HR\AuthLevel;
use App\Models\HR\EmployeeObjective;
use App\Models\HR\FormResponse;
use App\Models\HR\Objective;
use App\Models\HR\Performance\ClosingDate;
use App\Models\HR\Snapshot\SnapshotData;
use App\Models\HR\Snapshot\ClosingDate as SnapshotClosingDate;
use App\Models\HR\SectionName;
use App\Models\HR\Suggestion;
use Faker\Provider\File;
use Illuminate\Http\Request;
use App\Models\HR\Employee;
use App\Models\HR\Survey\ClosingDate as SurveyClosingDate;
use App\Models\HR\Survey\EmployeeSurvey;
use App\Models\HR\Survey\EmployeeSurveyData;
use Auth;
use DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Validator;
use Datatables;
use Mail;
use Log;

use App\Models\HR\Observation\ObservationData;
use App\Models\HR\Observation\ClosingDate as ObservationClosingDate;
use App\Models\HR\Observation\ObservationList;
use App\Models\HR\Observation\ObservationPoints;
use App\Models\HR\Observation\Appeal;
use App\Models\HR\Observation\ObservationComments;

class StudentController extends Controller
{
    public $show_action = true;

    public $listing_cols = ['emp_code', 'name', 'email', 'job_title', 'department'];

    public $listing_column_label = [
        'emp_code' => 'Employee Code',
        'name' => 'Name',
        'email' => 'Email',
        'job_title' => 'Job Title',
        'department' => 'Department'
    ];

    public $notIncoudeEmployeesInSurvey = ['1408', '1357', '1192', '1428', '1370', '1062', '1186', '102', 'ID-01'];


    public $snapshot_report_listing_cols = ['id', 'closing_date'];
    public $snapshot_report_listing_column_label = [
        'id' => 'Id',
        'closing_date' => 'Closing Date'
    ];


    public $performance_report_listing_cols = ['id', 'closing_date'];
    public $performance_report_listing_column_label = [
        'id' => 'Id',
        'closing_date' => 'Closing Date'
    ];

    public function viewDashboard_Old()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            return View('maker.employee.dashboard',
                [
                    'employee' => $employee,
                    'manager' => $lineManager
                ]
            );
        }
        return View('maker.employee.dashboard',
            [
                'employee' => $employee,
                'manager' => ''
            ]
        );
    }

    public function viewDashboard()
    {
        // Test file write to see if this method is called
        $logMessage = "StudentController viewDashboard called at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
        
        $student = Auth::guard('student')->user();

        if (!$student) {
            return redirect('/login');
        }

        // Check user type and redirect accordingly
        if ($student->type === 'supplier') {
            $logMessage = "Redirecting supplier to supplier-dashboard at " . date('Y-m-d H:i:s') . "\n";
            file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
            return redirect('/supplier-dashboard');
        } elseif ($student->type === 'company') {
            $logMessage = "Redirecting company to company-dashboard at " . date('Y-m-d H:i:s') . "\n";
            file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
            return redirect('/company-dashboard');
        }

        $logMessage = "Showing student dashboard at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);

        $subscriptionStats = null;
        try {
            $subscriptionService = app(\App\Services\SubscriptionService::class);
            $subscriptionStats = $subscriptionService->getSubscriptionStats($student);
        } catch (\Exception $e) {}

        return view('dashboard', [
            'student' => $student,
            'subscriptionStats' => $subscriptionStats,
        ]);
    }

    private function getLoggedInEmployee()
    {
        return Auth::guard('student')->user();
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

    public function viewSurvey()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $surveyId = $this->getSurveyId($employee);
        if ($surveyId && $this->getEmployeeSurveyId($employee->id, $surveyId) === false) {
            return redirect('/hr/employee/survey');
        }
        $employeeSurveyData = $this->getLastSubmittedSurvey($employee->id);
        return View('hr.employee.survey.view', [
            'employee' => $employee,
            'employeeSurveyData' => $employeeSurveyData
        ]);
    }

    private function getSurveyId($employee)
    {
        if ($this->canAllowSurvey($employee)) {
            $surveyModel = SurveyClosingDate::where('is_lock', '!=', 1)->orderBy('id', 'desc')->first();
            if ($surveyModel && isset($surveyModel->closing_date, $surveyModel->id)) {
                if (date('Y-m-d') <= $surveyModel->closing_date) {
                    return $surveyModel->id;
                }
            }
        }
        return false;
    }

    public function canAllowSurvey($employee)
    {
        return true;
    }

    private function getEmployeeSurveyId($employeeId, $surveyId)
    {
        $employeeSurvey = EmployeeSurvey::where([['employee_id', '=', $employeeId], ['survey_closing_date_id', '=', $surveyId]])->first();
        if ($employeeSurvey && $employeeSurvey->id) {
            return $employeeSurvey->id;
        }
        return false;
    }

    function getLastSubmittedSurvey($employeeId)
    {
        $surveyData = [];
        $employeeSurveyId = EmployeeSurvey::where('employee_id', '=', $employeeId)->orderBy('id', 'desc')->first();
        if ($employeeSurveyId && $employeeSurveyId->id) {
            $surveyData = EmployeeSurveyData::where('employee_survey_id', '=', $employeeSurveyId->id)->orderBy('id', 'asc')->get();
        }
        return $surveyData;
    }

    public function survey()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $surveyId = $this->getSurveyId($employee);
        if ($surveyId && $this->getEmployeeSurveyId($employee->id, $surveyId) !== false) {
            return redirect('/hr/employee/viewSurvey');
        }
        return View('hr.employee.survey.survey', [
            'employee' => $employee
        ]);
    }

    public function surveySubmit(Request $request)
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $surveyId = $this->getSurveyId($employee);
        if ($surveyId && $this->getEmployeeSurveyId($employee->id, $surveyId) !== false) {
            return redirect('/hr/employee/viewSurvey');
        }
        $postData = $request->all();
        Log::useFiles(public_path() . '/logs/employee/survey.log');
        Log::info("==surveySubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
        Log::info("Post Data: " . json_encode($postData));
        if (isset($postData['survey']) && count($postData['survey'])) {
            $validationCheck = $this->checkNumericValue($postData['survey']);
            if (!$validationCheck) {
                return redirect('/hr/employee/survey')->with('error', 'Please enter valid number.');
            }
            $surveyData = [];
            $employeeSurvey = new EmployeeSurvey();
            $employeeSurvey->employee_id = $employee->id;
            $employeeSurvey->survey_closing_date_id = $surveyId;
            $employeeSurvey->save();
            $employeeSurveyId = $employeeSurvey->id;
            foreach ($postData['survey'] as $id => $data) {
                $data['employee_survey_id'] = $employeeSurveyId;
                $data['created_at'] = date('Y-m-d H:i:s');
                $data['updated_at'] = date('Y-m-d H:i:s');
                $surveyData[] = $data;
            }
            DB::table('employee_survey_data')->insert($surveyData);
            $this->sendSurveyMailToEmployeeAndAdmin($employee);
            return redirect('/hr/employee/viewSurvey')->with('success', 'Successfully submitted survey.');
        }
        return redirect('/hr/employee/survey')->with('error', 'Something wents wrong.');
    }

    private function checkNumericValue($data = [])
    {
        $checkPassFlag = true;
        foreach ($data as $row) {
            if (isset($row['avg_completion_time_per_task']) && !is_numeric($row['avg_completion_time_per_task'])) {
                $checkPassFlag = false;
            }
            if (isset($row['number_of_daily_load']) && !is_numeric($row['number_of_daily_load'])) {
                $checkPassFlag = false;
            }
            if (!$checkPassFlag) {
                break;
            }
        }
        return $checkPassFlag;
    }

    private function sendSurveyMailToEmployeeAndAdmin($employee)
    {
        if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
            $emailData = [
                'employee_name' => $employee->name,
                'emp_code' => $employee->emp_code
            ];

            if (strpos($employee->email, 'example.com') === false) {
                Mail::send('hr.emails.survey.employeeSuccess', $emailData, function ($message) use ($employee) {
                    $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                    $message->to($employee->email, $employee->name)->subject('Survey Submission');
                });
            }
            Mail::send('hr.emails.survey.adminNotification', $emailData, function ($message) {
                $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                $message->to(Resource::ADMIN_EMAIL, Resource::ADMIN_NAME)->subject('Survey Submission');
            });
            return true;
        }
        return false;
    }

    public function viewPerformance()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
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
        $viewParameterArray['disabled'] = '';
        $viewParameterArray['manager_disable'] = '';
        $viewParameterArray['admin_comment'] = '';
        if ($formResponse) {
            if ($formResponse->emp_submit) {
                $viewParameterArray['emp_submitted'] = true;
                $viewParameterArray['is_manager_submit'] = true;
            }
            $viewParameterArray['emp_comment'] = $formResponse->emp_comment;
            $viewParameterArray['admin_comment'] = $formResponse->admin_comment;

            $closingDate = $this->getPerformanceLastClosingDate();
            if ($closingDate) {
                if ($closingDate->closing_date < date('Y-m-d')) {
                    $viewParameterArray['disabled'] = 'disabled';
                }
            }
        }


        $viewParameterArray['performancearray'] = $this->prepareDefaultConfiguration($employee);
        return View('hr.employee.performance.view', $viewParameterArray);
    }

    private function getFormResponse($employee)
    {
        $closingDate = $this->getPerformanceLastClosingDate();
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

    private function getPerformanceLastClosingDate()
    {
        $performanceClosinDate = ClosingDate::orderBy('id', 'desc')->first();
        if ($performanceClosinDate) {
            return $performanceClosinDate;
        }
        return '';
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
        $preparedConfiguration = $this->setPerformanceFormValues($preparedConfiguration, $employee);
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

    private function setPerformanceFormValues($preparedConfiguration, $employee)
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

                        $allObjectiveIds = [];
                        foreach ($formPoints as $fv) {
                            $allObjectiveIds[] = $fv['id'];
                        }

                        $allPerformanceObjectives = $this->getPerformanceFormObjective($allObjectiveIds);
                        $goalPoints = [];

                        foreach ($allPerformanceObjectives as $goalKey => $eachgoalArr) {
                            $goalPoints[] = [
                                'serial' => chr(65 + $goalKey),
                                'eval_point' => $eachgoalArr['section_description'],
                                'measure' => isset($eachgoalArr['measure']) ? $eachgoalArr['measure'] : '',
                                'weight' => isset($eachgoalArr['weight']) ? $eachgoalArr['weight'] : '',
                                'objective_id' => $eachgoalArr['id'],
                                'end_year_rating' => 0,
                                'final_year_rating' => 0
                            ];
                        }

                        if (isset($data['points'])) {

                            $sectionData['points'] = $goalPoints;

                            foreach ($goalPoints as $posKey => $pointsVal) {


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

    private function getPerformanceFormObjective($objectiveIds)
    {

        $getSectionInfo = $this->getSectionDetails('objectives');
        if (!$getSectionInfo)
            return [];
        $section_id = $getSectionInfo->id;
        $section_heading = $getSectionInfo->section_heading;
        $section_key = $getSectionInfo->section_key;
        $objectives = Objective::whereIn('objective_id', $objectiveIds)->get();
        if ($objectives) {
            $objectiveConfiguration = [];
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

        return [];
    }

    public function viewEmployeePerformance($empCode)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $employee = Employee::where([
            ['emp_code', '=', $empCode],
            ['manager_emp_code', '=', $loggedInEmployee->emp_code]
        ])->first();
        if (!$employee) {
            return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you');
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
            $closingDate = $this->getPerformanceLastClosingDate();
            if ($closingDate) {
                if ($closingDate->closing_date < date('Y-m-d')) {
                    $viewParameterArray['manager_disable'] = 'disabled';
                }
            }
        }
        $viewParameterArray['performancearray'] = $this->prepareDefaultConfiguration($employee);
        return View('hr.employee.performance.view', $viewParameterArray);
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

    public function performanceSubmit(Request $request)
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $postData = $request->all();
        if (!isset($postData['performance']) || !isset($postData['emp_comment']))
            return redirect('/hr/employee/performance')->with('error', 'Please fill all values.');
        if (!$this->checkRatingValidation($postData['performance'], 'end_year_rating'))
            return redirect('/hr/employee/performance')->with('error', 'Please fill all values.');
        $closingDate = $this->getPerformanceLastClosingDate();
        if (!$closingDate)
            return redirect('/hr/employee/performance')->with('error', 'Perfomance submission over.');
        if ($closingDate->closing_date < date('Y-m-d'))
            return redirect('/hr/employee/performance')->with('error', 'Perfomance submission over.');
        Log::useFiles(public_path() . '/logs/employee/performance.log');
        Log::info("==performanceSubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
        Log::info("postData : " . json_encode($postData));
        $formResponse = $this->prepareFormResponse($postData['performance']);
        $formResponseObject = FormResponse::where([
            ['emp_code', '=', $employee->emp_code],
            ['closing_date_id', '=', $closingDate->id]
        ])->first();
        $resubmit = false;
        if ($formResponseObject) {
            Log::info("if ");
            $formResponseObject->form_response = json_encode($formResponse);
            $formResponseObject->emp_comment = $postData['emp_comment'];
            $formResponseObject->emp_submit = 1;
            $formResponseObject->save();
            $resubmit = true;
        } else {
            Log::info("else ");
            $formResponseObject = new FormResponse();
            $formResponseObject->form_response = json_encode($formResponse);
            $formResponseObject->emp_comment = $postData['emp_comment'];
            $formResponseObject->emp_submit = 1;
            $formResponseObject->emp_code = $employee->emp_code;
            $formResponseObject->closing_date_id = $closingDate->id;
            $formResponseObject->save();
        }
        $this->sendPerformanceMailToEmployeeAndAdmin($employee, $resubmit);
        return redirect('/hr/employee/performance')->with('success', 'Successfully Submitted.');
    }

    private function checkRatingValidation($ratingArray = [], $checkIndex)
    {
        $valid = true;
        foreach ($ratingArray as $key => $value) {
            if ($key == 'objectives') {
                $objectiveFlag = true;
                if (isset($value['points'])) {
                    foreach ($value['points'] as $pos => $posValue) {
                        if ($posValue[$checkIndex] <= 0) {
                            $objectiveFlag = false;
                            break;
                        }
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

    private function sendPerformanceMailToEmployeeAndAdmin($employee, $resubmit)
    {
        if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
            $emailData = [
                'employee_name' => $employee->name,
                'emp_code' => $employee->emp_code,
                'message_text' => 'You have successfully submitted the form.',
                'admin_message_text' => 'Employee with following details has submitted the form,'
            ];
            $subject = "Form Submission";
            if ($resubmit) {
                $subject = "Re-Form Submission";
                $emailData['message_text'] = 'You have successfully re-submitted the form.';
                $emailData['admin_message_text'] = 'Employee with following details has re-submitted the form,';
            }

            if (strpos($employee->email, 'example.com') === false) {
                Mail::send('hr.emails.performance.employeeSuccess', $emailData, function ($message) use ($employee, $subject) {
                    $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                    $message->to($employee->email, $employee->name)->subject($subject);
                });
            }
            Mail::send('hr.emails.performance.adminNotification', $emailData, function ($message) use ($subject) {
                $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                $message->to(Resource::ADMIN_EMAIL, Resource::ADMIN_NAME)->subject($subject);
            });
            return true;
        }
        return false;
    }

    public function employeePerformanceSubmit(Request $request)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $empCode = $request->get('emp_code');
        $employee = Employee::where([
            ['emp_code', '=', $empCode],
            ['manager_emp_code', '=', $loggedInEmployee->emp_code]
        ])->first();
        if (!$employee) {
            return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you');
        }
        $postData = $request->all();
        if (!isset($postData['performance']) || !isset($postData['admin_comment']) || !isset($postData['suggestion']))
            return redirect('/hr/employee/viewPerformance/' . $empCode)->with('error', 'Please fill all values.');
        if (!$this->checkRatingValidation($postData['performance'], 'final_year_rating'))
            return redirect('/hr/employee/viewPerformance/' . $empCode)->with('error', 'Please fill all values.');
        $closingDate = $this->getPerformanceLastClosingDate();
        if (!$closingDate)
            return redirect('/hr/employee/viewPerformance/' . $empCode)->with('error', 'Perfomance submission over.');
        if ($closingDate->closing_date < date('Y-m-d'))
            return redirect('/hr/employee/viewPerformance/' . $empCode)->with('error', 'Perfomance submission over.');
        $formResponse = $this->prepareFormResponse($postData['performance']);
        $formResponseObject = FormResponse::where([
            ['emp_code', '=', $employee->emp_code],
            ['closing_date_id', '=', $closingDate->id]
        ])->first();
        Log::useFiles(public_path() . '/logs/employee/employeePerformance.log');
        Log::info("==employeePerformanceSubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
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
        return redirect('/hr/employee/viewPerformance/' . $empCode)->with('success', 'Successfully Submitted.');
    }

    public function corporateObjective()
    {

        $show_action = false;
        $listing_cols = ['objective_id', 'bsc_objective', 'objective', 'goal', 'measure'];
        $listing_column_label = [
            'objective_id' => 'Id',
            'bsc_objective' => 'BSC Perspective',
            'objective' => 'Objective',
            'goal' => 'Goal',
            'measure' => 'Measure'

        ];
        /*'weight' => 'Weight',*/
        /*, 'weight'*/


        $corporateObjectives = CorporateObjective::all();
        $resource = new Resource();
        /*  if (!$resource->allowedAdminResource('corporateObjective')) {
              return redirect($resource->getDefaultRedirectUrl());
          }*/

        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }


        return View('hr.employee.objective.corporateObjective', [
            'show_actions' => $show_action,
            'listing_cols' => $listing_cols,
            'listing_column_label' => $listing_column_label,
            'corporate_objectives' => $corporateObjectives
        ]);
    }

    public function dataAjax()
    {
        $listing_cols = ['objective_id', 'bsc_objective', 'objective', 'goal', 'measure'];
        $values = DB::table('corporate_objectives')->select($listing_cols);
        $out = Datatables::of($values)->make();
        $data = $out->getData();
            $dataCount = count($data->data);
        $listingColsCount = count($listing_cols);
        for ($i = 0; $i < $dataCount; $i++) {
            for ($j = 0; $j < $listingColsCount; $j++) {
                $col = $listing_cols[$j];
                $data->data[$i][$j] = $data->data[$i][$j];
            }
            if (false) {
                $output = '';
                $output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/editEmployee/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-edit"></i></a>';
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
                                            Are you sure, you want to delete Corporate Objectives?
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

                $output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/setPassword/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-key"></i></a>';
                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }
    public function viewObjective()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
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
        if ($employeeObjectivesComment && $employeeObjectivesComment->submitted_by) {
            $objectivesSubmittedby = $employeeObjectivesComment->submitted_by;
        }
        if ($employeeObjectivesComment && $employeeObjectivesComment->assigned_objectives) {
            $objectiveIds = json_decode($employeeObjectivesComment->assigned_objectives, true);
            $objectives = Objective::whereIn('objective_id', $objectiveIds)->get();
            $viewParameterArray['employeeObjectives'] = $objectives;
        }
        $viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
        $viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;
        return View('hr.employee.objective.view', $viewParameterArray);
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

    public function viewSnapshot()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $viewParameterArray = [];
        $viewParameterArray['employee'] = $employee;
        $viewParameterArray['manager'] = '';
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            $viewParameterArray['manager'] = $lineManager;
        }
        $objectivesSubmittedby = 0;
        $viewParameterArray['snapshot_status'] = '';
        $viewParameterArray['manager_comment'] = '';
        $viewParameterArray['employeeObjectives'] = '';
        $snapshot = $this->getEmployeeSnapshot($employee->id);
        if ($snapshot && $snapshot->submitted_by) {
            $objectivesSubmittedby = $snapshot->submitted_by;
            $viewParameterArray['manager_comment'] = $snapshot->manager_comment;
            $viewParameterArray['snapshot_status'] = $snapshot->status;
        }
        $employeeObjectivesComment = $this->getEmployeeObjectives($employee->emp_code);
        if ($employeeObjectivesComment && $employeeObjectivesComment->assigned_objectives) {
            $objectiveIds = json_decode($employeeObjectivesComment->assigned_objectives, true);
            $objectives = Objective::whereIn('objective_id', $objectiveIds)->get();
            $viewParameterArray['employeeObjectives'] = $objectives;
        }
        $viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
        $viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;
        return View('hr.employee.snapshot.view', $viewParameterArray);
    }

    private function getEmployeeSnapshot($employeeId, $closingDateId = null)
    {
        $employeeSnapshot = [];
        $lastClosingDate = $this->getSnapshotLastClosingDate();
        if (!$lastClosingDate) {
            return $employeeSnapshot;
        }

        if ($closingDateId == null) {
            $closingDateId = $lastClosingDate->id;
        }

        $snapShot = SnapshotData::where([
            ['employee_id', '=', $employeeId],
            ['closing_date_id', '=', $closingDateId]
        ])->first();

        if ($snapShot) {
            $employeeSnapshot = $snapShot;
        }
        return $employeeSnapshot;
    }

    public function getSnapshotLastClosingDate()
    {
        $performanceClosinDate = SnapshotClosingDate::orderBy('id', 'desc')->first();
        if ($performanceClosinDate) {
            return $performanceClosinDate;
        }
        return '';
    }

    public function snapshotSubmit(Request $request)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $postData = $request->all();
        $managerSubmit = false;
        if ($request->get('manager_snapshot_submit')) {
            if (!$request->get('employee_id')) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'Something wents wrong.');
            }
            $employee = Employee::where([
                ['id', '=', $request->get('employee_id')],
                ['manager_emp_code', '=', $loggedInEmployee->emp_code]
            ])->first();
            if (!$employee) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you.');
            }
            if (!isset($postData['snapshot_status']) || empty($postData['snapshot_status'])) {
                return redirect('/hr/employee/viewSnapshot/' . $employee->emp_code)->with('error', 'Please select snapshot status.');
            }
            if (!isset($postData['manager_comment']) || empty($postData['manager_comment'])) {
                return redirect('/hr/employee/viewSnapshot/' . $employee->emp_code)->with('error', 'Please enter Manager Comments.');
            }
            if (!isset($postData['is_met_employee']) || empty($postData['is_met_employee'])) {
                return redirect('/hr/employee/viewSnapshot/' . $employee->emp_code)->with('error', 'Please select Have you met the employee and discussed the performance feedback ?.');
            }
            $managerSubmit = true;
        } else {
            if (!isset($postData['snapshot_status']) || empty($postData['snapshot_status'])) {
                return redirect('/hr/employee/snapshot')->with('error', 'Please select snapshot status.');
            }
            $employee = $loggedInEmployee;
        }

        $closingDate = $this->getSnapshotLastClosingDate();
        if (!$closingDate)
            return redirect('/hr/employee/snapshot')->with('error', 'Snapshot submission over.');
        if ($closingDate->closing_date < date('Y-m-d'))
            return redirect('/hr/employee/snapshot')->with('error', 'Snapshot submission over.');

        Log::useFiles(public_path() . '/logs/employee/snaoshot.log');
        Log::info("==snapshotSubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
        Log::info("Post Data: " . json_encode($postData));
        if ($managerSubmit) {
            Log::info('Manager Submit');
        } else {
            Log::info('Employee Submit');
        }
        $submittedBy = 1;
        if ($managerSubmit) {
            $submittedBy = 2;
        }
        $snapshotObject = SnapshotData::where([
            ['employee_id', '=', $employee->id],
            ['closing_date_id', '=', $closingDate->id]
        ])->first();
        if ($snapshotObject) {
            Log::info("if ");
            $snapshotObject->status = json_encode($postData['snapshot_status']);
            $snapshotObject->submitted_by = $submittedBy;
            if ($managerSubmit) {
                $snapshotObject->manager_comment = $postData['manager_comment'];
                $snapshotObject->is_met_employee = $postData['is_met_employee'];
            }
            $snapshotObject->save();
        } else {
            Log::info("else ");
            $snapshotObject = new SnapshotData();
            $snapshotObject->status = json_encode($postData['snapshot_status']);
            $snapshotObject->submitted_by = $submittedBy;
            $snapshotObject->employee_id = $employee->id;
            $snapshotObject->closing_date_id = $closingDate->id;
            if ($managerSubmit) {
                $snapshotObject->manager_comment = $postData['manager_comment'];
                $snapshotObject->is_met_employee = $postData['is_met_employee'];
            }
            $snapshotObject->save();
        }
        if ($managerSubmit) {
            $this->sendSnapshotSumitEmailToEmployee($employee, $loggedInEmployee->name);
            return redirect('/hr/employee/assignedEmployees')->with('success', 'Snapshot submitted successfully.');
        }
        return redirect('/hr/employee/snapshot')->with('success', 'Snapshot submitted successfully.');
    }

    private function sendSnapshotSumitEmailToEmployee($employee, $managerName)
    {
        if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
            $emailData = [
                'employee_name' => $employee->name,
                'emp_code' => $employee->emp_code,
                'manager_name' => $managerName
            ];

            if (strpos($employee->email, 'example.com') === false) {
                //today commented
                /*Mail::send('hr.emails.snapshot.employeeSuccess', $emailData, function ($message) use ($employee){
                    $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                    $message->to($employee->email, $employee->name)->subject('Snapshot Notification');
                });*/
            }
            return true;
        }
        return false;
    }

    public function objectiveSubmit(Request $request)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $postData = $request->all();
        $managerSubmit = false;
        if ($request->get('manager_objectives_submit')) {
            if (!$request->get('emp_code')) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'Something wents wrong.');
            }
            $employee = Employee::where([
                ['emp_code', '=', $request->get('emp_code')],
                ['manager_emp_code', '=', $loggedInEmployee->emp_code]
            ])->first();
            if (!$employee) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you.');
            }
            if (!isset($postData['manager_objectives_comment']) && empty($postData['manager_objectives_comment'])) {
                return redirect('hr/employee/viewObjective/' . $employee->emp_code)->with('error', 'Please enter comment.');
            }
            $managerSubmit = true;
        } else {
            if (!isset($postData['emp_objectives_comment']) && empty($postData['emp_objectives_comment'])) {
                return redirect('/hr/employee/objective')->with('error', 'Please enter comment.');
            }
            $employee = $loggedInEmployee;
        }
        Log::useFiles(public_path() . '/logs/employee/objective.log');
        Log::info("==objectiveSubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
        Log::info("Post Data: " . json_encode($postData));
        if ($managerSubmit) {
            Log::info('Manager Submit');
        } else {
            Log::info('Employee Submit');
        }
        if ($postData &&
            isset($postData['objectives']) &&
            is_array($postData['objectives']) &&
            count($postData['objectives'])
        ) {
            if (!$this->checkSurveyWeightSum($postData['objectives'])) {
                if ($managerSubmit) {
                    return redirect('hr/employee/viewObjective/' . $employee->emp_code)->with('error', 'Total of measures must be exactly equal to 100%, Please check and try to resubmit.');
                }
                return redirect('/hr/employee/objective')->with('error', 'Total of measures must be exactly equal to 100%, Please check and try to resubmit.');
            }
            $employeeObjectives = $this->getEmployeeObjectives($employee->emp_code);
            if ($employeeObjectives && $employeeObjectives->assigned_objectives) {

                //delete already assigned objective

                if (!in_array($employeeObjectives->submitted_by, [4, 5])) {
                    $objectiveIds = [];
                    if ($employeeObjectives->assigned_objectives) {
                        $objectiveIds = json_decode($employeeObjectives->assigned_objectives, true);
                    }
                    if ($objectiveIds && count($objectiveIds)) {
                        Objective::whereIn('objective_id', $objectiveIds)->delete();
                    }
                }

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
                $submittedBy = 1;
                if ($managerSubmit) {
                    $submittedBy = 2;
                    $employeeObjectives->met_employee = $request->get('met_employee') ? $request->get('met_employee') : 0;
                    $employeeObjectives->admin_comment = $request->get('manager_objectives_comment');
                }
                if (!$managerSubmit) {
                    $employeeObjectives->emp_comment = $postData['emp_objectives_comment'];
                }
                $employeeObjectives->assigned_objectives = json_encode($newbjectiveIds);
                $employeeObjectives->submitted_by = $submittedBy;
                $employeeObjectives->save();
                if ($managerSubmit) {
                    $this->sendReviewEmailToEmployee($employee);
                } else {
                    $managerData = [
                        'name' => Resource::ADMIN_NAME,
                        'email' => Resource::ADMIN_EMAIL
                    ];
                    $managerEmpCode = $employee->manager_emp_code;
                    if ($managerEmpCode) {
                        $managerObject = $this->getEmployeeByEmployeeCode($managerEmpCode);
                        if ($managerObject) {
                            $managerData['name'] = $managerObject->name;
                            $managerData['email'] = $managerObject->email;
                        }
                    }
                    $this->sendObjectiveSubmissionEmailToEmployeeAndManager($employee, $managerData);
                }
                if ($managerSubmit) {
                    return redirect('/hr/employee/assignedEmployees')->with('success', 'Objective updated successfully.');
                }
                return redirect('/hr/employee/objective')->with('success', 'Objective updated successfully.');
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
                $submittedBy = 1;
                if ($managerSubmit) {
                    $submittedBy = 2;
                    $employeeObjectives->met_employee = $request->get('met_employee') ? $request->get('met_employee') : 0;
                    $employeeObjectives->admin_comment = $request->get('manager_objectives_comment');
                }
                if (!$managerSubmit) {
                    $employeeObjectives->emp_comment = $postData['emp_objectives_comment'];
                }
                $employeeObjectives->emp_code = $employee->emp_code;
                $employeeObjectives->assigned_objectives = json_encode($newbjectiveIds);
                $employeeObjectives->submitted_by = $submittedBy;
                $employeeObjectives->save();
                if ($managerSubmit) {
                    $this->sendReviewEmailToEmployee($employee);
                } else {
                    $managerData = [
                        'name' => Resource::ADMIN_NAME,
                        'email' => Resource::ADMIN_EMAIL
                    ];
                    $managerEmpCode = $employee->manager_emp_code;
                    if ($managerEmpCode) {
                        $managerObject = $this->getEmployeeByEmployeeCode($managerEmpCode);
                        if ($managerObject) {
                            $managerData['name'] = $managerObject->name;
                            $managerData['email'] = $managerObject->email;
                        }
                    }
                    $this->sendObjectiveSubmissionEmailToEmployeeAndManager($employee, $managerData);
                }
                if ($managerSubmit) {
                    return redirect('/hr/employee/assignedEmployees')->with('success', 'Objective submitted successfully.');
                }
                return redirect('/hr/employee/objective')->with('success', 'Objective submitted successfully.');
            }
        }
        if ($managerSubmit) {
            return redirect('/hr/employee/assignedEmployees/')->with('error', 'Something wents wrong.');
        }
        return redirect('/hr/employee/objective')->with('error', 'Something wents wrong.');
    }

    private function checkSurveyWeightSum($objectives)
    {
        $weightSum = 0;
        foreach ($objectives as $data) {
            $weightSum += $data['weight'];
        }
        if ($weightSum == 100) {
            return true;
        }
        return false;
    }

    private function sendReviewEmailToEmployee($employee)
    {
        try {
            if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
                $emailData = [
                    'employee_name' => $employee->name
                ];

                if (strpos($employee->email, 'example.com') === false) {
                    Mail::send('hr.emails.objective.managerReview', $emailData, function ($message) use ($employee) {
                        $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                        $message->to($employee->email, $employee->name)->subject('Objectives Submission');
                    });
                }
                return true;
            }
        } catch (\Exception $e) {

        }

        return false;
    }

    private function getEmployeeByEmployeeCode($empCode)
    {
        $employee = Employee::where('emp_code', '=', $empCode)->first();
        if ($employee) {
            return $employee;
        }
        return '';
    }

    private function sendObjectiveSubmissionEmailToEmployeeAndManager($employee, $managerData)
    {
        try {
            if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
                $emailData = [
                    'employee_name' => $employee->name,
                    'emp_code' => $employee->emp_code
                ];

                if (strpos($employee->email, 'example.com') === false) {
                    Mail::send('hr.emails.objective.employeeSuccess', $emailData, function ($message) use ($employee) {
                        $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                        $message->to($employee->email, $employee->name)->subject('Objectives Submission');
                    });
                }

                if (strpos($managerData['email'], 'example.com') === false) {
                    Mail::send('hr.emails.objective.managerNotification', $emailData, function ($message) use ($managerData) {
                        $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                        $message->to($managerData['email'], $managerData['name'])->subject('Objectives Submission');
                    });
                }
                return true;
            }
        } catch (\Exception $e) {

        }

        return false;
    }

    public function assignedEmployees()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $objectData=[];
        /*$values = DB::table('employees')
            ->where('manager_emp_code', $employee->emp_code)
            ->where('is_active', '=', 1)
            ->select($this->listing_cols)
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->where('employees.is_active', '=', 'active');
        $out = Datatables::of($values)->make();*/
        /*$data = $out->getData();
        $objectData=$data;*/

        /*
         'listing_column_label' => $this->listing_column_label,
            'listing_column_label' => $objectData
        */
        return View('hr.employee.assigned.index', [
            'show_actions' => $this->show_action,
            'listing_cols' => $this->listing_cols,
            'listing_column_label' => $this->listing_column_label
        ]);
    }

    public function employeeDataAjax()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $values = DB::table('employees')->where('manager_emp_code', $employee->emp_code)->where('is_active', '=', 1)->select($this->listing_cols);
        $out = Datatables::of($values)->make();
        $data = $out->getData();
        $dataCount = count($data->data);
        $colsCount = count($this->listing_cols);
        for ($i = 0; $i < $dataCount; $i++) {
            for ($j = 0; $j < $colsCount; $j++) {
                $col = $this->listing_cols[$j];
                if ($col != 'id') {
                    $data->data[$i][$j] = $data->data[$i][$j];
                }
            }
            if ($this->show_action) {

                $output =
                    '<div class="view-action">
                    <button class="view-btn btn">View <i class="fa fa-caret-down" aria-hidden="true"></i></button>
                    <ul class="show-action">';

                $output .= '<li><button class="btn btn-primary" onclick="viewResponse(\'' . $data->data[$i][0] . '\')" data-emp_code="' . $data->data[$i][0] . '"><span>View Response</span></button></li>';


                $snapshotClosingDate = $this->getSnapshotLastClosingDate();
                if ($snapshotClosingDate->closing_date) {
                    $snapshotClosingDate = (new \DateTime($snapshotClosingDate->closing_date))->format('Y-m-d');
                }
                $currentDate = (new \DateTime())->format('Y-m-d');

                $snapshotActive = true;

                if (strtotime($currentDate) > strtotime($snapshotClosingDate)) {
                    $snapshotActive = false;
                }

                $addStyle = '';
                if ($snapshotActive) {
                    $addStyle = 'background-color:green;color:#fff !important';
                }


                $output .= '<li><button class="btn btn-primary" style="margin-left:5px;' . $addStyle . '" onclick="viewSnapshot(\'' . $data->data[$i][0] . '\')" data-emp_code="' . $data->data[$i][0] . '"><span>View Snapshot</span></button></li>';
                $output .= '<li><button class="btn btn-primary" style="margin-left:5px;" onclick="setObjective(\'' . $data->data[$i][0] . '\')" data-emp_code="' . $data->data[$i][0] . '"><span>Set Objective</span></button></li>';


                $output .= '<li><button class="btn btn-primary" style="margin-left:5px;" onclick="setObservation(\'' . $data->data[$i][0] . '\')" data-emp_code="' . $data->data[$i][0] . '"><span>Set Observations</span></button></li>';

                $output .= '</ul>
                </div>';


                /*$output .= '<button class="btn btn-primary" onclick="viewResponse(\'' .$data->data[$i][0] . '\')" data-emp_code="' .$data->data[$i][0] . '"><i class="fa fa-eye"></i>&nbsp;<span>View Response</span></button>';
                $output .= '<button class="btn btn-primary" style="margin-left:5px;" onclick="viewSnapshot(\'' .$data->data[$i][0] . '\')" data-emp_code="' .$data->data[$i][0] . '"><i class="fa fa-eye"></i>&nbsp;<span>View Snapshot</span></button>';
                $output .= '<button class="btn btn-primary" style="margin-left:5px;" onclick="setObjective(\'' .$data->data[$i][0] . '\')" data-emp_code="' .$data->data[$i][0] . '"><i class="fa fa-bullseye"></i>&nbsp;<span>Set Objective</span></button>';
                $*/
                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }

    public function viewEmployeeObjective($empCode)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $employee = Employee::where([
            ['emp_code', '=', $empCode],
            ['manager_emp_code', '=', $loggedInEmployee->emp_code]
        ])->first();
        if (!$employee) {
            return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you');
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
        if ($employeeObjectivesComment && $employeeObjectivesComment->submitted_by) {
            $objectivesSubmittedby = $employeeObjectivesComment->submitted_by;
        }
        if ($employeeObjectivesComment && $employeeObjectivesComment->assigned_objectives) {
            $objectiveIds = json_decode($employeeObjectivesComment->assigned_objectives, true);
            $objectives = Objective::whereIn('objective_id', $objectiveIds)->get();
            $viewParameterArray['employeeObjectives'] = $objectives;
        }
        $viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
        $viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;
        return View('hr.employee.manager.objective.view', $viewParameterArray);
    }

    public function viewEmployeeSnapshot($empCode)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $employee = Employee::where([
            ['emp_code', '=', $empCode],
            ['manager_emp_code', '=', $loggedInEmployee->emp_code]
        ])->first();
        if (!$employee) {
            return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you');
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
        $snapshot = $this->getEmployeeSnapshot($employee->id);
        if ($snapshot && $snapshot->submitted_by) {
            $objectivesSubmittedby = $snapshot->submitted_by;
            $viewParameterArray['snapshot_status'] = $snapshot->status;
            $viewParameterArray['manager_comment'] = $snapshot->manager_comment;
            $viewParameterArray['is_met_employee'] = $snapshot->is_met_employee;
        }
        if ($employeeObjectivesComment && $employeeObjectivesComment->assigned_objectives) {
            $objectiveIds = json_decode($employeeObjectivesComment->assigned_objectives, true);
            $objectives = Objective::whereIn('objective_id', $objectiveIds)->get();
            $viewParameterArray['employeeObjectives'] = $objectives;
        }
        $viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
        $viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;
        return View('hr.employee.manager.snapshot.view', $viewParameterArray);
    }

    public function viewEmployeeSnapshotByMail($empCode)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            setcookie('snapshot_redirect_url', 'hr/employee/viewSnapshot/' . $empCode, time() + 3600, "/");
            return redirect('/login');
        }
        return redirect('/hr/employee/viewSnapshot/' . $empCode);
    }

    public function changePassword()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        return View('auth.password.change');
    }

    public function changePasswordSubmit(Request $request)
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $oldPassword = $request->get('old_password');
        $newPassword = $request->get('new_password');
        $confirmPassword = $request->get('confirm_password');
        if (!Hash::check($oldPassword, $employee->password)) {
            return redirect()->route('changePassword')->with('error', 'Wrong old password.');
        }
        if ($newPassword != $confirmPassword) {
            return redirect()->route('changePassword')->with('error', 'Confirmation password wrong.');
        }
        $employeeObject = Employee::find($employee->id);
        $employeeObject->password = $newPassword;
        $employeeObject->save();
        return redirect()->route('changePassword')->with('success', 'Password has been changed successfully.');
    }

    public function forgotPassword()
    {
        return View('hr.employee.password.forgot');
    }

    public function forgotPasswordSubmit(Request $request)
    {
        $email = $request->get('email');
        if (!$email) {
            return redirect('/hr/employee/forgotPassword')->with('error', 'Please enter email.');
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return redirect('/hr/employee/forgotPassword')->with('error', 'Please enter valid email.');
        }
        $employee = Employee::where('email', '=', $email)->where('is_active', '=', 1)->first();
        if (!$employee) {
            return redirect('/hr/employee/forgotPassword')->with('error', 'No employee available with provided email.');
        }
        $token = $this->getRandomToken();
        $employee->rp_token = $token;
        $employee->save();


        $emailData = [
            'employee_name' => $employee->name,
            'reset_password_url' => url('hr/employee/resetPassword/' . $token)
        ];

        if (strpos($employee->email, 'example.com') === false) {
            Mail::send('hr.emails.resetPassword', $emailData, function ($message) use ($employee) {
                $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                $message->to($employee->email, $employee->name)->subject('Change Password Request');
            });
            return redirect('/login')->with('success', 'You will receive an email, if your account is associated with this email.');
        } else {
            return redirect('/login')->with('success', 'Dummy email is associated with this account.');
        }


    }

    private function getRandomToken()
    {
        $tokenLength = 30;
        $allowedCharacters = '0123456789abcdefghijklmnopqrstuvwxyz';
        $totalLength = strlen($allowedCharacters);
        $generateToken = '';
        for ($i = 0; $i < $tokenLength; $i++) {
            $generateToken .= $allowedCharacters[rand(0, $totalLength - 1)];
        }
        return $generateToken;
    }

    public function resetPassword($token)
    {
        if (!$token) {
            return redirect('/hr/employee/forgotPassword')->with('error', 'Invalid password reset link.');
        }
        $employee = Employee::where('rp_token', '=', $token)->first();
        if (!$employee) {
            return redirect('/hr/employee/forgotPassword')->with('error', 'Password reset link has been expired.');
        }
        return View('hr.employee.password.reset', ['token' => $token]);
    }

    public function resetPasswordSubmit(Request $request)
    {
        $newPassword = $request->get('new_password');
        $confirmPassword = $request->get('confirm_password');
        $token = $request->get('token');
        if (!$token) {
            return redirect('/hr/employee/forgotPassword')->with('error', 'Invalid password reset link.');
        }
        $employee = Employee::where('rp_token', '=', $token)->first();
        if (!$employee) {
            return redirect('/hr/employee/forgotPassword')->with('error', 'Password reset link has been expired.');
        }

        if (empty($newPassword) || empty($confirmPassword)) {
            return redirect('/hr/employee/resetPassword/' . $token)->with('error', 'Please enter values.');
        }
        if ($newPassword != $confirmPassword) {
            return redirect('/hr/employee/resetPassword/' . $token)->with('error', 'Confirmation password wrong.');
        }
        $employee->rp_token = '';
        $employee->password = $newPassword;
        $employee->save();
        return redirect('/login')->with('success', 'Password changed successfully.');
    }

    public function viewEvaluation()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $evaluationData = AppealAcknowledge::where('emp_code', '=', $employee->emp_code)->first();
        $viewParameters = [];
        $viewParameters['employee'] = $employee;
        $viewParameters['manager'] = '';
        $viewParameters['description'] = $this->getEvaluationDescription();
        $viewParameters['not_applicable_employees'] = $this->getNotApplicableEmployeesForEvaluation();
        $viewParameters['evaluation_data'] = $evaluationData;
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            $viewParameters['manager'] = $lineManager;
        }
        return View('hr.employee.final.evaluation', $viewParameters);
    }

    private function getEvaluationDescription()
    {
        $description = [];
        $description['5'] = "Congratualations !!  Your performance has been rated 'Exceptional.'
            It proves your outstanding commitment to our organisation. 
            Keep up the good work.";
        $description['4'] = "Congratualations!! Your performance has been rated 'Exceeds Expectations.' 
            Your accomplishments have been significant and above the standards of the job responsibilities that was expected from you . 
            Keep up the good work.";
        $description['3'] = "Your performance has been rated ' Meets Expectations' .
            You have 100% fulfilled all the expected job responsibilities assigned to you . 
            Keep up the good work.
            
            If you have any questions regarding your performance rating ,please contact your Line Manager.";
        $description['2'] = "Your performance has been rated 'Needs Improvement' which means your performance and/or behaviour needs improvement in one or more essential areas of responsibility . 
            You will hereby be placed on Performance Improvement Plan for a period varying between  2 to 6 months as per agreement between HR & DLM (Direct Line Manager) and will be expected to adhere to the plan.
            
            If you have any questions regarding your performance rating ,please contact your Line Manager.";
        $description['1'] = "Your Performance has been rated ' Unsatisfactory' which means your performance and/or behaviour failed in most essential areas of responsibility . 
            
            
            If you have any questions regarding your performance rating ,please contact your Line Manager.";
        $description['N/A'] = "You were not Eligible for End Year Performance Evaluation Rating for FY 2019-2020
        
            (This is because you were a New Joiner or Temporary Employee)";
        return $description;
    }

    private function getNotApplicableEmployeesForEvaluation()
    {
        $notApplicableEmployees = [
            'TEMP-007',
            'TEMP-008',
            'TEMP-009',
            'TEMP-010',
            'TEMP-011',
            'TEMP-013',
            'TEMP-014',
            'TEMP-015',
            'TEMP-016',
            'TEMP-017',
            'TEMP-019',
            'TEMP-020',
            'TEMP-021',
            'TEMP-022',
            'TEMP-026',
            'TEMP-027',
            'TEMP-030',
            '1438',
            '1445',
            '1446',
            'RS-021',
            'RS-022',
            '1433',
            '1434',
            '1443',
            '1444',
            '1447',
            '1448',
            'TEMP-034',
            'TEMP-035',
            'TEMP-036',
            'TEMP-037',
            'TEMP-038',
            'TEMP-040',
            'TEMP-041',
            'TEMP-042',
            'TEMP-043',
            'TEMP-046',
            'TEMP-048',
            '1429',
            '1430',
            '1432',
            '1435',
            '1436',
            '1437',
            '1440',
            '1441',
            '1442',
            '1449',
            '1450',
            'TBI-012',
            'TBI-013',
            'TBI-014',
            '1452',
            '1468',
            '1469',
            '1470',
            '1471',
            '1472',
            '1473',
            '1474',
            '1475',
            '1476',
            '1477',
            '1478',
            '1479',
            '1480',
            '1482',
            '1485',
            '1486',
            '1487',
            '1488',
            '1489',
            '1490',
            '1491',
            '1492',
            '1493',
            '1494',
            '1495',
            'L-106',
            'MC-001',
            'MC-002',
            'RS-023',
            'RS-024',
            'RS-025',
            'RS-026',
            'TBI-015',
            'TBI-016',
            'TEMP-049'
        ];
        return $notApplicableEmployees;
    }

    public function acknowledgeSubmit()
    {
        try {
            $employee = $this->getLoggedInEmployee();
            if (!$employee) {
                return redirect('/login');
            }
            Log::useFiles(public_path() . '/logs/employee/acknowledge.log');
            Log::info("==acknowledgeSubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
            $evaluationData = AppealAcknowledge::where('emp_code', '=', $employee->emp_code)->first();
            if (!$evaluationData) {
                $evaluationData = new AppealAcknowledge();
                $evaluationData->emp_code = $employee->emp_code;
            }
            $evaluationData->appeal_ack = 2;
            $evaluationData->save();
            $this->sendAcknowledgeMail($employee);
            return redirect('/hr/employee/evaluation')->with('success', 'Thank you for acknowledgement.');
        } catch (\Exception $e) {
            return redirect('/hr/employee/evaluation')->with('error', 'Acknowledgement sending failed! Please try again.');
        }
    }

    private function sendAcknowledgeMail($employee)
    {
        if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
            Mail::send('hr.emails.acknowledge', [], function ($message) use ($employee) {
                $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                $message->to(Resource::ADMIN_EMAIL, Resource::ADMIN_NAME)->subject('Acknowledge - ' . $employee->name . '( ' . $employee->emp_code . ' )');
            });
            return true;
        }
        return false;
    }

    public function appealSubmit(Request $request)
    {
        try {
            $employee = $this->getLoggedInEmployee();
            if (!$employee) {
                return redirect('/login');
            }
            $appealComment = $request->get('appeal_comment');
            if (!trim($appealComment)) {
                return redirect('/hr/employee/evaluation')->with('error', 'Please enter appeal comment.');
            }
            $destinationPath = '';
            $uploadedFiles = [];
            if ($request->hasFile('document')) {
                $files = $request->file('document');
                $destinationPath = 'files/' . $employee->emp_code . '/' . date('Y-m-d H:i:s') . '/';
                foreach ($files as $file) {
                    $uploader = $file->move($destinationPath, $file->getClientOriginalName());
                    $uploadedFiles[] = $file->getClientOriginalName();
                }
            }
            Log::useFiles(public_path() . '/logs/employee/appeal.log');
            Log::info("==appealSubmit==" . date("Y-m-d H:i:s") . "==== Employee Id : " . $employee->emp_code);
            Log::info(" Appeal Comment : " . $appealComment);
            Log::info(" destinationPath : " . $destinationPath);
            Log::info(" Uploaded Files : " . json_encode($uploadedFiles));
            $evaluationData = AppealAcknowledge::where('emp_code', '=', $employee->emp_code)->first();
            if (!$evaluationData) {
                $evaluationData = new AppealAcknowledge();
                $evaluationData->emp_code = $employee->emp_code;
            }
            $evaluationData->appeal_ack = 1;
            $evaluationData->appeal_comment = $appealComment;
            $evaluationData->appeal_file_path = $destinationPath;
            $evaluationData->save();
            $this->sendAppealMail($employee, $appealComment, $uploadedFiles, $destinationPath);
            return redirect('/hr/employee/evaluation')->with('success', 'Your appeal is successfully submited. Admin will contact you soon.');
        } catch (\Exception $e) {

            return redirect('/hr/employee/evaluation')->with('error', 'Appeal sending failed! Please try again.');
        }
    }

    private function sendAppealMail($employee, $appealComment, $uploadedFiles, $destinationPath)
    {
        if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {
            Mail::send('hr.emails.appeal',
                ['appeal_comment' => $appealComment],
                function ($message) use ($employee, $uploadedFiles, $destinationPath) {
                    $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                    $message->to(Resource::ADMIN_EMAIL, Resource::ADMIN_NAME)->subject('Appeal - ' . $employee->name . '( ' . $employee->emp_code . ' )');
                    if (count($uploadedFiles)) {
                        foreach ($uploadedFiles as $filePath) {
                            if (file_exists($destinationPath . $filePath)) {
                                $message->attach($destinationPath . $filePath);
                            }
                        }
                    }
                });
            return true;
        }
        return false;
    }

    public function viewEmployeeObservation($empCode)
    {

        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $employee = Employee::where([
            ['emp_code', '=', $empCode],
            ['manager_emp_code', '=', $loggedInEmployee->emp_code]
        ])->first();


        if (!$employee) {
            return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you');
        }
        $viewParameterArray = [];
        $viewParameterArray['employee'] = $employee;
        $viewParameterArray['manager'] = '';
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            $viewParameterArray['manager'] = $lineManager;
        }

        $allObservationList = [];

        $assignedList = DB::table('observation_list')
            ->whereRaw("FIND_IN_SET($loggedInEmployee->id, assigned_managers)")
            ->get();

        $assignedListDetails = [];
        foreach ($assignedList as $list) {
            $assignedListDetails[$list->id] = [
                'name' => $list->list_name,
                'points' => $this->getObservationListPoints($list->assigned_list)
            ];
        }

        $viewParameterArray['employeeObservations'] = $assignedListDetails;

        return View('hr.employee.manager.observation.view', $viewParameterArray);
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

    public function observationSubmit(Request $request)
    {
        $loggedInEmployee = $this->getLoggedInEmployee();
        if (!$loggedInEmployee) {
            return redirect('/login');
        }
        $postData = $request->all();

        if (!$request->get('employee_id')) {
            return redirect('hr/employee/assignedEmployees')->with('error', 'Something wents wrong.');
        }
        $employee = Employee::where([
            ['id', '=', $request->get('employee_id')],
            ['manager_emp_code', '=', $loggedInEmployee->emp_code]
        ])->first();
        if (!$employee) {
            return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you.');
        }


        $closingDate = $this->getObservationLastClosingDate();
        if (!$closingDate)
            return redirect()->back()->with('error', 'Observation submission over.');

        if ($closingDate->closing_date < date('Y-m-d'))
            return redirect()->back()->with('error', 'Observation submission over.');

        $observationData = ObservationData::where('employee_id', '=', $employee->id)
            ->where('observation_id', '=', $postData['point_id'])
            ->where('closing_date_id', '=', $closingDate->id)->first();

        if (!$observationData) {
            $observationData = new ObservationData();
            $observationData->employee_id = $employee->id;
            $observationData->observation_id = $postData['point_id'];
            $observationData->closing_date_id = $closingDate->id;
        }

        if ($observationData->observation_id == '3') {
            $observationData->points = $observationData->points + 5;
        } else {
            $observationData->points = $observationData->points + 1;
        }

        $observationData->save();

        if (isset($postData['comment'])) {
            $observationComments = new ObservationComments();
            $observationComments->employee_id = $employee->id;
            $observationComments->observation_id = $postData['point_id'];
            $observationComments->closing_date_id = $closingDate->id;
            $observationComments->created_at = $postData['observation_date'];
            $observationComments->comment = $postData['comment'];
            $observationComments->save();
        }


        //$this->sendObservationSumitEmailToEmployee($employee, $loggedInEmployee->name);

        return redirect()->back()->with('success', 'Observation submitted successfully.');

    }

    private function getObservationLastClosingDate()
    {
        $observationClosingDate = ObservationClosingDate::orderBy('id', 'desc')->first();
        if ($observationClosingDate) {
            return $observationClosingDate;
        }
        return '';
    }

    public function viewObservation()
    {

        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        /*$viewParameterArray = [];
        $viewParameterArray['employee'] = $employee;

        $viewParameterArray['manager'] = '';
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            $viewParameterArray['manager'] = $lineManager;
        }*/
        $objectivesSubmittedby = 0;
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

                $observationData = ObservationData::where('employee_id', '=', $employee->id)
                    ->where('observation_id', '=', $point->id)
                    ->where('closing_date_id', '=', $this->getObservationLastClosingDate()->id)->first();


                $observationListPoints[$point->id] = [
                    'label' => $point->name,
                    'count' => $observationData ? $observationData->points : 0
                ];
            }

            $observationCommentData = ObservationComments::where('employee_id', '=', $employee->id)
                ->whereIn('observation_id', explode(',', $list->assigned_list))
                ->where('closing_date_id', '=', $this->getObservationLastClosingDate()->id)
                ->orderBy('closing_date_id', 'desc')->get();


            $assignedListDetails[$list->id] = [
                'name' => $list->list_name,
                'points' => $observationListPoints,
                'comments' => $observationCommentData
            ];
        }

        $viewParameterArray['employeeObservations'] = $assignedListDetails;


        $pendingAppealCount = Appeal::where('emp_code', '=', $employee->emp_code)
            ->where('is_resolved', '=', 0)->count();

        $viewParameterArray['appeal_count'] = $pendingAppealCount;

        return View('hr.employee.observation.view', $viewParameterArray);
    }

    public function observationAppealSubmit(Request $request)
    {
        try {
            $employee = $this->getLoggedInEmployee();
            if (!$employee) {
                return redirect('/login');
            }

            $appealComment = $request->get('appeal_comment');
            if (!trim($appealComment)) {
                return redirect('/hr/employee/observation')->with('error', 'Please enter appeal comment.');
            }

            $observationData = ObservationComments::where('id', '=', $request->get('appeal_id'))->first();

            $observationData->employee_comment = $appealComment;
            $observationData->save();

            //$this->sendObservationAppealMail($employee, $appealComment);

            return redirect()->back()->with('success', 'Your appeal is successfully submited. Admin will contact you soon.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Appeal sending failed! Please try again.');
        }
    }

    public function viewOldSnapshotReport()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        return View('hr.employee.snapshot.oldclosingdates', [
            'show_actions' => $this->show_action,
            'snapshot_report_listing_cols' => $this->snapshot_report_listing_cols,
            'snapshot_report_listing_column_label' => $this->snapshot_report_listing_column_label
        ]);
    }

    public function oldSnapshotDataAjax(Request $request)
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }

        $postData = $request->all();

        if (isset($postData['id']) && $postData['id'] != $employee->id) {
            $loggedInEmployee = $employee;
            $employee = Employee::where([
                ['id', '=', $postData['id']],
                ['manager_emp_code', '=', $loggedInEmployee->emp_code]
            ])->first();
            if (!$employee) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you.');
            }
        }


        $closingDateIds = DB::table('snapshot_data')->where('employee_id', $employee->id)->pluck('closing_date_id');


        $values = DB::table('snapshot_closing_dates')->whereIn('id', $closingDateIds)->select($this->snapshot_report_listing_cols);


        $out = Datatables::of($values)->make();
        $data = $out->getData();
        $colsCount = count($this->snapshot_report_listing_cols);
        $dataCount = count($data->data);
        for ($i = 0; $i < $dataCount; $i++) {
            for ($j = 0; $j < $colsCount; $j++) {
                $col = $this->snapshot_report_listing_cols[$j];
                $data->data[$i][$j] = $data->data[$i][$j];
            }
            if ($this->show_action) {
                $output = '';
                if (isset($postData['id'])) {
                    $output .= '<a href="' . url('hr/employee/oldSnapshotReportView/' . $data->data[$i][0]) . '?id=' . $postData["id"] . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
                } else {
                    $output .= '<a href="' . url('hr/employee/oldSnapshotReportView/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
                }

                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }

    public function viewOldSnapshotReportByClosingDate($id, Request $request)
    {

        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }


        $postData = $request->all();

        if (isset($postData['id']) && $postData['id'] != $employee->id) {
            $loggedInEmployee = $employee;
            $employee = Employee::where([
                ['id', '=', $postData['id']],
                ['manager_emp_code', '=', $loggedInEmployee->emp_code]
            ])->first();
            if (!$employee) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you.');
            }
        }

        $report = SnapshotClosingDate::find($id);
        if (!$report) {
            return redirect("hr/employee/viewOldSnapshot")->with('error', 'This report no longer exist.');
        }
        $viewParameterArray = [];
        $viewParameterArray['employee'] = $employee;
        $viewParameterArray['manager'] = '';
        if ($employee->manager_emp_code) {
            $lineManager = $this->getLineManager($employee->manager_emp_code);
            $viewParameterArray['manager'] = $lineManager;
        }
        $objectivesSubmittedby = 0;
        $viewParameterArray['snapshot_status'] = '';
        $viewParameterArray['employeeObjectives'] = '';
        $snapshot = $this->getEmployeeSnapshot($employee->id, $id);


        if ($snapshot && $snapshot->submitted_by) {
            $objectivesSubmittedby = $snapshot->submitted_by;
            $viewParameterArray['snapshot_status'] = $snapshot->status;
            $snapshotObjectives = array_keys(json_decode($snapshot->status, true));


            $objectives = Objective::whereIn('objective_id', $snapshotObjectives)->get();
        } else {

            $employeeObjectives = EmployeeObjective::where('emp_code', $employee->emp_code)->first();
            $assignedObjectives = json_decode($employeeObjectives->assigned_objectives, true);
            $objectives = Objective::whereIn('objective_id', $assignedObjectives)->get();
        }


        $employeeObjectivesComment = $this->getEmployeeObjectives($employee->emp_code);

        $viewParameterArray['employeeObjectives'] = $objectives;

        $viewParameterArray['employeeObjectivesComment'] = $employeeObjectivesComment;
        $viewParameterArray['objectivesSubmittedby'] = $objectivesSubmittedby;

        return View('hr.employee.snapshot.view', $viewParameterArray);

    }

    public function viewOldPerformanceReport()
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        return View('hr.employee.performance.oldclosingdates', [
            'show_actions' => $this->show_action,
            'performance_report_listing_cols' => $this->performance_report_listing_cols,
            'performance_report_listing_column_label' => $this->performance_report_listing_column_label
        ]);
    }

    public function oldPerformanceDataAjax(Request $request)
    {
        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }

        $postData = $request->all();

        if (isset($postData['id']) && $postData['id'] != $employee->id) {
            $loggedInEmployee = $employee;
            $employee = Employee::where([
                ['id', '=', $postData['id']],
                ['manager_emp_code', '=', $loggedInEmployee->emp_code]
            ])->first();
            if (!$employee) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you.');
            }
        }


        $closingDateIds = DB::table('form_response')->where('emp_code', $employee->emp_code)->pluck('closing_date_id');
        $values = DB::table('closing_dates')->whereIn('id', $closingDateIds)->select($this->performance_report_listing_cols);

        $out = Datatables::of($values)->make();
        $data = $out->getData();
        $colsCount = count($this->performance_report_listing_cols);
        $dataCount = count($data->data);
        for ($i = 0; $i < $dataCount; $i++) {
            for ($j = 0; $j < $colsCount; $j++) {
                $col = $this->performance_report_listing_cols[$j];
                $data->data[$i][$j] = $data->data[$i][$j];
            }
            if ($this->show_action) {
                $output = '';

                if (isset($postData['id'])) {
                    $output .= '<a href="' . url('hr/employee/oldPerformanceReportView/' . $data->data[$i][0]) . '?id=' . $postData["id"] . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
                } else {
                    $output .= '<a href="' . url('hr/employee/oldPerformanceReportView/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
                }


                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }

    public function viewOldPerformanceReportByClosingDate($id, Request $request)
    {

        $employee = $this->getLoggedInEmployee();
        if (!$employee) {
            return redirect('/login');
        }
        $report = ClosingDate::find($id);
        if (!$report) {
            return redirect("hr/employee/viewOldPerformance")->with('error', 'This report no longer exist.');
        }


        $postData = $request->all();

        if (isset($postData['id']) && $postData['id'] != $employee->id) {
            $loggedInEmployee = $employee;
            $employee = Employee::where([
                ['id', '=', $postData['id']],
                ['manager_emp_code', '=', $loggedInEmployee->emp_code]
            ])->first();
            if (!$employee) {
                return redirect('hr/employee/assignedEmployees')->with('error', 'This employee doesn\'t assigned to you.');
            }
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
        $viewParameterArray['closing_date_id'] = $report->id;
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
            $closingDate = $this->getPerformanceLastClosingDate();
            if ($closingDate) {
                if ($closingDate->closing_date < date('Y-m-d')) {
                    $viewParameterArray['manager_disable'] = 'disabled';
                }
            }
        }
        $viewParameterArray['performancearray'] = $this->prepareDefaultConfiguration($employee);
        return View('hr.employee.performance.view', $viewParameterArray);

    }

    private function getEmployeeObservation($employeeId)
    {
        $employeeObservation = [];
        $observation = ObservationData::where('employee_id', '=', $employeeId)->first();

        if ($observation) {
            $employeeObservation = $observation;
        }
        return $employeeObservation;
    }

    private function sendObservationAppealMail($employee, $appealComment)
    {
        if (env('MAIL_USERNAME') != null && env('MAIL_USERNAME') != "null" && env('MAIL_USERNAME') != "") {

            $managerData = [
                'name' => Resource::ADMIN_NAME,
                'email' => Resource::ADMIN_EMAIL,
                'emp_name' => $employee->name,
                'emp_code' => $employee->emp_code
            ];
            $managerEmpCode = $employee->manager_emp_code;
            if ($managerEmpCode) {
                $managerObject = $this->getEmployeeByEmployeeCode($managerEmpCode);
                if ($managerObject) {
                    $managerData['name'] = $managerObject->name;
                    $managerData['email'] = $managerObject->email;
                }
            }


            $emailData = ['appeal_comment' => $appealComment];
            if (isset($managerData['email'])) {

                Mail::send('hr.emails.appeal', $emailData, function ($message) use ($managerData) {
                    $message->from(Resource::MAIL_SENDER_EMAIL, Resource::MAIL_SENDER_NAME);
                    $message->to($managerData['email'], $managerData['name'])->subject('Observation Appeal - ' . $managerData['emp_name'] . '( ' . $managerData['emp_code'] . ' )');
                });

            }

            return true;
        }
        return false;
    }


	}
