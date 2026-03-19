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
            'email' => 'required|string|email|max:255|unique:students',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'plan' => 'required|string|in:FREE,PAID',
            'experience' => 'nullable|string',
            'qualification' => 'nullable|string',
            'skills' => 'nullable|string',
        ]);
        
        try {
            // Create the student
            $student = \App\Models\Student::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => \Hash::make($validated['password']),
                'plan' => $validated['plan'],
                'experience' => $validated['experience'] ?? '',
                'qualification' => $validated['qualification'] ?? '',
                'skills' => $validated['skills'] ?? '',
                'status' => 'active',
                'created_at' => now(),
            ]);
            
            // Clear session data
            session()->forget(['selectedPlan', 'selectedPrice']);
            
            // Log the student in
            auth('student')->login($student);
            
            // Redirect to dashboard with success message
            return redirect('/hr/employee/dashboard')
                ->with('success', 'Registration successful! Welcome to WorldMakers.in');
                
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }
    }
}
