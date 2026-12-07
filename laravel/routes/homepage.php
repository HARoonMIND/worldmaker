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

Route::get('/subscription/plans', function () {
    return view('home.subscription');
})->name('subscription.plans');

Route::get('/browse-jobs', [HomepageController::class, 'browseJobs'])->name('jobs.browse');

Route::get('/position/{job}', function ($job) {
    return redirect()->route('jobs.show', $job, 301);
})->name('home.jobs.show');

// Blog routes
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');
Route::get('/blog/tag/{slug}', [App\Http\Controllers\BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/author/{authorName}', [App\Http\Controllers\BlogController::class, 'author'])->name('blog.author');
