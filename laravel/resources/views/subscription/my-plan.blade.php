@extends('layouts.app')

@section('title', 'My Subscription - WorldMakers.in')

@push('styles')
<style>
    /* AdminLTE Box Styles */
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
    @endphp

    @if($user)
    <!-- Page Header -->
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-star me-2"></i>My Subscription Plan</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-8">
                    <h4>Current Plan: <span class="badge bg-primary" style="font-size: 16px;">{{ $currentPlan }}</span></h4>
                    <p class="text-muted">Manage your subscription and view your usage statistics</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ url('/subscription') }}" class="btn btn-success">
                        <i class="bi bi-arrow-up-circle me-2"></i>Upgrade Plan
                    </a>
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
                @if($userType === 'student')
                <div class="col-md-4">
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
                <div class="col-md-4">
                    <div class="small-box bg-green">
                        <div class="inner">
                            <h3>Unlimited</h3>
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
                            <h3>{{ $orders->count() }}</h3>
                            <p>Total Orders</p>
                        </div>
                        <div class="icon">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>
                </div>
                @else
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
                @endif
            </div>
        </div>
    </div>

    <!-- Current Subscription Details -->
    @if($latestOrder)
    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-credit-card me-2"></i>Current Subscription Details</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <td><strong>Plan Name:</strong></td>
                            <td>{{ $latestOrder->plan_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Amount:</strong></td>
                            <td>₹{{ number_format($latestOrder->amount, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge bg-{{ $latestOrder->status == 'completed' ? 'success' : 'warning' }}">
                                    {{ ucfirst($latestOrder->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Subscription Date:</strong></td>
                            <td>{{ $latestOrder->created_at->format('M d, Y') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Plan Benefits:</h5>
                    @php
                        $benefits = [
                            'FREE' => ['2 Job Postings per month', 'Basic profile visibility', 'Email support'],
                            'SILVER' => ['10 Job Postings per month', 'Enhanced profile visibility', 'Priority support', 'Basic analytics'],
                            'GOLD' => ['25 Job Postings per month', 'Premium profile visibility', '24/7 support', 'Advanced analytics', 'Featured listings'],
                            'DIAMOND' => ['50 Job Postings per month', 'Maximum visibility', 'Dedicated support', 'Real-time analytics', 'Premium placement', 'Custom branding']
                        ];
                        
                        $planBenefits = $benefits[$currentPlan] ?? $benefits['FREE'];
                    @endphp
                    <ul class="list-unstyled">
                        @foreach($planBenefits as $benefit)
                            <li><i class="bi bi-check-circle text-success me-2"></i>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i> You are currently on the FREE plan. 
        <a href="{{ url('/subscription') }}" class="alert-link">Upgrade now</a> to unlock more features and benefits.
    </div>
    @endif

    <!-- Order History -->
    @if($orders->count() > 0)
    <div class="box box-warning">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="bi bi-clock-history me-2"></i>Order History</h3>
        </div>
        <div class="box-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->plan_name }}</td>
                            <td>₹{{ number_format($order->amount, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i> User information not available. Please log in.
    </div>
    @endif

            </div>
        </div>
    </div>
@endsection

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
