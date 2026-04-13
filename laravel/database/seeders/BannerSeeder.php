<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Find Your Dream Civil Engineering Job',
                'caption' => 'Explore thousands of opportunities in construction, infrastructure, and more',
                'image_path' => '/laravel/storage/app/public/banners/banner-1.jpg',
                'link_url' => '/browse-jobs',
                'link_target' => '_self',
                'priority' => 1,
                'is_enabled' => true,
                'from_date' => null,
                'to_date' => null,
            ],
            [
                'title' => 'Top Construction Companies Hiring Now',
                'caption' => 'Connect with leading employers in the civil engineering industry',
                'image_path' => '/laravel/storage/app/public/banners/banner-2.jpg',
                'link_url' => '/browse-jobs',
                'link_target' => '_self',
                'priority' => 2,
                'is_enabled' => true,
                'from_date' => null,
                'to_date' => null,
            ],
            [
                'title' => 'Material Suppliers & Contractors',
                'caption' => 'Find trusted suppliers and contractors for your projects',
                'image_path' => '/laravel/storage/app/public/banners/banner-3.jpg',
                'link_url' => '/suppliers',
                'link_target' => '_self',
                'priority' => 3,
                'is_enabled' => true,
                'from_date' => null,
                'to_date' => null,
            ],
            [
                'title' => 'Career Growth in Civil Engineering',
                'caption' => 'Build your career with world-class projects and opportunities',
                'image_path' => '/laravel/storage/app/public/banners/banner-4.jpg',
                'link_url' => '/browse-jobs',
                'link_target' => '_self',
                'priority' => 4,
                'is_enabled' => true,
                'from_date' => null,
                'to_date' => null,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['title' => $banner['title']],
                $banner
            );
        }
    }
}
