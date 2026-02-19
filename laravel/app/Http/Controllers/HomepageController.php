<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomepageContent;
use App\Models\HomepageCategory;
use App\Models\HomepageStat;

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

        return view('home.home_dynamic', compact(
            'heroContent',
            'categoryContent',
            'featuredJobsContent',
            'categories',
            'stats',
            'contactInfo'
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
}
