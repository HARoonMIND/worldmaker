<?php
/**
 * Controller genrated using LaraAdmin
 * Help: http://laraadmin.com
 */

namespace App\Http\Controllers\Maker\Admin;

use App\Http\Controllers\Controller;
use App\Models\HR\AuthLevel;
use App\Models\HR\Employee;
use App\Models\HR\EmployeeObjective;
use App\Models\HR\FormResponse;
use App\Models\HR\Objective;
use App\Models\HR\Performance\ClosingDate;
use App\Models\HR\SectionName;
use App\Models\HR\Suggestion;
use Auth;
use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Validator;
use Datatables;
use Mail;
use Log;
use Illuminate\Support\Facades\File;

class PerformanceReportController extends Controller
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
     * @return Response
     */
    public function index()
    {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        return View('hr.admin.performance.report.index', [
            'show_actions' => $this->show_action,
            'listing_cols' => $this->listing_cols,
            'listing_column_label' => $this->listing_column_label
        ]);
    }

    public function dataAjax()
    {
        $values = DB::table('closing_dates')->select($this->listing_cols);
        $out = Datatables::of($values)->make();
        $data = $out->getData();
        for ($i = 0; $i < count($data->data); $i++) {
            for ($j = 0; $j < count($this->listing_cols); $j++) {
                $col = $this->listing_cols[$j];
                $data->data[$i][$j] = $data->data[$i][$j];
            }
            if ($this->show_action) {
                $output = '';
                $output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/performanceReport/view/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';
                $output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/performanceReport/download/' . $data->data[$i][0]) . '?v=' . rand() . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px;"><i class="fa fa fa-download"></i></a>';


                //$output .= '<a href="'.url(config('laraadmin.adminRoute') . '/hr/admin/performanceObjectiveReport/download/'.$data->data[$i][0]).'?v='.rand().'" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px;"><i class="fa fa fa-download"></i></a>';
                //$output .= '<a href="'.url(config('laraadmin.adminRoute') . '/hr/admin/performanceGoalsLibraryReport/download/'.$data->data[$i][0]).'?v='.rand().'" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px;"><i class="fa fa fa-download"></i></a>';

                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }

    public function viewRecentEmployeePerformance($employeeId)
    {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This employee no longer exist.');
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
        $viewParameterArray['closing_date_id'] = '';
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

        return View('hr.admin.performance.report.employee.view', $viewParameterArray);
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
        if ($this->currentReport) {
            return $this->currentReport;
        }
        $performanceClosinDate = ClosingDate::orderBy('id', 'desc')->first();
        if ($performanceClosinDate) {
            return $performanceClosinDate;
        }
        return '';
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

    public function viewEmployeePerformance($reportId, $employeeId)
    {

        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }
        $this->currentReport = $report;
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This employee no longer exist.');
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
        $viewParameterArray['reportId'] = $reportId;

        $viewParameterArray['performancearray'] = $this->prepareDefaultConfiguration($employee);


        $other_sum_finalyear = 0;
        $totalsectionleavinggoal = 0;
        $objectiveRating = 0;
        foreach ($viewParameterArray['performancearray'] as $tempPerformance) {
            if ($tempPerformance['key'] != 'objectives') {
                $other_sum_finalyear += (double)$tempPerformance['final_year_rating'];
                $totalsectionleavinggoal++;
            } else {
                $objectiveRating = (double)$tempPerformance['final_year_rating'];
            }
        }

        $finalRating = (.3 * ($other_sum_finalyear / $totalsectionleavinggoal) + .7 * $objectiveRating);


        $viewParameterArray['overall_rating'] = round($finalRating, 2);


        return View('hr.admin.performance.report.employee.view', $viewParameterArray);
    }

    public function employeePerformanceSubmit(Request $request)
    {
        $employeeId = $request->get('emp_id');
        $closing_date_id = $request->get('closing_date_id');
        $postData = $request->all();
        $employee = Employee::find($employeeId);
        if ($closing_date_id) {
            $redirectUrl = "/hr/admin/performanceReport";
        } else {
            $redirectUrl = "/hr/admin/employees";
        }
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'This employee no longer exist.');
        }
        if (!isset($postData['performance']) || !isset($postData['admin_comment']) || !isset($postData['suggestion']))
            return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'Please fill all values.');
        if (!$this->checkRatingValidation($postData['performance'], 'final_year_rating'))
            return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'Please fill all values.');
        if ($closing_date_id) {
            $report = ClosingDate::find($closing_date_id);
            if (!$report) {
                return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('error', 'This report no longer exist.');
            }
            $this->currentReport = $report;
        }
        $closingDate = $this->getPerformanceLastClosingDate();
        $formResponse = $this->prepareFormResponse($postData['performance']);
        $formResponseObject = FormResponse::where([
            ['emp_code', '=', $employee->emp_code],
            ['closing_date_id', '=', $closingDate->id]
        ])->first();
        Log::useFiles(public_path() . '/logs/admin/employeePerformance.log');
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
        return redirect(config('laraadmin.adminRoute') . $redirectUrl)->with('success', 'Successfully Submitted.');
    }

    private function checkRatingValidation($ratingArray = [], $checkIndex)
    {
        $valid = true;
        foreach ($ratingArray as $key => $value) {
            if ($key == 'objectives') {
                $objectiveFlag = true;
                foreach ($value['points'] as $pos => $posValue) {
                    if ($posValue[$checkIndex] <= 0) {
                        $objectiveFlag = false;
                        break;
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

    public function viewReport($id)
    {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($id);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }
        return View('hr.admin.performance.report.view', [
            'show_actions' => $this->show_action,
            'listing_cols' => $this->report_view_listing_cols,
            'listing_column_label' => $this->report_view_listing_column_label,
            'reportId' => $id
        ]);
    }

    public function viewReportDataAjax($reportId)
    {

        $lastClosingId = DB::table('closing_dates')->select('id')->latest('id')->first();
        if ($reportId == $lastClosingId->id) {
            $values = DB::table('employees')->where('is_active', 1)->select($this->report_view_listing_cols);

        } else {
            $values = DB::table('employees')->select($this->report_view_listing_cols);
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
                $output .= '<a href="' . url(config('laraadmin.adminRoute') . '/hr/admin/performance/view/' . $reportId . '/' . $data->data[$i][0]) . '" class="btn btn-warning btn-xs" style="display:inline;padding:2px 5px 3px 5px;"><i class="fa fa-eye"></i></a>';

                $closingDate = ClosingDate::find($reportId);
                if (!$closingDate) {
                    return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
                }
                if ($closingDate->closing_date > date('Y-m-d')) {
                    $output .= '<a data-toggle="modal" data-target="#delete-userreport-' . $data->data[$i][0] . '" class="btn btn-danger btn-xs" style="display:inline;padding:2px 5px 3px 5px;margin-left: 5px">
                                <i style="cursor: pointer" class="fa fa-times"
                                   aria-hidden="true"></i></a>
                            <div class="modal fade" id="delete-userreport-' . $data->data[$i][0] . '"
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
                                            Are you sure, you want to delete user report?
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" type="button"
                                                    data-dismiss="modal">Cancel
                                            </button>
                                            <a class="btn btn-primary"
                                               onclick="deleteUserReport(\'' . $reportId . '\', ' . $data->data[$i][0] . ')">Delete Report</a>
                                        </div>
                                    </div>
                                </div>
                            </div>';
                }

                $data->data[$i][] = (string)$output;
            }
        }
        $out->setData($data);
        return $out;
    }

    public function downloadPerformancePointReportBkp($reportId)
    {

        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }


        $path = 'csv/export';
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $filename = 'performance_report.csv';
        $handle = fopen('csv/export/' . $filename, 'w+');
        $csvHeaders = [
            'Sr No.',
            'First Name',
            'Last Name',
            'User Id',
            'Performance Rating'
        ];


        fputcsv($handle, $csvHeaders);
        $exportQuery = "SELECT  `employees`.`id`, `employees`.`name`, `employees`.`emp_code` from `employees`";

        $exportData = DB::select($exportQuery);

        $i = 1;
        foreach ($exportData as $data) {
            $fullName = $data->name;
            $name = trim($fullName);
            $last_name = (strpos($name, ' ') === false) ? '' : preg_replace('#.*\s([\w-]*)$#', '$1', $name);
            $first_name = trim(preg_replace('#' . preg_quote($last_name, '#') . '#', '', $name));


            $formResponse = FormResponse::where([
                ['emp_code', '=', $data->emp_code],
                ['closing_date_id', '=', $reportId]
            ])->first();
            $finalRating = 0;
            if ($formResponse) {
                $performanceData = $formResponse->form_response;
                $performanceData = json_decode($performanceData, true);

                $other_sum_finalyear = 0;
                $totalsectionleavinggoal = 0;
                $objectiveRating = 0;


                foreach ($performanceData as $performance) {
                    if (isset($performance['points'])) {
                        $objectiveRating = $performance['final_year_rating'];
                    } else {
                        $other_sum_finalyear += $performance['final_year_rating'];
                        $totalsectionleavinggoal++;
                    }
                }

                $finalRating = (.3 * ($other_sum_finalyear / $totalsectionleavinggoal) + .7 * $objectiveRating);
            }

            $csvdata = [
                $i,
                $first_name,
                $last_name,
                $data->emp_code,
                round($finalRating, 2)
            ];

            fputcsv($handle, $csvdata);
            $i++;
        }

        fclose($handle);


        $headers = [
            'Content-Type' => 'text/csv'
        ];

        return response()->download('csv/export/' . $filename, $filename, $headers);
    }

    public function downloadPerformancePointReport($reportId)
    {

        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }


        $path = 'csv/export';
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $filename = 'performance_report.csv';
        $handle = fopen('csv/export/' . $filename, 'w+');
        $csvHeaders = [
            'Emp ID',
            'Employee Name',
            'Job Title',
            'Company/BU',
            'Department',
            'Section',
            'Line Manager',
            'Hire Date',
            'Status',
            'Self Rating',
            'Manager Rating',
            'Final Rating'
        ];


        fputcsv($handle, $csvHeaders);
        $exportQuery = "SELECT * from `employees`";

        $exportData = DB::select($exportQuery);

        $i = 1;
        foreach ($exportData as $data) {

            $fullName = $data->name;
            $name = trim($fullName);
            $last_name = (strpos($name, ' ') === false) ? '' : preg_replace('#.*\s([\w-]*)$#', '$1', $name);
            $first_name = trim(preg_replace('#' . preg_quote($last_name, '#') . '#', '', $name));


            $formResponse = FormResponse::where([
                ['emp_code', '=', $data->emp_code],
                ['closing_date_id', '=', $reportId]
            ])->first();
            $finalRating = 0;
            $selfRating = 0;
            if ($formResponse) {
                $performanceData = $formResponse->form_response;
                $performanceData = json_decode($performanceData, true);

                $other_sum_endyear = 0;
                $other_sum_finalyear = 0;
                $totalsectionleavinggoal = 0;
                $objectiveSelfRating = 0;
                $objectiveFinalRating = 0;

                foreach ($performanceData as $performance) {

                    if (isset($performance['points'])) {
                        $objectiveSelfRating = $performance['end_year_rating'];
                        $objectiveFinalRating = $performance['final_year_rating'];
                    } else {
                        $other_sum_endyear += (double)$performance['end_year_rating'];
                        $other_sum_finalyear += (double)$performance['final_year_rating'];
                        $totalsectionleavinggoal++;
                    }
                }

                $selfRating = (.3 * ($other_sum_endyear / $totalsectionleavinggoal) + .7 * (double)$objectiveSelfRating);
                $finalRating = (.3 * ($other_sum_finalyear / $totalsectionleavinggoal) + .7 * (double)$objectiveFinalRating);
            }

            $lineManager = '';
            if ($data->manager_emp_code) {
                $lineManager = $this->getLineManager($data->manager_emp_code);

            }

            if ($selfRating > 0 && $finalRating > 0) {
                $status = 'Completed';
            } elseif ($selfRating > 0) {
                $status = 'Self Rated';
            } else {
                $status = 'Started';
            }

            $csvdata = [
                $data->emp_code,
                $fullName,
                $data->job_title,
                $data->company_bu,
                $data->department,
                $data->section,
                $lineManager,
                $data->date_hire,
                $status,
                round($selfRating, 2),
                round($finalRating, 2),
                round($finalRating, 2)
            ];

            fputcsv($handle, $csvdata);
            $i++;
        }

        fclose($handle);


        $headers = [
            'Content-Type' => 'text/csv'
        ];

        return response()->download('csv/export/' . $filename, $filename, $headers);
    }

    public function downloadPerformanceObjectiveReport($reportId)
    {

        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }


        $path = 'csv/export';
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $filename = 'performance_objective_report.csv';
        $handle = fopen('csv/export/' . $filename, 'w+');
        $csvHeaders = [
            'Sr No.',
            'Username',
            'Department',
            'Division',
            'Location',
            'Objective Name',
            'Objective Measure',
            'Objective Weight',
            'Objective Status',
        ];


        fputcsv($handle, $csvHeaders);
        $exportQuery = "SELECT `employees`.`emp_code`,`employees`.`department`, `employees`.`section`,  `employees`.`work_location`  from `employees`";

        $exportData = DB::select($exportQuery);

        $i = 1;
        foreach ($exportData as $data) {

            $formResponse = FormResponse::where([
                ['emp_code', '=', $data->emp_code],
                ['closing_date_id', '=', $reportId]
            ])->first();
            $finalRating = 0;
            if ($formResponse) {
                $performanceData = $formResponse->form_response;
                $performanceData = json_decode($performanceData, true);

                $assignedObjectives = [];
                foreach ($performanceData as $performance) {
                    if (isset($performance['points'])) {
                        foreach ($performance['points'] as $objectiveData) {
                            $assignedObjectives[] = $objectiveData['id'];
                        }

                    }
                }


                $objectives = Objective::whereIn('objective_id', $assignedObjectives)->get();
                if ($objectives) {
                    foreach ($objectives as $objective) {

                        $csvdata = [
                            $i,
                            $data->emp_code,
                            $data->department,
                            $data->section,
                            $data->work_location,
                            $objective->objective,
                            $objective->measure,
                            $objective->weight,
                            'Completed'
                        ];

                        fputcsv($handle, $csvdata);
                        $i++;
                    }
                }
            }
        }

        fclose($handle);


        $headers = [
            'Content-Type' => 'text/csv'
        ];

        return response()->download('csv/export/' . $filename, $filename, $headers);

    }

    public function downloadPerformanceGoalsLibraryReport($reportId)
    {

        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }


        $path = 'csv/export';
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $filename = 'performance_goals_library_report.csv';
        $handle = fopen('csv/export/' . $filename, 'w+');
        $csvHeaders = [
            'Sr No.',
            'Department',
            'Section',
            'Goal Name',
            'Measure'
        ];


        fputcsv($handle, $csvHeaders);


        $performanceformResponse = FormResponse::where([
            ['closing_date_id', '=', $reportId]
        ])->get();

        $assignedObjectives = [];


        foreach ($performanceformResponse as $formResponse) {

            $performanceData = $formResponse->form_response;
            $performanceData = json_decode($performanceData, true);

            foreach ($performanceData as $performance) {
                if (isset($performance['points'])) {
                    foreach ($performance['points'] as $objectiveData) {
                        $assignedObjectives[] = $objectiveData['id'];
                    }
                }

            }
        }


        $objectives = Objective::whereIn('objective_id', $assignedObjectives)->get();
        if ($objectives) {
            $i = 1;
            foreach ($objectives as $objective) {
                $csvdata = [
                    $i,
                    '-',
                    '-',
                    $objective->objective,
                    $objective->measure,
                ];

                fputcsv($handle, $csvdata);
                $i++;

            }
        }


        fclose($handle);


        $headers = [
            'Content-Type' => 'text/csv'
        ];

        return response()->download('csv/export/' . $filename, $filename, $headers);

    }

    public function printEmployeePerformance($reportId, $employeeId)
    {
        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }
        $this->currentReport = $report;
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This employee no longer exist.');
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

        $other_sum_finalyear = 0;
        $totalsectionleavinggoal = 0;
        $objectiveRating = 0;
        foreach ($viewParameterArray['performancearray'] as $tempPerformance) {
            if ($tempPerformance['key'] != 'objectives') {
                $other_sum_finalyear += $tempPerformance['final_year_rating'];
                $totalsectionleavinggoal++;
            } else {
                $objectiveRating = $tempPerformance['final_year_rating'];
            }
        }

        $finalRating = (.3 * ($other_sum_finalyear / $totalsectionleavinggoal) + .7 * $objectiveRating);


        $viewParameterArray['overall_rating'] = round($finalRating, 2);


        return View('hr.admin.performance.report.employee.print', $viewParameterArray);
    }

    public function deleteEmployeeReport($reportId, $employeeId)
    {

        $resource = new Resource();
        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }
        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }

        $this->currentReport = $report;
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This employee no longer exist.');
        }
        try {
            $formResponse = FormResponse::where([
                ['emp_code', '=', $employee->emp_code],
                ['closing_date_id', '=', $reportId]
            ])->delete();
        } catch (Exception $e) {

        }


        return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport/view/" . $reportId)->with('success', 'Successfully deleted.');


    }

    public function deleteEmployeePerformance($reportId, $employeeId)
    {
        $resource = new Resource();

        if (!$resource->allowedAdminResource('performance')) {
            return redirect($resource->getDefaultRedirectUrl());
        }

        $report = ClosingDate::find($reportId);
        if (!$report) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('error', 'This report no longer exist.');
        }

        $this->currentReport = $report;
        $employee = Employee::find($employeeId);
        if (!$employee) {
            return redirect(config('laraadmin.adminRoute') . "/hr/admin/snapshotReport")->with('error', 'This employee no longer exist.');
        }

        $closingDate = $this->getPerformanceLastClosingDate();

        $formResponse = $this->getFormResponse($employee);

        $formResponseArray = json_decode($formResponse->form_response, true);


// Function to recursively clear end_year_rating and final_year_rating


// Clear ratings in the form response array
        $this->clearRatings($formResponseArray);

// Encode the array back into JSON
        $updatedFormResponse = json_encode($formResponseArray);

// Save the updated JSON back to the database or use it as needed
        $formResponse->form_response = $updatedFormResponse;
        $formResponse->admin_comment = "";
        $formResponse->emp_comment = "";
        $formResponse->suggestion = "";
        $formResponse->save();

        /*   FormResponse::where([
               ['emp_code', '=', $employee->emp_code],
               ['closing_date_id', '=', $closingDate->id]
           ])->update([
               'emp_comment' => '',
               'admin_comment' => '',
               'suggestion' => '',
               'from_response' => ''
           ]);*/


//            https://assessment.tbg.qa/admin/hr/admin/performanceReport
        //.$reportId
        return redirect(config('laraadmin.adminRoute') . "/hr/admin/performanceReport")->with('success', 'Snapshot reset successfully .');
    }

    public function clearRatings(&$array)
    {
        foreach ($array as &$item) {
            if (is_array($item)) {

                // Clear the ratings if the keys exist
                if (isset($item['end_year_rating'])) {
                    $item['end_year_rating'] = '';
                }
                if (isset($item['final_year_rating'])) {
                    $item['final_year_rating'] = '';
                }

                if (isset($item['points'])) {
                    // If there are nested arrays (like "points"), process them recursively
                    foreach ($item['points'] as &$subItem) {
                        //if (is_array($subItem)) { }
                        if (isset($subItem['end_year_rating'])) {
                            $subItem['end_year_rating'] = '';
                        }
                        if (isset($subItem['final_year_rating'])) {
                            $subItem['final_year_rating'] = '';
                        }

                    }
                }

            }
        }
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
}
