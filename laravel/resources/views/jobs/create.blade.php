@extends('maker.layouts.app')

@section('contentheader_title')
    Post a Job
@endsection

@section('main-content')
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">Post a New Job</h3>
            <a href="{{ route('jobs.index') }}" class="btn btn-default btn-sm pull-right">
                <i class="fa fa-arrow-left"></i> Back to Jobs
            </a>
        </div>
        <div class="box-body">
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('jobs.store') }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Job Details Section -->
                <div class="form-section">
                    <h4>Job Details</h4>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Job Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" required 
                                       placeholder="e.g. Senior Software Engineer" value="{{ old('title') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Job Type <span class="text-danger">*</span></label>
                                <select name="job_type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="full-time" {{ old('job_type') == 'full-time' ? 'selected' : '' }}>Full Time</option>
                                    <option value="part-time" {{ old('job_type') == 'part-time' ? 'selected' : '' }}>Part Time</option>
                                    <option value="contract" {{ old('job_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                    <option value="freelance" {{ old('job_type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                    <option value="internship" {{ old('job_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Location <span class="text-danger">*</span></label>
                                <input type="text" name="location" class="form-control" required 
                                       placeholder="e.g. New York, NY" value="{{ old('location') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Category <span class="text-danger">*</span></label>
                                <select name="supplier_category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('supplier_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Job Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="6" required 
                                  placeholder="Describe the job responsibilities, requirements, etc.">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Company Information Section -->
                <div class="form-section">
                    <h4>Company Information</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="company_name" class="form-control" required 
                                       value="{{ old('company_name', $supplier->company_name ?? '') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company Website</label>
                                <input type="url" name="company_website" class="form-control" 
                                       placeholder="https://example.com" value="{{ old('company_website') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Company Tagline</label>
                        <input type="text" name="company_tagline" class="form-control" 
                               placeholder="Brief description of your company" value="{{ old('company_tagline') }}">
                    </div>
                </div>

                <!-- Salary Information Section -->
                <div class="form-section">
                    <h4>Salary Information (Optional)</h4>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Salary Min</label>
                                <input type="number" name="salary_min" class="form-control" 
                                       placeholder="e.g. 50000" value="{{ old('salary_min') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Salary Max</label>
                                <input type="number" name="salary_max" class="form-control" 
                                       placeholder="e.g. 80000" value="{{ old('salary_max') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Currency</label>
                                <select name="salary_currency" class="form-control">
                                    <option value="USD" {{ old('salary_currency') == 'USD' ? 'selected' : '' }}>USD</option>
                                    <option value="EUR" {{ old('salary_currency') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                    <option value="GBP" {{ old('salary_currency') == 'GBP' ? 'selected' : '' }}>GBP</option>
                                    <option value="INR" {{ old('salary_currency') == 'INR' ? 'selected' : '' }}>INR</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Period</label>
                                <select name="salary_period" class="form-control">
                                    <option value="yearly" {{ old('salary_period') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                    <option value="monthly" {{ old('salary_period') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                    <option value="hourly" {{ old('salary_period') == 'hourly' ? 'selected' : '' }}>Hourly</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Application Options Section -->
                <div class="form-section">
                    <h4>Application Options</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Application Email <span class="text-danger">*</span></label>
                                <input type="email" name="application_email" class="form-control" required 
                                       placeholder="applications@company.com" value="{{ old('application_email') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Application URL</label>
                                <input type="url" name="application_url" class="form-control" 
                                       placeholder="https://company.com/careers/apply" value="{{ old('application_url') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Options -->
                <div class="form-section">
                    <h4>Job Options</h4>
                    
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="is_urgent" value="1" {{ old('is_urgent') ? 'checked' : '' }}>
                            <strong>Mark as Urgent</strong> - This job will be highlighted as urgent
                        </label>
                    </div>
                    
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                            <strong>Mark as Featured</strong> - This job will be featured in the listings
                        </label>
                    </div>
                </div>

                <!-- Submit Section -->
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted">
                                <strong>Job Posting Limit:</strong> {{ $postedJobsCount }} / {{ $jobPostLimit }} used<br>
                                <strong>Remaining Posts:</strong> {{ $remainingPosts }}
                            </p>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('jobs.index') }}" class="btn btn-default">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Post Job
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Add any JavaScript for form interactions here
});
</script>
@endsection
