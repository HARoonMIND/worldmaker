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

// Homepage route is now handled in homepage_routes.php


// Student Registration Routes
Route::get('/register/student', 'HomeController@studentRegistration');
Route::post('/register/student/submit', 'HomeController@studentRegistrationSubmit');

// Student CRUD Routes (for admin or authenticated users)
Route::group(['prefix' => 'admin/students'], function () {
    Route::get('/', 'StudentManagementController@index')->name('students.index');
    Route::get('/create', 'StudentManagementController@create')->name('students.create');
    Route::post('/store', 'StudentManagementController@store')->name('students.store');
    Route::get('/{id}/edit', 'StudentManagementController@edit')->name('students.edit');
    Route::put('/{id}/update', 'StudentManagementController@update')->name('students.update');
    Route::delete('/{id}/delete', 'StudentManagementController@destroy')->name('students.destroy');
    Route::get('/{id}/show', 'StudentManagementController@show')->name('students.show');
});


// Registration Routes
Route::get('/register/student', 'HomeController@studentRegistration');
Route::get('/register/supplier', 'HomeController@supplierRegistration');
Route::get('/register/company', 'HomeController@companyRegistration');
Route::get('/login', function () {
    return view('maker.login');
});
Route::post('/action-login', 'Maker\StudentLogin@login')->name('login');

Route::get('/action-logout', 'Maker\StudentLogin@logout'); /* Employee Routing HR MANAGEMENT */
$employeeController = new \App\Http\Controllers\Maker\StudentController();
$currentEmployee = Auth::guard('employee')->user();

// Contact Page Routes
Route::get('/contact', 'HR\ContactController@index');
Route::post('/contact/submit', 'HR\ContactController@submit');

// You can also add named routes for old Laravel versions
Route::get('/contact-us-support-team-help', 'ContactController@index');

Route::group(['middleware' => 'auth:student'], function () {

    Route::get('hr/employee/dashboard', 'Maker\StudentController@viewDashboard');

    Route::get('hr/employee/viewSurvey', 'Maker\StudentController@viewSurvey');
    Route::get('hr/employee/survey', 'Maker\StudentController@survey');
    Route::post('hr/employee/surveySubmit', 'Maker\StudentController@surveySubmit');

    Route::get('hr/employee/objective', 'Maker\StudentController@viewObjective');
    Route::get('hr/employee/corporate-objectives', 'Maker\StudentController@corporateObjective');
    Route::get('hr/employee/corporate_obj_data_ajax', 'Maker\StudentController@dataAjax');
    Route::post('hr/employee/objectiveSubmit', 'Maker\StudentController@objectiveSubmit');

    Route::get('hr/employee/snapshot', 'Maker\StudentController@viewSnapshot');
    Route::post('hr/employee/snapshotSubmit', 'Maker\StudentController@snapshotSubmit');
    Route::get('hr/employee/viewSnapshot/{empCode}', 'Maker\StudentController@viewEmployeeSnapshot');
    Route::get('hr/employee/viewSnapshotByMail/{empCode}', 'Maker\StudentController@viewEmployeeSnapshotByMail');
    Route::get('hr/employee/viewOldSnapshot', 'Maker\StudentController@viewOldSnapshotReport');
    Route::get('hr/employee/old_snapshot_report_data_ajax', 'Maker\StudentController@oldSnapshotDataAjax');
    Route::get('hr/employee/oldSnapshotReportView/{id}', 'Maker\StudentController@viewOldSnapshotReportByClosingDate');


    Route::get('hr/employee/performance', 'Maker\StudentController@viewPerformance');
    Route::post('hr/employee/performanceSubmit', 'Maker\StudentController@performanceSubmit');
    Route::get('hr/employee/viewPerformance/{empCode}', 'Maker\StudentController@viewEmployeePerformance');
    Route::post('hr/employee/employeePerformanceSubmit', 'Maker\StudentController@employeePerformanceSubmit');

    Route::get('hr/employee/viewOldPerformance', 'Maker\StudentController@viewOldPerformanceReport');
    Route::get('hr/employee/old_performance_report_data_ajax', 'Maker\StudentController@oldPerformanceDataAjax');
    Route::get('hr/employee/oldPerformanceReportView/{id}', 'Maker\StudentController@viewOldPerformanceReportByClosingDate');


    Route::get('hr/employee/assignedEmployees', 'Maker\StudentController@assignedEmployees');
    Route::get('hr/employee/employee_data_ajax', 'Maker\StudentController@employeeDataAjax');
    Route::get('hr/employee/viewObjective/{empCode}', 'Maker\StudentController@viewEmployeeObjective');

    Route::get('/hr/employee/evaluation', 'Maker\StudentController@viewEvaluation');
    Route::get('/hr/employee/acknowledgeSubmit', 'Maker\StudentController@acknowledgeSubmit');
    Route::post('/hr/employee/appealSubmit', 'Maker\StudentController@appealSubmit');

    Route::get('hr/employee/changePassword', 'Maker\StudentController@changePassword');
    Route::post('hr/employee/changePasswordSubmit', 'Maker\StudentController@changePasswordSubmit');

    Route::get('hr/employee/forgotPassword', 'Maker\StudentController@forgotPassword');
    Route::post('hr/employee/forgotPasswordSubmit', 'Maker\StudentController@forgotPasswordSubmit');

    Route::get('hr/employee/resetPassword/{token}', 'Maker\StudentController@resetPassword');
    Route::post('hr/employee/resetPasswordSubmit', 'Maker\StudentController@resetPasswordSubmit');
    Route::get('hr/employee/observation', 'Maker\StudentController@viewObservation');
    Route::post('hr/employee/observationSubmit', 'Maker\StudentController@observationSubmit');
    Route::get('hr/employee/viewObservation/{empCode}', 'Maker\StudentController@viewEmployeeObservation');
    Route::post('hr/employee/observationAppealSubmit', 'Maker\StudentController@observationAppealSubmit');
    /* Employee Routing HR MANAGEMENT */
});

/* ================== Homepage + Admin Routes ================== */

require __DIR__ . '/routes/homepage_routes.php';
require __DIR__ . '/admin_routes.php';
