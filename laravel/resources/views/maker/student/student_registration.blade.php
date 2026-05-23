@extends('layouts.app')

@section('title', 'Student Registration')

@section('content')
    <!-- Page Header -->
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 40px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 36px; font-weight: 700; margin-bottom: 10px;">
                <i class="fas fa-graduation-cap me-2"></i>Student Registration
            </h1>
            <p style="font-size: 16px; opacity: 0.9;">Register to find your dream job in civil engineering</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header text-white" style="background: #368ba2; padding: 20px;">
                        <h3 class="text-center font-weight-light my-2">
                            <i class="fas fa-user-graduate"></i> Student Registration Form
                        </h3>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('student.registration.submit') }}"
                              enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="plan" value="free">

                            <!-- Student Name & Mobile & Phone -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="name" class="form-control" id="name"
                                               placeholder="Student Name" value="{{ old('name') }}" required>
                                        <label for="name">Student Name <span
                                                    class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="mobile" class="form-control" id="mobile"
                                               placeholder="919876543210" value="{{ old('mobile') }}" required>
                                        <label for="mobile">Mobile Number <span class="text-danger">*</span></label>
                                        <small class="text-muted">Format: 919876543210</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="phone" class="form-control" id="phone"
                                               placeholder="Phone Number" value="{{ old('phone') }}">
                                        <label for="phone">Phone Number</label>
                                        <small class="text-muted">Optional</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Gender & DOB -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                                    <div class="mt-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="male"
                                                   value="male" {{ old('gender') == 'male' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="male">Male</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="female"
                                                   value="female"
                                                   {{ old('gender') == 'female' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="female">Female</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="date" name="dob" class="form-control" id="dob"
                                               value="{{ old('dob') }}" min="1960-01-01" max="{{ date('Y-m-d') }}"
                                               required>
                                        <label for="dob">Date Of Birth <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <!-- Experience & Course -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                    <textarea name="experience" class="form-control" id="experience"
                                              style="height: 100px"
                                              placeholder="Experience">{{ old('experience') }}</textarea>
                                        <label for="experience">Experience</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="course" class="form-control" id="course">
                                            <option value="">Select Your Qualified Course</option>
                                            <option value="10+2" {{ old('course') == '10+2' ? 'selected' : '' }}>10+2
                                            </option>
                                            <option value="B.Tech" {{ old('course') == 'B.Tech' ? 'selected' : '' }}>
                                                B.Tech
                                            </option>
                                            <option value="B.Arch" {{ old('course') == 'B.Arch' ? 'selected' : '' }}>
                                                B.Arch
                                            </option>
                                            <option value="D.Arch" {{ old('course') == 'D.Arch' ? 'selected' : '' }}>
                                                D.Arch
                                            </option>
                                            <option value="Polytechnic" {{ old('course') == 'Polytechnic' ? 'selected' : '' }}>
                                                Polytechnic
                                            </option>
                                            <option value="ITI" {{ old('course') == 'ITI' ? 'selected' : '' }}>ITI
                                            </option>
                                            <option value="Others Graduates" {{ old('course') == 'Others Graduates' ? 'selected' : '' }}>
                                                Others Graduates
                                            </option>
                                        </select>
                                        <label for="course">Course</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Qualification & Language -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="qualification" class="form-control" id="qualification"
                                               placeholder="Qualification" value="{{ old('qualification') }}">
                                        <label for="qualification">Other Qualifications</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="language" class="form-control" id="language">
                                            <option value="">Select Your spoken language</option>
                                            <option value="Hindi" {{ old('language') == 'Hindi' ? 'selected' : '' }}>
                                                Hindi
                                            </option>
                                            <option value="English" {{ old('language') == 'English' ? 'selected' : '' }}>
                                                English
                                            </option>
                                            <option value="Hindi & English" {{ old('language') == 'Hindi & English' ? 'selected' : '' }}>
                                                Both
                                            </option>
                                        </select>
                                        <label for="language">Language</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Nationality & Marital Status -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="nationality" class="form-control" id="nationality"
                                               placeholder="Nationality" value="{{ old('nationality') }}">
                                        <label for="nationality">Nationality</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select name="marital_status" class="form-control" id="marital_status">
                                            <option value="">Select Your marital status</option>
                                            <option value="Married" {{ old('marital_status') == 'Married' ? 'selected' : '' }}>
                                                Married
                                            </option>
                                            <option value="Bachelor" {{ old('marital_status') == 'Bachelor' ? 'selected' : '' }}>
                                                Bachelor
                                            </option>
                                        </select>
                                        <label for="marital_status">Marital Status</label>
                                    </div>
                                </div>
                            </div>

                            <!-- City & Pincode -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="city" class="form-control" id="city"
                                               placeholder="City" value="{{ old('city') }}">
                                        <label for="city">City</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="pincode" class="form-control" id="pincode"
                                               placeholder="Pincode" value="{{ old('pincode') }}">
                                        <label for="pincode">Pincode</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Photo & Resume -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Photo</label>
                                    <input type="file" name="photo" class="form-control" accept="image/*">
                                    <small class="text-muted">Max size: 2MB</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Your Resume (optional)</label>
                                    <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                                    <small class="text-muted">Max size: 5MB</small>
                                </div>
                            </div>

                            <!-- Username & Email -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" name="username" class="form-control" id="username"
                                               placeholder="Username" value="{{ old('username') }}" required>
                                        <label for="username">Your Username <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" name="email" class="form-control" id="email"
                                               placeholder="Email" value="{{ old('email') }}" required>
                                        <label for="email">Your Email <span class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <!-- Password & Confirm Password -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-1">
                                        <input type="password" name="password" class="form-control" id="password"
                                               placeholder="Password" required>
                                        <label for="password">Password <span class="text-danger">*</span></label>
                                    </div>
                                    @include('partials.password-strength', ['inputId' => 'password'])
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="password" name="password_confirmation" class="form-control"
                                               id="password_confirmation" placeholder="Confirm Password" required>
                                        <label for="password_confirmation">Confirm Password <span
                                                    class="text-danger">*</span></label>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms & Conditions -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="terms_accepted"
                                               id="terms_accepted" value="1" required>
                                        <label class="form-check-label" for="terms_accepted">
                                            I Agree With <a href="/terms-conditions" target="_blank">Terms &
                                                Conditions</a>
                                            <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                <a href="/" class="btn btn-secondary btn-lg me-2">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-lg" style="background: #00b19e; border: none; color: white;">
                                    <i class="fas fa-user-plus"></i> Register
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <div class="small">Already have an account? <a href="/login">Login here</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border-radius: 15px;
        }
        .card-header {
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
        }
        .form-floating > .form-control:focus ~ label {
            color: #368ba2;
        }
        .form-floating > .form-control:focus {
            border-color: #368ba2;
            box-shadow: 0 0 0 0.2rem rgba(54, 139, 162, 0.25);
        }
    </style>
@endpush
