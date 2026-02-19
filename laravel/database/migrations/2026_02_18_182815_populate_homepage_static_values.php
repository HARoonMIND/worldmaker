<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Carbon\Carbon;

class PopulateHomepageStaticValues extends Migration
{
    /**
     * Run the migrations.
     *
     * @ret qurn void
     */
    public function up()
    {
        // Populate homepage contents table with default values
        DB::table('homepage_contents')->insert([
            // Hero section content
            [
                'section_name' => 'hero',
                'content_key' => 'main_title',
                'content_value' => 'Find Your Dream Civil Engineering Job',
                'content_type' => 'text',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'hero',
                'content_key' => 'subtitle',
                'content_value' => 'Connecting Talent with Opportunities in Construction Industry',
                'content_type' => 'text',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'hero',
                'content_key' => 'search_placeholder_job',
                'content_value' => 'Job Title or Keywords',
                'content_type' => 'text',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'hero',
                'content_key' => 'search_placeholder_location',
                'content_value' => 'Location',
                'content_type' => 'text',
                'sort_order' => 4,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'hero',
                'content_key' => 'search_button',
                'content_value' => 'Search Jobs',
                'content_type' => 'text',
                'sort_order' => 5,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'hero',
                'content_key' => 'browse_all_text',
                'content_value' => 'Browse All Jobs',
                'content_type' => 'text',
                'sort_order' => 6,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'hero',
                'content_key' => 'employers_text',
                'content_value' => 'For Employers',
                'content_type' => 'text',
                'sort_order' => 7,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],

            // Category section content
            [
                'section_name' => 'category',
                'content_key' => 'title',
                'content_value' => 'Browse Jobs By Category',
                'content_type' => 'text',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'category',
                'content_key' => 'subtitle',
                'content_value' => 'Find the perfect opportunity in your field of expertise',
                'content_type' => 'text',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],

            // Featured jobs section content
            [
                'section_name' => 'featured_jobs',
                'content_key' => 'title',
                'content_value' => 'Featured Job Openings',
                'content_type' => 'text',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'featured_jobs',
                'content_key' => 'subtitle',
                'content_value' => 'Latest opportunities from top employers',
                'content_type' => 'text',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],

            // Contact section content
            [
                'section_name' => 'contact',
                'content_key' => 'email',
                'content_value' => 'contact@worldmakers.in',
                'content_type' => 'text',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'section_name' => 'contact',
                'content_key' => 'phone',
                'content_value' => '+91 1234567890',
                'content_type' => 'text',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);

        // Populate homepage stats table with sample data
        DB::table('homepage_stats')->insert([
            [
                'title' => 'Jobs Posted',
                'number' => '1500+',
                'description' => 'Active job listings',
                'icon_class' => 'fas fa-briefcase',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Companies',
                'number' => '500+',
                'description' => 'Trusted employers',
                'icon_class' => 'fas fa-building',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Candidates',
                'number' => '10000+',
                'description' => 'Registered professionals',
                'icon_class' => 'fas fa-users',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Placements',
                'number' => '2000+',
                'description' => 'Successful placements',
                'icon_class' => 'fas fa-check-circle',
                'sort_order' => 4,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);

        // Populate homepage categories table with sample data
        DB::table('homepage_categories')->insert([
            [
                'title' => 'Civil Engineering',
                'description' => 'Design, construction, and maintenance of infrastructure projects',
                'icon_class' => 'fas fa-hard-hat',
                'color' => '#007bff',
                'link_url' => '/jobs/civil-engineering',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Architecture',
                'description' => 'Building design and planning services',
                'icon_class' => 'fas fa-drafting-compass',
                'color' => '#28a745',
                'link_url' => '/jobs/architecture',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Project Management',
                'description' => 'Construction project coordination and oversight',
                'icon_class' => 'fas fa-tasks',
                'color' => '#ffc107',
                'link_url' => '/jobs/project-management',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Surveying',
                'description' => 'Land surveying and measurement services',
                'icon_class' => 'fas fa-map',
                'color' => '#dc3545',
                'link_url' => '/jobs/surveying',
                'sort_order' => 4,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Structural Engineering',
                'description' => 'Structural analysis and design services',
                'icon_class' => 'fas fa-ruler-combined',
                'color' => '#6f42c1',
                'link_url' => '/jobs/structural-engineering',
                'sort_order' => 5,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'title' => 'Quality Control',
                'description' => 'Construction quality assurance and testing',
                'icon_class' => 'fas fa-clipboard-check',
                'color' => '#17a2b8',
                'link_url' => '/jobs/quality-control',
                'sort_order' => 6,
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('homepage_contents')->delete();
        DB::table('homepage_stats')->delete();
        DB::table('homepage_categories')->delete();
    }
}
