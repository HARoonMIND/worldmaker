@extends('layouts.app')

@section('title', $job->title . ' - WorldMakers.in')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Job Details</h1>
            <p>Find your perfect civil engineering opportunity</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Job Detail Card -->
                    <div class="job-detail-card">
                        <!-- Company Logo & Job Title -->
                        <div class="detail-header">
                            <div class="company-logo-large">
                                @if($job->company_logo)
                                    <img src="{{ asset('storage/' . $job->company_logo) }}" alt="{{ $job->company_name }}">
                                @else
                                    <img src="https://placehold.co/100x100/368ba2/ffffff?text={{ urlencode(substr($job->company_name, 0, 2)) }}" alt="{{ $job->company_name }}">
                                @endif
                            </div>
                            <div class="header-content">
                                <h2 class="job-title">{{ $job->title }}</h2>
                                <p class="company-name">{{ $job->company_name }}</p>
                            </div>
                        </div>

                        <!-- Job Meta -->
                        <div class="job-meta-info">
                            <span class="meta-item">
                                <i class="fas fa-briefcase"></i> {{ ucwords(str_replace('-', ' ', $job->job_type ?? 'Full-time')) }}
                            </span>
                            @if($job->location)
                                <span class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i> {{ $job->location }}
                                </span>
                            @endif
                            @if($job->salary_min || $job->salary_max)
                                <span class="meta-item">
                                    <i class="fas fa-rupee-sign"></i> {{ number_format($job->salary_min) }} - {{ number_format($job->salary_max) }} {{ $job->salary_currency ?? 'USD' }} / Year
                                </span>
                            @endif
                            <span class="meta-item">
                                <i class="far fa-clock"></i> Posted {{ $job->published_at ? $job->published_at->diffForHumans() : 'recently' }}
                            </span>
                        </div>

                        <hr>

                        <!-- Job Description -->
                        <div class="job-description-section">
                            <h4><i class="fas fa-align-left me-2" style="color: #368ba2;"></i>Job Description</h4>
                            <div class="description-content">
                                @php
                                    $cleanDescription = html_entity_decode(strip_tags($job->description ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                    $cleanDescription = str_replace("\xc2\xa0", ' ', $cleanDescription);
                                    $cleanDescription = preg_replace('/https?:\/\/\S+|www\.\S+/i', '', $cleanDescription);
                                    $cleanDescription = preg_replace('/\?{2,}/', '', $cleanDescription);
                                    $cleanDescription = preg_replace('/[^\p{L}\p{N}\p{P}\p{Z}\x{1F300}-\x{1FAFF}]/u', '', $cleanDescription);
                                    $cleanDescription = preg_replace('/\s+/', ' ', trim($cleanDescription));
                                @endphp
                                {{ $cleanDescription }}
                            </div>
                        </div>

                        <!-- Application Section -->
                        <div class="application-section">
                            @php
                                $currentUser = Auth::user() ?? Auth::guard('student')->user();
                            @endphp
                            @if(Auth::check() || Auth::guard('student')->check())
                                @if($hasApplied ?? false)
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>Already Applied!</strong> Your application status: <span class="badge bg-warning">{{ $userApplication->status ?? 'Pending' }}</span>
                                    </div>
                                @else
                                    @if($job->is_active ?? true)
                                        @if(Auth::guard('student')->check() || ($currentUser && ($currentUser->user_type === 'student' || $currentUser->role === 'student')))
                                            <div class="alert alert-info mb-3">
                                                <i class="fas fa-info-circle me-2"></i>
                                                You have {{ $applicationLimit ?? 10 }} job application limits, and you already applied {{ $userApplicationCount ?? 0 }} job(s).
                                            </div>
                                            <button type="button" class="btn btn-apply-main" data-bs-toggle="modal" data-bs-target="#applyModal">
                                                <i class="fas fa-paper-plane me-2"></i>Apply for this Job    </button>
                                        @else
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i>
                                                Only students can apply for jobs.
                                            </div>
                                        @endif
                                    @else
                                        <div class="alert alert-warning">
                                            <i class="fas fa-ban me-2"></i>Applications are currently closed for this position.
                                        </div>
                                    @endif
                                @endif
                            @else
                                <button type="button" class="btn btn-apply-main" onclick="window.location.href='{{ url('/login') }}?redirect={{ urlencode(request()->url()) }}'">
                                    <i class="fas fa-paper-plane me-2"></i>Apply for this Job
                                </button>
                            @endif
                        </div>

                        <!-- Back Button -->
                        <div class="back-section">
                            <a href="{{ route('jobs.browse') }}" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Jobs
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Application Modal -->
    <div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="applyModalLabel">
                        <i class="fas fa-paper-plane me-2" style="color: #368ba2;"></i>Apply for {{ $job->title }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data">
                    @csrf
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
@endsection

@section('styles')
<style>
    /* Page Header - Same as About page */
    .page-header {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        padding: 60px 0;
        color: white;
        text-align: center;
    }
    .page-header h1 {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .page-header p {
        font-size: 18px;
        opacity: 0.9;
    }

    /* Content Section */
    .content-section {
        padding: 40px 0;
        background: #f8f9fa;
        min-height: calc(100vh - 300px);
    }

    /* Job Detail Card */
    .job-detail-card {
        background: white;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    /* Header */
    .detail-header {
        display: flex;
        gap: 20px;
        align-items: center;
        margin-bottom: 25px;
    }
    .company-logo-large {
        flex-shrink: 0;
    }
    .company-logo-large img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #eee;
    }
    .header-content {
        flex: 1;
    }
    .job-title {
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    .company-name {
        font-size: 16px;
        color: #368ba2;
        margin-bottom: 0;
    }

    /* Job Meta */
    .job-meta-info {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 25px;
    }
    .meta-item {
        color: #7f8c8d;
        font-size: 14px;
    }
    .meta-item i {
        color: #00b19e;
        margin-right: 5px;
    }

    /* Description */
    .job-description-section {
        margin-bottom: 30px;
    }
    .job-description-section h4 {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 15px;
    }
    .description-content {
        color: #555;
        line-height: 1.8;
    }
    .description-content ul, .description-content ol {
        padding-left: 20px;
    }
    .description-content li {
        margin-bottom: 8px;
    }

    /* Application Section - Fixed at bottom on desktop */
    .application-section {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 25px;
        margin-bottom: 25px;
        text-align: center;
    }
    @media (min-width: 992px) {
        .application-section {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 800px;
            z-index: 1000;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
            margin-bottom: 0;
        }
        .back-section {
            margin-bottom: 120px;
        }
    }
    .btn-apply-main {
        background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%);
        border: none;
        color: white;
        padding: 14px 40px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 30px;
        transition: all 0.3s;
    }
    .btn-apply-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(54, 139, 162, 0.3);
        color: white;
    }

    /* Back Section */
    .back-section {
        text-align: center;
    }
    .btn-outline-primary {
        border: 2px solid #368ba2;
        color: #368ba2;
        padding: 10px 25px;
        font-weight: 500;
        border-radius: 25px;
    }
    .btn-outline-primary:hover {
        background: #368ba2;
        color: white;
    }

    @media (max-width: 768px) {
        .detail-header {
            flex-direction: column;
            text-align: center;
        }
        .job-meta-info {
            justify-content: center;
        }
    }
</style>
@endsection
