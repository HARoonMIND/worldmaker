<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;

/*
|--------------------------------------------------------------------------
| Homepage Routes
|--------------------------------------------------------------------------
|
| Basic application routes
|
*/

Route::get('/', [HomepageController::class, 'index'])->name('home');
