@extends('layouts.app')

@section('title', 'Student Dashboard - WorldMakers.in')

@push('styles')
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
    
    .box-body {
        padding: 20px;
    }
    
    /* Mobile sidebar toggle */
    .mobile-sidebar-toggle {
        display: none;
        position: fixed;
        top: 70px;
        left: 10px;
        z-index: 1000;
        background: #3c8dbc;
        color: white;
        border: none;
        padding: 10px;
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
            z-index: 999;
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
            z-index: 998;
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

    <!-- Profile Section -->
    <div class="box">
        <div class="box-body">

            {{-- Profile Photo --}}
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="col-md-12 text-center">

                        @php
                            $user = auth('student')->user();
                            $photo = 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                            
                            // Use full laravel/storage/app/public/ path
                            if ($user && $user->photo) {
                                $photoPath = $user->photo;
                                // Add full path prefix
                                $photo = '/laravel/storage/app/public/' . $photoPath;
                            }
                            
                            // Try student profile photo
                            if (isset($profileToShow) && $profileToShow->photo) {
                                $photoPath = $profileToShow->photo;
                                $photo = '/laravel/storage/app/public/' . $photoPath;
                            }
                        @endphp

                        <img src="{{ $photo }}"
                             style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #ddd;">
                        <br><br>

                    </div>
                    <br><br>
                </div>
            </div>

            @php
                $user = auth('student')->user();
                error_log('Auth User Data: ' . json_encode($user ? $user->toArray() : 'No user found'));
                error_log('Auth Guard: ' . json_encode(auth()->guard()));
            @endphp
            
            <div class="row">
                <div class="col-md-4">
                    <strong>Name:</strong>
                    <p>{{ $user->name ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Username:</strong>
                    <p>{{ $user->username ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Email:</strong>
                    <p>{{ $user->email ?? 'N/A' }}</p>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <strong>Mobile:</strong>
                    <p>{{ $user->phone ?? 'N/A' }}</p>
                </div>

                <div class="col-md-4">
                    <strong>Account Type:</strong>
                    <p><span class="badge bg-info">{{ $user->type ?? 'Student' }}</span></p>
                </div>

                <div class="col-md-4">
                    <strong>Status:</strong>
                    <p>{{ ($user->is_active ?? true) ? 'Active' : 'Inactive' }}</p>
                </div>
            </div>

            {{-- Student Profile Info --}}
            @php
                $studentUser = auth('student')->user();
                $studentProfile = null;
                
                if ($studentUser) {
                    error_log('Student User Data: ' . json_encode($studentUser->toArray()));
                    
                    // Check if student profile exists in database for this user ID
                    $directProfile = \App\Models\StudentProfile::where('user_id', $studentUser->id)->first();
                    error_log('Direct Student Profile Query: ' . json_encode($directProfile ? $directProfile->toArray() : 'No profile found for user_id ' . $studentUser->id));
                    
                                        
                    // Try to get student profile relationship
                    try {
                        $studentProfile = $studentUser->studentProfile;
                        error_log('Student Profile Data: ' . json_encode($studentProfile ? $studentProfile->toArray() : 'No student profile'));
                    } catch (Exception $e) {
                        error_log('Error getting student profile: ' . $e->getMessage());
                        $studentProfile = $directProfile; // Use direct query result as fallback
                    }
                } else {
                    error_log('No student user found');
                }
                
                error_log('Student Profile Check: ' . ($studentProfile ? 'Found' : 'Not found'));
            @endphp
            
            @if($studentUser && ($studentProfile || $directProfile))
                @php
                    $profileToShow = $studentProfile ?: $directProfile;
                @endphp
                <div class="row">
                    <div class="col-md-4">
                        <strong>Mobile:</strong>
                        <p>{{ $profileToShow->mobile ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Gender:</strong>
                        <p>{{ ucfirst($profileToShow->gender ?? 'N/A') }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Date of Birth:</strong>
                        <p>{{ $profileToShow->dob ? date('d M Y', strtotime($profileToShow->dob)) : 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <strong>Experience:</strong>
                        <p>{{ $profileToShow->experience ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Course:</strong>
                        <p>{{ $profileToShow->course ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Qualification:</strong>
                        <p>{{ $profileToShow->qualification ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <strong>Language:</strong>
                        <p>{{ $profileToShow->language ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Nationality:</strong>
                        <p>{{ $profileToShow->nationality ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Marital Status:</strong>
                        <p>{{ ucfirst($profileToShow->marital_status ?? 'N/A') }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <strong>City:</strong>
                        <p>{{ $profileToShow->city ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Pincode:</strong>
                        <p>{{ $profileToShow->pincode ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Terms Accepted:</strong>
                        <p>{{ $profileToShow->terms_accepted ? 'Yes' : 'No' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Photo:</strong>
                        <p>{{ $profileToShow->photo ? 'Uploaded' : 'Not Uploaded' }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Resume:</strong>
                        <p>{{ $profileToShow->resume ? 'Uploaded' : 'Not Uploaded' }}</p>
                    </div>
                </div>
            @else
                <div class="alert alert-warning">
                    <strong>Debug Info:</strong><br>
                    Student User: {{ $studentUser ? 'Found' : 'Not Found' }}<br>
                    Student Profile: {{ $studentProfile ? 'Found' : 'Not Found' }}<br>
                    Direct Profile: {{ $directProfile ? 'Found' : 'Not Found' }}<br>
                    User ID: {{ $studentUser ? $studentUser->id : 'N/A' }}<br>
                    User Type: {{ $studentUser ? $studentUser->type : 'N/A' }}
                </div>
            @endif

        </div>
    </div>

    <!-- Subscription & Job Limits Section -->
    @if($subscriptionStats)
    <div class="box box-info">
        <div class="box-header with-border" style="background:#f8f9fa;padding:15px 20px;border-bottom:1px solid #e9ecef;">
            <h3 class="box-title" style="font-size:16px;font-weight:600;">
                <i class="bi bi-credit-card me-2"></i>Subscription &amp; Job Limits
                <a href="{{ route('subscription.my-plan') }}" class="btn btn-sm btn-outline-primary ms-3" style="font-size:12px;">View Full Plan</a>
            </h3>
        </div>
        <div class="box-body" style="padding:20px;">
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="small-box bg-aqua" style="border-radius:8px;padding:15px;background:#00c0ef!important;color:#fff;position:relative;overflow:hidden;">
                        <div class="inner">
                            <h3 style="font-size:28px;font-weight:700;margin:0 0 5px;">{{ $subscriptionStats['plan_display_name'] }}</h3>
                            <p style="margin:0;font-size:14px;">Current Plan</p>
                        </div>
                        <div style="position:absolute;top:10px;right:10px;font-size:36px;opacity:0.3;"><i class="bi bi-award"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="small-box bg-green" style="border-radius:8px;padding:15px;background:#00a65a!important;color:#fff;position:relative;overflow:hidden;">
                        <div class="inner">
                            <h3 style="font-size:28px;font-weight:700;margin:0 0 5px;">{{ $subscriptionStats['job_applications_limit'] }}</h3>
                            <p style="margin:0;font-size:14px;">Total Applications</p>
                        </div>
                        <div style="position:absolute;top:10px;right:10px;font-size:36px;opacity:0.3;"><i class="bi bi-send"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="small-box bg-yellow" style="border-radius:8px;padding:15px;background:#f39c12!important;color:#fff;position:relative;overflow:hidden;">
                        <div class="inner">
                            <h3 style="font-size:28px;font-weight:700;margin:0 0 5px;">{{ $subscriptionStats['job_applications_used'] }}</h3>
                            <p style="margin:0;font-size:14px;">Applications Used</p>
                        </div>
                        <div style="position:absolute;top:10px;right:10px;font-size:36px;opacity:0.3;"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="small-box bg-purple" style="border-radius:8px;padding:15px;background:#9b59b6!important;color:#fff;position:relative;overflow:hidden;">
                        <div class="inner">
                            <h3 style="font-size:28px;font-weight:700;margin:0 0 5px;">{{ $subscriptionStats['job_applications_remaining'] }}</h3>
                            <p style="margin:0;font-size:14px;">Applications Remaining</p>
                        </div>
                        <div style="position:absolute;top:10px;right:10px;font-size:36px;opacity:0.3;"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Companies Section -->
    <div class="box">
        <div class="box-header text-center" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="section-title" style="flex: 1; margin: 0;">COMPANIES</h2>
            <a href="{{ url('/companies') }}" class="btn btn-sm btn-primary" style="background: #74b0c1; border: none;">
                <i class="fa fa-arrow-right"></i> View All
            </a>
        </div>
        <div class="box-body">
            @php
                $categories = \App\Http\Controllers\Maker\CompanyController::getCategoriesForDashboard();
            @endphp

            <div class="row text-center">
                @foreach($categories as $index => $category)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/companies/category/' . $category->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $category->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $category->name }}</p>
                        </a>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    <!-- Suppliers Section -->
    <div class="box">
        <div class="box-header text-center" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="section-title" style="flex: 1; margin: 0;">SUPPLIERS</h2>
            <a href="{{ url('/suppliers') }}" class="btn btn-sm btn-primary" style="background: #74b0c1; border: none;">
                <i class="fa fa-arrow-right"></i> View All
            </a>
        </div>
        <div class="box-body">
            @php
                $supplierCategories = \App\Http\Controllers\Maker\SupplierController::getCategoriesForDashboard();
            @endphp

            <div class="row text-center">
                @foreach($supplierCategories as $category)
                    <div class="col-md-2 col-sm-4 col-xs-6">
                        <a href="{{ url('/suppliers/category/' . $category->id) }}" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi {{ $category->icon }}" style="font-size: 3rem;"></i>
                            </div>
                            <p>{{ $category->name }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Student Quick Actions -->
    <div class="box">
        <div class="box-header text-center">
            <h2 class="section-title">STUDENT ACTIONS</h2>
        </div>
        <div class="box-body">
            <div class="row text-center">
                <div class="col-md-3 col-sm-6 col-xs-6">
                    @if(isset($profileToShow) && $profileToShow->resume)
                        <a href="/laravel/storage/app/public/{{ $profileToShow->resume }}" target="_blank" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
                            </div>
                            <p>My Resume</p>
                        </a>
                    @else
                        <a href="#" class="dashboard-card">
                            <div class="icon-box">
                                <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
                            </div>
                            <p>My Resume</p>
                        </a>
                    @endif
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="{{ url('/jobs') }}" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-search" style="font-size: 3rem;"></i>
                        </div>
                        <p>Find Jobs</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="{{ url('/profile') }}" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-person" style="font-size: 3rem;"></i>
                        </div>
                        <p>Profile Settings</p>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-6">
                    <a href="{{ route('jobs.my-applications') }}" class="dashboard-card">
                        <div class="icon-box">
                            <i class="bi bi-file-earmark-check" style="font-size: 3rem;"></i>
                        </div>
                        <p>My Applications</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .profile-item {
            padding: 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }

        .profile-item strong {
            display: block;
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .profile-item p {
            margin: 0;
            color: #333;
            font-size: 15px;
            font-weight: 500;
        }

        .section-title {
            color: #3c8dbc;
            font-weight: 600;
            margin: 20px 0;
        }

        .dashboard-card {
            display: block;
            padding: 30px 15px;
            margin-bottom: 20px;
            background: white;
            border: 2px solid #e8e8e8;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            min-height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            border-color: #74b0c1;
            box-shadow: 0 4px 16px rgba(116, 176, 193, 0.2);
            text-decoration: none;
        }

        .dashboard-card:hover .icon-box {
            background: linear-gradient(135deg, #74b0c1 0%, #5a8fa3 100%);
        }

        .dashboard-card:hover .icon-box i {
            color: white;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            background: #f5f5f5;
            transition: all 0.3s ease;
        }

        .icon-box i {
            color: #5a8fa3;
            transition: color 0.3s ease;
            font-size: 2rem;
        }

        .dashboard-card p {
            font-size: 13px;
            font-weight: 600;
            margin: 0;
            line-height: 1.5;
            color: #333;
            text-align: center;
        }
    </style>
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
