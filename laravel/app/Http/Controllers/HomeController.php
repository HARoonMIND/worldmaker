<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function studentRegistration()
    {
        return view('nav.student_registration');
    }

    public function studentRegistrationSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_name' => 'required|max:255',
            'mobile' => 'required|digits_between:10,15|unique:students,mobile',
            'gender' => 'required|in:male,female',
            'dob' => 'required|date',
            'course' => 'sometimes|max:255',
            'qualification' => 'sometimes|max:255',
            'language' => 'sometimes|max:255',
            'nationality' => 'sometimes|max:100',
            'marital_status' => 'sometimes|max:50',
            'city' => 'sometimes|max:100',
            'pincode' => 'sometimes|max:10',

            'photo' => 'sometimes|mimes:jpeg,png,jpg,gif|max:2048',
            'resume' => 'sometimes|mimes:pdf,doc,docx|max:5120',

            'username' => 'required|max:100|unique:students,username',
            'email' => 'required|email|unique:students,email',
            'password' => 'required|min:6|confirmed',
            'terms_accepted' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ File Uploads (5.2 style)
        $photoPath = null;
        $resumePath = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoPath = 'student_photos/' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/student_photos'), $photoPath);
        }

        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $resumePath = 'student_resumes/' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/student_resumes'), $resumePath);
        }

        Student::create([
            'student_name' => $request->student_name,
            'mobile' => $request->mobile,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'experience' => $request->experience,
            'course' => $request->course,
            'qualification' => $request->qualification,
            'language' => $request->language,
            'nationality' => $request->nationality,
            'marital_status' => $request->marital_status,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'photo' => $photoPath,
            'resume' => $resumePath,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'terms_accepted' => 1,
            'status' => 1
        ]);

        return redirect('/login')->with('success', 'Registration successful! Please login.');
    }

    public function supplierRegistration()
    {
        return view('nav.supplier_registration');
    }

    public function companyRegistration()
    {
        return view('nav.company_registration');
    }
}
