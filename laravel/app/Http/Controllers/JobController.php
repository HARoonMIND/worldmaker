<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\SupplierCategory;
use App\Models\Supplier;
use App\Models\StudentProfile;
use App\Models\CurrentSubscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class JobController extends Controller
{
    protected $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Display a listing of jobs
     */
    public function index(Request $request)
    {
        try {
            $query = Job::with(['supplierCategory', 'supplier'])
                ->active()
                ->published()
                ->latest('published_at');

            // Filter by category
            if ($request->filled('category')) {
                $query->where('supplier_category_id', $request->category);
            }

            // Filter by job type
            if ($request->filled('type')) {
                $query->where('job_type', $request->type);
            }

            // Filter by location
            if ($request->filled('location')) {
                $query->where('location', 'like', '%' . $request->location . '%');
            }

            // Search by keyword
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('company_name', 'like', '%' . $search . '%');
                });
            }

            $jobs = $query->paginate(10);
            $categories = SupplierCategory::where('is_active', true)->orderBy('sort_order')->get();

            return view('jobs.index', compact('jobs', 'categories'));
        } catch (\Exception $e) {
            // Fallback for any database issues
            return view('jobs.index', [
                'jobs' => collect(), // Empty collection
                'categories' => collect(), // Empty collection
                'error' => 'Unable to load jobs at this time. Please try again later.'
            ]);
        }
    }

    /**
     * Show the form for creating a new job
     */
    public function create()
    {
        try {
            // Determine user type and fetch appropriate categories
            $userType = Auth::check() ? Auth::user()->type : 'supplier';
            $jobPosterType = $userType === 'company' ? 'company' : 'supplier';

            // Get categories based on user type
            if ($jobPosterType === 'company') {
                // For companies, use SupplierCategory as categories (same categories apply)
                $categories = SupplierCategory::where('is_active', true)->orderBy('sort_order')->get();
                // For company type categories, use empty collection since CompanyCategory model doesn't exist
                $typeCategories = collect();
            } else {
                $categories = SupplierCategory::where('is_active', true)->orderBy('sort_order')->get();
                $typeCategories = Supplier::where('is_active', true)->orderBy('name')->get();
            }

            // Get user's job posting limit
            $jobPostLimit = 4; // Default limit
            $postedJobsCount = Job::where('user_id', Auth::id())->count();
            $remainingPosts = max(0, $jobPostLimit - $postedJobsCount);

            return view('jobs.create', compact('categories', 'typeCategories', 'jobPosterType', 'jobPostLimit', 'postedJobsCount', 'remainingPosts'));
        } catch (\Exception $e) {
            // Fallback if database fails
            return view('jobs.create', [
                'categories' => collect(),
                'typeCategories' => collect(),
                'jobPosterType' => 'supplier',
                'jobPostLimit' => 4,
                'postedJobsCount' => 0,
                'remainingPosts' => 4
            ]);
        }
    }

    /**
     * Store a newly created job
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'job_type' => 'required|array|min:1',
            'job_type.*' => 'required|in:full-time,part-time,contract,internship,freelance',
            'job_poster_type' => 'required|in:supplier,company',
            'category_id' => 'required|integer|min:1',
            'type_category_id' => 'required|array|min:1',
            'type_category_id.*' => 'required',
            'description' => 'required|string',
            'application_email' => 'required_without:application_url|nullable|email|max:255',
            'application_url' => 'required_without:application_email|nullable|url|max:255',
            'salary' => 'nullable|numeric|min:0',
            'salary_currency' => 'nullable|string|max:3',
            'company_name' => 'required|string|max:255',
            'company_website' => 'nullable|url|max:255',
            'company_tagline' => 'nullable|string|max:255',
            'company_video' => 'nullable|url|max:255',
            'company_twitter' => 'nullable|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'terms' => 'required|accepted',
        ]);

        try {
            $job = new Job();
            $job->title = $validated['title'];
            $job->location = $validated['location'];
            $job->job_type = json_encode($validated['job_type']);
            $job->job_poster_type = $validated['job_poster_type'];
            $job->category_id = $validated['category_id'];
            $job->type_category_id = json_encode($validated['type_category_id']);
            $job->description = $validated['description'];
            $job->application_email = $validated['application_email'];
            $job->application_url = $validated['application_url'];

            if ($request->filled('salary')) {
                $job->salary_min = $validated['salary'];
                $job->salary_max = $validated['salary'];
            }
            $job->salary_currency = $validated['salary_currency'] ?? 'INR';
            $job->salary_period = 'yearly';

            $job->company_name = $validated['company_name'];
            $job->company_website = $validated['company_website'];
            $job->company_tagline = $validated['company_tagline'];
            $job->company_video_url = $validated['company_video'];
            $job->company_twitter = $validated['company_twitter'];

            // Handle logo upload
            if ($request->hasFile('company_logo')) {
                $logo = $request->file('company_logo');
                $logoName = Str::slug($job->company_name) . '-' . time() . '.' . $logo->getClientOriginalExtension();
                $logoPath = $logo->storeAs('company-logos', $logoName, 'public');
                $job->company_logo = $logoPath;
            }

            // Set relationships
            $job->user_id = Auth::id();
            $job->published_at = now();
            $job->is_active = true;
            $job->application_limit = 5000;
            $job->closing_date = now()->addMonths(6)->toDateString();

            $job->save();

            return redirect()->route('jobs.show', $job)
                ->with('success', 'Job posted successfully!');

        } catch (\Exception $e) {
            \Log::error('Job creation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to post job: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified job
     */
    public function show($id)
    {
        try {
            $job = Job::find($id);
            
            if (!$job) {
                abort(404, 'Job not found');
            }

            if (!$job->is_active) {
                abort(404, 'Job is not active');
            }

            // Load relationships if they exist
            try {
                $job->load(['supplierCategory', 'supplier']);
            } catch (\Exception $e) {
                // Relationships don't exist, continue without them
            }

            // Check if user has already applied
            $hasApplied = false;
            $userApplication = null;
            $user = $this->getAuthenticatedUser();
            if ($user) {
                try {
                    $userApplication = JobApplication::where('job_id', $job->id)
                        ->where('user_id', $user->id)
                        ->first();
                    $hasApplied = !is_null($userApplication);
                } catch (\Exception $e) {
                    // JobApplication table might not exist
                }
            }

            // Get student's application limits from active subscription
            $applicationLimit = 10;
            $userApplicationCount = 0;
            if ($user) {
                try {
                    $subscription = CurrentSubscription::where('user_id', $user->id)
                        ->active()
                        ->first();

                    if ($subscription) {
                        $applicationLimit = $subscription->job_applications_limit;
                        $userApplicationCount = $subscription->job_applications_used;
                    } else {
                        $userApplicationCount = JobApplication::where('user_id', $user->id)->count();
                    }
                } catch (\Exception $e) {
                    // Subscription table might not exist, fall back to counting applications
                    try {
                        $userApplicationCount = JobApplication::where('user_id', $user->id)->count();
                    } catch (\Exception $e2) {
                        // JobApplication table might not exist
                    }
                }
            }
            $remainingApplications = max(0, $applicationLimit - $userApplicationCount);
            $currentUser = $user;

            return view('home.job-detail', compact('job', 'hasApplied', 'userApplication', 'applicationLimit', 'userApplicationCount', 'remainingApplications', 'currentUser'));
            
        } catch (\Exception $e) {
            \Log::error('Error showing job: ' . $e->getMessage());
            abort(404, 'Job not found');
        }
    }

    /**
     * Show the form for editing the specified job
     */
    public function edit(Job $job)
    {
        $this->authorizeJob($job);

        $categories = SupplierCategory::where('is_active', true)->orderBy('sort_order')->get();
        $supplier = Auth::guard('supplier')->user();

        return view('jobs.edit', compact('job', 'categories', 'supplier'));
    }

    /**
     * Update the specified job
     */
    public function update(Request $request, Job $job)
    {
        $this->authorizeJob($job);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'job_type' => 'required|in:full_time,part_time,contract,internship,freelance',
            'supplier_category_id' => 'required|exists:supplier_categories,id',
            'description' => 'required|string',
            'application_email' => 'required_without:application_url|nullable|email|max:255',
            'application_url' => 'required_without:application_email|nullable|url|max:255',
            'salary' => 'nullable|numeric|min:0',
            'salary_currency' => 'nullable|string|max:3',
            'company_name' => 'required|string|max:255',
            'company_website' => 'nullable|url|max:255',
            'company_tagline' => 'nullable|string|max:255',
            'company_video' => 'nullable|url|max:255',
            'company_twitter' => 'nullable|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'is_active' => 'boolean',
        ]);

        DB::beginTransaction();

        try {
            $job->title = $validated['title'];
            $job->location = $validated['location'];
            $job->job_type = $validated['job_type'];
            $job->supplier_category_id = $validated['supplier_category_id'];
            $job->description = $validated['description'];
            $job->application_email = $validated['application_email'];
            $job->application_url = $validated['application_url'];

            if ($request->filled('salary')) {
                $job->salary_min = $validated['salary'];
                $job->salary_max = $validated['salary'];
            }
            $job->salary_currency = $validated['salary_currency'] ?? $job->salary_currency;

            $job->company_name = $validated['company_name'];
            $job->company_website = $validated['company_website'];
            $job->company_tagline = $validated['company_tagline'];
            $job->company_video_url = $validated['company_video'];
            $job->company_twitter = $validated['company_twitter'];

            // Handle logo upload
            if ($request->hasFile('company_logo')) {
                // Delete old logo
                if ($job->company_logo && Storage::disk('public')->exists($job->company_logo)) {
                    Storage::disk('public')->delete($job->company_logo);
                }

                $logo = $request->file('company_logo');
                $logoName = Str::slug($job->company_name) . '-' . time() . '.' . $logo->getClientOriginalExtension();
                $logoPath = $logo->storeAs('company-logos', $logoName, 'public');
                $job->company_logo = $logoPath;
            }

            $job->is_active = $request->boolean('is_active', true);
            $job->save();

            DB::commit();

            return redirect()->route('jobs.show', $job)
                ->with('success', 'Job updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update job. Please try again.')->withInput();
        }
    }

    /**
     * Remove the specified job
     */
    public function destroy(Job $job)
    {
        $this->authorizeJob($job);

        // Delete logo if exists
        if ($job->company_logo && Storage::disk('public')->exists($job->company_logo)) {
            Storage::disk('public')->delete($job->company_logo);
        }

        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'Job deleted successfully!');
    }

    /**
     * Show preview of job before posting
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'job_type' => 'required|in:full_time,part_time,contract,internship,freelance',
            'supplier_category_id' => 'required|exists:supplier_categories,id',
            'description' => 'required|string',
            'application_email' => 'required_without:application_url|nullable|email|max:255',
            'salary' => 'nullable|numeric|min:0',
            'salary_currency' => 'nullable|string|max:3',
            'company_name' => 'required|string|max:255',
            'company_website' => 'nullable|url|max:255',
            'company_tagline' => 'nullable|string|max:255',
        ]);

        $category = SupplierCategory::find($validated['supplier_category_id']);

        // Create a temporary job object for preview
        $job = new Job($validated);
        $job->supplierCategory = $category;
        $job->salary_min = $validated['salary'] ?? null;
        $job->salary_max = $validated['salary'] ?? null;
        $job->salary_currency = $validated['salary_currency'] ?? 'INR';
        $job->published_at = now();

        return view('jobs.preview', compact('job'));
    }

    /**
     * Apply for a job
     */
    public function apply(Request $request, $jobId)
    {
        $isAjax = $request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest';

        $job = Job::find($jobId);
        if (!$job) {
            if ($isAjax) return response()->json(['success' => false, 'message' => 'Job not found.'], 404);
            return back()->with('error', 'Job not found.');
        }

        if (!$job->isOpenForApplications()) {
            if ($isAjax) return response()->json(['success' => false, 'message' => 'This job is no longer accepting applications.'], 422);
            return back()->with('error', 'This job is no longer accepting applications.');
        }

        // Get authenticated user from any guard
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            if ($isAjax) return response()->json(['success' => false, 'message' => 'You must be logged in to apply for this job.'], 401);
            return back()->with('error', 'You must be logged in to apply for this job.');
        }

        // Check if user has already applied
        $existingApplication = JobApplication::where('job_id', $job->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingApplication) {
            if ($isAjax) return response()->json(['success' => false, 'message' => 'You have already applied for this job.'], 422);
            return back()->with('error', 'You have already applied for this job.');
        }

        // Check subscription quota for job applications
        if (!$this->subscriptionService->canApplyForJob($user)) {
            if ($isAjax) return response()->json(['success' => false, 'message' => 'You have reached your job application limit. Please upgrade your subscription.'], 422);
            return back()->with('error', 'You have reached your job application limit. Please upgrade your subscription to apply for more jobs.');
        }

        // Validate the request
        try {
            $validationRules = [
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'message' => 'required|string|max:5000',
                'terms' => 'required|accepted',
            ];
            
            // CV is required only if user doesn't have an existing resume
            $studentProfile = StudentProfile::where('user_id', $user->id)->first();
            if (!$studentProfile || !$studentProfile->resume) {
                $validationRules['cv'] = 'required|file|mimes:pdf,doc,docx|max:5120';
            } else {
                $validationRules['cv'] = 'nullable|file|mimes:pdf,doc,docx|max:5120';
            }
            
            $validated = $request->validate($validationRules);
            \Log::info('Validation passed for user: ' . $user->id . ' job: ' . $job->id);
            \Log::info('Validated data: ' . json_encode($validated));
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed: ' . json_encode($e->errors()));
            if ($isAjax) {
                return response()->json(['success' => false, 'message' => 'Validation failed: ' . implode(', ', $e->errors()->all())], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();

        try {
            $application = new JobApplication();
            $application->job_id = $job->id;
            $application->user_id = $user->id;
            $application->job_post_user_id = $job->user_id;

            // Get student profile if exists
            $studentProfile = StudentProfile::where('user_id', $user->id)->first();
            if ($studentProfile) {
                $application->student_profile_id = $studentProfile->id;
            }

            // Store form data
            $application->full_name = $validated['full_name'];
            $application->email = $validated['email'];
            $application->cover_letter = $validated['message'];
            $application->applied_at = now();
            $application->status = 'pending';

            // Handle CV/resume upload
            if ($request->hasFile('cv')) {
                $cv = $request->file('cv');
                $cvName = 'cv-' . $user->id . '-' . $job->id . '-' . time() . '.' . $cv->getClientOriginalExtension();
                $cvPath = $cv->storeAs('resumes', $cvName, 'public');
                $application->resume_path = $cvPath;
            } elseif ($studentProfile && $studentProfile->resume) {
                $application->resume_path = $studentProfile->resume;
            }

            \Log::info('Saving application: ' . json_encode($application->toArray()));
            $saved = $application->save();
            \Log::info('Save result: ' . ($saved ? 'SUCCESS' : 'FAILED') . ' ID: ' . $application->id);

            // Use subscription quota
            $this->subscriptionService->useJobApplication($user, $job->id);

            DB::commit();

            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => 'Application submitted successfully! You will be notified when the employer reviews your application.'
                ]);
            }

            return redirect()->back()
                ->with('success', 'Application submitted successfully! You will be notified when the employer reviews your application.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Job application failed: ' . $e->getMessage());
            \Log::error('Trace: ' . $e->getTraceAsString());
            
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to submit application: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Failed to submit application. Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Get my posted jobs (for suppliers/companies)
     */
    public function myJobs()
    {
        $jobs = Job::with(['applications', 'supplierCategory'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('jobs.my-jobs', compact('jobs'));
    }

    /**
     * Get my applications (for students)
     */
    public function myApplications()
    {
        $user = $this->getAuthenticatedUser();
        if (!$user) {
            return redirect('/login')->with('error', 'Please login to view your applications.');
        }

        $applications = JobApplication::with(['job', 'job.supplierCategory'])
            ->where('user_id', $user->id)
            ->latest('applied_at')
            ->paginate(10);

        return view('jobs.my-applications', compact('applications'));
    }

    /**
     * View applications for a specific job (for suppliers/companies)
     */
    public function jobApplications(Job $job)
    {
        $this->authorizeJob($job);

        $applications = JobApplication::with(['user', 'studentProfile'])
            ->where('job_id', $job->id)
            ->latest('applied_at')
            ->paginate(15);

        return view('jobs.applications', compact('job', 'applications'));
    }

    /**
     * Update application status (approve/reject) with reason
     */
    public function updateApplicationStatus(Request $request, JobApplication $application)
    {
        $job = $application->job;
        $this->authorizeJob($job);

        $validated = $request->validate([
            'status' => 'required|in:pending,reviewing,shortlisted,rejected,hired',
            'admin_notes' => 'nullable|string|max:5000',
        ]);

        $application->status = $validated['status'];
        $application->admin_notes = $validated['admin_notes'];
        $application->reviewed_at = now();
        $application->save();

        $statusLabel = match($validated['status']) {
            'pending' => 'Pending',
            'reviewing' => 'Under Review',
            'shortlisted' => 'Shortlisted',
            'rejected' => 'Rejected',
            'hired' => 'Hired',
            default => 'Updated',
        };

        return back()->with('success', 'Application status updated to: ' . $statusLabel);
    }

    /**
     * View single application detail
     */
    public function viewApplication(JobApplication $application)
    {
        $job = $application->job;
        $this->authorizeJob($job);

        return view('jobs.application-detail', compact('application', 'job'));
    }

    /**
     * Download resume/CV file
     */
    public function downloadResume(JobApplication $application)
    {
        $job = $application->job;
        $this->authorizeJob($job);

        if (!$application->resume_path) {
            return back()->with('error', 'No resume file available.');
        }

        $path = storage_path('app/private/' . $application->resume_path);
        if (!file_exists($path)) {
            return back()->with('error', 'Resume file not found.');
        }

        return response()->download($path);
    }

    /**
     * Get authenticated user from any guard
     */
    private function getAuthenticatedUser()
    {
        // Try different guards to get the user
        if (Auth::guard('student')->check()) {
            return Auth::guard('student')->user();
        } elseif (Auth::guard('web')->check()) {
            return Auth::guard('web')->user();
        } elseif (Auth::guard('main')->check()) {
            return Auth::guard('main')->user();
        } elseif (Auth::guard('supplier')->check()) {
            return Auth::guard('supplier')->user();
        } elseif (Auth::check()) {
            return Auth::user();
        }
        
        return null;
    }

    /**
     * Authorize job access (owner, admin, company, supplier can edit/delete)
     */
    private function authorizeJob(Job $job)
    {
        $user = $this->getAuthenticatedUser();
        if (!$user || ($job->user_id !== $user->id && !in_array($user->type, ['admin', 'company', 'supplier']))) {
            abort(403, 'Unauthorized action.');
        }
    }
}
