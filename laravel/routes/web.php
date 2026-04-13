<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\SubscriptionConfirmationEmail;
use App\Models\User;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Homepage routes
require __DIR__ . '/homepage.php';

// Authentication routes
require __DIR__ . '/auth.php';

// Legacy application routes
require __DIR__ . '/legacy.php';

// Admin routes
require __DIR__ . '/admin_routes.php';

// Test route directly in web.php
Route::get('/test-web-direct', function() {
    return 'Web routes are working! This is from web.php';
});

// Route to refresh CSRF token
Route::get('/refresh-csrf', function() {
    return response()->json(['csrf_token' => csrf_token()]);
})->name('refresh-csrf');

// Email Test Routes
Route::get('/test-email/welcome', function() {
    $email = request('email', 'test@example.com');
    
    $user = new User([
        'name' => 'Test User',
        'email' => $email,
    ]);
    $user->id = 1;
    
    try {
        Mail::to($email)->send(new WelcomeEmail($user, 'TestPassword123!'));
        
        return response()->json([
            'success' => true,
            'message' => 'Welcome email sent successfully to ' . $email,
            'config' => [
                'mail_mailer' => env('MAIL_MAILER'),
                'mail_host' => env('MAIL_HOST'),
                'mail_port' => env('MAIL_PORT'),
                'mail_from' => env('MAIL_FROM_ADDRESS'),
                'mail_encryption' => env('MAIL_ENCRYPTION'),
            ]
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('/test-email/subscription', function() {
    $email = request('email', 'test@example.com');
    $plan = strtoupper(request('plan', 'FREE'));
    
    $planAmounts = [
        'FREE' => 0,
        'PAID' => 10,
        'SILVER' => 49,
        'GOLD' => 99,
        'DIAMOND' => 149,
    ];
    
    $order = new Order([
        'plan_name' => $plan,
        'amount' => $planAmounts[$plan] ?? 0,
        'status' => 'completed',
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => $email,
        'phone' => '1234567890',
        'address' => '123 Test Street',
        'city' => 'Test City',
        'state' => 'Test State',
        'country' => 'India',
        'pin_code' => '123456',
    ]);
    $order->id = 999;
    $order->created_at = now();
    
    try {
        Mail::to($email)->send(new SubscriptionConfirmationEmail($order));
        return response()->json([
            'success' => true,
            'message' => 'Subscription confirmation email sent successfully to ' . $email,
            'plan' => $plan,
            'config' => [
                'mail_mailer' => env('MAIL_MAILER'),
                'mail_host' => env('MAIL_HOST'),
                'mail_port' => env('MAIL_PORT'),
                'mail_from' => env('MAIL_FROM_ADDRESS'),
            ]
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Job routes
require __DIR__ . '/jobs.php';


