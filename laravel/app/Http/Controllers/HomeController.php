<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class HomeController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Show student registration form.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function studentRegistration()
    {
        return view('maker.student.student_registration');
    }

    /**
     * Handle student registration submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function studentRegistrationSubmit(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_name' => 'required|string|max:255',
                'mobile' => 'required|string|max:20',
                'gender' => 'required|in:male,female',
                'dob' => 'required|date',
                'experience' => 'nullable|string',
                'course' => 'nullable|string|max:255',
                'qualification' => 'nullable|string|max:255',
                'language' => 'nullable|string|max:255',
                'nationality' => 'nullable|string|max:255',
                'marital_status' => 'nullable|in:Married,Bachelor',
                'city' => 'nullable|string|max:255',
                'pincode' => 'nullable|string|max:10',
                'username' => 'required|string|max:255|unique:students,username',
                'email' => 'required|string|email|max:255|unique:students,email',
                'password' => 'required|string|min:8|confirmed',
                'terms_accepted' => 'required|accepted',
            ]);

            // Handle file uploads
            $photoPath = null;
            $resumePath = null;

            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('photos', 'public');
            }

            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('resumes', 'public');
            }

            // Create student record
            $student = \App\Models\Student::create([
                'student_name' => $validated['student_name'],
                'mobile' => $validated['mobile'],
                'gender' => $validated['gender'],
                'dob' => $validated['dob'],
                'experience' => $validated['experience'] ?? null,
                'course' => $validated['course'] ?? null,
                'qualification' => $validated['qualification'] ?? null,
                'language' => $validated['language'] ?? null,
                'nationality' => $validated['nationality'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'city' => $validated['city'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
                'photo' => $photoPath,
                'resume' => $resumePath,
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'terms_accepted' => true,
                'status' => 1,
            ]);

            return redirect()->back()->with('success', 'Student registration submitted successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Student registration error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show supplier registration form.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function supplierRegistration()
    {
        $categories = \App\Models\SupplierCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        return view('supplier.supplier_registration', compact('categories'));
    }

    /**
     * Handle supplier registration submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function supplierRegistrationSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'supplier_category_id' => 'required|exists:supplier_categories,id',
            'email' => 'required|string|email|max:255|unique:users,email',
            'address' => 'required|string|max:500',
            'pincode' => 'required|string|max:10',
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'opening_time' => 'nullable|date_format:H:i',
            'closing_time' => 'nullable|date_format:H:i',
            'username' => 'required|string|max:255|unique:users,username',
            'description' => 'nullable|string|max:1000',
            'password' => 'required|string|min:8|confirmed',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'terms_accepted' => 'required|accepted',
        ]);

        try {
            // Create user first
            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => $validated['username'],
                'password' => bcrypt($validated['password']),
                'type' => 'supplier',
            ]);

            // Handle file upload
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
            }

            // Create supplier record with user_id
            $supplier = \App\Models\Supplier::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'company_name' => $validated['company_name'] ?? null,
                'supplier_category_id' => $validated['supplier_category_id'],
                'address' => $validated['address'],
                'pincode' => $validated['pincode'],
                'phone' => $validated['telephone'],
                'city' => $validated['city'],
                'opening_time' => $validated['opening_time'] ?? null,
                'closing_time' => $validated['closing_time'] ?? null,
                'description' => $validated['description'] ?? null,
                'logo' => $logoPath,
                'terms_accepted' => true,
                'is_active' => false, // Admin approval required
            ]);

            return redirect()->back()->with('success', 'Supplier registration submitted successfully! Your account is pending admin approval.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Supplier registration error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show company registration form.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function companyRegistration()
    {
        return view('company.company_registration');
    }

    /**
     * Handle company registration submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function companyRegistrationSubmit(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_type' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'terms_accepted' => 'required|accepted',
        ]);

        try {
            // Create user first
            $user = \App\Models\User::create([
                'name' => $validated['company_name'],
                'email' => $validated['email'],
                'username' => $validated['username'],
                'phone' => $validated['phone'],
                'password' => bcrypt($validated['password']),
                'type' => 'company',
                'is_active' => false, // Admin approval required
            ]);

            // Create company profile
            $company = \App\Models\CompanyProfile::create([
                'user_id' => $user->id,
                'company_name' => $validated['company_name'],
                'company_type' => $validated['company_type'],
                'address' => $validated['address'],
                'mobile' => $validated['phone'],
                'terms_accepted' => true,
            ]);

            return redirect()->back()->with('success', 'Company registration submitted successfully! Your account is pending admin approval.');

        } catch (\Exception $e) {
            \Log::error('Company registration error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput();
        }
    }
}
