@extends('layouts.app')

@section('title', 'My Profile - WorldMakers.in')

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
            $photo = asset('storage/'.$user->photo);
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

    <!-- Type-Specific Profile Info -->
    @if($profile)
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-file-earmark-text me-2"></i>{{ ucfirst($userType) }} Profile Details</h3>
        </div>
        <div class="box-body">
            <div class="row">
                @if($userType === 'student' && isset($profile->education))
                <div class="col-md-6">
                    <strong><i class="bi bi-book me-1"></i> Education:</strong>
                    <p>{{ $profile->education ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-briefcase me-1"></i> Experience:</strong>
                    <p>{{ $profile->experience ?? 'N/A' }}</p>
                </div>
                @elseif($userType === 'supplier' && isset($profile->company_name))
                <div class="col-md-6">
                    <strong><i class="bi bi-building me-1"></i> Company Name:</strong>
                    <p>{{ $profile->company_name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-geo-alt me-1"></i> Location:</strong>
                    <p>{{ $profile->city ?? 'N/A' }}</p>
                </div>
                @elseif($userType === 'company' && isset($profile->company_name))
                <div class="col-md-6">
                    <strong><i class="bi bi-building me-1"></i> Company Name:</strong>
                    <p>{{ $profile->company_name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-geo-alt me-1"></i> Address:</strong>
                    <p>{{ $profile->address ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <strong><i class="bi bi-briefcase me-1"></i> Industry:</strong>
                    <p>{{ $profile->company_type ?? 'N/A' }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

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
