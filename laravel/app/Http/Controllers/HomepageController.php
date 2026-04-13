<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomepageContent;
use App\Models\HomepageCategory;
use App\Models\HomepageStat;
use App\Models\Job;
use App\Models\Banner;

class HomepageController extends Controller
{
    /**
     * Display homepage with dynamic content
     */
    public function index()
    {
        // Get hero section content
        $heroContent = HomepageContent::where('section_name', 'hero')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->pluck('content_value', 'content_key')
            ->toArray();

        // Get category section content
        $categoryContent = HomepageContent::where('section_name', 'category')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->pluck('content_value', 'content_key')
            ->toArray();

        // Get featured jobs content
        $featuredJobsContent = HomepageContent::where('section_name', 'featured_jobs')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->pluck('content_value', 'content_key')
            ->toArray();

        // Get categories
        $categories = HomepageCategory::where('is_active', 1)->orderBy('sort_order', 'asc')->get();

        // Get stats
        $stats = HomepageStat::where('is_active', 1)->orderBy('sort_order', 'asc')->get();

        // Get featured jobs from job_listings table (latest 4 active published jobs)
        $featuredJobs = Job::with(['supplierCategory'])
            ->active()
            ->published()
            ->latest('published_at')
            ->take(4)
            ->get();

        // Get active banners
        $activeBanners = Banner::active()->ordered()->get();

        // Get contact info
        $contactInfo = HomepageContent::where('section_name', 'contact')
            ->where('is_active', 1)
            ->pluck('content_value', 'content_key')
            ->toArray();

        // Set default values if not found in database
        $heroContent = array_merge([
            'main_title' => 'Find Your Dream Civil Engineering Job',
            'subtitle' => 'Connecting Talent with Opportunities in Construction Industry',
            'search_placeholder_job' => 'Job Title or Keywords',
            'search_placeholder_location' => 'Location',
            'search_button' => 'Search Jobs',
            'browse_all_text' => 'Browse All Jobs',
            'employers_text' => 'For Employers'
        ], $heroContent);

        $categoryContent = array_merge([
            'title' => 'Browse Jobs By Category',
            'subtitle' => 'Find the perfect opportunity in your field of expertise'
        ], $categoryContent);

        $featuredJobsContent = array_merge([
            'title' => 'Featured Job Openings',
            'subtitle' => 'Latest opportunities from top employers'
        ], $featuredJobsContent);

        $contactInfo = array_merge([
            'email' => 'contact@worldmakers.in',
            'phone' => '+91 1234567890'
        ], $contactInfo);

        return view('home.home', compact(
            'heroContent',
            'categoryContent',
            'featuredJobsContent',
            'categories',
            'stats',
            'contactInfo',
            'featuredJobs',
            'activeBanners'
        ));
    }

    /**
     * Admin: Show homepage content management
     */
    public function adminIndex()
    {
        $contents = HomepageContent::orderBy('section_name')->orderBy('sort_order')->get();
        $categories = HomepageCategory::orderBy('sort_order')->get();
        $stats = HomepageStat::orderBy('sort_order')->get();

        return view('admin.homepage.index', compact('contents', 'categories', 'stats'));
    }

    /**
     * Admin: Store homepage content
     */
    public function storeContent(Request $request)
    {
        $this->validate($request, [
            'section_name' => 'required',
            'content_key' => 'required',
            'content_value' => 'required',
            'content_type' => 'required|in:text,number,html,boolean'
        ]);

        HomepageContent::create($request->all());

        return redirect()->back()->with('success', 'Content added successfully');
    }

    /**
     * Admin: Update homepage content
     */
    public function updateContent(Request $request, $id)
    {
        $this->validate($request, [
            'content_value' => 'required',
            'content_type' => 'required|in:text,number,html,boolean'
        ]);

        $content = HomepageContent::findOrFail($id);
        $content->update($request->all());

        return redirect()->back()->with('success', 'Content updated successfully');
    }

    /**
     * Admin: Store category
     */
    public function storeCategory(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'description' => 'required',
            'icon_class' => 'required',
            'color' => 'required'
        ]);

        HomepageCategory::create($request->all());

        return redirect()->back()->with('success', 'Category added successfully');
    }

    /**
     * Admin: Update category
     */
    public function updateCategory(Request $request, $id)
    {
        $category = HomepageCategory::findOrFail($id);
        $category->update($request->all());

        return redirect()->back()->with('success', 'Category updated successfully');
    }

    /**
     * Admin: Store stat
     */
    public function storeStat(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'number' => 'required'
        ]);

        HomepageStat::create($request->all());

        return redirect()->back()->with('success', 'Stat added successfully');
    }

    /**
     * Admin: Update stat
     */
    public function updateStat(Request $request, $id)
    {
        $stat = HomepageStat::findOrFail($id);
        $stat->update($request->all());

        return redirect()->back()->with('success', 'Stat updated successfully');
    }

    /**
     * Admin: Delete content
     */
    public function deleteContent($id)
    {
        $content = HomepageContent::findOrFail($id);
        $content->delete();

        return redirect()->back()->with('success', 'Content deleted successfully');
    }

    /**
     * Admin: Delete category
     */
    public function deleteCategory($id)
    {
        $category = HomepageCategory::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully');
    }

    /**
     * Admin: Delete stat
     */
    public function deleteStat($id)
    {
        $stat = HomepageStat::findOrFail($id);
        $stat->delete();

        return redirect()->back()->with('success', 'Stat deleted successfully');
    }

    /**
     * Job Main page - alternative job listings view
     */
    public function jobMain(Request $request)
    {
        $query = Job::with(['supplierCategory'])
            ->active()
            ->published()
            ->latest('published_at');

        // Filter by category
        if ($request->filled('category')) {
            $query->whereIn('supplier_category_id', (array)$request->category);
        }

        // Filter by job type
        if ($request->filled('type')) {
            $query->whereIn('job_type', (array)$request->type);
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

        $jobs = $query->paginate(15);

        // Get categories for filter
        $categories = HomepageCategory::where('is_active', 1)->orderBy('sort_order', 'asc')->get();

        return view('home.jobs', compact('jobs', 'categories'));
    }

    /**
     * Browse all jobs - LinkedIn style job listings
     */
    public function browseJobs(Request $request)
    {
        $query = Job::with(['supplierCategory'])
            ->active()
            ->published()
            ->latest('published_at');

        // Filter by category
        if ($request->filled('category')) {
            $query->whereIn('supplier_category_id', (array)$request->category);
        }

        // Filter by job type
        if ($request->filled('type')) {
            $query->whereIn('job_type', (array)$request->type);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by date posted
        if ($request->filled('date')) {
            switch ($request->date) {
                case '24h':
                    $query->where('published_at', '>=', now()->subDay());
                    break;
                case '3d':
                    $query->where('published_at', '>=', now()->subDays(3));
                    break;
                case '7d':
                    $query->where('published_at', '>=', now()->subDays(7));
                    break;
            }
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

        $jobs = $query->paginate(15);
        
        // Get first job as selected for desktop view
        $selectedJob = $jobs->first();

        // Get categories for filter
        $categories = HomepageCategory::where('is_active', 1)->orderBy('sort_order', 'asc')->get();

        return view('home.jobs', compact('jobs', 'categories', 'selectedJob'));
    }

    /**
     * Show job detail page for frontend
     */
    public function showJobDetail($job)
    {
        $job = Job::with(['supplierCategory'])
            ->active()
            ->published()
            ->findOrFail($job);

        // Check if user has already applied (for logged in students)
        $hasApplied = false;
        $userApplication = null;
        $userApplicationCount = 0;
        $applicationLimit = 10;

        if (auth()->check()) {
            $userApplication = \App\Models\JobApplication::where('job_id', $job->id)
                ->where('user_id', auth()->id())
                ->first();
            $hasApplied = !is_null($userApplication);
            $userApplicationCount = \App\Models\JobApplication::where('user_id', auth()->id())->count();
            $applicationLimit = auth()->user()->job_application_limit ?? 10;
        }

        return view('home.job-detail', compact(
            'job',
            'hasApplied',
            'userApplication',
            'userApplicationCount',
            'applicationLimit'
        ));
    }
}
