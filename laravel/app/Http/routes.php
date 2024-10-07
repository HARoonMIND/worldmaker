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
		return view('hr.login');
	});
	Route::get('/login', function () {
		return view('hr.login');
	});
	/* Employee Routing HR MANAGEMENT */
	$employeeController = new \App\Http\Controllers\HR\EmployeeController();
	$currentEmployee = Auth::guard('employee')->user();
	Route::get('hr/employee/dashboard', 'HR\EmployeeController@viewDashboard');

	Route::get('hr/employee/viewSurvey', 'HR\EmployeeController@viewSurvey');
	Route::get('hr/employee/survey', 'HR\EmployeeController@survey');
	Route::post('hr/employee/surveySubmit', 'HR\EmployeeController@surveySubmit');

	Route::get('hr/employee/objective', 'HR\EmployeeController@viewObjective');
Route::get('hr/employee/corporate-objectives', 'HR\EmployeeController@corporateObjective');
Route::get('hr/employee/corporate_obj_data_ajax', 'HR\EmployeeController@dataAjax');
	Route::post('hr/employee/objectiveSubmit', 'HR\EmployeeController@objectiveSubmit');

	Route::get('hr/employee/snapshot', 'HR\EmployeeController@viewSnapshot');
	Route::post('hr/employee/snapshotSubmit', 'HR\EmployeeController@snapshotSubmit');
	Route::get('hr/employee/viewSnapshot/{empCode}', 'HR\EmployeeController@viewEmployeeSnapshot');
	Route::get('hr/employee/viewSnapshotByMail/{empCode}', 'HR\EmployeeController@viewEmployeeSnapshotByMail');
	Route::get('hr/employee/viewOldSnapshot', 'HR\EmployeeController@viewOldSnapshotReport');
	Route::get('hr/employee/old_snapshot_report_data_ajax', 'HR\EmployeeController@oldSnapshotDataAjax');
	Route::get('hr/employee/oldSnapshotReportView/{id}', 'HR\EmployeeController@viewOldSnapshotReportByClosingDate');


	Route::get('hr/employee/performance', 'HR\EmployeeController@viewPerformance');
	Route::post('hr/employee/performanceSubmit', 'HR\EmployeeController@performanceSubmit');
	Route::get('hr/employee/viewPerformance/{empCode}', 'HR\EmployeeController@viewEmployeePerformance');
	Route::post('hr/employee/employeePerformanceSubmit', 'HR\EmployeeController@employeePerformanceSubmit');

	Route::get('hr/employee/viewOldPerformance', 'HR\EmployeeController@viewOldPerformanceReport');
	Route::get('hr/employee/old_performance_report_data_ajax', 'HR\EmployeeController@oldPerformanceDataAjax');
	Route::get('hr/employee/oldPerformanceReportView/{id}', 'HR\EmployeeController@viewOldPerformanceReportByClosingDate');


	Route::get('hr/employee/assignedEmployees', 'HR\EmployeeController@assignedEmployees');
	Route::get('hr/employee/employee_data_ajax', 'HR\EmployeeController@employeeDataAjax');
	Route::get('hr/employee/viewObjective/{empCode}', 'HR\EmployeeController@viewEmployeeObjective');

	Route::get('/hr/employee/evaluation', 'HR\EmployeeController@viewEvaluation');
	Route::get('/hr/employee/acknowledgeSubmit', 'HR\EmployeeController@acknowledgeSubmit');
	Route::post('/hr/employee/appealSubmit', 'HR\EmployeeController@appealSubmit');

	Route::get('hr/employee/changePassword', 'HR\EmployeeController@changePassword');
	Route::post('hr/employee/changePasswordSubmit', 'HR\EmployeeController@changePasswordSubmit');

	Route::get('hr/employee/forgotPassword', 'HR\EmployeeController@forgotPassword');
	Route::post('hr/employee/forgotPasswordSubmit', 'HR\EmployeeController@forgotPasswordSubmit');

	Route::get('hr/employee/resetPassword/{token}', 'HR\EmployeeController@resetPassword');
	Route::post('hr/employee/resetPasswordSubmit', 'HR\EmployeeController@resetPasswordSubmit');

	Route::get('hr/employee/observation', 'HR\EmployeeController@viewObservation');
	Route::post('hr/employee/observationSubmit', 'HR\EmployeeController@observationSubmit');
	Route::get('hr/employee/viewObservation/{empCode}', 'HR\EmployeeController@viewEmployeeObservation');


	Route::post('hr/employee/observationAppealSubmit', 'HR\EmployeeController@observationAppealSubmit');
	/* Employee Routing HR MANAGEMENT */

	Route::post('/employeeLogin', 'HR\EmployeeLogin@login');
	Route::get('/employeeLogout', 'HR\EmployeeLogin@logout');
	/* ================== Homepage + Admin Routes ================== */

	require __DIR__ . '/admin_routes.php';
