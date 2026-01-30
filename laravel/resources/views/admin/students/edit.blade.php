@extends('hr.layouts.app')

@section('contentheader_title', 'Edit Student')

@section('main-content')

    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Edit Student: {{ $student->student_name }}</h3>
            <div class="box-tools pull-right">
                <a href="{{ route('students.index') }}" class="btn btn-default btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <div class="box-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Student Name -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Student Name <span class="text-danger">*</span></label>
                            <input type="text" name="student_name" class="form-control"
                                   value="{{ old('student_name', $student->student_name) }}" required>
                        </div>
                    </div>

                    <!-- Mobile -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="mobile" class="form-control"
                                   value="{{ old('mobile', $student->mobile) }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Gender -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Gender <span class="text-danger">*</span></label><br>
                            <label class="radio-inline">
                                <input type="radio" name="gender" value="male"
                                       {{ old('gender', $student->gender) == 'male' ? 'checked' : '' }} required> Male
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="gender" value="female"
                                       {{ old('gender', $student->gender) == 'female' ? 'checked' : '' }} required>
                                Female
                            </label>
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="dob" class="form-control"
                                   value="{{ old('dob', $student->dob ? $student->dob->format('Y-m-d') : '') }}"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Experience -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Experience</label>
                            <textarea name="experience" class="form-control"
                                      rows="3">{{ old('experience', $student->experience) }}</textarea>
                        </div>
                    </div>

                    <!-- Course -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Course</label>
                            <select name="course" class="form-control">
                                <option value="">Select Course</option>
                                <option value="10+2" {{ old('course', $student->course) == '10+2' ? 'selected' : '' }}>
                                    10+2
                                </option>
                                <option value="B.Tech" {{ old('course', $student->course) == 'B.Tech' ? 'selected' : '' }}>
                                    B.Tech
                                </option>
                                <option value="B.Arch" {{ old('course', $student->course) == 'B.Arch' ? 'selected' : '' }}>
                                    B.Arch
                                </option>
                                <option value="D.Arch" {{ old('course', $student->course) == 'D.Arch' ? 'selected' : '' }}>
                                    D.Arch
                                </option>
                                <option value="Polytechnic" {{ old('course', $student->course) == 'Polytechnic' ? 'selected' : '' }}>
                                    Polytechnic
                                </option>
                                <option value="ITI" {{ old('course', $student->course) == 'ITI' ? 'selected' : '' }}>
                                    ITI
                                </option>
                                <option value="Others Graduates" {{ old('course', $student->course) == 'Others Graduates' ? 'selected' : '' }}>
                                    Others Graduates
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Qualification -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Other Qualifications</label>
                            <input type="text" name="qualification" class="form-control"
                                   value="{{ old('qualification', $student->qualification) }}">
                        </div>
                    </div>

                    <!-- Language -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Language</label>
                            <select name="language" class="form-control">
                                <option value="">Select Language</option>
                                <option value="Hindi" {{ old('language', $student->language) == 'Hindi' ? 'selected' : '' }}>
                                    Hindi
                                </option>
                                <option value="English" {{ old('language', $student->language) == 'English' ? 'selected' : '' }}>
                                    English
                                </option>
                                <option value="Hindi & English" {{ old('language', $student->language) == 'Hindi & English' ? 'selected' : '' }}>
                                    Both
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Nationality -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nationality</label>
                            <input type="text" name="nationality" class="form-control"
                                   value="{{ old('nationality', $student->nationality) }}">
                        </div>
                    </div>

                    <!-- Marital Status -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Marital Status</label>
                            <select name="marital_status" class="form-control">
                                <option value="">Select Status</option>
                                <option value="Married" {{ old('marital_status', $student->marital_status) == 'Married' ? 'selected' : '' }}>
                                    Married
                                </option>
                                <option value="Bachelor" {{ old('marital_status', $student->marital_status) == 'Bachelor' ? 'selected' : '' }}>
                                    Bachelor
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- City -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>City</label>
                            <input type="text" name="city" class="form-control"
                                   value="{{ old('city', $student->city) }}">
                        </div>
                    </div>

                    <!-- Pincode -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Pincode</label>
                            <input type="text" name="pincode" class="form-control"
                                   value="{{ old('pincode', $student->pincode) }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Photo -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Photo</label>
                            @if($student->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $student->photo) }}"
                                         alt="Current Photo" width="100">
                                    <p class="text-muted">Current Photo</p>
                                </div>
                            @endif
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep current photo</small>
                        </div>
                    </div>

                    <!-- Resume -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Resume</label>
                            @if($student->resume)
                                <div class="mb-2">
                                    <a href="{{ asset('storage/' . $student->resume) }}" target="_blank">
                                        <i class="fa fa-file"></i> View Current Resume
                                    </a>
                                </div>
                            @endif
                            <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                            <small class="text-muted">Leave empty to keep current resume</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Username -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control"
                                   value="{{ old('username', $student->username) }}" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $student->email) }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Password -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">
                            <small class="text-muted">Leave empty to keep current password</small>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active" {{ $student->status == 'active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="inactive" {{ $student->status == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Update Student
                    </button>
                    <a href="{{ route('students.index') }}" class="btn btn-default">
                        <i class="fa fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection