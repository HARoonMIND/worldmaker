<?php

namespace App\Http\Controllers\Maker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyController extends Controller
{
    /**
     * Display companies by category
     */
    public function index($categoryId = null)
    {
        // Get categories from database
        $categories = DB::table('company_categories')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // If no category specified, show categories overview
        if (!$categoryId) {
            return view('maker.company.categories', compact('categories'));
        }

        // Find the category
        $category = $categories->firstWhere('id', $categoryId);
        if (!$category) {
            abort(404, 'Category not found');
        }

        // Get companies for this category (mock data for now)
        $companies = $this->getCompaniesByCategory($categoryId);

        return view('maker.company.companies_by_category', compact('category', 'companies'));
    }

    /**
     * Get companies by category (mock implementation)
     * In real application, this would query your database
     */
    private function getCompaniesByCategory($categoryId)
    {
        // Mock company data - replace with actual database query
        $mockCompanies = [
            1 => [ // Other Companies
                ['id' => 1999, 'name' => 'A S Construction & Developers Pvt Ltd', 'email' => 'AS@gmail.com', 'website' => '', 'opening_time' => '10:00 AM', 'closing_time' => '7:00 PM', 'address' => 'Ground Floor Sadafal Plaza, Sector -I, Ashiana Colony, Lucknow', 'city' => 'Lucknow', 'pin' => '226012', 'telephone' => '05224058441', 'mobile' => '8005012677', 'type' => '7', 'status' => 'active'],
                ['id' => 2000, 'name' => 'XYZ Construction Company', 'email' => 'info@xyz.com', 'website' => 'www.xyz.com', 'opening_time' => '9:00 AM', 'closing_time' => '6:00 PM', 'address' => 'Main Road, City Center', 'city' => 'Delhi', 'pin' => '110001', 'telephone' => '01123456789', 'mobile' => '9876543210', 'type' => '1', 'status' => 'active'],
            ],
            2 => [ // Contractors
                ['id' => 2001, 'name' => 'ABC Contractors', 'email' => 'abc@contractors.com', 'website' => 'www.abccontractors.com', 'opening_time' => '8:00 AM', 'closing_time' => '8:00 PM', 'address' => 'Industrial Area', 'city' => 'Mumbai', 'pin' => '400001', 'telephone' => '02223456789', 'mobile' => '9876543211', 'type' => '2', 'status' => 'active'],
            ],
            3 => [ // Builders
                ['id' => 2002, 'name' => 'Dream Builders Ltd', 'email' => 'info@dreambuilders.com', 'website' => 'www.dreambuilders.com', 'opening_time' => '9:00 AM', 'closing_time' => '7:00 PM', 'address' => 'Building Complex', 'city' => 'Bangalore', 'pin' => '560001', 'telephone' => '08023456789', 'mobile' => '9876543212', 'type' => '3', 'status' => 'active'],
            ],
            4 => [ // Valuers
                ['id' => 2003, 'name' => 'Expert Valuers', 'email' => 'contact@expertvaluers.com', 'website' => 'www.expertvaluers.com', 'opening_time' => '10:00 AM', 'closing_time' => '6:00 PM', 'address' => 'Financial District', 'city' => 'Hyderabad', 'pin' => '500001', 'telephone' => '04023456789', 'mobile' => '9876543213', 'type' => '4', 'status' => 'active'],
            ],
            5 => [ // Designers & Planners
                ['id' => 2004, 'name' => 'Creative Design Studio', 'email' => 'design@creativestudio.com', 'website' => 'www.creativestudio.com', 'opening_time' => '9:30 AM', 'closing_time' => '6:30 PM', 'address' => 'Design Hub', 'city' => 'Pune', 'pin' => '411001', 'telephone' => '02023456789', 'mobile' => '9876543214', 'type' => '5', 'status' => 'active'],
            ],
            6 => [ // Tender
                ['id' => 2005, 'name' => 'Tender Solutions', 'email' => 'info@tendersolutions.com', 'website' => 'www.tendersolutions.com', 'opening_time' => '9:00 AM', 'closing_time' => '5:00 PM', 'address' => 'Business Park', 'city' => 'Chennai', 'pin' => '600001', 'telephone' => '04423456789', 'mobile' => '9876543215', 'type' => '6', 'status' => 'active'],
            ],
            7 => [ // Property Dealers
                ['id' => 2006, 'name' => 'Royal Property Dealers', 'email' => 'info@royalproperty.com', 'website' => 'www.royalproperty.com', 'opening_time' => '10:00 AM', 'closing_time' => '8:00 PM', 'address' => 'Property Market', 'city' => 'Kolkata', 'pin' => '700001', 'telephone' => '03323456789', 'mobile' => '9876543216', 'type' => '7', 'status' => 'active'],
            ],
            8 => [ // Other
                ['id' => 2007, 'name' => 'General Services', 'email' => 'info@genservices.com', 'website' => 'www.genservices.com', 'opening_time' => '8:30 AM', 'closing_time' => '7:30 PM', 'address' => 'Service Center', 'city' => 'Jaipur', 'pin' => '302001', 'telephone' => '01412345678', 'mobile' => '9876543217', 'type' => '8', 'status' => 'active'],
            ],
        ];

        // In a real application, you would query your database here
        // For now, return mock data or empty collection if no data exists
        $companies = collect($mockCompanies[$categoryId] ?? []);

        // Get current page from request
        $currentPage = request()->get('page', 1);
        $perPage = 12;

        // Create LengthAwarePaginator
        return new LengthAwarePaginator(
            $companies->forPage($currentPage, $perPage),
            $companies->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );
    }

    /**
     * API endpoint to get company details
     */
    public function getCompanyDetails($companyId)
    {
        // Mock company details - replace with actual database query
        $company = [
            'id' => $companyId,
            'name' => 'Sample Company',
            'email' => 'info@sample.com',
            'website' => 'www.sample.com',
            'address' => 'Sample Address',
            'city' => 'Sample City',
            'pin' => '12345',
            'telephone' => '1234567890',
            'mobile' => '9876543210',
            'opening_time' => '9:00 AM',
            'closing_time' => '6:00 PM',
            'overview' => 'Sample company overview text here.',
            'logo' => asset('la-assets/img/avatar.png'),
        ];

        return response()->json($company);
    }

    /**
     * Get all categories as JSON (for AJAX calls)
     */
    public function getCategories()
    {
        $categories = DB::table('company_categories')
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
        return DB::table('company_categories')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($item) {
                return (object) $item;
            });
    }
}
