@extends('home.layouts.master')

@section('title', 'Browse Jobs')

@section('styles')
<style>
    .jobs-container {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .job-card {
        border: 1px solid #e0e0e0;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 4px;
        transition: box-shadow 0.3s;
    }
    .job-card:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .job-card-title {
        color: #3498db;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .job-card-title a {
        color: inherit;
        text-decoration: none;
    }
    .job-card-title a:hover {
        text-decoration: underline;
    }
    .job-card-meta {
        color: #7f8c8d;
        font-size: 13px;
        margin-bottom: 10px;
    }
    .job-card-meta i {
        margin-right: 5px;
        color: #95a5a6;
    }
    .job-card-meta span {
        margin-right: 15px;
    }
    .job-badge {
        display: inline-block;
        padding: 3px 10px;
        background: #a4d65e;
        color: #fff;
        border-radius: 3px;
        font-size: 11px;
        font-weight: 500;
        margin-right: 8px;
    }
    .search-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 4px;
        margin-bottom: 30px;
    }
    .filter-section {
        background: #fff;
        padding: 20px;
        border-radius: 4px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    .filter-title {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 15px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }
    .category-list {
        list-style: none;
        padding: 0;
    }
    .category-list li {
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .category-list li a {
        color: #555;
        text-decoration: none;
    }
    .category-list li a:hover {
        color: #3498db;
    }
    .category-list li.active a {
        color: #3498db;
        font-weight: 600;
    }
    .pagination {
        justify-content: center;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="filter-section">
                <div class="filter-title">
                    <i class="fas fa-filter"></i> Filters
                </div>
                <form action="{{ route('jobs.index') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Job title, keyword...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="{{ request('location') }}" placeholder="City, state...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Job Type</label>
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="full_time" {{ request('type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ request('type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="contract" {{ request('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="internship" {{ request('type') == 'internship' ? 'selected' : '' }}>Internship</option>
                            <option value="freelance" {{ request('type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search Jobs
                    </button>
                </form>
            </div>

            <div class="filter-section">
                <div class="filter-title">
                    <i class="fas fa-tags"></i> Categories
                </div>
                <ul class="category-list">
                    <li class="{{ !request('category') ? 'active' : '' }}">
                        <a href="{{ route('jobs.index') }}">All Categories</a>
                    </li>
                    @foreach($categories as $category)
                        <li class="{{ request('category') == $category->id ? 'active' : '' }}">
                            <a href="{{ route('jobs.index', ['category' => $category->id]) }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="jobs-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Available Jobs</h2>
                    <span class="text-muted">{{ $jobs->total() }} job(s) found</span>
                </div>

                @if($jobs->count() > 0)
                    @foreach($jobs as $job)
                        <div class="job-card">
                            <div class="job-card-title">
                                <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                            </div>
                            <div class="job-card-meta">
                                <span class="job-badge">{{ $job->job_type_label }}</span>
                                @if($job->location)
                                    <span><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</span>
                                @endif
                                <span><i class="far fa-clock"></i> {{ $job->published_at ? $job->published_at->diffForHumans() : 'recently' }}</span>
                                @if($job->salary_min)
                                    <span><i class="fas fa-money-bill-wave"></i> {{ number_format($job->salary_min) }} {{ $job->salary_currency }}</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    <i class="fas fa-building"></i> {{ $job->company_name }}
                                    @if($job->supplierCategory)
                                        <span class="mx-2">|</span>
                                        <i class="fas fa-tag"></i> {{ $job->supplierCategory->name }}
                                    @endif
                                </div>
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary btn-sm">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-4">
                        {{ $jobs->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4>No jobs found</h4>
                        <p class="text-muted">Try adjusting your search criteria or browse all categories.</p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary">
                            View All Jobs
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
