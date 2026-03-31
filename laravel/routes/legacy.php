<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentManagementController;
use App\Http\Controllers\Maker\StudentLogin;
use App\Http\Controllers\Maker\StudentController;
use App\Http\Controllers\HR\ContactController;
use App\Http\Controllers\Maker\CompanyController;
use App\Http\Controllers\Maker\SupplierController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\StudentRegistrationController;

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Legacy application routes for student registration and HR functionality
|
*/

// Student Registration Routes
Route::get('/register/student', [StudentRegistrationController::class, 'showRegistrationForm']);
Route::post('/register/student/submit', [StudentRegistrationController::class, 'register'])->name('student.registration.submit');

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
Route::post('/register/supplier/submit', [HomeController::class, 'supplierRegistrationSubmit'])->name('supplier.registration.submit');
Route::get('/register/company', [HomeController::class, 'companyRegistration']);
Route::post('/register/company/submit', [HomeController::class, 'companyRegistrationSubmit'])->name('company.registration.submit');

// Terms and Conditions Page
Route::get('/terms-and-conditions', function () {
    return view('home.terms');
})->name('terms.conditions');

// Login Route - using existing view
Route::get('/login', function () {
    return view('maker.login');
})->name('login');

Route::post('/action-login', [StudentLogin::class, 'login'])->name('login.submit');
Route::get('/action-logout', [StudentLogin::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

// Contact Page Routes
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact/submit', [ContactController::class, 'submit']);
Route::get('/contact-us-support-team-help', [ContactController::class, 'index']);

// Student/Employee authenticated routes
Route::middleware('auth:student')->group(function () {
    Route::get('dashboard', [StudentController::class, 'viewDashboard']);
    Route::get('hr/employee/dashboard', [StudentController::class, 'viewDashboard']);
    Route::get('hr/employee/viewSurvey', [StudentController::class, 'viewSurvey']);
    Route::get('hr/employee/survey', [StudentController::class, 'survey']);
    Route::post('hr/employee/surveySubmit', [StudentController::class, 'surveySubmit']);
    Route::get('hr/employee/objective', [StudentController::class, 'viewObjective']);
    Route::get('hr/employee/corporate-objectives', [StudentController::class, 'corporateObjective']);
    Route::get('hr/employee/corporate_obj_data_ajax', [StudentController::class, 'dataAjax']);
    Route::post('hr/employee/objectiveSubmit', [StudentController::class, 'objectiveSubmit']);
    Route::get('hr/employee/snapshot', [StudentController::class, 'viewSnapshot']);
    Route::post('hr/employee/snapshotSubmit', [StudentController::class, 'snapshotSubmit']);
    Route::get('hr/employee/viewSnapshot/{empCode}', [StudentController::class, 'viewEmployeeSnapshot']);
    Route::get('hr/employee/viewSnapshotByMail/{empCode}', [StudentController::class, 'viewEmployeeSnapshotByMail']);
    Route::get('hr/employee/viewOldSnapshot', [StudentController::class, 'viewOldSnapshotReport']);
    Route::get('hr/employee/old_snapshot_report_data_ajax', [StudentController::class, 'oldSnapshotDataAjax']);
    Route::get('hr/employee/oldSnapshotReportView/{id}', [StudentController::class, 'viewOldSnapshotReportByClosingDate']);
    Route::get('hr/employee/performance', [StudentController::class, 'viewPerformance']);
    Route::post('hr/employee/performanceSubmit', [StudentController::class, 'performanceSubmit']);
    Route::get('hr/employee/viewPerformance/{empCode}', [StudentController::class, 'viewEmployeePerformance']);
    Route::post('hr/employee/employeePerformanceSubmit', [StudentController::class, 'employeePerformanceSubmit']);
    Route::get('hr/employee/viewOldPerformance', [StudentController::class, 'viewOldPerformanceReport']);
    Route::get('hr/employee/old_performance_report_data_ajax', [StudentController::class, 'oldPerformanceDataAjax']);
    Route::get('hr/employee/oldPerformanceReportView/{id}', [StudentController::class, 'viewOldPerformanceReportByClosingDate']);
    Route::get('hr/employee/assignedEmployees', [StudentController::class, 'assignedEmployees']);
    Route::get('hr/employee/employee_data_ajax', [StudentController::class, 'employeeDataAjax']);
    Route::get('hr/employee/viewObjective/{empCode}', [StudentController::class, 'viewEmployeeObjective']);
    Route::get('/hr/employee/evaluation', [StudentController::class, 'viewEvaluation']);
    Route::get('/hr/employee/acknowledgeSubmit', [StudentController::class, 'acknowledgeSubmit']);
    Route::post('/hr/employee/appealSubmit', [StudentController::class, 'appealSubmit']);
    Route::get('hr/employee/changePassword', [StudentController::class, 'changePassword']);
    Route::post('hr/employee/changePasswordSubmit', [StudentController::class, 'changePasswordSubmit']);
    Route::get('hr/employee/forgotPassword', [StudentController::class, 'forgotPassword']);
    Route::post('hr/employee/forgotPasswordSubmit', [StudentController::class, 'forgotPasswordSubmit']);
    Route::get('hr/employee/resetPassword/{token}', [StudentController::class, 'resetPassword']);
    Route::post('hr/employee/resetPasswordSubmit', [StudentController::class, 'resetPasswordSubmit']);
    Route::get('hr/employee/observation', [StudentController::class, 'viewObservation']);
    Route::post('hr/employee/observationSubmit', [StudentController::class, 'observationSubmit']);
    Route::get('hr/employee/viewObservation/{empCode}', [StudentController::class, 'viewEmployeeObservation']);
    Route::post('hr/employee/observationAppealSubmit', [StudentController::class, 'observationAppealSubmit']);
});

// Company Routes
Route::get('/companies', [CompanyController::class, 'index']);
Route::get('/companies/category/{categoryId}', [CompanyController::class, 'index']);
Route::get('/api/companies/{companyId}', [CompanyController::class, 'getCompanyDetails']);
Route::get('/api/company-categories', [CompanyController::class, 'getCategories']);

// Supplier Routes
Route::get('/suppliers', [SupplierController::class, 'index']);
Route::get('/suppliers/category/{categoryId}', [SupplierController::class, 'index']);
Route::get('/api/suppliers/{supplierId}', [SupplierController::class, 'getSupplierDetails']);
Route::get('/api/supplier-categories', [SupplierController::class, 'getCategories']);

// Subscription Routes
Route::get('/subscription/plans', function() {
    return view('maker.subscription.plans');
});

// Checkout Routes
Route::get('/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout', [CheckoutController::class, 'store']);
Route::get('/checkout/success/{orderId}', [CheckoutController::class, 'success']);

// PayU payment routes
Route::get('/payu/checkout/{orderId}', [CheckoutController::class, 'payuCheckout']);
Route::post('/payu/success', [CheckoutController::class, 'payuSuccess']);
Route::post('/payu/failure', [CheckoutController::class, 'payuFailure']);
Route::get('/payu/success', [CheckoutController::class, 'payuSuccess']);
Route::get('/payu/failure', [CheckoutController::class, 'payuFailure']);