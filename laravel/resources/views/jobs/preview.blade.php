@extends('home.layouts.master')

@section('title', 'Job Preview')

@section('styles')
<style>
    .preview-container {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .preview-banner {
        background: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
    }
    .job-title {
        color: #3498db;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 15px;
    }
    .job-meta {
        color: #7f8c8d;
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
    .btn-back {
        background: #95a5a6;
        border: none;
        padding: 12px 40px;
        color: #fff;
        font-size: 16px;
        margin-right: 10px;
    }
    .btn-back:hover {
        background: #7f8c8d;
    }
    .btn-confirm {
        background: #3498db;
        border: none;
        padding: 12px 40px;
        color: #fff;
        font-size: 16px;
    }
    .btn-confirm:hover {
        background: #2980b9;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="preview-banner">
                <i class="fas fa-eye"></i> <strong>This is a preview.</strong> Your job has not been published yet. Review the details below and click "Confirm & Post" to publish.
            </div>

            <div class="preview-container">
                <!-- Job Title -->
                <h1 class="job-title">{{ $job->title }}</h1>

                <!-- Job Meta -->
                <div class="job-meta">
                    <span><i class="far fa-calendar-alt"></i> {{ now()->format('F d, Y') }}</span>
                </div>

                <!-- Job Badges -->
                <div class="mb-3">
                    <span class="job-badge">{{ $job->job_type_label }}</span>
                    @if($job->location)
                        <span class="job-meta"><i class="fas fa-map-marker-alt"></i> {{ $job->location }}</span>
                    @endif
                    <span class="job-meta"><i class="far fa-clock"></i> Posted just now</span>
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

                <!-- Action Buttons -->
                <div class="mt-4">
                    <form action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data" style="display: inline;">
                        @csrf
                        @foreach(request()->except('_token') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <input type="hidden" name="confirmed" value="1">
                        <a href="javascript:history.back()" class="btn btn-back text-decoration-none">Back to Edit</a>
                        <button type="submit" class="btn btn-confirm">
                            <i class="fas fa-check"></i> Confirm & Post Job
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
