<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentManagementController;
use App\Http\Controllers\Maker\StudentLogin;
use App\Http\Controllers\HR\ContactController;

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Legacy application routes for student registration and HR functionality
|
*/

// Student Registration Routes
Route::get('/register/student', [HomeController::class, 'studentRegistration']);
Route::post('/register/student/submit', [HomeController::class, 'studentRegistrationSubmit'])->name('student.registration.submit');

// Student CRUD Routes (for admin or authenticated users)
Route::prefix('admin/students')->group(function () {
    Route::get('/', [StudentManagementController::class, 'index'])->name('students.index');
    Route::get('/create', [StudentManagementController::class, 'create'])->name('students.create');
    Route::post('/store', [StudentManagementController::class, 'store'])->name('students.store');
    Route::get('/{id}/edit', [StudentManagementController::class, 'edit'])->name('students.edit');
    Route::put('/{id}/update', [StudentManagementController::class, 'update'])->name('students.update');
    Route::delete('/{id}/delete', [StudentManagementController::class, 'destroy'])->name('students.destroy');
    Route::get('/{id}/show', [StudentManagementController::class, 'show'])->name('students.show');
});

// Registration Routes

Route::get('/register/supplier', [HomeController::class, 'supplierRegistration']);
Route::get('/register/company', [HomeController::class, 'companyRegistration']);

// Login Route - using existing view
Route::get('/login', function () {
    return view('maker.login');
})->name('login');

Route::post('/action-login', [StudentLogin::class, 'login'])->name('login.submit');
Route::get('/action-logout', [StudentLogin::class, 'logout'])->name('logout');

// Contact Page Routes
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact/submit', [ContactController::class, 'submit']);

// You can also add named routes for old Laravel versions
Route::get('/contact-us-support-team-help', [ContactController::class, 'index']);

// Student/Employee authenticated routes - using string syntax for now
Route::middleware('auth:student')->group(function () {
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
});
