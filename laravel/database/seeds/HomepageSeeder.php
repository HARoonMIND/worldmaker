<?php

use Illuminate\Database\Seeder;
use App\Models\HomepageContent;
use App\Models\HomepageCategory;
use App\Models\HomepageStat;

class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Hero Section Content
        $heroContent = [
            ['section_name' => 'hero', 'content_key' => 'main_title', 'content_value' => 'Find Your Dream Civil Engineering Job', 'content_type' => 'text', 'sort_order' => 1],
            ['section_name' => 'hero', 'content_key' => 'subtitle', 'content_value' => 'Connecting Talent with Opportunities in Construction Industry', 'content_type' => 'text', 'sort_order' => 2],
            ['section_name' => 'hero', 'content_key' => 'search_placeholder_job', 'content_value' => 'Job Title or Keywords', 'content_type' => 'text', 'sort_order' => 3],
            ['section_name' => 'hero', 'content_key' => 'search_placeholder_location', 'content_value' => 'Location', 'content_type' => 'text', 'sort_order' => 4],
            ['section_name' => 'hero', 'content_key' => 'search_button', 'content_value' => 'Search Jobs', 'content_type' => 'text', 'sort_order' => 5],
            ['section_name' => 'hero', 'content_key' => 'browse_all_text', 'content_value' => 'Browse All Jobs', 'content_type' => 'text', 'sort_order' => 6],
            ['section_name' => 'hero', 'content_key' => 'employers_text', 'content_value' => 'For Employers', 'content_type' => 'text', 'sort_order' => 7],
        ];

        // Category Section Content
        $categoryContent = [
            ['section_name' => 'category', 'content_key' => 'title', 'content_value' => 'Browse Jobs By Category', 'content_type' => 'text', 'sort_order' => 1],
            ['section_name' => 'category', 'content_key' => 'subtitle', 'content_value' => 'Find the perfect opportunity in your field of expertise', 'content_type' => 'text', 'sort_order' => 2],
        ];

        // Featured Jobs Section Content
        $featuredJobsContent = [
            ['section_name' => 'featured_jobs', 'content_key' => 'title', 'content_value' => 'Featured Job Openings', 'content_type' => 'text', 'sort_order' => 1],
            ['section_name' => 'featured_jobs', 'content_key' => 'subtitle', 'content_value' => 'Latest opportunities from top employers', 'content_type' => 'text', 'sort_order' => 2],
        ];

        // Contact Information
        $contactContent = [
            ['section_name' => 'contact', 'content_key' => 'email', 'content_value' => 'contact@worldmakers.in', 'content_type' => 'text', 'sort_order' => 1],
            ['section_name' => 'contact', 'content_key' => 'phone', 'content_value' => '+91 1234567890', 'content_type' => 'text', 'sort_order' => 2],
        ];

        // Insert all content
        DB::table('homepage_contents')->insert(array_merge($heroContent, $categoryContent, $featuredJobsContent, $contactContent));

        // Categories
        $categories = [
            ['title' => 'Contractors', 'description' => 'Find top contractor positions across major construction projects', 'icon_class' => 'fas fa-building', 'color' => '#e74c3c', 'sort_order' => 1],
            ['title' => 'Builders', 'description' => 'Explore opportunities with leading building companies', 'icon_class' => 'fas fa-hammer', 'color' => '#3498db', 'sort_order' => 2],
            ['title' => 'Valuers', 'description' => 'Join property valuation and assessment teams', 'icon_class' => 'fas fa-balance-scale', 'color' => '#2ecc71', 'sort_order' => 3],
            ['title' => 'Designers & Planners', 'description' => 'Creative roles in architectural design and urban planning', 'icon_class' => 'fas fa-drafting-compass', 'color' => '#f39c12', 'sort_order' => 4],
            ['title' => 'Tender', 'description' => 'Tendering and procurement specialist positions', 'icon_class' => 'fas fa-gavel', 'color' => '#9b59b6', 'sort_order' => 5],
            ['title' => 'Property Dealers', 'description' => 'Real estate and property management opportunities', 'icon_class' => 'fas fa-home', 'color' => '#1abc9c', 'sort_order' => 6],
            ['title' => 'Other Companies', 'description' => 'Diverse opportunities in related industries', 'icon_class' => 'fas fa-industry', 'color' => '#e67e22', 'sort_order' => 7],
            ['title' => 'Other', 'description' => 'Additional civil engineering opportunities', 'icon_class' => 'fas fa-recycle', 'color' => '#16a085', 'sort_order' => 8],
        ];

        DB::table('homepage_categories')->insert($categories);

        // Stats
        $stats = [
            ['title' => 'Jobs Posted', 'number' => '5000+', 'sort_order' => 1],
            ['title' => 'Companies', 'number' => '2500+', 'sort_order' => 2],
            ['title' => 'Candidates', 'number' => '10000+', 'sort_order' => 3],
            ['title' => 'Jobs Filled', 'number' => '3000+', 'sort_order' => 4],
        ];

        DB::table('homepage_stats')->insert($stats);
    }
}
