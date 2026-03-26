<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Machinery / Tools', 'description' => 'Machinery and tools for construction', 'sort_order' => 1],
            ['name' => 'Tiles', 'description' => 'Tiles and flooring materials', 'sort_order' => 2],
            ['name' => 'Plumbing Accessories', 'description' => 'Plumbing fixtures and accessories', 'sort_order' => 3],
            ['name' => 'Water Tank & Pipes', 'description' => 'Water tanks and pipe systems', 'sort_order' => 4],
            ['name' => 'Electric Fitting', 'description' => 'Electrical fittings and components', 'sort_order' => 5],
            ['name' => 'Electronics', 'description' => 'Electronic equipment and devices', 'sort_order' => 6],
            ['name' => 'Building Materials', 'description' => 'Raw building materials', 'sort_order' => 7],
            ['name' => 'Shuttering', 'description' => 'Shuttering materials and equipment', 'sort_order' => 8],
            ['name' => 'Paints', 'description' => 'Paints and coatings', 'sort_order' => 9],
            ['name' => 'Furnitures', 'description' => 'Furniture and fixtures', 'sort_order' => 10],
            ['name' => 'Kitchen Accessories', 'description' => 'Kitchen accessories and fittings', 'sort_order' => 11],
            ['name' => 'Interior (objects)', 'description' => 'Interior decoration objects', 'sort_order' => 12],
            ['name' => 'Marble/Stone', 'description' => 'Marble and stone materials', 'sort_order' => 13],
            ['name' => 'Gardening', 'description' => 'Gardening equipment and supplies', 'sort_order' => 14],
            ['name' => 'Fancy Light', 'description' => 'Fancy lighting solutions', 'sort_order' => 15],
            ['name' => 'Gate/grills', 'description' => 'Gates and grills', 'sort_order' => 16],
            ['name' => 'Carpets/Foam', 'description' => 'Carpets and foam materials', 'sort_order' => 17],
            ['name' => 'Tin/Fibers', 'description' => 'Tin and fiber materials', 'sort_order' => 18],
            ['name' => 'Ceiling/POP', 'description' => 'Ceiling and POP materials', 'sort_order' => 19],
            ['name' => 'Curtain / Door / Window hardware', 'description' => 'Hardware for curtains, doors, and windows', 'sort_order' => 20],
            ['name' => 'Gas accessories', 'description' => 'Gas fittings and accessories', 'sort_order' => 21],
            ['name' => 'Glass accessories', 'description' => 'Glass fittings and accessories', 'sort_order' => 22],
            ['name' => 'Solar light/tank', 'description' => 'Solar lights and tanks', 'sort_order' => 23],
            ['name' => 'Iron/Steel', 'description' => 'Iron and steel materials', 'sort_order' => 24],
            ['name' => 'Wallpapers', 'description' => 'Wallpaper and wall coverings', 'sort_order' => 25],
            ['name' => 'Door / Windows', 'description' => 'Doors and windows', 'sort_order' => 26],
            ['name' => 'Water Pump', 'description' => 'Water pumps and systems', 'sort_order' => 27],
            ['name' => 'Security accessories', 'description' => 'Security equipment and accessories', 'sort_order' => 28],
            ['name' => 'Others', 'description' => 'Other supplier categories', 'sort_order' => 29],
        ];

        foreach ($categories as $category) {
            DB::table('supplier_categories')->updateOrInsert(
                ['name' => $category['name']],
                array_merge($category, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
