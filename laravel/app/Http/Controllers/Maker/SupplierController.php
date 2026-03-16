<?php

namespace App\Http\Controllers\Maker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;

class SupplierController extends Controller
{
    /**
     * Display suppliers by category
     */
    public function index($categoryId = null)
    {
        // Get categories from database
        $categories = DB::table('supplier_categories')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // If no category specified, show categories overview
        if (!$categoryId) {
            return view('maker.supplier.categories', compact('categories'));
        }

        // Find the category
        $category = $categories->firstWhere('id', $categoryId);
        if (!$category) {
            abort(404, 'Category not found');
        }

        // Get suppliers for this category (mock data for now)
        $suppliers = $this->getSuppliersByCategory($categoryId);

        return view('maker.supplier.suppliers_by_category', compact('category', 'suppliers'));
    }

    /**
     * Get suppliers by category (mock implementation)
     * In real application, this would query your database
     */
    private function getSuppliersByCategory($categoryId)
    {
        // Mock supplier data - replace with actual database query
        $mockSuppliers = [
            1 => [ // Machinery / Tools
                ['id' => 1001, 'name' => 'Machinery Suppliers Ltd', 'email' => 'info@machinery.com', 'website' => 'www.machinery.com', 'opening_time' => '9:00 AM', 'closing_time' => '6:00 PM', 'address' => 'Industrial Area, Sector 1', 'city' => 'Mumbai', 'pin' => '400001', 'telephone' => '02223456789', 'mobile' => '9876543210', 'type' => '1', 'status' => 'active'],
                ['id' => 1002, 'name' => 'Tools & Equipment Co', 'email' => 'contact@tools.com', 'website' => 'www.tools.com', 'opening_time' => '8:00 AM', 'closing_time' => '8:00 PM', 'address' => 'Main Market', 'city' => 'Delhi', 'pin' => '110001', 'telephone' => '01123456789', 'mobile' => '9876543211', 'type' => '1', 'status' => 'active'],
            ],
            2 => [ // Tiles
                ['id' => 1003, 'name' => 'Tile World', 'email' => 'info@tileworld.com', 'website' => 'www.tileworld.com', 'opening_time' => '10:00 AM', 'closing_time' => '7:00 PM', 'address' => 'Building Complex', 'city' => 'Bangalore', 'pin' => '560001', 'telephone' => '08023456789', 'mobile' => '9876543212', 'type' => '2', 'status' => 'active'],
            ],
            3 => [ // Plumbing Accessories
                ['id' => 1004, 'name' => 'Plumb Masters', 'email' => 'contact@plumbmasters.com', 'website' => 'www.plumbmasters.com', 'opening_time' => '9:30 AM', 'closing_time' => '6:30 PM', 'address' => 'Plumbing Hub', 'city' => 'Chennai', 'pin' => '600001', 'telephone' => '04423456789', 'mobile' => '9876543213', 'type' => '3', 'status' => 'active'],
            ],
            4 => [ // Water Tank & Pipes
                ['id' => 1005, 'name' => 'Water Solutions', 'email' => 'info@watersolutions.com', 'website' => 'www.watersolutions.com', 'opening_time' => '9:00 AM', 'closing_time' => '5:00 PM', 'address' => 'Water Park', 'city' => 'Hyderabad', 'pin' => '500001', 'telephone' => '04023456789', 'mobile' => '9876543214', 'type' => '4', 'status' => 'active'],
            ],
            5 => [ // Electric Fitting
                ['id' => 1006, 'name' => 'Electric House', 'email' => 'sales@electrichouse.com', 'website' => 'www.electrichouse.com', 'opening_time' => '10:00 AM', 'closing_time' => '8:00 PM', 'address' => 'Electric Market', 'city' => 'Kolkata', 'pin' => '700001', 'telephone' => '03323456789', 'mobile' => '9876543215', 'type' => '5', 'status' => 'active'],
            ],
            6 => [ // Electronics
                ['id' => 1007, 'name' => 'Electronics Store', 'email' => 'info@electronics.com', 'website' => 'www.electronics.com', 'opening_time' => '8:30 AM', 'closing_time' => '7:30 PM', 'address' => 'Electronics Center', 'city' => 'Pune', 'pin' => '411001', 'telephone' => '02023456789', 'mobile' => '9876543216', 'type' => '6', 'status' => 'active'],
            ],
        ];

        // In a real application, you would query your database here
        // For now, return mock data or empty collection if no data exists
        $categorySuppliers = $mockSuppliers[$categoryId] ?? [];
        
        // If no specific data for this category, add some default suppliers
        if (empty($categorySuppliers)) {
            $categorySuppliers = [
                ['id' => 2000 + $categoryId, 'name' => "Supplier for Category {$categoryId}", 'email' => "info@category{$categoryId}.com", 'website' => "www.category{$categoryId}.com", 'opening_time' => '9:00 AM', 'closing_time' => '6:00 PM', 'address' => "Address for Category {$categoryId}", 'city' => 'Sample City', 'pin' => '12345', 'telephone' => '1234567890', 'mobile' => '9876543210', 'type' => $categoryId, 'status' => 'active'],
                ['id' => 3000 + $categoryId, 'name' => "Another Supplier {$categoryId}", 'email' => "contact@supplier{$categoryId}.com", 'website' => "www.supplier{$categoryId}.com", 'opening_time' => '8:00 AM', 'closing_time' => '7:00 PM', 'address' => "Another Address {$categoryId}", 'city' => 'Another City', 'pin' => '54321', 'telephone' => '0987654321', 'mobile' => '9876543211', 'type' => $categoryId, 'status' => 'active'],
            ];
        }
        
        $suppliers = collect($categorySuppliers)
            ->map(function ($supplier) {
                return (object) $supplier;
            });

        // Get current page from request
        $currentPage = request()->get('page', 1);
        $perPage = 12;

        // Create LengthAwarePaginator
        return new LengthAwarePaginator(
            $suppliers->forPage($currentPage, $perPage),
            $suppliers->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );
    }

    /**
     * API endpoint to get supplier details
     */
    public function getSupplierDetails($supplierId)
    {
        // Mock supplier details - replace with actual database query
        $supplier = [
            'id' => $supplierId,
            'name' => 'Sample Supplier',
            'email' => 'info@sample.com',
            'website' => 'www.sample.com',
            'address' => 'Sample Address',
            'city' => 'Sample City',
            'pin' => '12345',
            'telephone' => '1234567890',
            'mobile' => '9876543210',
            'opening_time' => '9:00 AM',
            'closing_time' => '6:00 PM',
            'overview' => 'Sample supplier overview text here.',
            'logo' => asset('la-assets/img/avatar.png'),
        ];

        return response()->json($supplier);
    }

    /**
     * Get all categories as JSON (for AJAX calls)
     */
    public function getCategories()
    {
        $categories = DB::table('supplier_categories')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json($categories);
    }

    /**
     * Get categories for dashboard (static method for use in views)
     */
    public static function getCategoriesForDashboard()
    {
        return DB::table('supplier_categories')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($item) {
                return (object) $item;
            });
    }
}
