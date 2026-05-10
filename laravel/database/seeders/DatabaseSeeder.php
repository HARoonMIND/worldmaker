<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            BlogSampleDataSeeder::class,
            SupplierCategorySeeder::class,
            SupplierCategoriesSeeder::class,
            SupplierSeeder::class,
            CompanyCategoriesSeeder::class,
            BannerSeeder::class,
        ]);
    }
}
