@extends('layouts.app')

@section('title', 'Browse All Jobs - WorldMakers.in')

@section('content')

    <!-- ===== TOP FILTER BAR ===== -->
    <section class="top-filter-section">
        <form method="GET" action="{{ route('jobs.browse') }}" id="filterForm">

            {{-- Hidden category inputs (populated by modal) --}}
            <div id="hiddenCategoryInputs">
                @foreach((array)request('category') as $catId)
                    @if($catId)
                        <input type="hidden" name="category[]" value="{{ $catId }}">
                    @endif
                @endforeach
            </div>

            {{-- Row 1: Keywords + Location + Category + Search Button (all inline) --}}
            @php
                $selectedCatIds = (array)request('category');
                $selectedCatIds = array_filter($selectedCatIds);
                $selectedCatNames = $categories->whereIn('id', $selectedCatIds)->pluck('title')->toArray();
            @endphp
            <div class="tf-main-row">
                <div class="tf-field">
                    <i class="fas fa-search tf-icon"></i>
                    <input type="text" name="search" class="tf-input" placeholder="Keywords" value="{{ request('search') }}">
                </div>
                <div class="tf-divider"></div>
                <div class="tf-field">
                    <i class="fas fa-map-marker-alt tf-icon"></i>
                    <input type="text" name="location" class="tf-input" placeholder="Location" value="{{ request('location') }}">
                </div>
                <div class="tf-divider"></div>
                <div class="tf-field tf-field-cat" id="categoryTrigger" onclick="openCategoryModal()">
                    <i class="fas fa-layer-group tf-icon"></i>
                    <span id="categoryLabel" class="tf-input tf-cat-label">{{ count($selectedCatNames) ? implode(', ', $selectedCatNames) : 'Choose a category...' }}</span>
                    <i class="fas fa-chevron-down tf-caret"></i>
                </div>
                <button type="submit" class="tf-search-btn"><i class="fas fa-search me-2"></i>Search Jobs</button>
            </div>

            {{-- Row 2: Job Type Chips --}}
            @php
                $jobTypes = [
                    'Contract Base'   => 'contract',
                    'Fresher'         => 'fresher',
                    'Full time'       => 'full-time',
                    'Intern'          => 'internship',
                    'other'           => 'other',
                    'Part time'       => 'part-time',
                    'Technical'       => 'technical',
                    'Temporary Base'  => 'temporary',
                    'Work From Home'  => 'remote',
                ];
                $activeTypes = (array)request('type');
            @endphp
            <div class="tf-type-chips">
                @foreach($jobTypes as $label => $value)
                    <label class="tf-chip {{ in_array($value, $activeTypes) ? 'active' : '' }}">
                        <input type="checkbox" name="type[]" value="{{ $value }}" {{ in_array($value, $activeTypes) ? 'checked' : '' }} onchange="this.form.submit()">
                        <span class="tf-chip-dot"></span>
                        {{ $label }}
                    </label>
                @endforeach
                @if(count($activeTypes) || count($selectedCatIds) || request('search') || request('location'))
                    <a href="{{ route('jobs.browse') }}" class="tf-clear-link">
                        <i class="fas fa-times-circle"></i> Clear
                    </a>
                @endif
            </div>

        </form>
    </section>

    <!-- ===== JOBS LIST ===== -->
    <section class="jobs-section">
        <div class="jobs-page-inner">

            <div class="jobs-header-bar">
                <h4>{{ $jobs->total() ?? 0 }} Jobs Found</h4>
                <div class="sort-options">
                    <select onchange="window.location.href=this.value">
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort','latest') == 'latest' ? 'selected' : '' }}>Latest First</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'oldest']) }}" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                    </select>
                </div>
            </div>

            @if($jobs->count() > 0)
                <div class="jobs-split-view">
                    <!-- Left: Jobs List -->
                    <div class="jobs-list-panel">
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
                                     data-job-description="{{ $job->description ? base64_encode($job->description) : base64_encode('<p>No description available</p>') }}" data-job-desc-encoded="1"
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
                                                <span class="badge-job-type">{{ ucwords(str_replace('-', ' ', $job->job_type)) }}</span>
                                                <span class="post-time">Posted {{ $job->published_at?->diffForHumans() ?? 'Recently' }}</span>
                                            </div>
                                        </div>
                                        <div class="job-type-right">
                                            <span class="jt-label jt-{{ strtolower(str_replace([' ','-'], '', $job->job_type)) }}">
                                                {{ ucwords(str_replace('-', ' ', $job->job_type)) }}
                                            </span>
                                            <small class="post-time-right">Posted {{ $job->published_at?->diffForHumans() ?? 'Recently' }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pagination-area">
                            {{ $jobs->links() }}
                        </div>
                    </div>

                    <!-- Right: Job Detail Panel -->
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
                                    <div id="detailDescription" class="detail-description">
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
                                <div class="empty-icon"><i class="fas fa-briefcase"></i></div>
                                <p>Select a job to view details</p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="no-results">
                    <div class="no-results-icon"><i class="fas fa-search"></i></div>
                    <h3>No jobs found</h3>
                    <p>Try adjusting your search criteria or check back later.</p>
                    <a href="{{ route('jobs.browse') }}" class="btn btn-primary">Clear All Filters</a>
                </div>
            @endif
        </div>
    </section>

    <!-- ===== CATEGORY MODAL ===== -->
    @if($categories->count() > 0)
    <div class="cat-modal-overlay" id="catModalOverlay" onclick="closeCategoryModal()"></div>
    <div class="cat-modal" id="catModal">
        <div class="cat-modal-header">
            <span>Select Category</span>
            <button type="button" class="cat-modal-close" onclick="closeCategoryModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="cat-modal-body">
            @foreach($categories as $category)
                <label class="cat-checkbox-item {{ in_array($category->id, $selectedCatIds) ? 'checked' : '' }}" id="catLabel_{{ $category->id }}">
                    <input type="checkbox"
                           class="cat-cb"
                           value="{{ $category->id }}"
                           data-name="{{ $category->title ?? $category->name ?? 'Unnamed' }}"
                           {{ in_array($category->id, $selectedCatIds) ? 'checked' : '' }}
                           onchange="updateCategorySelection()">
                    <span class="cat-cb-box"></span>
                    {{ $category->title ?? $category->name ?? 'Unnamed' }}
                </label>
            @endforeach
        </div>
        <div class="cat-modal-footer">
            <button type="button" class="cat-btn-clear" onclick="clearCategories()">Clear</button>
            <button type="button" class="cat-btn-apply" onclick="applyCategoryModal()">Apply</button>
        </div>
    </div>
    @endif

@endsection

@push('styles')
<style>
    main.py-4 { padding-top: 0 !important; padding-bottom: 0 !important; }
    /* ===== TOP FILTER SECTION ===== */
    .top-filter-section {
        background: linear-gradient(135deg, #1d4d5e 0%, #1a6b6b 100%);
        padding: 16px 20px 0;
    }
    /* Row 1: all inputs + button in one line */
    .tf-main-row {
        display: flex;
        align-items: stretch;
        background: #fff;
        border-radius: 6px;
        overflow: hidden;
        height: 50px;
    }
    .tf-field {
        flex: 1;
        display: flex;
        align-items: center;
        background: #fff;
        padding: 0 14px;
        min-width: 0;
    }
    .tf-field-cat {
        flex: 1.2;
        cursor: pointer;
        user-select: none;
    }
    .tf-divider {
        width: 1px;
        background: #e0e0e0;
        flex-shrink: 0;
        margin: 8px 0;
    }
    .tf-icon {
        color: #aaa;
        font-size: 13px;
        margin-right: 8px;
        flex-shrink: 0;
    }
    .tf-input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 14px;
        color: #333;
        padding: 0;
        background: transparent;
        line-height: 1;
    }
    .tf-input::placeholder { color: #aaa; }
    .tf-cat-label {
        color: #aaa;
        font-size: 14px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
    }
    .tf-cat-label.has-value { color: #333; }
    .tf-caret { color: #aaa; font-size: 11px; flex-shrink: 0; margin-left: 6px; }
    .tf-search-btn {
        background: #1a2533;
        color: #fff;
        border: none;
        padding: 0 28px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        transition: background 0.2s;
        border-radius: 0 6px 6px 0;
    }
    .tf-search-btn:hover { background: #0f1b26; }

    /* Job Type Chips row — row 2 */
    .tf-type-chips {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px 0;
        padding: 8px 0 0;
        background: transparent;
    }
    .tf-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        cursor: pointer;
        font-size: 13px;
        color: rgba(255,255,255,0.85);
        user-select: none;
        white-space: nowrap;
        border-bottom: 2px solid transparent;
        transition: color 0.15s, border-color 0.15s;
    }
    .tf-chip input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }
    .tf-chip-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        flex-shrink: 0;
        transition: background 0.15s;
    }
    .tf-chip.active,
    .tf-chip:hover {
        color: #fff;
        border-bottom-color: #fff;
    }
    .tf-chip.active .tf-chip-dot {
        background: #00e5cc;
    }
    .tf-clear-link {
        margin-left: 8px;
        color: rgba(255,255,255,0.65);
        font-size: 12px;
        text-decoration: none;
        padding: 4px 8px;
        border-radius: 4px;
        transition: color 0.15s;
    }
    .tf-clear-link:hover { color: #fff; text-decoration: none; }

    /* ===== JOBS SECTION ===== */
    .jobs-section {
        background: #f4f6f8;
        padding: 20px 0 60px;
        min-height: 60vh;
    }
    .jobs-page-inner {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Jobs Header Bar */
    .jobs-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding: 0 2px;
    }
    .jobs-header-bar h4 {
        font-size: 17px;
        color: #333;
        margin: 0;
        font-weight: 600;
    }
    .sort-options select {
        font-size: 14px;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px 10px;
        background: #fff;
    }

    /* Jobs Container */
    .jobs-container {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* Job Card */
    .job-card-list {
        background: white;
        border-radius: 6px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        cursor: pointer;
        transition: box-shadow 0.2s, transform 0.15s;
        border-left: 3px solid transparent;
    }
    .job-card-list:hover {
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        transform: translateY(-1px);
    }
    .job-card-list.active {
        background: #eaf5f8;
        border-left-color: #368ba2;
    }
    .job-card-inner {
        display: flex;
        padding: 14px 18px;
        gap: 14px;
        align-items: flex-start;
    }
    .company-logo-small { flex-shrink: 0; }
    .company-logo-small img {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #eee;
    }
    .job-info { flex: 1; min-width: 0; }
    .job-title-link {
        margin: 0 0 3px;
        font-size: 15px;
        font-weight: 600;
        color: #368ba2;
    }
    .company-text { font-size: 13px; color: #666; margin: 0 0 3px; }
    .location-text { font-size: 12px; color: #999; margin: 0 0 6px; }
    .location-text i { margin-right: 3px; }
    .job-tags { display: flex; align-items: center; gap: 10px; font-size: 12px; }
    .badge-job-type {
        background: #e1f5e1;
        color: #137333;
        padding: 3px 8px;
        border-radius: 3px;
        font-weight: 500;
    }
    .post-time { color: #999; }
    .job-type-right {
        flex-shrink: 0;
        text-align: right;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
    }
    .jt-label {
        font-size: 12px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 3px;
        background: #e8f4f8;
        color: #368ba2;
    }
    .jt-fulltime  { background: #e6f4ea; color: #137333; }
    .jt-parttime  { background: #fff3e0; color: #e65100; }
    .jt-contract  { background: #ede7f6; color: #5e35b1; }
    .jt-internship{ background: #e3f2fd; color: #1565c0; }
    .jt-remote    { background: #e0f7fa; color: #006064; }
    .post-time-right { font-size: 11px; color: #aaa; }

    /* Split View */
    .jobs-split-view {
        display: flex;
        gap: 18px;
        height: calc(100vh - 260px);
        min-height: 480px;
    }
    .jobs-list-panel {
        flex: 0 0 44%;
        overflow-y: auto;
        padding-right: 4px;
    }
    .job-detail-panel {
        flex: 1;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow-y: auto;
    }
    .btn-close-detail {
        position: sticky;
        top: 0;
        z-index: 10;
        width: 100%;
        text-align: left;
        padding: 13px 20px;
        background: #f8f9fa;
        border: none;
        border-bottom: 1px solid #eee;
        color: #368ba2;
        font-weight: 600;
        font-size: 14px;
    }

    /* Detail Panel */
    .detail-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #ccc;
    }
    .empty-icon { font-size: 56px; margin-bottom: 14px; }
    .detail-content { padding: 22px; }
    .detail-header { display: flex; gap: 14px; margin-bottom: 18px; }
    .detail-company-logo img {
        width: 72px; height: 72px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #eee;
    }
    .detail-title-section h3 { font-size: 18px; font-weight: 600; margin: 0 0 6px; color: #2c3e50; }
    .detail-company { font-size: 14px; color: #0a66c2; margin: 0 0 4px; font-weight: 500; }
    .detail-location { font-size: 13px; color: #666; margin: 0; }
    .detail-actions { display: flex; gap: 10px; margin-bottom: 20px; }
    .btn-apply { flex: 1; padding: 11px 20px; font-weight: 600; }
    .detail-meta {
        display: flex; flex-wrap: wrap; gap: 10px;
        margin-bottom: 20px; padding-bottom: 16px;
        border-bottom: 1px solid #eee;
    }
    .meta-tag {
        display: flex; align-items: center; gap: 5px;
        padding: 6px 12px; background: #f3f2ef;
        border-radius: 16px; font-size: 12px; color: #555;
    }
    .detail-description { font-size: 14px; line-height: 1.8; color: #444; }
    .detail-description h4 { font-size: 15px; font-weight: 600; margin-bottom: 10px; color: #2c3e50; }
    .detail-description h1,.detail-description h2,.detail-description h3 { font-size: 15px; font-weight: 700; margin: 14px 0 6px; color: #2c3e50; }
    .detail-description h5,.detail-description h6 { font-size: 13px; font-weight: 700; margin: 10px 0 4px; color: #555; }
    .detail-description p { margin: 0 0 10px; }
    .detail-description p:last-child { margin-bottom: 0; }
    .detail-description ul,.detail-description ol { padding-left: 20px; margin: 0 0 10px; }
    .detail-description ul { list-style: disc; }
    .detail-description ol { list-style: decimal; }
    .detail-description li { margin-bottom: 4px; }
    .detail-description strong,.detail-description b { font-weight: 600; color: #333; }
    .detail-description em,.detail-description i { font-style: italic; }
    .detail-description a { color: #368ba2; text-decoration: underline; }
    .detail-description a:hover { color: #00b19e; }
    .detail-description br { display: block; content: ''; margin-bottom: 4px; }
    .detail-description table { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 13px; }
    .detail-description th,.detail-description td { border: 1px solid #e0e0e0; padding: 6px 10px; }
    .detail-description th { background: #f5f5f5; font-weight: 600; }
    .detail-description blockquote { border-left: 3px solid #368ba2; padding: 8px 14px; margin: 10px 0; background: #f8fbfc; color: #555; font-style: italic; }
    .detail-description hr { border: none; border-top: 1px solid #eee; margin: 12px 0; }
    .detail-description img { max-width: 100%; height: auto; border-radius: 4px; }
    .detail-company-info { margin-top: 20px; padding-top: 16px; border-top: 1px solid #eee; }
    .detail-company-info h4 { font-size: 15px; font-weight: 600; margin-bottom: 10px; }
    .company-link { color: #0a66c2; text-decoration: none; }
    .company-link:hover { text-decoration: underline; }

    /* Pagination */
    .pagination-area { margin-top: 18px; display: flex; justify-content: center; }

    /* No Results */
    .no-results {
        text-align: center; padding: 60px 20px;
        background: white; border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .no-results-icon { font-size: 56px; color: #ddd; margin-bottom: 16px; }
    .no-results h3 { font-size: 20px; color: #666; margin-bottom: 8px; }
    .no-results p { color: #999; margin-bottom: 18px; }

    /* ===== CATEGORY MODAL ===== */
    .cat-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.35);
        z-index: 1040;
    }
    .cat-modal-overlay.open { display: block; }
    .cat-modal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        border-radius: 10px;
        width: 480px;
        max-width: calc(100vw - 32px);
        max-height: 80vh;
        box-shadow: 0 12px 40px rgba(0,0,0,0.18);
        z-index: 1050;
        flex-direction: column;
        overflow: hidden;
    }
    .cat-modal.open { display: flex; }
    .cat-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
        font-size: 16px;
        font-weight: 700;
        color: #2c3e50;
        flex-shrink: 0;
    }
    .cat-modal-close {
        background: none;
        border: none;
        color: #999;
        font-size: 16px;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 4px;
    }
    .cat-modal-close:hover { color: #333; background: #f0f0f0; }
    .cat-modal-body {
        flex: 1;
        overflow-y: auto;
        padding: 14px 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-content: flex-start;
    }
    .cat-checkbox-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border: 1.5px solid #dce8ec;
        border-radius: 20px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        color: #444;
        background: #f8fbfc;
        transition: all 0.15s;
        user-select: none;
    }
    .cat-checkbox-item:hover {
        border-color: #368ba2;
        background: #eaf5f8;
        color: #368ba2;
    }
    .cat-checkbox-item.checked {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 4px 10px rgba(0,177,158,0.2);
    }
    .cat-checkbox-item input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
        pointer-events: none;
    }
    .cat-cb-box {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 1.5px solid #bbb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        flex-shrink: 0;
        transition: all 0.15s;
        background: #fff;
    }
    .cat-checkbox-item.checked .cat-cb-box {
        border-color: rgba(255,255,255,0.6);
        background: rgba(255,255,255,0.25);
        color: #fff;
    }
    .cat-checkbox-item.checked .cat-cb-box::after { content: '✓'; }
    .cat-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 20px;
        border-top: 1px solid #eee;
        flex-shrink: 0;
    }
    .cat-btn-clear {
        background: none;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 8px 20px;
        font-size: 14px;
        cursor: pointer;
        color: #666;
        transition: background 0.15s;
    }
    .cat-btn-clear:hover { background: #f5f5f5; }
    .cat-btn-apply {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 8px 24px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .cat-btn-apply:hover { opacity: 0.9; }

    /* Responsive */
    @media (max-width: 991px) {
        .jobs-split-view {
            flex-direction: column;
            height: auto;
        }
        .jobs-list-panel { flex: 1; overflow-y: visible; }
        .job-detail-panel { display: none; }
        .job-detail-panel.active {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 1050;
            border-radius: 0;
        }
    }
    @media (max-width: 768px) {
        .tf-main-row { flex-wrap: wrap; height: auto; border-radius: 6px; }
        .tf-field { min-height: 44px; border-bottom: 1px solid #e8e8e8; }
        .tf-field-cat { border-bottom: 1px solid #e8e8e8; }
        .tf-divider { display: none; }
        .tf-search-btn { width: 100%; border-radius: 0 0 6px 6px; padding: 12px; }
        .job-card-inner { flex-wrap: wrap; }
        .job-type-right { display: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    /* ===== Job Detail Panel ===== */
    function showJobDetail(jobId) {
        document.querySelectorAll('.job-card-list').forEach(c => c.classList.remove('active'));
        const card = document.querySelector(`[data-job-id="${jobId}"]`);
        if (!card) return;
        card.classList.add('active');

        const d = {
            id:          card.dataset.jobId,
            title:       card.dataset.jobTitle,
            company:     card.dataset.jobCompany,
            location:    card.dataset.jobLocation,
            type:        card.dataset.jobType,
            logo:        card.dataset.jobLogo,
            salary:      card.dataset.jobSalary,
            posted:      card.dataset.jobPosted,
            description: card.dataset.jobDescription,
            url:         card.dataset.jobUrl
        };

        const panel = document.getElementById('jobDetailPanel');
        panel.classList.add('active');
        document.body.style.overflow = window.innerWidth <= 991 ? 'hidden' : '';

        document.getElementById('detailTitle').textContent       = d.title;
        document.getElementById('detailCompany').textContent     = d.company;
        document.getElementById('detailLocation').innerHTML      = `<i class="fas fa-map-marker-alt"></i> ${d.location}` + (d.salary ? ` <span class="mx-2">|</span><i class="fas fa-rupee-sign"></i> ${d.salary}` : '');
        document.getElementById('detailLogo').src                = d.logo;
        document.getElementById('detailLogo').alt                = d.company;
        document.getElementById('detailJobType').textContent     = d.type;
        document.getElementById('detailPosted').textContent      = d.posted;
        const descEl = document.getElementById('detailDescription');
        try {
            descEl.innerHTML = card.dataset.jobDescEncoded === '1'
                ? decodeURIComponent(escape(atob(d.description)))
                : d.description;
        } catch(e) {
            descEl.innerHTML = d.description;
        }

        const loginBtn = document.getElementById('detailLoginBtn');
        if (loginBtn) loginBtn.href = `{{ url('/login') }}?redirect=${encodeURIComponent(d.url)}`;

        const modalJobId = document.getElementById('modalJobId');
        if (modalJobId) {
            modalJobId.value = d.id;
            const form = document.getElementById('applyForm');
            if (form) form.action = form.action.replace(/\/\d+$/, '/' + d.id);
        }

        if (window.innerWidth <= 991) panel.scrollTop = 0;
    }

    function closeJobDetail() {
        document.getElementById('jobDetailPanel').classList.remove('active');
        document.body.style.overflow = '';
    }

    /* ===== Category Modal ===== */
    function openCategoryModal() {
        document.getElementById('catModal').classList.add('open');
        document.getElementById('catModalOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeCategoryModal() {
        document.getElementById('catModal').classList.remove('open');
        document.getElementById('catModalOverlay').classList.remove('open');
        document.body.style.overflow = '';
    }

    function updateCategorySelection() {
        document.querySelectorAll('.cat-cb').forEach(cb => {
            const label = cb.closest('.cat-checkbox-item');
            if (label) label.classList.toggle('checked', cb.checked);
        });
        const names = [];
        document.querySelectorAll('.cat-cb:checked').forEach(cb => names.push(cb.dataset.name));
        document.getElementById('categoryLabel').textContent = names.length ? names.join(', ') : 'Choose a category...';
    }

    function clearCategories() {
        document.querySelectorAll('.cat-cb').forEach(cb => { cb.checked = false; });
        updateCategorySelection();
    }

    function applyCategoryModal() {
        const container = document.getElementById('hiddenCategoryInputs');
        container.innerHTML = '';
        document.querySelectorAll('.cat-cb:checked').forEach(cb => {
            const inp = document.createElement('input');
            inp.type  = 'hidden';
            inp.name  = 'category[]';
            inp.value = cb.value;
            container.appendChild(inp);
        });
        closeCategoryModal();
        document.getElementById('filterForm').submit();
    }

    /* ===== Update apply modal job ID on card click ===== */
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.job-card-list').forEach(card => {
            card.addEventListener('click', function () {
                const jobId = this.dataset.jobId;
                const modalJobId = document.getElementById('modalJobId');
                if (modalJobId) {
                    modalJobId.value = jobId;
                    const form = document.getElementById('applyForm');
                    if (form) form.action = form.action.replace(/\/\d+$/, '/' + jobId);
                }
            });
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
                        <div class="form-text text-muted">Upload your CV/resume. Max. file size: 512 MB.</div>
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
                    <button type="submit" class="btn btn-primary" style="background:#368ba2;border-color:#368ba2;">
                        <i class="fas fa-paper-plane me-2"></i>Send application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush
