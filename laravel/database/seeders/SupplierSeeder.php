<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $suppliers = [
            [
                'name' => 'Heavy Machinery Solutions',
                'email' => 'info@heavymachinery.com',
                'phone' => '+91-9876543210',
                'contact_person' => 'Rajesh Kumar',
                'description' => 'Provider of heavy construction machinery including excavators, cranes, and bulldozers',
                'services' => 'Excavators, Cranes, Bulldozers, Loaders',
                'opening_time' => '09:00',
                'closing_time' => '18:00',
                'supplier_category_id' => 1, // Machinery / Tools
                'is_active' => true,
            ],
            [
                'name' => 'Power Tools Express',
                'email' => 'contact@powertools.com',
                'phone' => '+91-9876543211',
                'contact_person' => 'Amit Sharma',
                'description' => 'Specialized supplier of power tools, hand tools, and construction equipment',
                'services' => 'Power Tools, Hand Tools, Safety Equipment',
                'opening_time' => '08:30',
                'closing_time' => '19:30',
                'supplier_category_id' => 1, // Machinery / Tools
                'is_active' => true,
            ],
            [
                'name' => 'Construction Equipment Co.',
                'email' => 'sales@conequip.com',
                'phone' => '+91-9876543212',
                'contact_person' => 'Priya Singh',
                'description' => 'Complete construction equipment and machinery solutions for all project sizes',
                'services' => 'Construction Machinery, Earth Moving Equipment, Compactors',
                'opening_time' => '07:00',
                'closing_time' => '20:00',
                'supplier_category_id' => 1, // Machinery / Tools
                'is_active' => true,
            ],
            [
                'name' => 'Industrial Tools Supply',
                'email' => 'orders@industrialtools.com',
                'phone' => '+91-9876543213',
                'contact_person' => 'Vikram Patel',
                'description' => 'Industrial grade tools and machinery for manufacturing and construction',
                'services' => 'Industrial Tools, Manufacturing Equipment, Safety Gear',
                'opening_time' => '08:00',
                'closing_time' => '19:00',
                'supplier_category_id' => 1, // Machinery / Tools
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            DB::table('suppliers')->updateOrInsert(
                ['email' => $supplier['email']],
                [
                    'name' => $supplier['name'],
                    'email' => $supplier['email'],
                    'phone' => $supplier['phone'],
                    'contact_person' => $supplier['contact_person'],
                    'description' => $supplier['description'],
                    'services' => $supplier['services'],
                    'opening_time' => $supplier['opening_time'],
                    'closing_time' => $supplier['closing_time'],
                    'supplier_category_id' => $supplier['supplier_category_id'],
                    'is_active' => $supplier['is_active'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
