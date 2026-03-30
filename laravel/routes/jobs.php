<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;

/*
|--------------------------------------------------------------------------
| Job Routes
|--------------------------------------------------------------------------
|
| Routes for job posting, browsing, and applications
|
*/

// Public job routes
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

// Protected job routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Job posting (for suppliers/companies)
    Route::get('/post-job', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::post('/jobs/preview', [JobController::class, 'preview'])->name('jobs.preview');
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    
    // My jobs (for employers)
    Route::get('/my-jobs', [JobController::class, 'myJobs'])->name('jobs.my-jobs');
    
    // Job applications (for students)
    Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])->name('jobs.apply');
    Route::get('/my-applications', [JobController::class, 'myApplications'])->name('jobs.my-applications');
});
