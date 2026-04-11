@extends('layouts.app')

@section('title', 'Browse All Jobs - WorldMakers.in')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Browse Jobs</h1>
            <p>Find your perfect civil engineering opportunity</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content-section">
        <div class="container">
            <div class="row">
                <!-- Search & Filter Sidebar -->
                <div class="col-lg-3 col-md-4">
                    <div class="filter-box">
                        <h3><i class="fas fa-filter me-2"></i>Filters</h3>
                        
                        <form method="GET" action="{{ route('jobs.browse') }}">
                            <!-- Search -->
                            <div class="filter-group">
                                <label>Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Job title or keyword" value="{{ request('search') }}">
                            </div>
                            
                            <!-- Location -->
                            <div class="filter-group">
                                <label>Location</label>
                                <input type="text" name="location" class="form-control" placeholder="City or state" value="{{ request('location') }}">
                            </div>

                            <!-- Job Type -->
                            <div class="filter-group">
                                <label>Job Type</label>
                                <div class="checkbox-list">
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="type[]" value="full-time" {{ in_array('full-time', (array)request('type')) ? 'checked' : '' }}>
                                        <span>Full-time</span>
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="type[]" value="part-time" {{ in_array('part-time', (array)request('type')) ? 'checked' : '' }}>
                                        <span>Part-time</span>
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="type[]" value="contract" {{ in_array('contract', (array)request('type')) ? 'checked' : '' }}>
                                        <span>Contract</span>
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="type[]" value="internship" {{ in_array('internship', (array)request('type')) ? 'checked' : '' }}>
                                        <span>Internship</span>
                                    </label>
                                </div>
                            </div>

                            @if($categories->count() > 0)
                            <div class="filter-group">
                                <label>Category</label>
                                <div class="checkbox-list">
                                    @foreach($categories as $category)
                                        <label class="checkbox-item">
                                            <input type="checkbox" name="category[]" value="{{ $category->id }}" {{ in_array($category->id, (array)request('category')) ? 'checked' : '' }}>
                                            <span>{{ $category->title ?? $category->name ?? 'Unnamed' }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Apply Filters
                            </button>
                            <a href="{{ route('jobs.browse') }}" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="fas fa-times me-2"></i>Clear
                            </a>
                        </form>
                    </div>
                </div>

                <!-- Jobs List -->
                <div class="col-lg-9 col-md-8">
                    <div class="jobs-header-bar">
                        <h4>{{ $jobs->total() ?? 0 }} Jobs Found</h4>
                        <div class="sort-options">
                            <select class="form-select form-select-sm" onchange="window.location.href=this.value">
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}">Latest First</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}">Oldest First</option>
                            </select>
                        </div>
                    </div>

                    @if($jobs->count() > 0)
                        <div class="jobs-container">
                            @foreach($jobs as $job)
                                <div class="job-card-list">
                                    <div class="job-card-inner">
                                        <div class="company-logo-small">
                                            <img src="{{ $job->company_logo ? asset('storage/' . $job->company_logo) : 'https://via.placeholder.com/48/368ba2/ffffff?text=' . substr($job->company_name, 0, 2) }}" 
                                                 alt="{{ $job->company_name }}">
                                        </div>
                                        <div class="job-info">
                                            <h5 class="job-title-link">
                                                <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                                            </h5>
                                            <p class="company-text">{{ $job->company_name }}</p>
                                            <p class="location-text">
                                                <i class="fas fa-map-marker-alt"></i> {{ $job->location ?? 'Not specified' }}
                                                @if($job->salary_min || $job->salary_max)
                                                    <span class="salary-separator">|</span>
                                                    <i class="fas fa-rupee-sign"></i> {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }}
                                                @endif
                                            </p>
                                            <div class="job-tags">
                                                <span class="badge badge-job-type">{{ ucwords(str_replace('-', ' ', $job->job_type)) }}</span>
                                                <span class="post-time">{{ $job->published_at?->diffForHumans() ?? 'Recently' }}</span>
                                            </div>
                                        </div>
                                        <div class="job-action">
                                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="pagination-area">
                            {{ $jobs->links() }}
                        </div>
                    @else
                        <div class="no-results">
                            <div class="no-results-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h3>No jobs found</h3>
                            <p>Try adjusting your search criteria or check back later.</p>
                            <a href="{{ route('jobs.browse') }}" class="btn btn-primary">Clear All Filters</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
<style>
    /* Page Header - Same as About page */
    .page-header {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: white;
        padding: 60px 0;
        text-align: center;
    }
    .page-header h1 {
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .page-header p {
        font-size: 16px;
        opacity: 0.9;
    }
    
    /* Content Section */
    .content-section {
        padding: 40px 0 60px;
        background: #f8f9fa;
        min-height: calc(100vh - 200px);
    }
    
    /* Filter Box */
    .filter-box {
        background: white;
        border-radius: 8px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        position: sticky;
        top: 20px;
    }
    .filter-box h3 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #2c3e50;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee;
    }
    .filter-group {
        margin-bottom: 20px;
    }
    .filter-group label {
        font-size: 14px;
        font-weight: 500;
        color: #555;
        margin-bottom: 8px;
        display: block;
    }
    .filter-group .form-control {
        font-size: 14px;
    }
    .checkbox-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #666;
        cursor: pointer;
        margin: 0;
    }
    .checkbox-item input {
        margin: 0;
    }
    
    /* Jobs Header Bar */
    .jobs-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 0 4px;
    }
    .jobs-header-bar h4 {
        font-size: 18px;
        color: #333;
        margin: 0;
    }
    .sort-options select {
        font-size: 14px;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 6px 12px;
    }
    
    /* Jobs Container */
    .jobs-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    /* Job Card - LinkedIn Style */
    .job-card-list {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: all 0.2s ease;
    }
    .job-card-list:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .job-card-inner {
        display: flex;
        padding: 16px 20px;
        gap: 16px;
        align-items: flex-start;
    }
    .company-logo-small {
        flex-shrink: 0;
    }
    .company-logo-small img {
        width: 56px;
        height: 56px;
        border-radius: 4px;
        object-fit: cover;
        border: 1px solid #eee;
    }
    .job-info {
        flex: 1;
        min-width: 0;
    }
    .job-title-link {
        margin: 0 0 4px 0;
        font-size: 16px;
        font-weight: 600;
    }
    .job-title-link a {
        color: #0a66c2;
        text-decoration: none;
    }
    .job-title-link a:hover {
        text-decoration: underline;
        color: #004182;
    }
    .company-text {
        font-size: 14px;
        color: #666;
        margin: 0 0 4px 0;
    }
    .location-text {
        font-size: 13px;
        color: #888;
        margin: 0 0 8px 0;
    }
    .location-text i {
        margin-right: 4px;
    }
    .salary-separator {
        margin: 0 8px;
        color: #ccc;
    }
    .job-tags {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12px;
    }
    .badge-job-type {
        background: #e1f5e1;
        color: #137333;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: 500;
    }
    .post-time {
        color: #999;
    }
    .job-action {
        flex-shrink: 0;
        align-self: center;
    }
    
    /* Pagination */
    .pagination-area {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }
    
    /* No Results */
    .no-results {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .no-results-icon {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }
    .no-results h3 {
        font-size: 22px;
        color: #666;
        margin-bottom: 10px;
    }
    .no-results p {
        color: #999;
        margin-bottom: 20px;
    }
    
    /* Responsive */
    @media (max-width: 991px) {
        .filter-box {
            position: relative;
            top: 0;
            margin-bottom: 20px;
        }
        .page-header h1 {
            font-size: 32px;
        }
    }
    @media (max-width: 576px) {
        .job-card-inner {
            flex-direction: column;
            gap: 12px;
        }
        .job-action {
            align-self: flex-start;
        }
        .page-header {
            padding: 40px 0;
        }
        .page-header h1 {
            font-size: 28px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth scrolling for better UX
        const jobCards = document.querySelectorAll('.job-card-list');
        jobCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.cursor = 'pointer';
            });
        });
    });
</script>
@endsection
