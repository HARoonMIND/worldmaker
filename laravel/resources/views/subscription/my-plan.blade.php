@extends("layouts.app")

@section('title', 'My Subscription - WorldMakers.in')

@section("content")
<div class="my-subscription">
    <div class="container">
        <!-- Current Plan Overview -->
        <div class="current-plan-card">
            <div class="row">
                <div class="col-md-8">
                    <div class="plan-info">
                        <h2>Current Plan: {{ $stats['plan_display_name'] }}</h2>
                        <p class="plan-status">
                            <span class="status-badge {{ $stats['is_active'] ? 'active' : 'inactive' }}">
                                {{ ucfirst($stats['status']) }}
                            </span>
                            @if($stats['expires_at'])
                                <span class="expiry-date">
                                    Expires: {{ $stats['expires_at']->format('M d, Y') }}
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="plan-actions">
                        @if($stats['current_plan'] === 'FREE')
                            <button class="btn btn-upgrade" onclick="window.location.href='{{ route('subscription.plans') }}'">
                                <i class="fa fa-arrow-up"></i> Upgrade Plan
                            </button>
                        @else
                            <button class="btn btn-renew" onclick="renewPlan()">
                                <i class="fa fa-refresh"></i> Renew Plan
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Usage Statistics -->
        <div class="usage-stats">
            <h3>Usage Statistics</h3>
            <div class="row">
                @if($userType === 'student')
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="stat-header">
                                <h4>Job Applications</h4>
                                <i class="fa fa-briefcase"></i>
                            </div>
                            <div class="stat-content">
                                <div class="progress-circle">
                                    <div class="progress-bar" style="width: {{ ($stats['job_applications_used'] / max($stats['job_applications_limit'], 1)) * 100 }}%"></div>
                                    <div class="progress-text">
                                        {{ $stats['job_applications_used'] }} / {{ $stats['job_applications_limit'] >= 50 ? '∞' : $stats['job_applications_limit'] }}
                                    </div>
                                </div>
                                <p class="remaining">{{ $stats['job_applications_remaining'] }} remaining</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="stat-header">
                                <h4>Job Postings</h4>
                                <i class="fa fa-plus-circle"></i>
                            </div>
                            <div class="stat-content">
                                <div class="progress-circle">
                                    <div class="progress-bar" style="width: {{ ($stats['job_postings_used'] / max($stats['job_postings_limit'], 1)) * 100 }}%"></div>
                                    <div class="progress-text">
                                        {{ $stats['job_postings_used'] }} / {{ $stats['job_postings_limit'] >= 50 ? '∞' : $stats['job_postings_limit'] }}
                                    </div>
                                </div>
                                <p class="remaining">{{ $stats['job_postings_remaining'] }} remaining</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-header">
                            <h4>Points Balance</h4>
                            <i class="fa fa-coins"></i>
                        </div>
                        <div class="stat-content">
                            <div class="points-display">
                                <span class="points-amount">{{ $stats['points_balance'] }}</span>
                                <span class="points-label">Points</span>
                            </div>
                            <p class="points-info">Use points for additional features</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plan Features -->
        <div class="plan-features">
            <h3>Plan Features</h3>
            <div class="features-list">
                @if($stats['features'])
                    @foreach($stats['features'] as $feature)
                        <div class="feature-item">
                            <i class="fa fa-check text-success"></i>
                            <span>{{ $feature }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No additional features available for this plan.</p>
                @endif
            </div>
        </div>

        <!-- Available Upgrades -->
        @if($availablePlans->count() > 0)
        <div class="upgrade-options">
            <h3>Upgrade Options</h3>
            <div class="row">
                @foreach($availablePlans as $plan)
                    @if($plan->name !== $stats['current_plan'] && $plan->price > 0)
                        <div class="col-md-4">
                            <div class="upgrade-card">
                                <h4>{{ $plan->display_name }}</h4>
                                <p class="price">₹{{ number_format($plan->price, 0) }}/{{ $plan->duration }}</p>
                                <ul class="features">
                                    @if($userType === 'student')
                                        @if($plan->job_applications_limit > 0)
                                            <li>{{ $plan->job_applications_limit >= 50 ? 'Unlimited' : $plan->job_applications_limit }} job applications</li>
                                        @endif
                                    @else
                                        @if($plan->job_posting_limit > 0)
                                            <li>{{ $plan->job_posting_limit >= 50 ? 'Unlimited' : $plan->job_posting_limit }} job postings</li>
                                        @endif
                                    @endif
                                    @if($plan->features)
                                        @foreach(array_slice($plan->features, 0, 3) as $feature)
                                            <li>{{ $feature }}</li>
                                        @endforeach
                                    @endif
                                </ul>
                                <button class="btn btn-upgrade-sm" onclick="upgradePlan('{{ $plan->name }}', {{ $plan->price }})">
                                    Upgrade to {{ $plan->name }}
                                </button>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        <!-- Activity Log -->
        <div class="activity-log">
            <h3>Recent Activity</h3>
            <div class="log-container">
                @if($logs->count() > 0)
                    @foreach($logs as $log)
                        <div class="log-item">
                            <div class="log-icon">
                                @switch($log->action)
                                    @case('subscribed')
                                        <i class="fa fa-plus text-success"></i>
                                        @break
                                    @case('upgraded')
                                        <i class="fa fa-arrow-up text-info"></i>
                                        @break
                                    @case('points_used')
                                        <i class="fa fa-minus text-warning"></i>
                                        @break
                                    @case('points_added')
                                        <i class="fa fa-plus text-success"></i>
                                        @break
                                    @default
                                        <i class="fa fa-info text-muted"></i>
                                @endswitch
                            </div>
                            <div class="log-content">
                                <p class="log-description">{{ $log->description ?? ucfirst($log->action) }}</p>
                                <p class="log-time">{{ $log->created_at->diffForHumans() }}</p>
                            </div>
                            @if($log->points_change !== 0)
                                <div class="log-points {{ $log->points_change > 0 ? 'positive' : 'negative' }}">
                                    {{ $log->points_change > 0 ? '+' : '' }}{{ $log->points_change }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-muted">No recent activity found.</p>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="{{ route('subscription.plans') }}" class="btn btn-outline-primary">
                    <i class="fa fa-list"></i> View All Plans
                </a>
                <a href="{{ route('subscription.billing') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-file-text"></i> Billing History
                </a>
                @if($userType === 'student')
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline-success">
                        <i class="fa fa-briefcase"></i> Browse Jobs
                    </a>
                @else
                    <a href="/jobs/create" class="btn btn-outline-success">
                        <i class="fa fa-plus"></i> Post Job
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.my-subscription {
    padding: 40px 20px;
    background: #f8f9fa;
    min-height: 100vh;
}

.current-plan-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.plan-info h2 {
    color: #2c3e50;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 10px;
}

.plan-status {
    display: flex;
    align-items: center;
    gap: 15px;
}

.status-badge {
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.active {
    background: #d4edda;
    color: #155724;
}

.status-badge.inactive {
    background: #f8d7da;
    color: #721c24;
}

.expiry-date {
    color: #6c757d;
    font-size: 14px;
}

.plan-actions {
    text-align: right;
}

.btn-upgrade {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-upgrade:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.usage-stats, .plan-features, .upgrade-options, .activity-log, .quick-actions {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.usage-stats h3, .plan-features h3, .upgrade-options h3, .activity-log h3, .quick-actions h3 {
    color: #2c3e50;
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 20px;
}

.stat-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    height: 100%;
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.stat-header h4 {
    color: #2c3e50;
    font-size: 16px;
    font-weight: 600;
    margin: 0;
}

.stat-header i {
    font-size: 20px;
    color: #667eea;
}

.progress-circle {
    position: relative;
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    margin-bottom: 10px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    border-radius: 4px;
    transition: width 0.3s ease;
}

.progress-text {
    font-size: 14px;
    color: #2c3e50;
    font-weight: 600;
}

.remaining {
    color: #6c757d;
    font-size: 14px;
    margin: 0;
}

.points-display {
    text-align: center;
    margin-bottom: 10px;
}

.points-amount {
    font-size: 36px;
    font-weight: 700;
    color: #667eea;
    display: block;
}

.points-label {
    font-size: 14px;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.points-info {
    color: #6c757d;
    font-size: 14px;
    margin: 0;
    text-align: center;
}

.features-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}

.feature-item i {
    font-size: 16px;
}

.upgrade-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    height: 100%;
}

.upgrade-card h4 {
    color: #2c3e50;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
}

.upgrade-card .price {
    color: #667eea;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 15px;
}

.upgrade-card .features {
    list-style: none;
    padding: 0;
    margin: 0 0 20px 0;
    text-align: left;
}

.upgrade-card .features li {
    padding: 5px 0;
    font-size: 14px;
    color: #555;
}

.upgrade-card .features li:before {
    content: '✓';
    color: #28a745;
    font-weight: bold;
    margin-right: 8px;
}

.btn-upgrade-sm {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-upgrade-sm:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.log-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.log-item:last-child {
    border-bottom: none;
}

.log-icon {
    width: 40px;
    text-align: center;
    margin-right: 15px;
}

.log-content {
    flex: 1;
}

.log-description {
    color: #2c3e50;
    font-weight: 500;
    margin: 0 0 5px 0;
}

.log-time {
    color: #6c757d;
    font-size: 14px;
    margin: 0;
}

.log-points {
    font-weight: 600;
    font-size: 14px;
}

.log-points.positive {
    color: #28a745;
}

.log-points.negative {
    color: #dc3545;
}

.action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-outline-primary, .btn-outline-secondary, .btn-outline-success {
    padding: 10px 20px;
    border-radius: 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

@media (max-width: 768px) {
    .plan-actions {
        text-align: left;
        margin-top: 20px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .features-list {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection

@section('scripts')
<script>
function upgradePlan(planName, price) {
    if (!confirm(`Are you sure you want to upgrade to ${planName} plan for ₹${price}?`)) {
        return;
    }
    
    // Show loading
    event.target.disabled = true;
    event.target.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
    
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
            event.target.innerHTML = `Upgrade to ${planName}`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        event.target.disabled = false;
        event.target.innerHTML = `Upgrade to ${planName}`;
    });
}

function renewPlan() {
    alert('Plan renewal will be available soon. Please contact support for assistance.');
}
</script>
@endsection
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
