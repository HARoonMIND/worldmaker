<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['id' => 1, 'name' => 'Other Companies', 'icon' => 'bi-buildings', 'sort_order' => 1],
            ['id' => 2, 'name' => 'Contractors', 'icon' => 'bi-person-badge', 'sort_order' => 2],
            ['id' => 3, 'name' => 'Builders', 'icon' => 'bi-hammer', 'sort_order' => 3],
            ['id' => 4, 'name' => 'Valuers', 'icon' => 'bi-clipboard-check', 'sort_order' => 4],
            ['id' => 5, 'name' => 'Designers & Planners', 'icon' => 'bi-pencil-square', 'sort_order' => 5],
            ['id' => 6, 'name' => 'Tender', 'icon' => 'bi-file-earmark-text', 'sort_order' => 6],
            ['id' => 7, 'name' => 'Property Dealers', 'icon' => 'bi-house-door', 'sort_order' => 7],
            ['id' => 8, 'name' => 'Other', 'icon' => 'bi-three-dots', 'sort_order' => 8],
        ];

        foreach ($categories as $category) {
            DB::table('company_categories')->updateOrInsert(
                ['id' => $category['id']],
                [
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
