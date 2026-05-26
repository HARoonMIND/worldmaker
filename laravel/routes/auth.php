<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
|
| Login, registration, and password reset routes
|
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

// Test route to verify file writing (outside auth middleware)
Route::get('/test-log', function () {
    $logMessage = "Test log route accessed at " . date('Y-m-d H:i:s') . "\n";
    file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
    return 'Log test - check middleware_test.log file';
});

// Dashboard routes - accessible by any authenticated user (student, company, or supplier)
Route::middleware('auth:student,web')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    
    // Test route to verify file writing
    Route::get('/test-log', function () {
        $logMessage = "Test log route accessed at " . date('Y-m-d H:i:s') . "\n";
        file_put_contents(storage_path('logs/middleware_test.log'), $logMessage, FILE_APPEND);
        return 'Log test - check middleware_test.log file';
    });
    
    // Main dashboard route - middleware will handle redirection based on user type
    Route::get('/dashboard', function () {
        $user = auth()->guard('student')->user() ?? auth()->guard('web')->user() ?? auth()->user();
        $subscriptionStats = null;
        if ($user) {
            $subscriptionService = app(\App\Services\SubscriptionService::class);
            $subscriptionStats = $subscriptionService->getSubscriptionStats($user);
        }
        return view('dashboard', compact('subscriptionStats'));
    })->name('dashboard')->middleware('check.user.type');
    
    // Separate routes for each dashboard type
    Route::get('/supplier-dashboard', function () {
        return view('supplier-dashboard');
    })->name('supplier.dashboard')->middleware('check.user.type');
    
    Route::get('/company-dashboard', function () {
        return view('company-dashboard');
    })->name('company.dashboard')->middleware('check.user.type');
    
    Route::get('/admin-dashboard', function () {
        return view('admin-dashboard');
    })->name('admin.dashboard')->middleware('check.user.type');
    
    // Admin Blog Routes
    Route::prefix('admin/blogs')->name('admin.blogs.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\BlogController::class, 'store'])->name('store');
        Route::get('/{blog}/edit', [App\Http\Controllers\Admin\BlogController::class, 'edit'])->name('edit');
        Route::put('/{blog}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('update');
        Route::delete('/{blog}', [App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('destroy');
        Route::post('/{blog}/toggle-featured', [App\Http\Controllers\Admin\BlogController::class, 'toggleFeatured'])->name('toggle-featured');
        Route::post('/{blog}/toggle-status', [App\Http\Controllers\Admin\BlogController::class, 'toggleStatus'])->name('toggle-status');
    });
    
    // Profile route
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    
    // Profile update routes
    Route::put('/profile/update/student', [App\Http\Controllers\ProfileController::class, 'updateStudent'])->name('profile.update.student');
    Route::put('/profile/update/supplier', [App\Http\Controllers\ProfileController::class, 'updateSupplier'])->name('profile.update.supplier');
    Route::put('/profile/update/company', [App\Http\Controllers\ProfileController::class, 'updateCompany'])->name('profile.update.company');
    
    // Subscription routes
    Route::get('/subscription/my-plan', [App\Http\Controllers\SubscriptionController::class, 'myPlan'])->name('subscription.my-plan');
    Route::get('/subscription/billing', [App\Http\Controllers\SubscriptionController::class, 'billing'])->name('subscription.billing');
    Route::post('/subscription/upgrade', [App\Http\Controllers\SubscriptionController::class, 'upgrade'])->name('subscription.upgrade');
});
