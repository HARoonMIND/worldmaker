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
    Route::get('/category/{category}', [StudentManagementController::class, 'studentsByCategory'])->name('students.by.category');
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

// Login submission route (uses StudentLogin controller)
Route::post('/action-login', [StudentLogin::class, 'login'])->name('login.submit');
Route::get('/logout', [StudentLogin::class, 'logout'])->name('logout');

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
    Route::get('/dashboard', [StudentController::class, 'viewDashboard']);
    Route::get('hr/employee/changePassword', [StudentController::class, 'changePassword']);
    Route::post('hr/employee/changePasswordSubmit', [StudentController::class, 'changePasswordSubmit']);
    Route::get('/changePassword', [StudentController::class, 'changePassword'])->name('changePassword');
    Route::post('/changePasswordSubmit', [StudentController::class, 'changePasswordSubmit'])->name('changePasswordSubmit');
    Route::get('hr/employee/forgotPassword', [StudentController::class, 'forgotPassword']);
    Route::post('hr/employee/forgotPasswordSubmit', [StudentController::class, 'forgotPasswordSubmit']);
    Route::get('hr/employee/resetPassword/{token}', [StudentController::class, 'resetPassword']);
    Route::post('hr/employee/resetPasswordSubmit', [StudentController::class, 'resetPasswordSubmit']);


});

// Company Routes
Route::get('/dashboard/companies', [CompanyController::class, 'index']);
Route::get('/companies/category/{categoryId}', [CompanyController::class, 'index']);
Route::get('/api/companies/{companyId}', [CompanyController::class, 'getCompanyDetails']);
Route::get('/api/company-categories', [CompanyController::class, 'getCategories']);

// Supplier Routes
Route::get('/suppliers', [SupplierController::class, 'index']);
Route::get('/suppliers/category/{categoryId}', [SupplierController::class, 'index']);
Route::get('/api/suppliers/{supplierId}', [SupplierController::class, 'getSupplierDetails']);
Route::get('/api/supplier-categories', [SupplierController::class, 'getCategories']);

// Subscription Routes
Route::get('/subscription/plans', [App\Http\Controllers\SubscriptionController::class, 'plans'])->name('subscription.plans');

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