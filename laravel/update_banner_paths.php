<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Banner;

// Update all banners with local paths
$bannerUpdates = [
    [
        'title' => 'Find Your Dream Civil Engineering Job',
        'image_path' => '/laravel/storage/app/public/banners/banner-1.jpg',
    ],
    [
        'title' => 'Top Construction Companies Hiring Now',
        'image_path' => '/laravel/storage/app/public/banners/banner-2.jpg',
    ],
    [
        'title' => 'Material Suppliers & Contractors',
        'image_path' => '/laravel/storage/app/public/banners/banner-3.jpg',
    ],
    [
        'title' => 'Career Growth in Civil Engineering',
        'image_path' => '/laravel/storage/app/public/banners/banner-4.jpg',
    ],
];

foreach ($bannerUpdates as $update) {
    $banner = Banner::where('title', $update['title'])->first();
    if ($banner) {
        $banner->image_path = $update['image_path'];
        $banner->save();
        echo "Updated: {$banner->title} -> {$banner->image_path}\n";
    } else {
        echo "Not found: {$update['title']}\n";
    }
}

echo "\nBanner paths updated successfully.\n";
