@extends('layouts.app')

@section('title', 'Browse Jobs - WorldMakers.in')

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
    @if(isset($error))
        <div class="alert alert-warning">
            <i class="fa fa-exclamation-triangle"></i>
            {{ $error }}
        </div>
    @endif

    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Browse Jobs</h3>
            @if(Auth::check() && (Auth::user()->type == 'supplier' || Auth::user()->type == 'company'))
                <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm pull-right">
                    <i class="fa fa-plus"></i> Post New Job
                </a>
            @endif
        </div>
        <div class="box-body">
            <!-- Search and Filters -->
            <div class="row">
                <div class="col-md-12">
                    <form method="GET" action="{{ route('jobs.index') }}" class="form-inline">
                        <div class="form-group">
                            <input type="text" name="search" class="form-control" placeholder="Search jobs..." value="{{ request('search') }}">
                        </div>
                        <div class="form-group">
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select name="type" class="form-control">
                                <option value="">All Types</option>
                                <option value="full-time" {{ request('type') == 'full-time' ? 'selected' : '' }}>Full Time</option>
                                <option value="part-time" {{ request('type') == 'part-time' ? 'selected' : '' }}>Part Time</option>
                                <option value="contract" {{ request('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="freelance" {{ request('type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-default">
                            <i class="fa fa-search"></i> Search
                        </button>
                        <a href="{{ route('jobs.index') }}" class="btn btn-default">Clear</a>
                    </form>
                </div>
            </div>

            <hr>

            <!-- Jobs List -->
            @if($jobs->count() > 0)
                <div class="row">
                    @foreach($jobs as $job)
                        <div class="col-md-12">
                            <div class="job-card" style="border: 1px solid #e0e0e0; padding: 20px; margin-bottom: 20px; border-radius: 4px;">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h4 style="margin-top: 0;">
                                            <a href="{{ route('jobs.show', $job) }}" style="color: #337ab7;">
                                                {{ $job->title }}
                                                @if($job->is_urgent)
                                                    <span class="label label-danger">Urgent</span>
                                                @endif
                                                @if($job->is_featured)
                                                    <span class="label label-warning">Featured</span>
                                                @endif
                                            </a>
                                        </h4>
                                        <p><strong>{{ $job->company_name }}</strong> - {{ $job->location }}</p>
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($job->description ?? ''), 200) }}</p>
                                        <div class="job-meta">
                                            <span class="label label-default">{{ $job->job_type ?? 'N/A' }}</span>
                                            @if($job->salary_min && $job->salary_max)
                                                <span class="label label-success">
                                                    {{ $job->salary_currency ?? '$' }}{{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}
                                                </span>
                                            @endif
                                            <small class="text-muted">Posted {{ $job->published_at?->diffForHumans() ?? 'recently' }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        @if(Auth::check() || Auth::guard('student')->check())
                                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-success">
                                                <i class="fa fa-paper-plane"></i> Apply
                                            </a>
                                        @else
                                            <button class="btn btn-success btn-apply-trigger" data-job-id="{{ $job->id }}">
                                                <i class="fa fa-paper-plane"></i> Apply
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pull-right">
                    {{ $jobs->links() }}
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="fa fa-info-circle fa-3x"></i>
                    <h4>No jobs found</h4>
                    <p>There are no jobs matching your criteria. Try adjusting your filters or check back later.</p>
                    @if(Auth::check() && (Auth::user()->type == 'supplier' || Auth::user()->type == 'company'))
                        <a href="{{ route('jobs.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Post the First Job
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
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

$(document).ready(function() {
    // Handle Apply button click for non-logged-in users
    $('.btn-apply-trigger').click(function(e) {
        e.preventDefault();
        $('#subscriptionModal').modal('show');
    });
});
</script>
@endpush

<!-- Subscription Modal for Non-Logged-In Users -->
<div class="modal fade" id="subscriptionModal" tabindex="-1" aria-labelledby="subscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="subscriptionModalLabel">
                    <i class="fas fa-crown me-2" style="color: #00b19e;"></i>
                    Choose Your Subscription Plan
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h4 class="text-primary">Student Subscription Plans</h4>
                    <p class="text-muted">Unlock unlimited job opportunities and advance your career</p>
                </div>

                <div class="row">
                    <!-- FREE Plan -->
                    <div class="col-md-6">
                        <div class="card h-100 border-primary">
                            <div class="card-header bg-primary text-white text-center">
                                <h5 class="mb-0">FREE</h5>
                            </div>
                            <div class="card-body">
                                <h3 class="card-title text-center">₹0</h3>
                                <ul class="list-unstyled mt-3">
                                    <li><i class="fas fa-check text-success me-2"></i>Max 5 Jobs Apply</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Technical & Non-technical</li>
                                </ul>
                                <a href="{{ url('/subscription?plan=FREE') }}" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user-plus me-2"></i>Subscribe
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- PAID Plan -->
                    <div class="col-md-6">
                        <div class="card h-100 border-success">
                            <div class="card-header bg-success text-white text-center">
                                <h5 class="mb-0">PAID</h5>
                            </div>
                            <div class="card-body">
                                <h3 class="card-title text-center">₹10</h3>
                                <ul class="list-unstyled mt-3">
                                    <li><i class="fas fa-check text-success me-2"></i>Unlimited Technical Jobs</li>
                                    <li><i class="fas fa-check text-success me-2"></i>Unlimited Non-technical Jobs</li>
                                </ul>
                                <a href="{{ url('/subscription?plan=PAID') }}" class="btn btn-success w-100">
                                    <i class="fas fa-user-plus me-2"></i>Subscribe
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Need to register first?</strong> Click "Subscribe" to create your account and choose your plan.
                </div>
            </div>
        </div>
    </div>
</div>
