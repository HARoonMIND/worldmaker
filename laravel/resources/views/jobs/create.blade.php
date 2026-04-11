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
            
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa fa-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i>
                    <strong>Validation Errors:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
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
                                <label>Job Poster Type <span class="text-danger">*</span></label>
                                <select name="job_poster_type" id="job_poster_type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="supplier" {{ old('job_poster_type') == 'supplier' ? 'selected' : '' }}>Supplier</option>
                                    <option value="company" {{ old('job_poster_type') == 'company' ? 'selected' : '' }}>Company</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Location <span class="text-danger">*</span></label>
                                <input type="text" name="location" class="form-control" required 
                                       placeholder="e.g. New York, NY" value="{{ old('location') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">Select Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Type Category <span class="text-danger">*</span></label>
                                <select name="type_category_id" id="type_category_id" class="form-control" required>
                                    <option value="">Select Type Category</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Job Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="job-description" class="form-control" rows="10" required 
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
                                       placeholder="Enter company name" value="{{ old('company_name') }}">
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

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Video (optional)</label>
                                <input type="url" name="company_video" class="form-control" 
                                       placeholder="https://youtube.com/watch?v=..." value="{{ old('company_video') }}">
                                <small class="text-muted">YouTube or Vimeo URL</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Twitter Username (optional)</label>
                                <input type="text" name="company_twitter" class="form-control" 
                                       placeholder="@company" value="{{ old('company_twitter') }}">
                                <small class="text-muted">Without @ symbol</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Logo (optional)</label>
                                <input type="file" name="company_logo" class="form-control" accept="image/*">
                                <small class="text-muted">Maximum file size: 5 MB</small>
                            </div>
                        </div>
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

                    <div class="checkbox">
                        <label>
                            <input type="checkbox" name="terms" value="1" required>
                            <strong>I accept the <a href="#" target="_blank">Terms and Conditions</a></strong>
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
                                <i class="fa fa-save"></i> Submit Job
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js"></script>
<script>
// Check if jQuery is loaded
if (typeof jQuery === 'undefined') {
    console.error('jQuery is not loaded!');
} else {
    console.log('jQuery is loaded');
}

// Initialize TinyMCE editor
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded, initializing TinyMCE...');
    
    try {
        tinymce.init({
            selector: '#job-description',
            height: 400,
            plugins: 'lists link image charmap preview code',
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link',
            menubar: false,
            content_style: 'body { font-family: Arial, sans-serif; font_size: 14px; }',
            branding: false,
            promotion: false,
            statusbar: true,
            // Don't hide the textarea - keep it accessible
            setup: function(editor) {
                console.log('TinyMCE editor setup complete');
                editor.on('init', function() {
                    console.log('TinyMCE editor initialized successfully');
                    // Don't hide the textarea - keep it for form validation
                });
                // Update textarea when editor content changes
                editor.on('Change', function() {
                    const content = editor.getContent();
                    $('#job-description').val(content);
                });
            }
        });
    } catch (error) {
        console.error('TinyMCE initialization failed:', error);
        console.log('Falling back to basic textarea');
    }
});

// Define categories for different poster types
var categories = {
    supplier: [
        {id: 1, name: 'Non-Technical Jobs'},
        {id: 2, name: 'Technical Jobs'},
        {id: 3, name: 'Manufacturing'},
        {id: 4, name: 'Construction'},
        {id: 5, name: 'Logistics'}
    ],
    company: [
        {id: 1, name: 'Software Development'},
        {id: 2, name: 'Marketing'},
        {id: 3, name: 'Sales'},
        {id: 4, name: 'HR'},
        {id: 5, name: 'Finance'}
    ]
};

// Use jQuery noConflict mode if needed
jQuery(document).ready(function($) {
    console.log('Document ready, jQuery working');
    
    // Handle job poster type change
    $('#job_poster_type').on('change', function() {
        var posterType = $(this).val();
        var categorySelect = $('#category_id');
        var typeCategorySelect = $('#type_category_id');
        
        // Clear current options
        categorySelect.html('<option value="">Select Category</option>');
        typeCategorySelect.html('<option value="">Select Type Category</option>');
        
        if (posterType && categories[posterType]) {
            // Add new options based on poster type for Category
            categories[posterType].forEach(function(category) {
                categorySelect.append('<option value="' + category.id + '">' + category.name + '</option>');
            });
            
            // Fetch supplier/company data for Type Category
            fetchTypeCategories(posterType);
        }
    });
    
    // Function to fetch type categories from database
    function fetchTypeCategories(posterType) {
        var typeCategorySelect = $('#type_category_id');
        var url = posterType === 'supplier' ? '/api/supplier-categories' : '/api/company-categories';
        
        $.ajax({
            url: url,
            method: 'GET',
            success: function(data) {
                typeCategorySelect.html('<option value="">Select Type Category</option>');
                if (data && data.length > 0) {
                    data.forEach(function(item) {
                        typeCategorySelect.append('<option value="' + item.id + '">' + item.name + '</option>');
                    });
                } else {
                    // Fallback data if API fails
                    var fallbackData = posterType === 'supplier' ? 
                        [
                            {id: 1, name: 'IT Hardware'},
                            {id: 2, name: 'Software Services'},
                            {id: 3, name: 'Consulting'}
                        ] : 
                        [
                            {id: 1, name: 'Technology'},
                            {id: 2, name: 'Healthcare'},
                            {id: 3, name: 'Finance'}
                        ];
                    
                    fallbackData.forEach(function(item) {
                        typeCategorySelect.append('<option value="' + item.id + '">' + item.name + '</option>');
                    });
                }
            },
            error: function() {
                console.log('Error fetching type categories, using fallback data');
                // Fallback data
                var fallbackData = posterType === 'supplier' ? 
                    [
                        {id: 1, name: 'IT Hardware'},
                        {id: 2, name: 'Software Services'},
                        {id: 3, name: 'Consulting'}
                    ] : 
                    [
                        {id: 1, name: 'Technology'},
                        {id: 2, name: 'Healthcare'},
                        {id: 3, name: 'Finance'}
                    ];
                
                typeCategorySelect.html('<option value="">Select Type Category</option>');
                fallbackData.forEach(function(item) {
                    typeCategorySelect.append('<option value="' + item.id + '">' + item.name + '</option>');
                });
            }
        });
    }
    
    // Basic form interactions
    $('form').on('submit', function(e) {
        console.log('Form submitted');
        console.log('Form action:', $(this).attr('action'));
        
        // Get content from textarea (TinyMCE updates it automatically)
        var description = $('textarea[name="description"]').val();
        
        console.log('Editor content length:', description.length);
        
        // Check if required fields are filled
        var title = $('input[name="title"]').val();
        var company_name = $('input[name="company_name"]').val();
        var job_poster_type = $('#job_poster_type').val();
        var category = $('#category_id').val();
        var type_category = $('#type_category_id').val();
        var terms = $('input[name="terms"]').is(':checked');
        
        console.log('Required fields check:');
        console.log('Title:', title);
        console.log('Description length:', description.length);
        console.log('Company:', company_name);
        console.log('Poster Type:', job_poster_type);
        console.log('Category:', category);
        console.log('Type Category:', type_category);
        console.log('Terms:', terms);
        
        if (!title || !description || !company_name || !job_poster_type || !category || !type_category || !terms) {
            console.error('Missing required fields');
            alert('Please fill all required fields and accept terms');
            e.preventDefault();
            return false;
        }
        
        console.log('Form validation passed, submitting...');
        // Allow form to submit normally
        return true;
    });
    
    // Debug: Check if textarea exists
    var textarea = $('#job-description');
    if (textarea.length) {
        console.log('Textarea found with ID: job-description');
    } else {
        console.error('Textarea with ID job-description not found!');
    }
});
</script>
@endsection
