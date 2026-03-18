<?php

use Illuminate\Support\Facades\Route;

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


Route::get('/test-config', function () {
    dd(
        config('payu.merchant_key'),
        config('payu.salt'),
        config('payu.env')
    );
});