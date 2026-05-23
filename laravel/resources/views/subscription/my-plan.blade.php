@extends("layouts.app")

@section('title', 'My Subscription - WorldMakers.in')

@section("content")
<div class="sidebar-mini layout-fixed">
<div class="wrapper">
    
    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4" style="position: fixed; height: 100vh; overflow-y: auto;">
        <!-- Brand Logo -->
        <a href="{{ url('/dashboard') }}" class="brand-link">
            <i class="brand-image fas fa-building img-circle elevation-3" style="opacity: .8; font-size: 2rem; color: white;"></i>
            <span class="brand-text font-weight-light">WorldMakers</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <i class="fas fa-user img-circle elevation-2" style="font-size: 2.5rem; color: white; background: rgba(255,255,255,0.1); padding: 10px; border-radius: 50%;"></i>
                </div>
                <div class="info">
                    <a href="#" class="d-block text-white">{{ Auth::user()->name ?? 'User' }}</a>
                </div>
            </div>

            <!-- SidebarSearch Form -->
            <div class="form-inline">
                <div class="input-group" data-widget="sidebar-search">
                    <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                    <div class="input-group-append">
                        <button class="btn btn-sidebar">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ url('/dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/profile') }}" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>My Profile</p>
                        </a>
                    </li>
                    
                    <li class="nav-header">SUBSCRIPTION</li>
                    <li class="nav-item">
                        <a href="{{ route('subscription.plans') }}" class="nav-link">
                            <i class="nav-icon fas fa-star"></i>
                            <p>Subscription Plans</p>
                        </a>
                    </li>
                    <li class="nav-item active">
                        <a href="{{ route('subscription.my-plan') }}" class="nav-link">
                            <i class="nav-icon fas fa-credit-card"></i>
                            <p>My Subscription</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('subscription.billing') }}" class="nav-link">
                            <i class="nav-icon fas fa-file-invoice"></i>
                            <p>Billing History</p>
                        </a>
                    </li>
                    
                    <li class="nav-header">JOBS</li>
                    <li class="nav-item">
                        <a href="{{ route('jobs.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Browse Jobs</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('/my-applications') }}" class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>My Applications</p>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="{{ url('/hr/student/changePassword') }}" class="nav-link">
                            <i class="nav-icon fas fa-key"></i>
                            <p>Change Password</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <button id="sidebar-toggle" class="btn btn-link text-dark p-0 mr-3" style="font-size: 1.5rem;" onclick="toggleSidebar()">
                                <i class="fas fa-bars"></i>
                            </button>
                            <h1 class="m-0">My Subscription Plan</h1>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('subscription.plans') }}">Subscription</a></li>
                            <li class="breadcrumb-item active">My Plan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
            <!-- Bootstrap Icons (Free) -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

            <style>
                /* Fix sidebar and content positioning */
                .main-sidebar {
                    position: fixed !important;
                    top: 0;
                    left: 0;
                    height: 100vh;
                    z-index: 1038;
                }
                
                .content-wrapper {
                    margin-left: 250px;
                    min-height: 100vh;
                    background-color: #f4f6f9;
                    padding-bottom: 60px; /* Space for existing footer */
                }
                
                /* Sidebar toggle functionality */
                .sidebar-collapsed {
                    margin-left: 0 !important;
                }
                
                .sidebar-collapsed + .main-sidebar {
                    transform: translateX(-100%);
                    transition: transform 0.3s ease-in-out;
                }
                
                .main-sidebar {
                    transition: transform 0.3s ease-in-out;
                }
                
                .content-wrapper {
                    transition: margin-left 0.3s ease-in-out;
                }
                
                #sidebar-toggle:hover {
                    background-color: rgba(0,0,0,0.05);
                    border-radius: 4px;
                }
                
                @media (max-width: 768px) {
                    .content-wrapper {
                        margin-left: 0;
                    }
                    
                    .main-sidebar {
                        transform: translateX(-100%);
                    }
                    
                    .main-sidebar.sidebar-open {
                        transform: translateX(0);
                    }
                }
                
                /* Ensure content doesn't overlap */
                body {
                    overflow-x: hidden;
                }
                
                /* Fix box styling */
                .box {
                    background: white;
                    border-radius: 0.25rem;
                    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
                    margin-bottom: 1rem;
                }
                
                .box-header {
                    border-bottom: 1px solid rgba(0,0,0,.125);
                    padding: 1rem;
                }
                
                .box-body {
                    padding: 1rem;
                }
                
                /* Fix sidebar link colors */
                .main-sidebar .nav-link {
                    color: #c2c7d0 !important;
                }
                
                .main-sidebar .nav-link:hover {
                    color: #ffffff !important;
                    background-color: rgba(255, 255, 255, 0.1);
                }
                
                .main-sidebar .nav-link.active {
                    color: #ffffff !important;
                    background-color: rgba(255, 255, 255, 0.15);
                }
                
                .main-sidebar .nav-header {
                    color: #868e96 !important;
                    background-color: transparent;
                }
                
                .main-sidebar .brand-link {
                    color: #ffffff !important;
                }
                
                .main-sidebar .brand-text {
                    color: #ffffff !important;
                }
                
                .main-sidebar .user-panel .info a {
                    color: #ffffff !important;
                }
                
                .main-sidebar .nav-link i {
                    color: #28a745 !important;
                }
                
                .main-sidebar .nav-link:hover i {
                    color: #ffffff !important;
                }
                
                .main-sidebar .nav-link.active i {
                    color: #ffffff !important;
                }
            </style>

            <!-- Page Header -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="bi bi-star me-2"></i>My Subscription Plan</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4>Current Plan: <span class="badge bg-primary" style="font-size: 16px;">{{ $stats['plan_display_name'] }}</span></h4>
                            <p class="text-muted">Manage your subscription and view your usage statistics</p>
                            @if($stats['expires_at'])
                                <p class="text-muted">Expires: {{ $stats['expires_at']->format('M d, Y') }}</p>
                            @endif
                        </div>
                        <div class="col-md-4 text-end">
                            @if($stats['current_plan'] === 'FREE')
                                <a href="{{ route('subscription.plans') }}" class="btn btn-success">
                                    <i class="bi bi-arrow-up-circle me-2"></i>Upgrade Plan
                                </a>
                            @else
                                <button class="btn btn-warning" onclick="renewPlan()">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Renew Plan
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Usage Statistics -->
            <div class="box box-info">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="bi bi-graph-up me-2"></i>Usage Statistics</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="small-box bg-aqua">
                                <div class="inner">
                                    <h3>{{ $stats['plan_display_name'] }}</h3>
                                    <p>Current Plan</p>
                                </div>
                                <div class="icon">
                                    <i class="bi bi-award"></i>
                                </div>
                            </div>
                        </div>
                        
                        @if($userType === 'student')
                            <div class="col-md-4">
                                <div class="small-box bg-green">
                                    <div class="inner">
                                        <h3>{{ $stats['job_applications_limit'] >= 50 ? 'Unlimited' : $stats['job_applications_limit'] }}</h3>
                                        <p>Job Applications</p>
                                    </div>
                                    <div class="icon">
                                        <i class="bi bi-send"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-yellow">
                                    <div class="inner">
                                        <h3>{{ $stats['job_applications_used'] }}</h3>
                                        <p>Applications Used</p>
                                    </div>
                                    <div class="icon">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-md-4">
                                <div class="small-box bg-green">
                                    <div class="inner">
                                        <h3>{{ $stats['job_postings_limit'] >= 50 ? 'Unlimited' : $stats['job_postings_limit'] }}</h3>
                                        <p>Job Postings</p>
                                    </div>
                                    <div class="icon">
                                        <i class="bi bi-briefcase"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="small-box bg-yellow">
                                    <div class="inner">
                                        <h3>{{ $stats['job_postings_used'] }}</h3>
                                        <p>Postings Used</p>
                                    </div>
                                    <div class="icon">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="col-md-4">
                            <div class="small-box bg-purple">
                                <div class="inner">
                                    <h3>{{ $stats['points_balance'] }}</h3>
                                    <p>Points Balance</p>
                                </div>
                                <div class="icon">
                                    <i class="bi bi-coin"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Subscription Details -->
            @if($stats['current_plan'] === 'FREE')
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i> You are currently on the FREE plan. 
                    <a href="{{ route('subscription.plans') }}" class="alert-link">Upgrade now</a> to unlock more features and benefits.
                </div>
            @endif

            <!-- Plan Features -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="bi bi-list-check me-2"></i>Plan Features</h3>
                </div>
                <div class="box-body">
                    @if($stats['features'])
                        <div class="row">
                            @foreach($stats['features'] as $feature)
                                <div class="col-md-6">
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle text-success me-2"></i>
                                        <span>{{ $feature }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No additional features available for this plan.</p>
                    @endif
                </div>
            </div>

            <!-- Available Upgrades -->
            @if($availablePlans->count() > 0)
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="bi bi-arrow-up-circle me-2"></i>Upgrade Options</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        @foreach($availablePlans as $plan)
                            @if($plan->name !== $stats['current_plan'] && $plan->price > 0)
                                <div class="col-md-4">
                                    <div class="small-box bg-{{ $plan->name === 'PAID' ? 'green' : ($plan->name === 'SILVER' ? 'blue' : ($plan->name === 'GOLD' ? 'yellow' : 'red')) }}">
                                        <div class="inner">
                                            <h3>₹{{ number_format($plan->price, 0) }}</h3>
                                            <p>{{ $plan->display_name }}</p>
                                        </div>
                                        <div class="icon">
                                            <i class="bi bi-star"></i>
                                        </div>
                                        <a href="#" class="small-box-footer" onclick="upgradePlan('{{ $plan->name }}', {{ $plan->price }})">
                                            Upgrade <i class="fa fa-arrow-circle-right"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Activity Log -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="bi bi-clock-history me-2"></i>Recent Activity</h3>
                </div>
                <div class="box-body">
                    @if($logs->count() > 0)
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Description</th>
                                    <th>Points Change</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                    <tr>
                                        <td>
                                            @switch($log->action)
                                                @case('subscribed')
                                                    <span class="badge bg-success"><i class="bi bi-plus-circle"></i> Subscribed</span>
                                                    @break
                                                @case('upgraded')
                                                    <span class="badge bg-info"><i class="bi bi-arrow-up-circle"></i> Upgraded</span>
                                                    @break
                                                @case('points_used')
                                                    <span class="badge bg-warning"><i class="bi bi-dash-circle"></i> Points Used</span>
                                                    @break
                                                @case('points_added')
                                                    <span class="badge bg-success"><i class="bi bi-plus-circle"></i> Points Added</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary"><i class="bi bi-info-circle"></i> {{ ucfirst($log->action) }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $log->description ?? ucfirst($log->action) }}</td>
                                        <td>
                                            @if($log->points_change !== 0)
                                                <span class="badge {{ $log->points_change > 0 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $log->points_change > 0 ? '+' : '' }}{{ $log->points_change }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No recent activity found.</p>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="bi bi-lightning me-2"></i>Quick Actions</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('subscription.plans') }}" class="btn btn-primary btn-block">
                                <i class="bi bi-list me-2"></i>View All Plans
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('subscription.billing') }}" class="btn btn-secondary btn-block">
                                <i class="bi bi-receipt me-2"></i>Billing History
                            </a>
                        </div>
                        @if($userType === 'student')
                            <div class="col-md-3">
                                <a href="{{ route('jobs.index') }}" class="btn btn-success btn-block">
                                    <i class="bi bi-briefcase me-2"></i>Browse Jobs
                                </a>
                            </div>
                        @else
                            <div class="col-md-3">
                                <a href="/jobs/create" class="btn btn-success btn-block">
                                    <i class="bi bi-plus-circle me-2"></i>Post Job
                                </a>
                            </div>
                        @endif
                        <div class="col-md-3">
                            <a href="{{ url('/my-applications') }}" class="btn btn-info btn-block">
                                <i class="bi bi-file-text me-2"></i>My Applications
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function upgradePlan(planName, price) {
    if (!confirm(`Are you sure you want to upgrade to ${planName} plan for ₹${price}?`)) {
        return;
    }
    
    // Show loading
    event.target.disabled = true;
    event.target.innerHTML = '<i class="bi bi-spinner me-2"></i>Processing...';
    
    // Make AJAX request to upgrade
    fetch('{{ route("subscription.upgrade") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            plan_name: planName,
            price: price
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.href = data.redirect;
        } else {
            alert(data.message);
            event.target.disabled = false;
            event.target.innerHTML = 'Upgrade <i class="fa fa-arrow-circle-right"></i>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        event.target.disabled = false;
        event.target.innerHTML = 'Upgrade <i class="fa fa-arrow-circle-right"></i>';
    });
}

function renewPlan() {
    alert('Plan renewal will be available soon. Please contact support for assistance.');
}

// Make toggleSidebar globally available
window.toggleSidebar = function() {
    console.log('toggleSidebar called!');
    
    const sidebar = document.querySelector('.main-sidebar');
    const contentWrapper = document.querySelector('.content-wrapper');
    
    if (!sidebar || !contentWrapper) {
        console.error('Sidebar or content wrapper not found!');
        return;
    }
    
    const currentTransform = sidebar.style.transform || 'translateX(0)';
    
    if (currentTransform === 'translateX(-100%)') {
        // Open sidebar
        sidebar.style.transform = 'translateX(0)';
        contentWrapper.style.marginLeft = '250px';
        localStorage.setItem('sidebarState', 'open');
        console.log('Sidebar opened via toggleSidebar');
    } else {
        // Close sidebar
        sidebar.style.transform = 'translateX(-100%)';
        contentWrapper.style.marginLeft = '0';
        localStorage.setItem('sidebarState', 'closed');
        console.log('Sidebar closed via toggleSidebar');
    }
}

// Initialize AdminLTE properly
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing sidebar...');
    
    // Remove any loading states
    document.body.classList.remove('hold-transition');
    
    // Remove any preloader if it exists
    const preloaders = document.querySelectorAll('.preloader');
    preloaders.forEach(function(preloader) {
        preloader.style.display = 'none';
        preloader.remove();
    });
    
    // Restore sidebar state from localStorage
    const savedState = localStorage.getItem('sidebarState');
    const sidebar = document.querySelector('.main-sidebar');
    const contentWrapper = document.querySelector('.content-wrapper');
    
    if (sidebar && contentWrapper) {
        if (savedState === 'closed') {
            sidebar.style.transform = 'translateX(-100%)';
            contentWrapper.style.marginLeft = '0';
            console.log('Restored closed state');
        }
        
        // Handle mobile sidebar
        if (window.innerWidth <= 768) {
            sidebar.style.transform = 'translateX(-100%)';
            contentWrapper.style.marginLeft = '0';
        }
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const currentState = localStorage.getItem('sidebarState');
            if (window.innerWidth > 768) {
                if (currentState !== 'closed') {
                    sidebar.style.transform = 'translateX(0)';
                    contentWrapper.style.marginLeft = '250px';
                } else {
                    sidebar.style.transform = 'translateX(-100%)';
                    contentWrapper.style.marginLeft = '0';
                }
            } else {
                sidebar.style.transform = 'translateX(-100%)';
                contentWrapper.style.marginLeft = '0';
            }
        });
    }
});
</script>
@endsection
