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

// Simple test route - just text (move to top)
Route::get('/test-simple', function() {
    return 'Job routes are working! Test route successful.';
});

// Test route - no authentication
Route::get('/test-job-form', function() {
    return view('jobs.create', [
        'categories' => collect(),
        'supplier' => null,
        'jobPostLimit' => 4,
        'postedJobsCount' => 0,
        'remainingPosts' => 4
    ]);
});

Route::get('/post-job', [JobController::class, 'create'])->name('jobs.create');

// Public job routes
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

// Job posting routes (no middleware - controller handles validation)

Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
Route::post('/jobs/preview', [JobController::class, 'preview'])->name('jobs.preview');

// Protected job routes (require authentication)
Route::middleware(['auth:web'])->group(function () {
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
    
    // My jobs (for employers)
    Route::get('/my-jobs', [JobController::class, 'myJobs'])->name('jobs.my-jobs');
    
    // Job applications management (for suppliers/companies)
    Route::get('/jobs/{job}/applications', [JobController::class, 'jobApplications'])->name('jobs.applications');
    Route::get('/applications/{application}', [JobController::class, 'viewApplication'])->name('jobs.application.view');
    Route::patch('/applications/{application}/status', [JobController::class, 'updateApplicationStatus'])->name('jobs.application.update-status');
    Route::get('/applications/{application}/download', [JobController::class, 'downloadResume'])->name('jobs.application.download');
});

// Job applications (for students) - temporarily without authentication for testing
Route::post('/jobs/{jobId}/apply', [JobController::class, 'apply'])->name('jobs.apply');

// My applications (for students) - keep authentication
Route::middleware(['auth:web,student'])->group(function () {
    Route::get('/my-applications', [JobController::class, 'myApplications'])->name('jobs.my-applications');
});
