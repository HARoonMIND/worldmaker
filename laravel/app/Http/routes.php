<?php

	/*
	|--------------------------------------------------------------------------
	| Application Routes
	|--------------------------------------------------------------------------
	|
	| Here is where you can register all of the routes for an application.
	| It's a breeze. Simply tell Laravel the URIs it should respond to
	| and give it the controller to call when that URI is requested.
	|
	*/

	Route::get('/', function () {
        //	return view('hr.login');
        return view('home/home');
	});
	Route::get('/login', function () {
		return view('maker.login');
	});

    Route::post('/action-login', 'Maker\StudentLogin@login');
Route::get('/action-logout', 'Maker\StudentLogin@logout'); /* Employee Routing HR MANAGEMENT */
$employeeController = new \App\Http\Controllers\Maker\StudentController();
	$currentEmployee = Auth::guard('employee')->user();

// Contact Page Routes
Route::get('/contact', 'HR\ContactController@index');
Route::post('/contact/submit', 'HR\ContactController@submit');

// You can also add named routes for old Laravel versions
Route::get('/contact-us-support-team-help', 'ContactController@index');
Route::get('maker/student/dashboard', 'Maker\StudentController@viewDashboard');

Route::get('maker/student/viewSurvey', 'Maker\StudentController@viewSurvey');
Route::get('maker/student/survey', 'Maker\StudentController@survey');
Route::post('maker/student/surveySubmit', 'Maker\StudentController@surveySubmit');

Route::get('maker/student/objective', 'Maker\StudentController@viewObjective');
Route::get('maker/student/corporate-objectives', 'Maker\StudentController@corporateObjective');
Route::get('maker/student/corporate_obj_data_ajax', 'Maker\StudentController@dataAjax');
Route::post('maker/student/objectiveSubmit', 'Maker\StudentController@objectiveSubmit');

Route::get('maker/student/snapshot', 'Maker\StudentController@viewSnapshot');
Route::post('maker/student/snapshotSubmit', 'Maker\StudentController@snapshotSubmit');
Route::get('maker/student/viewSnapshot/{empCode}', 'Maker\StudentController@viewEmployeeSnapshot');
Route::get('maker/student/viewSnapshotByMail/{empCode}', 'Maker\StudentController@viewEmployeeSnapshotByMail');
Route::get('maker/student/viewOldSnapshot', 'Maker\StudentController@viewOldSnapshotReport');
Route::get('maker/student/old_snapshot_report_data_ajax', 'Maker\StudentController@oldSnapshotDataAjax');
Route::get('maker/student/oldSnapshotReportView/{id}', 'Maker\StudentController@viewOldSnapshotReportByClosingDate');


Route::get('maker/student/performance', 'Maker\StudentController@viewPerformance');
Route::post('maker/student/performanceSubmit', 'Maker\StudentController@performanceSubmit');
Route::get('maker/student/viewPerformance/{empCode}', 'Maker\StudentController@viewEmployeePerformance');
Route::post('maker/student/employeePerformanceSubmit', 'Maker\StudentController@employeePerformanceSubmit');

Route::get('maker/student/viewOldPerformance', 'Maker\StudentController@viewOldPerformanceReport');
Route::get('maker/student/old_performance_report_data_ajax', 'Maker\StudentController@oldPerformanceDataAjax');
Route::get('maker/student/oldPerformanceReportView/{id}', 'Maker\StudentController@viewOldPerformanceReportByClosingDate');


Route::get('maker/student/assignedEmployees', 'Maker\StudentController@assignedEmployees');
Route::get('maker/student/employee_data_ajax', 'Maker\StudentController@employeeDataAjax');
Route::get('maker/student/viewObjective/{empCode}', 'Maker\StudentController@viewEmployeeObjective');

Route::get('/maker/student/evaluation', 'Maker\StudentController@viewEvaluation');
Route::get('/maker/student/acknowledgeSubmit', 'Maker\StudentController@acknowledgeSubmit');
Route::post('/maker/student/appealSubmit', 'Maker\StudentController@appealSubmit');

Route::get('maker/student/changePassword', 'Maker\StudentController@changePassword');
Route::post('maker/student/changePasswordSubmit', 'Maker\StudentController@changePasswordSubmit');

Route::get('maker/student/forgotPassword', 'Maker\StudentController@forgotPassword');
Route::post('maker/student/forgotPasswordSubmit', 'Maker\StudentController@forgotPasswordSubmit');

Route::get('maker/student/resetPassword/{token}', 'Maker\StudentController@resetPassword');
Route::post('maker/student/resetPasswordSubmit', 'Maker\StudentController@resetPasswordSubmit');

Route::get('maker/student/observation', 'Maker\StudentController@viewObservation');
Route::post('maker/student/observationSubmit', 'Maker\StudentController@observationSubmit');
Route::get('maker/student/viewObservation/{empCode}', 'Maker\StudentController@viewEmployeeObservation');


Route::post('maker/student/observationAppealSubmit', 'Maker\StudentController@observationAppealSubmit');
	/* Employee Routing HR MANAGEMENT */


/* ================== Homepage + Admin Routes ================== */

	require __DIR__ . '/admin_routes.php';
