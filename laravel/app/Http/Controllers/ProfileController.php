<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Update student profile
     */
    public function updateStudent(Request $request)
    {
        try {
            $user = Auth::guard('student')->user();
            if (!$user) {
                return redirect()->back()->with('profile_error', 'User not found.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'mobile' => 'required|string|max:20',
                'phone' => 'nullable|string|max:20',
                'gender' => 'required|in:male,female',
                'dob' => 'required|date',
                'experience' => 'nullable|string',
                'course' => 'nullable|string|max:255',
                'qualification' => 'nullable|string|max:255',
                'language' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:255',
                'pincode' => 'nullable|string|max:10',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ]);

            // Get or create student profile
            $profile = \App\Models\Student::where('user_id', $user->id)->first();
            if (!$profile) {
                $profile = new \App\Models\Student();
                $profile->user_id = $user->id;
            }

            // Update profile fields
            $profile->student_name = $validated['name'];
            $profile->mobile = $validated['mobile'];
            $profile->phone = $validated['phone'] ?? null;
            $profile->gender = $validated['gender'];
            $profile->dob = $validated['dob'];
            $profile->experience = $validated['experience'] ?? null;
            $profile->course = $validated['course'] ?? null;
            $profile->qualification = $validated['qualification'] ?? null;
            $profile->language = $validated['language'] ?? null;
            $profile->city = $validated['city'] ?? null;
            $profile->pincode = $validated['pincode'] ?? null;

            // Handle file uploads
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($profile->photo) {
                    Storage::disk('public')->delete($profile->photo);
                }
                $photoPath = $request->file('photo')->store('photos', 'public');
                $profile->photo = $photoPath;
            }

            if ($request->hasFile('resume')) {
                // Delete old resume if exists
                if ($profile->resume) {
                    Storage::disk('public')->delete($profile->resume);
                }
                $resumePath = $request->file('resume')->store('resumes', 'public');
                $profile->resume = $resumePath;
            }

            $profile->save();

            // Update user basic info
            $user->name = $validated['name'];
            $user->phone = $validated['mobile'];
            $user->save();

            return redirect()->back()->with('profile_success', 'Student profile updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Student profile update error: ' . $e->getMessage());
            return redirect()->back()
                ->with('profile_error', 'Profile update failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Update supplier profile
     */
    public function updateSupplier(Request $request)
    {
        try {
            $user = Auth::guard('web')->user();
            if (!$user || $user->type !== 'supplier') {
                return redirect()->back()->with('profile_error', 'User not found or invalid user type.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'company_name' => 'nullable|string|max:255',
                'supplier_category_id' => 'required|exists:supplier_categories,id',
                'address' => 'required|string|max:500',
                'pincode' => 'required|string|max:10',
                'phone' => 'required|string|max:20',
                'city' => 'required|string|max:255',
                'opening_time' => 'nullable|date_format:H:i',
                'closing_time' => 'nullable|date_format:H:i',
                'description' => 'nullable|string|max:1000',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Get or create supplier profile
            $profile = \App\Models\Supplier::where('user_id', $user->id)->first();
            if (!$profile) {
                $profile = new \App\Models\Supplier();
                $profile->user_id = $user->id;
            }

            // Update profile fields
            $profile->name = $validated['name'];
            $profile->company_name = $validated['company_name'] ?? null;
            $profile->supplier_category_id = $validated['supplier_category_id'];
            $profile->address = $validated['address'];
            $profile->pincode = $validated['pincode'];
            $profile->phone = $validated['phone'];
            $profile->city = $validated['city'];
            $profile->opening_time = $validated['opening_time'] ?? null;
            $profile->closing_time = $validated['closing_time'] ?? null;
            $profile->description = $validated['description'] ?? null;

            // Handle file upload
            if ($request->hasFile('logo')) {
                // Delete old logo if exists
                if ($profile->logo) {
                    Storage::disk('public')->delete($profile->logo);
                }
                $logoPath = $request->file('logo')->store('logos', 'public');
                $profile->logo = $logoPath;
            }

            $profile->save();

            // Update user basic info
            $user->name = $validated['name'];
            $user->phone = $validated['phone'];
            $user->save();

            return redirect()->back()->with('profile_success', 'Supplier profile updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Supplier profile update error: ' . $e->getMessage());
            return redirect()->back()
                ->with('profile_error', 'Profile update failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Update company profile
     */
    public function updateCompany(Request $request)
    {
        try {
            $user = Auth::guard('web')->user();
            if (!$user || $user->type !== 'company') {
                return redirect()->back()->with('profile_error', 'User not found or invalid user type.');
            }

            $validated = $request->validate([
                'company_name' => 'required|string|max:255',
                'company_type' => 'required|string|max:255',
                'address' => 'required|string|max:500',
                'phone' => 'required|string|max:20',
                'city' => 'nullable|string|max:255',
                'age_of_company' => 'nullable|string|max:255',
                'number_of_members' => 'nullable|integer',
            ]);

            // Get or create company profile
            $profile = \App\Models\CompanyProfile::where('user_id', $user->id)->first();
            if (!$profile) {
                $profile = new \App\Models\CompanyProfile();
                $profile->user_id = $user->id;
            }

            // Update profile fields
            $profile->company_name = $validated['company_name'];
            $profile->company_type = $validated['company_type'];
            $profile->address = $validated['address'];
            $profile->mobile = $validated['phone'];
            $profile->city = $validated['city'] ?? null;
            $profile->age_of_company = $validated['age_of_company'] ?? null;
            $profile->number_of_members = $validated['number_of_members'] ?? null;

            $profile->save();

            // Update user basic info
            $user->name = $validated['company_name'];
            $user->phone = $validated['phone'];
            $user->save();

            return redirect()->back()->with('profile_success', 'Company profile updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Company profile update error: ' . $e->getMessage());
            return redirect()->back()
                ->with('profile_error', 'Profile update failed. Please try again.')
                ->withInput();
        }
    }
}
