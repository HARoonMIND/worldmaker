@extends('layouts.app')

@section('title', 'My Profile - WorldMakers.in')

@push('styles')
<link href="{{ asset('la-assets/css/responsive.css?v=22') }}" rel="stylesheet" type="text/css"/>
<style>
    /* Sidebar styles for frontend layout */
    .main-sidebar {
        position: sticky;
        top: 0;
        height: 100vh;
        overflow-y: auto;
        background: #222d32;
        min-height: 100vh;
    }
    
    .sidebar {
        padding-top: 20px;
    }
    
    .sidebar-menu {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .sidebar-menu > li {
        position: relative;
        margin: 0;
        padding: 0;
    }
    
    .sidebar-menu > li > a {
        padding: 12px 15px 12px 15px;
        display: block;
        color: #b8c7ce;
        text-decoration: none;
        border-left: 3px solid transparent;
    }
    
    .sidebar-menu > li > a:hover,
    .sidebar-menu > li.active > a {
        color: #fff;
        background: #1e282c;
        border-left-color: #3c8dbc;
    }
    
    .sidebar-menu > li > a > i {
        width: 20px;
        margin-right: 10px;
    }
    
    .sidebar-menu > li.header {
        padding: 10px 15px 10px 15px;
        background: #1a2226;
        color: #4b646f;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }
    
    /* Override box styles for better frontend integration */
    .box {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        border: none;
    }
    
    .box-header {
        background: #f8f9fa;
        padding: 15px 20px;
        border-bottom: 1px solid #e9ecef;
        border-radius: 8px 8px 0 0;
    }
    
    .box-header.with-border {
        border-bottom: 1px solid #e9ecef;
    }
    
    .box-body {
        padding: 20px;
    }
    
    /* Small box styles */
    .small-box {
        border-radius: 8px;
        margin-bottom: 20px;
        display: block;
        position: relative;
        overflow: hidden;
    }
    
    .small-box .inner {
        padding: 15px;
    }
    
    .small-box h3 {
        font-size: 28px;
        font-weight: bold;
        margin: 0 0 5px 0;
        white-space: nowrap;
        padding: 0;
    }
    
    .small-box p {
        font-size: 15px;
        margin: 0;
    }
    
    .small-box .icon {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 40px;
        opacity: 0.3;
    }
    
    .bg-aqua { background: #00c0ef !important; color: #fff !important; }
    .bg-green { background: #00a65a !important; color: #fff !important; }
    .bg-yellow { background: #f39c12 !important; color: #fff !important; }
    .bg-red { background: #dd4b39 !important; color: #fff !important; }
    /* z-index: 99999999;*/
    /* Mobile sidebar toggle */
    .mobile-sidebar-toggle
    {
        display: none;
        position: fixed;
        top: 85px;
        right: 10px;
        z-index: 99999999;
        background: #3c8dbc;
        color: white;
        border: none;
        padding: 5px 16px;
        border-radius: 5px;
    }
    
    @media (max-width: 767px) {
        .mobile-sidebar-toggle {
            display: block;
        }
        
        .main-sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100vh;
            z-index: 9999999;
            transition: left 0.3s ease;
        }
        
        .main-sidebar.show {
            left: 0;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            display: none;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
    }
</style>
@endpush

@section('content')
    <!-- Mobile Sidebar Toggle -->
    <button class="mobile-sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-none d-md-block">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Mobile Sidebar -->
            <div class="main-sidebar d-md-none" id="mobileSidebar">
                @include('maker.layouts.partials.sidebar')
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">

    @include("maker.message")

    <!-- Bootstrap Icons (Free) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @php
        // Get user from appropriate guard
        $user = null;
        $guardName = 'web';
        
        if (Auth::guard('student')->check()) {
            $user = Auth::guard('student')->user();
            $guardName = 'student';
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
        }
        
        if (!$user) {
            $user = auth()->user();
        }
        
        $userType = $user ? $user->type : 'student';
        
        // Get photo
        $photo = 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
        if ($user && $user->photo) {
            $photo = \Illuminate\Support\Facades\Storage::url($user->photo);
        }
        
        // Get profile based on type
        $profile = null;
        if ($user) {
            if ($userType === 'student') {
                $profile = \App\Models\StudentProfile::where('user_id', $user->id)->first();
            } elseif ($userType === 'supplier') {
                $profile = \App\Models\SupplierProfile::where('user_id', $user->id)->first();
            } elseif ($userType === 'company') {
                $profile = \App\Models\CompanyProfile::where('user_id', $user->id)->first();
            }
        }
        
        // Get subscription/order info if available
        $latestOrder = null;
        if ($user) {
            $latestOrder = \App\Models\Order::where('email', $user->email)
                ->where('status', 'completed')
                ->orderBy('created_at', 'desc')
                ->first();
        }
        
        // Job limits based on plan
        $jobLimits = [
            'FREE' => 2,
            'SILVER' => 10,
            'GOLD' => 25,
            'DIAMOND' => 50
        ];
        
        $currentPlan = $latestOrder ? $latestOrder->plan_name : 'FREE';
        $jobLimit = $jobLimits[$currentPlan] ?? 2;
        
        // Count jobs posted by user
        $jobsPosted = 0;
        if ($user && in_array($userType, ['supplier', 'company'])) {
            $jobsPosted = \App\Models\Job::where('user_id', $user->id)->count();
        }
        
        $jobsRemaining = max(0, $jobLimit - $jobsPosted);
    @endphp

    @if($user)
    <!-- Profile Section -->
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-person-circle me-2"></i>Profile Information</h3>
        </div>
        <div class="box-body">

            {{-- Profile Photo --}}
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ $photo }}"
                         style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #ddd;">
                    <br><br>
                    <span class="badge bg-primary" style="font-size: 14px; padding: 8px 15px;">
                        <i class="bi bi-person-badge me-1"></i> {{ ucfirst($userType) }} Account
                    </span>
                </div>
            </div>

            <hr>

            <!-- Basic Info -->
            <div class="row">
                <div class="col-md-4">
                    <strong><i class="bi bi-person me-1"></i> Name:</strong>
                    <p>{{ $user->name ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-at me-1"></i> Username:</strong>
                    <p>{{ $user->username ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-envelope me-1"></i> Email:</strong>
                    <p>{{ $user->email ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong><i class="bi bi-telephone me-1"></i> Phone:</strong>
                    <p>{{ $user->phone ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-shield-check me-1"></i> Status:</strong>
                    <p>
                        @if($user->is_active ?? true)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-warning">Pending Approval</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-4">
                    <strong><i class="bi bi-calendar me-1"></i> Member Since:</strong>
                    <p>{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscription Info -->
    <div class="box box-info">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-credit-card me-2"></i>Subscription & Job Limits</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="small-box bg-aqua">
                        <div class="inner">
                            <h3>{{ $currentPlan }}</h3>
                            <p>Current Plan</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-award"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-green">
                        <div class="inner">
                            <h3>{{ $jobLimit }}</h3>
                            <p>Job Posting Limit</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-yellow">
                        <div class="inner">
                            <h3>{{ $jobsPosted }}</h3>
                            <p>Jobs Posted</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="small-box bg-red">
                        <div class="inner">
                            <h3>{{ $jobsRemaining }}</h3>
                            <p>Jobs Remaining</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>
            </div>

            @if($latestOrder)
            <div class="row">
                <div class="col-md-12">
                    <h4>Last Subscription Details</h4>
                    <table class="table table-bordered">
                        <tr>
                            <td><strong>Plan:</strong></td>
                            <td>{{ $latestOrder->plan_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Amount:</strong></td>
                            <td>₹{{ number_format($latestOrder->amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td><span class="badge bg-success">{{ ucfirst($latestOrder->status) }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Date:</strong></td>
                            <td>{{ $latestOrder->created_at->format('M d, Y') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i> You are currently on the FREE plan. 
                <a href="{{ url('/subscription') }}" class="alert-link">Upgrade now</a> to post more jobs.
            </div>
            @endif
        </div>
    </div>

    <!-- Editable Profile Form -->
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-pencil-square me-2"></i>Edit {{ ucfirst($userType) }} Profile</h3>
        </div>
        <div class="box-body">
            @if(session('profile_success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>{{ session('profile_success') }}
                </div>
            @endif

            @if(session('profile_error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('profile_error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Student Profile Form -->
            @if($userType === 'student')
            <form method="POST" action="{{ route('profile.update.student') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control" id="student_name"
                                   placeholder="Student Name" value="{{ $profile->student_name ?? $user->name ?? old('name') }}" required>
                            <label for="student_name">Student Name <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating mb-3">
                            <input type="text" name="mobile" class="form-control" id="student_mobile"
                                   placeholder="Mobile Number" value="{{ $profile->mobile ?? $user->phone ?? old('mobile') }}" required>
                            <label for="student_mobile">Mobile Number <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating mb-3">
                            <input type="text" name="phone" class="form-control" id="student_phone"
                                   placeholder="Phone Number" value="{{ $profile->phone ?? old('phone') }}">
                            <label for="student_phone">Phone Number</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Gender <span class="text-danger">*</span></label>
                        <div class="mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="male"
                                       value="male" {{ ($profile->gender ?? old('gender')) == 'male' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="male">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="female"
                                       value="female" {{ ($profile->gender ?? old('gender')) == 'female' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="female">Female</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="date" name="dob" class="form-control" id="student_dob"
                                   value="{{ $profile->dob ?? old('dob') }}" min="1960-01-01" max="{{ date('Y-m-d') }}"
                                   required>
                            <label for="student_dob">Date Of Birth <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <textarea name="experience" class="form-control" id="student_experience"
                                      style="height: 100px" placeholder="Experience">{{ $profile->experience ?? old('experience') }}</textarea>
                            <label for="student_experience">Experience</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <select name="course" class="form-control" id="student_course">
                                <option value="">Select Your Qualified Course</option>
                                <option value="10+2" {{ ($profile->course ?? old('course')) == '10+2' ? 'selected' : '' }}>10+2</option>
                                <option value="B.Tech" {{ ($profile->course ?? old('course')) == 'B.Tech' ? 'selected' : '' }}>B.Tech</option>
                                <option value="B.Arch" {{ ($profile->course ?? old('course')) == 'B.Arch' ? 'selected' : '' }}>B.Arch</option>
                                <option value="D.Arch" {{ ($profile->course ?? old('course')) == 'D.Arch' ? 'selected' : '' }}>D.Arch</option>
                                <option value="Polytechnic" {{ ($profile->course ?? old('course')) == 'Polytechnic' ? 'selected' : '' }}>Polytechnic</option>
                                <option value="ITI" {{ ($profile->course ?? old('course')) == 'ITI' ? 'selected' : '' }}>ITI</option>
                                <option value="Others Graduates" {{ ($profile->course ?? old('course')) == 'Others Graduates' ? 'selected' : '' }}>Others Graduates</option>
                            </select>
                            <label for="student_course">Course</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="qualification" class="form-control" id="student_qualification"
                                   placeholder="Qualification" value="{{ $profile->qualification ?? old('qualification') }}">
                            <label for="student_qualification">Other Qualifications</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <select name="language" class="form-control" id="student_language">
                                <option value="">Select Your spoken language</option>
                                <option value="Hindi" {{ ($profile->language ?? old('language')) == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                                <option value="English" {{ ($profile->language ?? old('language')) == 'English' ? 'selected' : '' }}>English</option>
                                <option value="Hindi & English" {{ ($profile->language ?? old('language')) == 'Hindi & English' ? 'selected' : '' }}>Both</option>
                            </select>
                            <label for="student_language">Language</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="city" class="form-control" id="student_city"
                                   placeholder="City" value="{{ $profile->city ?? old('city') }}">
                            <label for="student_city">City</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="pincode" class="form-control" id="student_pincode"
                                   placeholder="Pincode" value="{{ $profile->pincode ?? old('pincode') }}">
                            <label for="student_pincode">Pincode</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Your Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                        <small class="text-muted">Max size: 2MB</small>
                        @if($profile && $profile->photo)
                            <br><small>Current: <a href="{{ \Illuminate\Support\Facades\Storage::url($profile->photo) }}" target="_blank">View Photo</a></small>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Your Resume (optional)</label>
                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                        <small class="text-muted">Max size: 5MB</small>
                        @if($profile && $profile->resume)
                            <br><small>Current: <a href="{{ \Illuminate\Support\Facades\Storage::url($profile->resume) }}" target="_blank">View Resume</a></small>
                        @endif
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Update Profile
                    </button>
                </div>
            </form>

            <!-- Supplier Profile Form -->
            @elseif($userType === 'supplier')
            <form method="POST" action="{{ route('profile.update.supplier') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <input type="text" name="name" class="form-control" id="supplier_name"
                                   placeholder="Company Name, Firm Name, Shop Name etc...." value="{{ $profile->name ?? $user->name ?? old('name') }}" required>
                            <label for="supplier_name">Material Suppliers Name <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="company_name" class="form-control" id="supplier_company_name"
                                   placeholder="Company Name" value="{{ $profile->company_name ?? old('company_name') }}">
                            <label for="supplier_company_name">Company Name</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <select name="supplier_category_id" class="form-control" id="supplier_category_id" required>
                                <option value="">Select Supplier Type</option>
                                @php
                                    $categories = \App\Models\SupplierCategory::where('is_active', true)->orderBy('sort_order')->get();
                                @endphp
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ ($profile->supplier_category_id ?? old('supplier_category_id')) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="supplier_category_id">Supplier Category <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <textarea name="address" class="form-control" id="supplier_address" placeholder="Enter Address"
                              style="height: 80px" required>{{ $profile->address ?? old('address') }}</textarea>
                    <label for="supplier_address">Company Address <span class="text-danger">*</span></label>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="pincode" class="form-control" id="supplier_pincode"
                                   placeholder="Enter Pincode" value="{{ $profile->pincode ?? old('pincode') }}" required>
                            <label for="supplier_pincode">Pincode <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="phone" class="form-control" id="supplier_phone"
                                   placeholder="Phone Number" value="{{ $profile->phone ?? $user->phone ?? old('phone') }}" required>
                            <label for="supplier_phone">Phone Number <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="city" class="form-control" id="supplier_city"
                                   placeholder="City" value="{{ $profile->city ?? old('city') }}" required>
                            <label for="supplier_city">City <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="time" name="opening_time" class="form-control" id="opening_time"
                                   value="{{ $profile->opening_time ?? old('opening_time') }}">
                            <label for="opening_time">Opening Time</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="time" name="closing_time" class="form-control" id="closing_time"
                                   value="{{ $profile->closing_time ?? old('closing_time') }}">
                            <label for="closing_time">Closing Time</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company Logo</label>
                        <input type="file" name="logo" class="form-control" accept="image/*">
                        <small class="text-muted">Max size: 2MB</small>
                        @if($profile && $profile->logo)
                            <br><small>Current: <a href="{{ \Illuminate\Support\Facades\Storage::url($profile->logo) }}" target="_blank">View Logo</a></small>
                        @endif
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <textarea name="description" class="form-control" id="supplier_description" placeholder="Description"
                              style="height: 100px">{{ $profile->description ?? old('description') }}</textarea>
                    <label for="supplier_description">Description</label>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Update Profile
                    </button>
                </div>
            </form>

            <!-- Company Profile Form -->
            @elseif($userType === 'company')
            <form method="POST" action="{{ route('profile.update.company') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <select name="company_type" class="form-select" id="company_type" required>
                                <option value="">Select Company Type</option>
                                <option value="other_companies" {{ ($profile->company_type ?? old('company_type')) == 'other_companies' ? 'selected' : '' }}>Other Companies</option>
                                <option value="contractors" {{ ($profile->company_type ?? old('company_type')) == 'contractors' ? 'selected' : '' }}>Contractors</option>
                                <option value="builders" {{ ($profile->company_type ?? old('company_type')) == 'builders' ? 'selected' : '' }}>Builders</option>
                                <option value="valuers" {{ ($profile->company_type ?? old('company_type')) == 'valuers' ? 'selected' : '' }}>Valuers</option>
                                <option value="designers_planners" {{ ($profile->company_type ?? old('company_type')) == 'designers_planners' ? 'selected' : '' }}>Designers & Planners</option>
                                <option value="tender" {{ ($profile->company_type ?? old('company_type')) == 'tender' ? 'selected' : '' }}>Tender</option>
                                <option value="property_dealers" {{ ($profile->company_type ?? old('company_type')) == 'property_dealers' ? 'selected' : '' }}>Property Dealers</option>
                                <option value="other" {{ ($profile->company_type ?? old('company_type')) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            <label for="company_type">Company Type <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="company_name" class="form-control" id="company_name"
                                   placeholder="Company Name" value="{{ $profile->company_name ?? $user->name ?? old('company_name') }}" required>
                            <label for="company_name">Company Name <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="age_of_company" class="form-control" id="age_of_company"
                                   placeholder="Age of Company" value="{{ $profile->age_of_company ?? old('age_of_company') }}">
                            <label for="age_of_company">Age of the Company</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="number" name="number_of_members" class="form-control" id="number_of_members"
                                   placeholder="Number of Members" value="{{ $profile->number_of_members ?? old('number_of_members') }}">
                            <label for="number_of_members">Number of Members</label>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="city" class="form-control" id="company_city"
                                   placeholder="City" value="{{ $profile->city ?? old('city') }}">
                            <label for="company_city">City</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating mb-3">
                            <input type="text" name="phone" class="form-control" id="company_phone"
                                   placeholder="Phone Number" value="{{ $profile->mobile ?? $user->phone ?? old('phone') }}" required>
                            <label for="company_phone">Phone Number <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <textarea name="address" class="form-control" id="company_address" placeholder="Enter Address"
                              style="height: 80px" required>{{ $profile->address ?? old('address') }}</textarea>
                    <label for="company_address">Company Address <span class="text-danger">*</span></label>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Update Profile
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>

    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i> User information not available. Please log in.
    </div>
    @endif

@push('scripts')
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

// Close sidebar when clicking outside
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const toggle = document.querySelector('.mobile-sidebar-toggle');
    
    if (!sidebar.contains(event.target) && !toggle.contains(event.target) && sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }
});
</script>
@endpush
    
            </div>
        </div>
    </div>
@endsection
