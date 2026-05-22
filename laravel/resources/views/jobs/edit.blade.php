@extends('layouts.app')

@section('title', 'Edit Job - WorldMakers.in')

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
    
    .box-footer {
        background: #f8f9fa;
        padding: 15px 20px;
        border-top: 1px solid #e9ecef;
        border-radius: 0 0 8px 8px;
    }
    
    /* Form section styles */
    .form-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .form-section h4 {
        color: #3c8dbc;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .btn-primary {
        background: #3c8dbc;
        border-color: #3c8dbc;
    }
    
    .btn-primary:hover {
        background: #367fa9;
        border-color: #367fa9;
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
            background: #222d32;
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
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Edit Job: {{ $job->title ?? 'Job' }}</h3>
                    </div>

                    <form action="/jobs/{{ $job->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="box-body">
                            @if(!$job)
                                <div class="alert alert-danger">
                                    Job not found or you don't have permission to edit it.
                                </div>
                            @else
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Job Title <span class="text-danger">*</span></label>
                                        <input type="text" name="title" class="form-control" required
                                               value="{{ old('title', $job->title) }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Job Type <span class="text-danger">*</span></label>
                                        @php
                                            $jobTypes = is_string($job->job_type) ? json_decode($job->job_type, true) : $job->job_type;
                                            $jobTypes = is_array($jobTypes) ? $jobTypes : [$job->job_type];
                                        @endphp
                                        <select name="job_type[]" class="form-control" multiple required>
                                            <option value="full-time" {{ in_array('full-time', old('job_type', $jobTypes)) ? 'selected' : '' }}>Full Time</option>
                                            <option value="part-time" {{ in_array('part-time', old('job_type', $jobTypes)) ? 'selected' : '' }}>Part Time</option>
                                            <option value="contract" {{ in_array('contract', old('job_type', $jobTypes)) ? 'selected' : '' }}>Contract</option>
                                            <option value="freelance" {{ in_array('freelance', old('job_type', $jobTypes)) ? 'selected' : '' }}>Freelance</option>
                                            <option value="internship" {{ in_array('internship', old('job_type', $jobTypes)) ? 'selected' : '' }}>Internship</option>
                                        </select>
                                        <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Location <span class="text-danger">*</span></label>
                                        <input type="text" name="location" class="form-control" required
                                               value="{{ old('location', $job->location) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Category <span class="text-danger">*</span></label>
                                        <select name="category_id" id="category_id" class="form-control" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $job->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Type Category <span class="text-danger">*</span></label>
                                        @php
                                            $typeCategories = is_string($job->type_category_id) ? json_decode($job->type_category_id, true) : $job->type_category_id;
                                            $typeCategories = is_array($typeCategories) ? $typeCategories : [$job->type_category_id];
                                        @endphp
                                        <select name="type_category_id[]" id="type_category_id" class="form-control" multiple required>
                                            <option value="non-technical" {{ in_array('non-technical', old('type_category_id', $typeCategories)) ? 'selected' : '' }}>Non-Technical Job</option>
                                            <option value="technical" {{ in_array('technical', old('type_category_id', $typeCategories)) ? 'selected' : '' }}>Technical Job</option>
                                        </select>
                                        <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Job Description <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="10" required>{{ old('description', $job->description) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Application Email</label>
                                        <input type="email" name="application_email" class="form-control"
                                               value="{{ old('application_email', $job->application_email) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Application URL</label>
                                        <input type="url" name="application_url" class="form-control"
                                               value="{{ old('application_url', $job->application_url) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Salary</label>
                                        <input type="number" name="salary" class="form-control" min="0"
                                               value="{{ old('salary', $job->salary_min) }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Currency</label>
                                        <select name="salary_currency" class="form-control">
                                            <option value="INR" {{ old('salary_currency', $job->salary_currency) == 'INR' ? 'selected' : '' }}>INR</option>
                                            <option value="USD" {{ old('salary_currency', $job->salary_currency) == 'USD' ? 'selected' : '' }}>USD</option>
                                            <option value="EUR" {{ old('salary_currency', $job->salary_currency) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company Name <span class="text-danger">*</span></label>
                                        <input type="text" name="company_name" class="form-control" required
                                               value="{{ old('company_name', $job->company_name) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company Website</label>
                                        <input type="url" name="company_website" class="form-control"
                                               value="{{ old('company_website', $job->company_website) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company Tagline</label>
                                        <input type="text" name="company_tagline" class="form-control"
                                               value="{{ old('company_tagline', $job->company_tagline) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company Twitter</label>
                                        <input type="text" name="company_twitter" class="form-control"
                                               value="{{ old('company_twitter', $job->company_twitter) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Company Video URL</label>
                                <input type="url" name="company_video" class="form-control"
                                       value="{{ old('company_video', $job->company_video_url) }}">
                            </div>

                            <div class="form-group">
                                <label>Company Logo</label>
                                @if($job->company_logo)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $job->company_logo) }}" alt="Company Logo" style="max-height: 100px;">
                                    </div>
                                @endif
                                <input type="file" name="company_logo" class="form-control" accept="image/*">
                            </div>

                            <div class="form-group">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $job->is_active) ? 'checked' : '' }}>
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Update Job</button>
                            <a href="/jobs/{{ $job->id }}" class="btn btn-default">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endif
                        </div>
                    </form>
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
</script>
@endpush
