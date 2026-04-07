@extends('maker.layouts.app')

@section('contentheader_title')
    Job Details
@endsection

@section('main-content')
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">{{ $job->title }}</h3>
            <div class="box-tools pull-right">
                <a href="{{ route('jobs.index') }}" class="btn btn-default btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to Jobs
                </a>
            </div>
        </div>
        <div class="box-body">
            <div class="job-detail">
                <h2 class="job-title">{{ $job->title }}</h2>
                
                <div class="job-meta">
                    <p><i class="fa fa-map-marker"></i> <strong>Location:</strong> {{ $job->location }}</p>
                    <p><i class="fa fa-briefcase"></i> <strong>Type:</strong> {{ ucfirst($job->job_type) }}</p>
                    <p><i class="fa fa-user"></i> <strong>Poster Type:</strong> {{ ucfirst($job->job_poster_type) }}</p>
                    <p><i class="fa fa-tag"></i> <strong>Category:</strong> {{ $job->category_id }}</p>
                    @if($job->type_category_id)
                        <p><i class="fa fa-tags"></i> <strong>Type Category:</strong> {{ $job->type_category_id }}</p>
                    @endif
                    <p><i class="fa fa-calendar"></i> <strong>Posted:</strong> {{ $job->published_at->format('M d, Y') }}</p>
                </div>

                <div class="job-description">
                    <h4>Job Description</h4>
                    <div class="description-content">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>

                @if($job->application_email || $job->application_url)
                <div class="job-application">
                    <h4>How to Apply</h4>
                    @if($job->application_email)
                        <p><i class="fa fa-envelope"></i> <strong>Email:</strong> {{ $job->application_email }}</p>
                    @endif
                    @if($job->application_url)
                        <p><i class="fa fa-link"></i> <strong>Website:</strong> <a href="{{ $job->application_url }}" target="_blank">{{ $job->application_url }}</a></p>
                    @endif
                </div>
                @endif

                <div class="company-info">
                    <h4>Company Information</h4>
                    <p><strong>Company:</strong> {{ $job->company_name }}</p>
                    @if($job->company_website)
                        <p><strong>Website:</strong> <a href="{{ $job->company_website }}" target="_blank">{{ $job->company_website }}</a></p>
                    @endif
                    @if($job->company_tagline)
                        <p><strong>Tagline:</strong> {{ $job->company_tagline }}</p>
                    @endif
                </div>

                @if(Auth::check())
                <div class="job-actions">
                    @if(!$hasApplied)
                        <form method="POST" action="{{ route('jobs.apply', $job->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-paper-plane"></i> Apply for this Job
                            </button>
                        </form>
                    @else
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> You have already applied for this job.
                        </div>
                    @endif
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="fa fa-warning"></i> Please <a href="{{ url('/login') }}">login</a> to apply for this job.
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection
        font-size: 14px;
        margin-bottom: 20px;
    }
    .job-meta i {
        margin-right: 5px;
        color: #95a5a6;
    }
    .job-meta span {
        margin-right: 20px;
    }
    .job-badge {
        display: inline-block;
        padding: 5px 15px;
        background: #a4d65e;
        color: #fff;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
        margin-right: 10px;
    }
    .company-box {
        border: 1px solid #e0e0e0;
        padding: 20px;
        margin: 20px 0;
        display: flex;
        align-items: center;
    }
    .company-logo {
        width: 60px;
        height: 60px;
        border: 1px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        background: #f8f9fa;
    }
    .company-logo img {
        max-width: 50px;
        max-height: 50px;
    }
    .company-name {
        font-weight: 600;
        color: #2c3e50;
    }
    .job-description {
        color: #555;
        line-height: 1.8;
        margin: 20px 0;
    }
    .job-description ol, .job-description ul {
        padding-left: 20px;
        margin: 10px 0;
    }
    .job-description li {
        margin-bottom: 5px;
    }
    .application-alert {
        background: #d1ecf1;
        border: 1px solid #bee5eb;
        color: #0c5460;
        padding: 15px;
        border-radius: 4px;
        margin: 20px 0;
    }
    .btn-apply {
        background: #3a8ba8;
        border: none;
        padding: 12px 40px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-apply:hover {
        background: #2c6f86;
    }
    .btn-applied {
        background: #95a5a6;
        border: none;
        padding: 12px 40px;
        color: #fff;
        font-size: 16px;
        cursor: not-allowed;
    }
    .back-link {
        color: #7f8c8d;
        text-decoration: none;
        margin-top: 20px;
        display: inline-block;
    }
    .back-link:hover {
        color: #3498db;
    }
    .status-badge {
        display: inline-block;
        padding: 5px 15px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
    }
    .status-applied {
        background: #f39c12;
        color: #fff;
    }
</style>
@endsection

@section('content')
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
                    <span class="job-badge">{{ $job->job_type_label }}</span>
                    @if($job->location)
                        <span class="job-meta"><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</span>
                    @endif
                    <span class="job-meta"><i class="far fa-clock"></i> Posted {{ $job->published_at ? $job->published_at->diffForHumans() : 'recently' }}</span>
                    @if($job->salary_min)
                        <span class="job-meta"><i class="fas fa-money-bill-wave"></i> {{ number_format($job->salary_min) }} {{ $job->salary_currency }} / Year</span>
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
                    You have {{ $applicationLimit ?? 10 }} jobs application limits, and you already applied {{ $userApplicationCount ?? 0 }} job(s).
                </div>

                <!-- Apply Button -->
                @auth
                    @if($hasApplied)
                        <button class="btn-applied" disabled>
                            <i class="fas fa-check"></i> Already Applied
                        </button>
                        <div class="mt-2">
                            <span class="status-badge status-applied">Status: {{ $userApplication->status_label }}</span>
                        </div>
                    @else
                        @if($job->isOpenForApplications())
                            <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <button type="submit" class="btn-apply">
                                    <i class="fas fa-paper-plane"></i> Apply for Job
                                </button>
                            </form>
                        @else
                            <button class="btn-applied" disabled>
                                <i class="fas fa-ban"></i> Applications Closed
                            </button>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}?redirect={{ urlencode(request()->url()) }}" class="btn-apply d-inline-block text-decoration-none">
                        <i class="fas fa-sign-in-alt"></i> Login to Apply
                    </a>
                @endauth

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
@endsection
