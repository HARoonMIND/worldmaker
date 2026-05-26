<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

//use Validator;

class StudentManagementController extends Controller
{
    public function index()
    {
        // Get unique courses with counts from student profiles
        $categoryCounts = StudentProfile::whereNotNull('course')
                                        ->where('course', '!=', '')
                                        ->selectRaw('course, COUNT(*) as total')
                                        ->groupBy('course')
                                        ->orderBy('course')
                                        ->pluck('total', 'course');

        $categories = $categoryCounts->keys();

        return view('maker.student.categories', compact('categories', 'categoryCounts'));
    }

    public function studentsByCategory($category)
    {
        // Get students by course category
        $students = StudentProfile::where('course', $category)
                                  ->with('user')
                                  ->orderBy('created_at', 'desc')
                                  ->get()
                                  ->map(function ($student) {
                                      return [
                                          'id' => $student->id,
                                          'name' => $student->user->name ?? 'N/A',
                                          'email' => $student->user->email ?? 'N/A',
                                          'mobile' => $student->mobile ?? 'N/A',
                                          'course' => $student->course ?? 'N/A',
                                          'city' => $student->city ?? 'N/A',
                                          'photo' => $student->photo ? Storage::disk('public')->url($student->photo) : null,
                                      ];
                                  });
        
        return view('maker.student.students_by_category', compact('students', 'category'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'student_name' => 'required|max:255',
            'mobile' => 'required|unique:students,mobile',
            'gender' => 'required|in:male,female',
            'dob' => 'required|date',
            'username' => 'required|unique:students,username',
            'email' => 'required|email|unique:students,email',
            'password' => 'required|min:6',
        ]);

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
            'terms_accepted' => $request->has('terms_accepted'),
            'status' => 1
        ]);

        return redirect()->route('students.index')->with('success', 'Student created successfully!');
    }

    // ✅ STORE

    public function create()
    {
        return view('admin.students.create');
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.students.edit', compact('student'));
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $this->validate($request, [
            'student_name' => 'required|max:255',
            'mobile' => 'required|unique:students,mobile,' . $id,
            'gender' => 'required|in:male,female',
            'dob' => 'required|date',
            'username' => 'required|unique:students,username,' . $id,
            'email' => 'required|email|unique:students,email,' . $id,
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo && file_exists(public_path('uploads/' . $student->photo))) {
                unlink(public_path('uploads/' . $student->photo));
            }

            $file = $request->file('photo');
            $student->photo = 'student_photos/' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/student_photos'), $student->photo);
        }

        if ($request->hasFile('resume')) {
            if ($student->resume && file_exists(public_path('uploads/' . $student->resume))) {
                unlink(public_path('uploads/' . $student->resume));
            }

            $file = $request->file('resume');
            $student->resume = 'student_resumes/' . time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/student_resumes'), $student->resume);
        }

        $student->update([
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
            'username' => $request->username,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $student->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        if ($student->photo && file_exists(public_path('uploads/' . $student->photo))) {
            unlink(public_path('uploads/' . $student->photo));
        }

        if ($student->resume && file_exists(public_path('uploads/' . $student->resume))) {
            unlink(public_path('uploads/' . $student->resume));
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
