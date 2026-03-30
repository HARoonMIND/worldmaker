@extends('home.layouts.master')

@section('title', 'Post a Job')

@section('styles')
<style>
    .job-post-form {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .form-section {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    .form-section:last-child {
        border-bottom: none;
    }
    .form-section h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        font-size: 20px;
    }
    .form-label {
        font-weight: 500;
        color: #34495e;
    }
    .form-label .optional {
        font-weight: normal;
        font-size: 12px;
        color: #7f8c8d;
    }
    .help-text {
        font-size: 12px;
        color: #7f8c8d;
        margin-top: 5px;
    }
    .job-limit-alert {
        background: #d1ecf1;
        border: 1px solid #bee5eb;
        color: #0c5460;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
    }
    .btn-submit {
        background: #3498db;
        border: none;
        padding: 12px 40px;
        font-size: 16px;
    }
    .btn-submit:hover {
        background: #2980b9;
    }
    .btn-preview {
        background: #95a5a6;
        border: none;
        padding: 12px 40px;
        font-size: 16px;
        margin-right: 10px;
    }
    .btn-preview:hover {
        background: #7f8c8d;
    }
    .editor-toolbar {
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-bottom: none;
        padding: 10px;
        border-radius: 4px 4px 0 0;
    }
    .editor-toolbar button {
        background: none;
        border: none;
        padding: 5px 10px;
        margin-right: 5px;
        cursor: pointer;
    }
    .editor-content {
        border: 1px solid #ddd;
        border-radius: 0 0 4px 4px;
        min-height: 200px;
        padding: 15px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Job Post Limit Alert -->
            <div class="job-limit-alert">
                <i class="fas fa-info-circle"></i> You have {{ $jobPostLimit ?? 4 }} job posts limits.
                @if(isset($postedJobsCount) && $postedJobsCount > 0)
                    You have already posted {{ $postedJobsCount }} job(s).
                @endif
            </div>

            <!-- User Info -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="text-muted">Your account</span>
                </div>
                <div>
                    <span class="text-muted">You are currently signed in as <strong>{{ Auth::user()->name ?? Auth::guard('supplier')->user()->name ?? 'User' }}</strong>.</span>
                    <a href="{{ route('logout') }}" class="btn btn-info btn-sm ms-3" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Sign out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>

            <div class="job-post-form">
                <form action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data" id="jobForm">
                    @csrf

                    <!-- Job Details Section -->
                    <div class="form-section">
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Job Title</label>
                            <div class="col-md-9">
                                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Location <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder='e.g. "London"'>
                                <div class="help-text">Leave this blank if the location is not important</div>
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Job type</label>
                            <div class="col-md-9">
                                <select name="job_type" class="form-select @error('job_type') is-invalid @enderror" required>
                                    <option value="full_time" {{ old('job_type') == 'full_time' ? 'selected' : '' }}>Full time</option>
                                    <option value="part_time" {{ old('job_type') == 'part_time' ? 'selected' : '' }}>Part time</option>
                                    <option value="contract" {{ old('job_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                    <option value="internship" {{ old('job_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                                    <option value="freelance" {{ old('job_type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                </select>
                                @error('job_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Job category</label>
                            <div class="col-md-9">
                                <select name="supplier_category_id" class="form-select @error('supplier_category_id') is-invalid @enderror" required>
                                    <option value="">Choose a category...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('supplier_category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Description</label>
                            <div class="col-md-9">
                                <div class="editor-toolbar">
                                    <button type="button" onclick="formatText('bold')"><i class="fas fa-bold"></i></button>
                                    <button type="button" onclick="formatText('italic')"><i class="fas fa-italic"></i></button>
                                    <button type="button" onclick="formatText('insertUnorderedList')"><i class="fas fa-list-ul"></i></button>
                                    <button type="button" onclick="formatText('insertOrderedList')"><i class="fas fa-list-ol"></i></button>
                                    <button type="button" onclick="insertLink()"><i class="fas fa-link"></i></button>
                                </div>
                                <div id="editor" class="editor-content" contenteditable="true">{!! old('description') !!}</div>
                                <textarea name="description" id="description" class="d-none">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Application Details -->
                    <div class="form-section">
                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Application email/URL</label>
                            <div class="col-md-9">
                                <input type="text" name="application_email" class="form-control @error('application_email') is-invalid @enderror" value="{{ old('application_email', $supplier->email ?? '') }}" placeholder="email@example.com or https://...">
                                @error('application_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Salary <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="number" name="salary" class="form-control @error('salary') is-invalid @enderror" value="{{ old('salary') }}" placeholder="e.g. 20000">
                                @error('salary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Salary Currency <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="text" name="salary_currency" class="form-control @error('salary_currency') is-invalid @enderror" value="{{ old('salary_currency', 'INR') }}" placeholder="e.g. USD">
                                <div class="help-text">Add a salary currency, this field is optional. Leave it empty to use the default salary currency.</div>
                                @error('salary_currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Company Details Section -->
                    <div class="form-section">
                        <h3>Company Details</h3>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Company name</label>
                            <div class="col-md-9">
                                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $supplier->company_name ?? '') }}" placeholder="Enter the name of the company" required>
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Website <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="url" name="company_website" class="form-control @error('company_website') is-invalid @enderror" value="{{ old('company_website', $supplier->website ?? '') }}" placeholder="http://">
                                @error('company_website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Tagline <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="text" name="company_tagline" class="form-control @error('company_tagline') is-invalid @enderror" value="{{ old('company_tagline') }}" placeholder="Briefly describe your company">
                                @error('company_tagline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Video <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="url" name="company_video" class="form-control @error('company_video') is-invalid @enderror" value="{{ old('company_video') }}" placeholder="A link to a video about your company">
                                @error('company_video')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Twitter username <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="text" name="company_twitter" class="form-control @error('company_twitter') is-invalid @enderror" value="{{ old('company_twitter') }}" placeholder="@yourcompany">
                                @error('company_twitter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-md-3 col-form-label form-label">Logo <span class="optional">(optional)</span></label>
                            <div class="col-md-9">
                                <input type="file" name="company_logo" class="form-control @error('company_logo') is-invalid @enderror" accept="image/*">
                                <div class="help-text">Maximum file size: 512 MB.</div>
                                @error('company_logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="form-section">
                        <div class="mb-3 row">
                            <div class="col-md-9 offset-md-3">
                                <div class="form-check">
                                    <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="terms">
                                        I accept the <a href="#" target="_blank">Terms and Conditions</a>.
                                    </label>
                                    @error('terms')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="row">
                        <div class="col-md-9 offset-md-3">
                            <button type="submit" name="action" value="preview" class="btn btn-preview text-white">
                                Preview
                            </button>
                            <button type="submit" name="action" value="submit" class="btn btn-submit btn-primary text-white">
                                Submit Job
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function formatText(command) {
        document.execCommand(command, false, null);
        document.getElementById('editor').focus();
        updateTextarea();
    }

    function insertLink() {
        var url = prompt('Enter the link URL:');
        if (url) {
            document.execCommand('createLink', false, url);
            updateTextarea();
        }
    }

    function updateTextarea() {
        document.getElementById('description').value = document.getElementById('editor').innerHTML;
    }

    document.getElementById('editor').addEventListener('input', updateTextarea);
    document.getElementById('editor').addEventListener('blur', updateTextarea);

    // Form submission
    document.getElementById('jobForm').addEventListener('submit', function(e) {
        updateTextarea();
    });
</script>
@endsection
