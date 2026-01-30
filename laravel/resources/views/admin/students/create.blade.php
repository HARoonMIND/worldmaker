@extends('hr.layouts.app')

@section('contentheader_title', 'Add New Student')

@section('main-content')

    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">Create New Student</h3>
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

            <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Student Name -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Student Name <span class="text-danger">*</span></label>
                            <input type="text" name="student_name" class="form-control"
                                   value="{{ old('student_name') }}" required>
                        </div>
                    </div>

                    <!-- Mobile -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mobile Number <span class="text-danger">*</span></label>
                            <input type="text" name="mobile" class="form-control"
                                   value="{{ old('mobile') }}" required>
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
                                       {{ old('gender') == 'male' ? 'checked' : '' }} required> Male
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="gender" value="female"
                                       {{ old('gender') == 'female' ? 'checked' : '' }} required> Female
                            </label>
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="dob" class="form-control"
                                   value="{{ old('dob') }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Experience -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Experience</label>
                            <textarea name="experience" class="form-control" rows="3">{{ old('experience') }}</textarea>
                        </div>
                    </div>

                    <!-- Course -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Course</label>
                            <select name="course" class="form-control">
                                <option value="">Select Course</option>
                                <option value="10+2" {{ old('course') == '10+2' ? 'selected' : '' }}>10+2</option>
                                <option value="B.Tech" {{ old('course') == 'B.Tech' ? 'selected' : '' }}>B.Tech</option>
                                <option value="B.Arch" {{ old('course') == 'B.Arch' ? 'selected' : '' }}>B.Arch</option>
                                <option value="D.Arch" {{ old('course') == 'D.Arch' ? 'selected' : '' }}>D.Arch</option>
                                <option value="Polytechnic" {{ old('course') == 'Polytechnic' ? 'selected' : '' }}>
                                    Polytechnic
                                </option>
                                <option value="ITI" {{ old('course') == 'ITI' ? 'selected' : '' }}>ITI</option>
                                <option value="Others Graduates" {{ old('course') == 'Others Graduates' ? 'selected' : '' }}>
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
                                   value="{{ old('qualification') }}">
                        </div>
                    </div>

                    <!-- Language -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Language</label>
                            <select name="language" class="form-control">
                                <option value="">Select Language</option>
                                <option value="Hindi" {{ old('language') == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                                <option value="English" {{ old('language') == 'English' ? 'selected' : '' }}>English
                                </option>
                                <option value="Hindi & English" {{ old('language') == 'Hindi & English' ? 'selected' : '' }}>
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
                                   value="{{ old('nationality') }}">
                        </div>
                    </div>

                    <!-- Marital Status -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Marital Status</label>
                            <select name="marital_status" class="form-control">
                                <option value="">Select Status</option>
                                <option value="Married" {{ old('marital_status') == 'Married' ? 'selected' : '' }}>
                                    Married
                                </option>
                                <option value="Bachelor" {{ old('marital_status') == 'Bachelor' ? 'selected' : '' }}>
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
                                   value="{{ old('city') }}">
                        </div>
                    </div>

                    <!-- Pincode -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Pincode</label>
                            <input type="text" name="pincode" class="form-control"
                                   value="{{ old('pincode') }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Photo -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <!-- Resume -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Resume</label>
                            <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Username -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control"
                                   value="{{ old('username') }}" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email') }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Password -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="terms_accepted" value="1">
                                Terms & Conditions Accepted
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Create Student
                    </button>
                    <a href="{{ route('students.index') }}" class="btn btn-default">
                        <i class="fa fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection