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

Route::get('/companies', function () {
    return view('home.companies');
})->name('companies.index');

Route::get('/about', function () {
    return view('home.about');
})->name('about');

Route::get('/suppliers', function () {
    return view('home.suppliers');
})->name('suppliers.index');

Route::get('/privacy', function () {
    return view('home.privacy');
})->name('privacy');

Route::get('/terms-conditions/', function () {
    return view('home.terms');
})->name('terms');

Route::get('/refund-policy', function () {
    return view('home.refund');
})->name('refund');

Route::get('/subscription', function () {
    return view('home.subscription');
})->name('subscription');

Route::get('/browse-jobs', [HomepageController::class, 'browseJobs'])->name('jobs.browse');

Route::get('/position/{job}', [HomepageController::class, 'showJobDetail'])->name('home.jobs.show');
