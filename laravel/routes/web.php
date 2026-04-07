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

// Test route directly in web.php
Route::get('/test-web-direct', function() {
    return 'Web routes are working! This is from web.php';
});

// Job routes
require __DIR__ . '/jobs.php';


