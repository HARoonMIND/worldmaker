@extends('layouts.app')

@section('title', 'Job Details - WorldMakers.in')

@push('styles')
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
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
    
    /* Job detail styles */
    .job-detail {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .job-title {
        font-size: 32px;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        line-height: 1.2;
    }
    
    .job-meta {
        color: #666;
        font-size: 14px;
        margin-bottom: 20px;
    }
    
    .job-meta span {
        margin-right: 20px;
        display: inline-flex;
        align-items: center;
    }
    
    .job-meta i {
        margin-right: 5px;
    }
    
    .job-badge {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-right: 10px;
        display: inline-block;
    }
    
    .company-box {
        display: flex;
        align-items: center;
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
    }
    
    .company-logo {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        overflow: hidden;
        margin-right: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
    }
    
    .company-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .company-name {
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }
    
    .job-description {
        margin-bottom: 30px;
        line-height: 1.6;
        color: #444;
    }
    
    .job-description h3 {
        color: #333;
        margin-top: 25px;
        margin-bottom: 15px;
    }
    
    .job-description ul {
        margin-bottom: 20px;
    }
    
    .job-description li {
        margin-bottom: 8px;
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
        
        .job-title {
            font-size: 24px;
        }
        
        .company-box {
            flex-direction: column;
            text-align: center;
        }
        
        .company-logo {
            margin-right: 0;
            margin-bottom: 10px;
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
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="job-detail">
                    <!-- Job Title -->
                    <h1 class="job-title">{{ $job->title }}</h1>

                    <!-- Job Meta -->
                    <div class="job-meta">
                        <span><i class="far fa-calendar-alt"></i> {{ $job->published_at ? $job->published_at->format('F d, Y') : now()->format('F d, Y') }}</span>
                    </div>

                    <!-- Job Badges -->
                    <div class="mb-3">
                        <span class="job-badge">{{ ucfirst(str_replace('-', ' ', $job->job_type ?? 'Full-time')) }}</span>
                        @if($job->location)
                            <span class="job-meta"><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</span>
                        @endif
                        <span class="job-meta"><i class="far fa-clock"></i> Posted {{ $job->published_at ? $job->published_at->diffForHumans() : 'recently' }}</span>
                        @if($job->salary_min)
                            <span class="job-meta"><i
                                        class="fas fa-money-bill-wave"></i> {{ number_format($job->salary_min) }} {{ $job->salary_currency ?? 'USD' }} / Year</span>
                        @endif
                    </div>

                    <!-- Company Box -->
                    <div class="company-box">
                        <div class="company-logo">
                            @if($job->company_logo)
                                <img src="{{ asset('storage/' . $job->company_logo) }}" alt="{{ $job->company_name }}">
                            @else
                                <i class="fas fa-building fa-2x text-muted"></i>
                            @endif
                        </div>
                        <div class="company-name">{{ $job->company_name }}</div>
                    </div>

                    <!-- Job Description -->
                    <div class="job-description">
                        {!! $job->description !!}
                    </div>

                    <!-- Application Alert -->
                    <div class="application-alert">
                        You have {{ $applicationLimit ?? 10 }} jobs application limits, and you already
                        applied {{ $userApplicationCount ?? 0 }} job(s).
                    </div>

                    <!-- Apply Button -->
                    @if(Auth::check() || Auth::guard('student')->check())
                        @if($hasApplied)
                            <button class="btn-applied" disabled style="background:#6c757d;color:#fff;border:none;padding:12px 24px;border-radius:6px;font-size:15px;width:100%;cursor:not-allowed;">
                                <i class="fas fa-check"></i> Already Applied
                            </button>
                            <div class="mt-2">
                                <span class="status-badge status-applied">Status: {{ $userApplication->status ?? 'Pending' }}</span>
                            </div>
                        @elseif(!$job->isOpenForApplications())
                            <button class="btn-not-accepted" disabled style="background:#dc3545;color:#fff;border:none;padding:12px 24px;border-radius:6px;font-size:15px;width:100%;cursor:not-allowed;opacity:0.85;">
                                <i class="fas fa-ban me-2"></i> No Longer Accepting Applications
                            </button>
                            @if($job->closing_date && $job->closing_date->isPast())
                                <div class="mt-2 text-muted small text-center">
                                    <i class="fas fa-calendar-times me-1"></i> Closed on {{ $job->closing_date->format('M d, Y') }}
                                </div>
                            @endif
                        @else
                            <button type="button" class="btn-apply" data-bs-toggle="modal" data-bs-target="#applyModal">
                                <i class="fas fa-paper-plane"></i> Apply for Job
                            </button>
                        @endif
                    @else
                        @if(!$job->isOpenForApplications())
                            <button class="btn-not-accepted" disabled style="background:#dc3545;color:#fff;border:none;padding:12px 24px;border-radius:6px;font-size:15px;width:100%;cursor:not-allowed;opacity:0.85;">
                                <i class="fas fa-ban me-2"></i> No Longer Accepting Applications
                            </button>
                        @else
                            <a href="{{ url('/login') }}?redirect={{ urlencode(request()->url()) }}"
                               class="btn-apply d-inline-block text-decoration-none">
                                <i class="fas fa-sign-in-alt"></i> Login to Apply
                            </a>
                        @endif
                    @endif

                    <!-- Back Link -->
                    <div>
                        <a href="{{ route('jobs.index') }}" class="back-link">
                            <i class="fas fa-arrow-left"></i> Back to Jobs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Include Shared Apply Modal -->
@include('includes.apply-modal')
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
    
            </div>
        </div>
    </div>
