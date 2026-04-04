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
            'username' => 'required|string|max:255|unique:users',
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
            // Handle file uploads
            $photoPath = null;
            $resumePath = null;
            
            error_log('Checking file uploads...');
            error_log('Has photo: ' . ($request->hasFile('photo') ? 'Yes' : 'No'));
            error_log('Has resume: ' . ($request->hasFile('resume') ? 'Yes' : 'No'));
            
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                error_log('Photo file found: ' . $photo->getClientOriginalName());
                $photoPath = $photo->store('photos', 'public');
                error_log('Photo stored at: ' . $photoPath);
                // Store just the relative path without 'storage/' prefix
                $photoPath = str_replace('storage/', '', $photoPath);
                error_log('Final photo path: ' . $photoPath);
            }
            
            if ($request->hasFile('resume')) {
                $resume = $request->file('resume');
                error_log('Resume file found: ' . $resume->getClientOriginalName());
                $resumePath = $resume->store('resumes', 'public');
                error_log('Resume stored at: ' . $resumePath);
                // Store just the relative path without 'storage/' prefix
                $resumePath = str_replace('storage/', '', $resumePath);
                error_log('Final resume path: ' . $resumePath);
            }
            
            error_log('Final paths - Photo: ' . $photoPath . ', Resume: ' . $resumePath);
            
            // Create user first
            error_log('Creating user with type: student');
            error_log('Validated data: ' . json_encode($validated));
            
            $user = \App\Models\User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => $validated['username'],
                'phone' => $validated['mobile'],
                'password' => \Hash::make($validated['password']),
                'type' => 'student',
                'is_active' => true,
                'photo' => $photoPath,
            ]);
            
            error_log('User created with ID: ' . $user->id . ' and type: ' . $user->type);
            
            // Create student profile
            error_log('Creating student profile for user ID: ' . $user->id);
            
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
                'photo' => $photoPath,
                'resume' => $resumePath,
                'terms_accepted' => true,
            ]);
            
            error_log('Student profile created with ID: ' . $student->id);
            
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
