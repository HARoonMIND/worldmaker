<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['id' => 1, 'name' => 'Machinery / Tools', 'icon' => 'bi-tools', 'sort_order' => 1],
            ['id' => 2, 'name' => 'Tiles', 'icon' => 'bi-grid-3x3', 'sort_order' => 2],
            ['id' => 3, 'name' => 'Plumbing Accessories', 'icon' => 'bi-wrench', 'sort_order' => 3],
            ['id' => 4, 'name' => 'Water Tank & Pipes', 'icon' => 'bi-droplet', 'sort_order' => 4],
            ['id' => 5, 'name' => 'Electric Fitting', 'icon' => 'bi-plug', 'sort_order' => 5],
            ['id' => 6, 'name' => 'Electronics', 'icon' => 'bi-tv', 'sort_order' => 6],
            ['id' => 7, 'name' => 'Building Materials', 'icon' => 'bi-bricks', 'sort_order' => 7],
            ['id' => 8, 'name' => 'Shuttering', 'icon' => 'bi-window', 'sort_order' => 8],
            ['id' => 9, 'name' => 'Paints', 'icon' => 'bi-paint-bucket', 'sort_order' => 9],
            ['id' => 10, 'name' => 'Furnitures', 'icon' => 'bi-chair', 'sort_order' => 10],
            ['id' => 11, 'name' => 'Kitchen Accessories', 'icon' => 'bi-cup-straw', 'sort_order' => 11],
            ['id' => 12, 'name' => 'Interior (objects)', 'icon' => 'bi-flower1', 'sort_order' => 12],
            ['id' => 13, 'name' => 'Marble/Stone', 'icon' => 'bi-gem', 'sort_order' => 13],
            ['id' => 14, 'name' => 'Gardening', 'icon' => 'bi-tree', 'sort_order' => 14],
            ['id' => 15, 'name' => 'Fancy Light', 'icon' => 'bi-lightbulb', 'sort_order' => 15],
            ['id' => 16, 'name' => 'Gate/grills', 'icon' => 'bi-door-open', 'sort_order' => 16],
            ['id' => 17, 'name' => 'Carpets/Foam', 'icon' => 'bi-square-fill', 'sort_order' => 17],
            ['id' => 18, 'name' => 'Tin/Fibers', 'icon' => 'bi-house', 'sort_order' => 18],
            ['id' => 19, 'name' => 'Ceiling/POP', 'icon' => 'bi-layers', 'sort_order' => 19],
            ['id' => 20, 'name' => 'Curtain / Door / Win...', 'icon' => 'bi-scissors', 'sort_order' => 20],
            ['id' => 21, 'name' => 'Gas accessories', 'icon' => 'bi-fire', 'sort_order' => 21],
            ['id' => 22, 'name' => 'Glass accessories', 'icon' => 'bi-phone', 'sort_order' => 22],
            ['id' => 23, 'name' => 'Solar light/tank', 'icon' => 'bi-brightness-high', 'sort_order' => 23],
            ['id' => 24, 'name' => 'Iron/Steel', 'icon' => 'bi-building', 'sort_order' => 24],
            ['id' => 25, 'name' => 'Wallpapers', 'icon' => 'bi-image', 'sort_order' => 25],
            ['id' => 26, 'name' => 'Door / Windows', 'icon' => 'bi-door-closed', 'sort_order' => 26],
            ['id' => 27, 'name' => 'Water Pump', 'icon' => 'bi-water', 'sort_order' => 27],
            ['id' => 28, 'name' => 'Security accessories', 'icon' => 'bi-shield-check', 'sort_order' => 28],
            ['id' => 29, 'name' => 'Others', 'icon' => 'bi-grid', 'sort_order' => 29],
            ['id' => 30, 'name' => 'Hardware', 'icon' => 'bi-hammer', 'sort_order' => 30],
            ['id' => 31, 'name' => 'Sanitary', 'icon' => 'bi-droplet-half', 'sort_order' => 31],
            ['id' => 32, 'name' => 'Electrical', 'icon' => 'bi-lightning', 'sort_order' => 32],
            ['id' => 33, 'name' => 'Woodwork', 'icon' => 'bi-tree', 'sort_order' => 33],
            ['id' => 34, 'name' => 'Glass', 'icon' => 'bi-circle', 'sort_order' => 34],
            ['id' => 35, 'name' => 'Aluminum', 'icon' => 'bi-square', 'sort_order' => 35],
            ['id' => 36, 'name' => 'Steel', 'icon' => 'bi-triangle', 'sort_order' => 36],
        ];

        foreach ($categories as $category) {
            DB::table('supplier_categories')->updateOrInsert(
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
