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
                            <div class="filter-scroll-area">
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
                                    <div class="checkbox-list checkbox-chip-list">
                                        <label class="checkbox-item">
                                            <input type="checkbox" name="type[]" value="full-time" {{ in_array('full-time', (array)request('type')) ? 'checked' : '' }}>
                                            <span><i class="fas fa-briefcase"></i>Full-time</span>
                                        </label>
                                        <label class="checkbox-item">
                                            <input type="checkbox" name="type[]" value="part-time" {{ in_array('part-time', (array)request('type')) ? 'checked' : '' }}>
                                            <span><i class="fas fa-clock"></i>Part-time</span>
                                        </label>
                                        <label class="checkbox-item">
                                            <input type="checkbox" name="type[]" value="contract" {{ in_array('contract', (array)request('type')) ? 'checked' : '' }}>
                                            <span><i class="fas fa-file-contract"></i>Contract</span>
                                        </label>
                                        <label class="checkbox-item">
                                            <input type="checkbox" name="type[]" value="internship" {{ in_array('internship', (array)request('type')) ? 'checked' : '' }}>
                                            <span><i class="fas fa-user-graduate"></i>Internship</span>
                                        </label>
                                    </div>
                                </div>

                                @if($categories->count() > 0)
                                <div class="filter-group">
                                    <label>Category</label>
                                    <div class="checkbox-list checkbox-chip-list category-chip-list">
                                        @foreach($categories as $category)
                                            <label class="checkbox-item">
                                                <input type="checkbox" name="category[]" value="{{ $category->id }}" {{ in_array($category->id, (array)request('category')) ? 'checked' : '' }}>
                                                <span><i class="fas fa-layer-group"></i>{{ $category->title ?? $category->name ?? 'Unnamed' }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>

                            <div class="filter-actions">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Apply Filters
                                </button>
                                <a href="{{ route('jobs.browse') }}" class="btn btn-outline-secondary w-100 mt-2">
                                    <i class="fas fa-times me-2"></i>Clear
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Jobs List & Details -->
                <div class="col-lg-9 col-md-8">
                    <div class="jobs-split-view">
                        <!-- Left: Jobs List -->
                        <div class="jobs-list-panel">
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
                                        <div class="job-card-list {{ $selectedJob && $selectedJob->id == $job->id ? 'active' : '' }}" 
                                             onclick="showJobDetail({{ $job->id }})" 
                                             data-job-id="{{ $job->id }}"
                                             data-job-title="{{ $job->title }}"
                                             data-job-company="{{ $job->company_name }}"
                                             data-job-location="{{ $job->location ?? 'Not specified' }}"
                                             data-job-type="{{ ucwords(str_replace('-', ' ', $job->job_type)) }}"
                                             data-job-logo="{{ $job->company_logo ? asset('storage/' . $job->company_logo) : 'https://placehold.co/48x48/368ba2/ffffff?text=' . urlencode(substr($job->company_name, 0, 2)) }}"
                                             data-job-salary="{{ ($job->salary_min || $job->salary_max) ? '₹'.number_format($job->salary_min).' - ₹'.number_format($job->salary_max) : '' }}"
                                             data-job-posted="{{ $job->published_at?->diffForHumans() ?? 'Recently' }}"
                                             data-job-description="{{ $job->description ? e($job->description) : 'No description available' }}"
                                             data-job-url="{{ route('home.jobs.show', $job) }}">
                                            <div class="job-card-inner">
                                                <div class="company-logo-small">
                                                    <img src="{{ $job->company_logo ? asset('storage/' . $job->company_logo) : 'https://placehold.co/48x48/368ba2/ffffff?text=' . urlencode(substr($job->company_name, 0, 2)) }}" 
                                                         alt="{{ $job->company_name }}">
                                                </div>
                                                <div class="job-info">
                                                    <h5 class="job-title-link">{{ $job->title }}</h5>
                                                    <p class="company-text">{{ $job->company_name }}</p>
                                                    <p class="location-text">
                                                        <i class="fas fa-map-marker-alt"></i> {{ $job->location ?? 'Not specified' }}
                                                    </p>
                                                    <div class="job-tags">
                                                        <span class="badge badge-job-type">{{ ucwords(str_replace('-', ' ', $job->job_type)) }}</span>
                                                        <span class="post-time">{{ $job->published_at?->diffForHumans() ?? 'Recently' }}</span>
                                                    </div>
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

                        <!-- Right: Job Details Panel -->
                        <div class="job-detail-panel" id="jobDetailPanel">
                            <button class="btn-close-detail d-lg-none" onclick="closeJobDetail()">
                                <i class="fas fa-arrow-left"></i> Back to Jobs
                            </button>
                            @if($selectedJob)
                                <div class="detail-content" id="detailContent">
                                    <div class="detail-header">
                                        <div class="detail-company-logo">
                                            <img src="{{ $selectedJob->company_logo ? asset('storage/' . $selectedJob->company_logo) : 'https://placehold.co/80x80/368ba2/ffffff?text=' . urlencode(substr($selectedJob->company_name, 0, 2)) }}" 
                                                 alt="{{ $selectedJob->company_name }}" id="detailLogo">
                                        </div>
                                        <div class="detail-title-section">
                                            <h3 id="detailTitle">{{ $selectedJob->title }}</h3>
                                            <p class="detail-company" id="detailCompany">{{ $selectedJob->company_name }}</p>
                                            <p class="detail-location" id="detailLocation">
                                                <i class="fas fa-map-marker-alt"></i> {{ $selectedJob->location ?? 'Not specified' }}
                                                @if($selectedJob->salary_min || $selectedJob->salary_max)
                                                    <span class="mx-2">|</span>
                                                    <i class="fas fa-rupee-sign"></i> {{ number_format($selectedJob->salary_min) }} - {{ number_format($selectedJob->salary_max) }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="detail-actions">
                                        @if(Auth::check() || Auth::guard('student')->check())
                                            <button type="button" class="btn btn-primary btn-apply" id="detailApplyBtn" data-bs-toggle="modal" data-bs-target="#applyModal">
                                                <i class="fas fa-paper-plane me-2"></i>Apply Now
                                            </button>
                                        @else
                                            <a href="{{ url('/login') }}?redirect={{ urlencode(request()->url()) }}" class="btn btn-primary btn-apply" id="detailLoginBtn">
                                                <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                                            </a>
                                        @endif
                                        <button class="btn btn-outline-secondary">
                                            <i class="far fa-bookmark me-2"></i>Save
                                        </button>
                                    </div>

                                    <div class="detail-meta">
                                        <div class="meta-tag">
                                            <i class="fas fa-briefcase"></i>
                                            <span id="detailJobType">{{ ucwords(str_replace('-', ' ', $selectedJob->job_type)) }}</span>
                                        </div>
                                        @if($selectedJob->salary_min || $selectedJob->salary_max)
                                        <div class="meta-tag">
                                            <i class="fas fa-rupee-sign"></i>
                                            <span>₹{{ number_format($selectedJob->salary_min) }} - ₹{{ number_format($selectedJob->salary_max) }}</span>
                                        </div>
                                        @endif
                                        <div class="meta-tag">
                                            <i class="fas fa-clock"></i>
                                            <span id="detailPosted">{{ $selectedJob->published_at?->diffForHumans() ?? 'Recently' }}</span>
                                        </div>
                                    </div>

                                    <div class="detail-description">
                                        <h4>About the Job</h4>
                                        <div id="detailDescription">
                                            {!! $selectedJob->description ?? '<p>No description available</p>' !!}
                                        </div>
                                    </div>

                                    @if($selectedJob->company_website)
                                    <div class="detail-company-info">
                                        <h4>Company Website</h4>
                                        <a href="{{ $selectedJob->company_website }}" target="_blank" class="company-link">
                                            <i class="fas fa-globe me-2"></i>{{ $selectedJob->company_website }}
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            @else
                                <div class="detail-empty">
                                    <div class="empty-icon">
                                        <i class="fas fa-briefcase"></i>
                                    </div>
                                    <p>Select a job to view details</p>
                                </div>
                            @endif
                        </div>
                    </div>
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
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 12px 32px rgba(15, 83, 101, 0.10);
        position: sticky;
        top: 20px;
        border: 1px solid rgba(54, 139, 162, 0.12);     
        height: calc(100vh - 40px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .filter-box form {
        display: flex;
        flex-direction: column;
        min-height: 0;
        flex: 1;
    }
    .filter-box h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 22px;
        color: #2c3e50;
        padding-bottom: 14px;
        border-bottom: 1px solid #eaf1f4;
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    .filter-box h3 i { color: #368ba2; }
    .filter-scroll-area {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding-right: 8px;
        margin-right: -8px;
    }
    .filter-scroll-area::-webkit-scrollbar {
        width: 6px;
    }
    .filter-scroll-area::-webkit-scrollbar-track {
        background: #f1f5f7;
        border-radius: 20px;
    }
    .filter-scroll-area::-webkit-scrollbar-thumb {
        background: #c7dce2;
        border-radius: 20px;
    }
    .filter-scroll-area::-webkit-scrollbar-thumb:hover {
        background: #8bbfcb;
    }
    .filter-group {
        margin-bottom: 24px;
    }
    .filter-group label {
        font-size: 13px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 10px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .filter-group .form-control {
        font-size: 14px;
        border-radius: 10px;
        border-color: #dce8ec;
        padding: 11px 13px;
    }
    .filter-group .form-control:focus {
        border-color: #00b19e;
        box-shadow: 0 0 0 0.2rem rgba(0, 177, 158, 0.12);
    }
    .checkbox-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .checkbox-chip-list {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 9px;
    }
    .checkbox-item {
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        margin: 0;
        user-select: none;
    }
    .checkbox-item input {
        appearance: none;
        -webkit-appearance: none;
        opacity: 0;
        width: 0;
        height: 0;
        margin: 0;
        pointer-events: none;
    }
    .checkbox-item span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        justify-content: center;
        padding: 10px 14px;
        border-radius: 22px;
        background: #f4f8fa;
        border: 1px solid #dce8ec;
        color: #566873;
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        transition: all 0.2s ease;
        min-height: 38px;
        cursor: pointer;
    }
    .checkbox-item span::after {
        content: '+';
        width: 16px;
        height: 16px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        color: #368ba2;
        font-size: 13px;
        font-weight: 800;
        line-height: 1;
        margin-left: 2px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    }
    .checkbox-item span i {
        color: #7aaebc;
        font-size: 12px;
    }
    .checkbox-item:hover span {
        border-color: #00b19e;
        color: #368ba2;
        background: rgba(0, 177, 158, 0.06);
    }
    .checkbox-item input:checked + span {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 6px 14px rgba(0, 177, 158, 0.22);
    }
    .checkbox-item input:checked + span::after {
        content: '✓';
        background: #fff;
        color: #00b19e;
    }
    .checkbox-item input:checked + span i {
        color: #fff;
    }
    .filter-box .btn-primary {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        border: 0;
        border-radius: 10px;
        padding: 12px 15px;
        font-weight: 700;
        box-shadow: 0 8px 18px rgba(0, 177, 158, 0.18);
    }
    .filter-box .btn-outline-secondary {
        border-radius: 10px;
        padding: 11px 15px;
        font-weight: 600;
    }
    .filter-actions {
        flex-shrink: 0;
        background: #fff;
        padding-top: 16px;
        margin-top: 16px;
        border-top: 1px solid #eaf1f4;
        box-shadow: 0 -10px 18px rgba(255,255,255,0.95);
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
        border-radius: 50%;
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
    .job-card-list {
        cursor: pointer;
    }
    .job-card-list.active {
        background: #e8f4f8;
        border-left: 3px solid #368ba2;
    }
    
    /* Split View Layout */
    .jobs-split-view {
        display: flex;
        gap: 20px;
        height: calc(100vh - 280px);
        min-height: 500px;
    }
    .btn-close-detail {
        position: sticky;
        top: 0;
        z-index: 10;
        width: 100%;
        text-align: left;
        padding: 15px 24px;
        background: #f8f9fa;
        border: none;
        border-bottom: 1px solid #eee;
        color: #368ba2;
        font-weight: 600;
    }
    .jobs-list-panel {
        flex: 0 0 45%;
        overflow-y: auto;
        padding-right: 5px;
    }
    .job-detail-panel {
        flex: 1;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow-y: auto;
    }
    
    /* Job Detail Panel Styles */
    .detail-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #999;
    }
    .empty-icon {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 16px;
    }
    .detail-content {
        padding: 24px;
    }
    .detail-header {
        display: flex;
        gap: 16px;
        margin-bottom: 20px;
    }
    .detail-company-logo img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #eee;
    }
    .detail-title-section h3 {
        font-size: 20px;
        font-weight: 600;
        margin: 0 0 8px 0;
        color: #2c3e50;
    }
    .detail-company {
        font-size: 16px;
        color: #0a66c2;
        margin: 0 0 4px 0;
        font-weight: 500;
    }
    .detail-location {
        font-size: 14px;
        color: #666;
        margin: 0;
    }
    .detail-actions {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
    }
    .btn-apply {
        flex: 1;
        padding: 12px 24px;
        font-weight: 600;
    }
    .detail-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    .meta-tag {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: #f3f2ef;
        border-radius: 20px;
        font-size: 13px;
        color: #555;
    }
    .meta-tag i {
        color: #666;
    }
    .detail-description h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 12px;
        color: #2c3e50;
    }
    .detail-description {
        font-size: 14px;
        line-height: 1.7;
        color: #444;
    }
    .detail-company-info {
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    .detail-company-info h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 12px;
        color: #2c3e50;
    }
    .company-link {
        color: #0a66c2;
        text-decoration: none;
    }
    .company-link:hover {
        text-decoration: underline;
    }
    
    /* Pagination */
    .pagination-area {
        margin-top: 20px;
        display: flex;
        justify-content: center;
    }
    
    /* No Results */
    .no-results {
        text-align: center;
        padding: 60px 20px;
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
            height: 520px;
        }
        .page-header h1 {
            font-size: 32px;
        }
        .jobs-split-view {
            flex-direction: column;
            height: auto;
        }
        .jobs-list-panel {
            flex: 1;
        }
        .job-detail-panel {
            display: none;
        }
        .job-detail-panel.active {
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1050;
            border-radius: 0;
        }
    }
    @media (max-width: 576px) {
        .job-card-inner {
            flex-direction: column;
            gap: 12px;
        }
        .page-header {
            padding: 40px 0;
        }
        .page-header h1 {
            font-size: 28px;
        }
        .detail-header {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    function showJobDetail(jobId) {
        // Update active state on job cards
        document.querySelectorAll('.job-card-list').forEach(card => {
            card.classList.remove('active');
        });
        
        const clickedCard = document.querySelector(`[data-job-id="${jobId}"]`);
        if (clickedCard) {
            clickedCard.classList.add('active');
        }
        
        // Get job data from data attributes
        const jobData = {
            id: clickedCard.dataset.jobId,
            title: clickedCard.dataset.jobTitle,
            company: clickedCard.dataset.jobCompany,
            location: clickedCard.dataset.jobLocation,
            type: clickedCard.dataset.jobType,
            logo: clickedCard.dataset.jobLogo,
            salary: clickedCard.dataset.jobSalary,
            posted: clickedCard.dataset.jobPosted,
            description: clickedCard.dataset.jobDescription,
            url: clickedCard.dataset.jobUrl
        };
        
        // Update detail panel content
        const detailPanel = document.getElementById('jobDetailPanel');
        
        // Show detail panel on mobile
        detailPanel.classList.add('active');
        document.body.style.overflow = window.innerWidth <= 991 ? 'hidden' : '';
        
        // Update content
        document.getElementById('detailTitle').textContent = jobData.title;
        document.getElementById('detailCompany').textContent = jobData.company;
        document.getElementById('detailLocation').innerHTML = `<i class="fas fa-map-marker-alt"></i> ${jobData.location}`;
        if (jobData.salary) {
            document.getElementById('detailLocation').innerHTML += `<span class="mx-2">|</span><i class="fas fa-rupee-sign"></i> ${jobData.salary}`;
        }
        document.getElementById('detailLogo').src = jobData.logo;
        document.getElementById('detailLogo').alt = jobData.company;
        document.getElementById('detailJobType').textContent = jobData.type;
        document.getElementById('detailPosted').textContent = jobData.posted;
        document.getElementById('detailDescription').innerHTML = jobData.description;
        
        // Update Login/Apply buttons
        const loginBtn = document.getElementById('detailLoginBtn');
        if (loginBtn) {
            loginBtn.href = `{{ url('/login') }}?redirect=${encodeURIComponent(jobData.url)}`;
        }

        // Update Modal Context
        const modalJobId = document.getElementById('modalJobId');
        if (modalJobId) {
            modalJobId.value = jobData.id;
            const form = document.getElementById('applyForm');
            if (form) {
                form.action = form.action.replace(/\/\d+$/, '/' + jobData.id);
            }
        }
        
        // On mobile, scroll to top
        if (window.innerWidth <= 991) {
            detailPanel.scrollTop = 0;
        }
    }

    function closeJobDetail() {
        document.getElementById('jobDetailPanel').classList.remove('active');
        document.body.style.overflow = '';
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Add click handlers for job cards
        document.querySelectorAll('.job-card-list').forEach(card => {
            card.style.cursor = 'pointer';
        });
    });
</script>

<!-- Application Modal -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="applyModalLabel">
                    <i class="fas fa-paper-plane me-2" style="color: #368ba2;"></i>Apply for Job
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('jobs.apply', 0) }}" method="POST" enctype="multipart/form-data" id="applyForm">
                @csrf
                <input type="hidden" name="job_id" id="modalJobId" value="{{ $selectedJob->id ?? '' }}">
                @php $currentUser = Auth::user() ?? Auth::guard('student')->user(); @endphp
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full name</label>
                        <input type="text" class="form-control" id="fullName" name="full_name" value="{{ $currentUser->name ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $currentUser->email ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" placeholder="Your cover letter/message sent to the employer" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="cv" class="form-label">Upload CV</label>
                        <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                        <div class="form-text text-muted">
                            Upload your CV/resume or any other relevant file. Max. file size: 512 MB.
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I accept the <a href="{{ route('terms') }}" target="_blank">Terms and Conditions</a>.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background: #368ba2; border-color: #368ba2;">
                        <i class="fas fa-paper-plane me-2"></i>Send application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Update modal job ID when job card is clicked
    document.querySelectorAll('.job-card-list').forEach(card => {
        card.addEventListener('click', function() {
            const jobId = this.dataset.jobId;
            document.getElementById('modalJobId').value = jobId;
            // Update form action
            const form = document.getElementById('applyForm');
            form.action = form.action.replace(/\/\d+$/, '/' + jobId);
        });
    });
</script>
@endsection
