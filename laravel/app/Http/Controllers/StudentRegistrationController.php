<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentRegistrationController extends Controller
{
    /**
     * Show the student registration form with selected plan
     */
    public function showRegistrationForm(Request $request)
    {
        // Get selected plan from session or query parameter
        $selectedPlan = session('selectedPlan', $request->get('plan', 'FREE'));
        $selectedPrice = session('selectedPrice', $request->get('price', '0'));
        
        // Plan details
        $plans = [
            'FREE' => [
                'name' => 'FREE',
                'price' => 0,
                'features' => ['Max 5 Jobs Apply', 'Technical & Non-technical']
            ],
            'PAID' => [
                'name' => 'PAID',
                'price' => 10,
                'features' => ['Unlimited Technical Jobs', 'Unlimited Non-technical Jobs']
            ]
        ];
        
        $selectedPlanDetails = $plans[$selectedPlan] ?? $plans['FREE'];
        
        return view('maker.student.student_registration', compact('selectedPlanDetails', 'selectedPlan', 'selectedPrice'));
    }
    
    /**
     * Store the student registration
     */
    public function register(Request $request)
    {
        // Validate the registration data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'mobile' => 'required|string|max:20',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'plan' => 'required|string|in:free,Free,FREE',
            'student_name' => 'nullable|string|max:255',
            'gender' => 'nullable|string|in:male,female',
            'dob' => 'nullable|date',
            'experience' => 'nullable|string',
            'course' => 'nullable|string',
            'qualification' => 'nullable|string',
            'language' => 'nullable|string',
            'nationality' => 'nullable|string',
            'marital_status' => 'nullable|string',
            'city' => 'nullable|string',
            'pincode' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'terms_accepted' => 'required|accepted',
        ]);
        
        try {
            // Create user first
            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => strtolower(str_replace(' ', '', $validated['name'])) . rand(100, 999),
                'phone' => $validated['mobile'],
                'password' => \Hash::make($validated['password']),
                'type' => 'student',
                'is_active' => true,
            ]);
            
            // Create student profile
            $student = \App\Models\StudentProfile::create([
                'user_id' => $user->id,
                'mobile' => $validated['mobile'],
                'gender' => $validated['gender'] ?? null,
                'dob' => $validated['dob'] ?? null,
                'experience' => $validated['experience'] ?? null,
                'course' => $validated['course'] ?? null,
                'qualification' => $validated['qualification'] ?? null,
                'language' => $validated['language'] ?? null,
                'nationality' => $validated['nationality'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'city' => $validated['city'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
                'photo' => null,
                'resume' => null,
                'terms_accepted' => true,
            ]);
            
            // Clear session data
            session()->forget(['selectedPlan', 'selectedPrice']);
            
            // Log the user in
            auth('student')->login($user);
            
            // Redirect to dashboard with success message
            return redirect('/dashboard')
                ->with('success', 'Registration successful! Welcome to WorldMakers.in');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }
    }
}
