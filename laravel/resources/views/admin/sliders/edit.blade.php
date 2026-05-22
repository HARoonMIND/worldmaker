@extends('layouts.app')

@section('title', 'Edit Slider - Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('la-assets/css/admin-slider.css') }}">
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
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Edit Slider</h3>
                    <a href="{{ route('sliders.index') }}" class="btn btn-default btn-sm pull-right">
                        <i class="fa fa-arrow-left"></i> Back to Sliders
                    </a>
                </div>
                <div class="box-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Validation Errors:</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" 
                                   id="title" 
                                   name="title" 
                                   class="form-control" 
                                   value="{{ old('title', $slider->title) }}" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" 
                                      name="description" 
                                      class="form-control" 
                                      rows="4">{{ old('description', $slider->caption) }}</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="link_url">Link URL</label>
                            <input type="url" 
                                   id="link_url" 
                                   name="link_url" 
                                   class="form-control" 
                                   value="{{ old('link_url', $slider->link_url) }}" 
                                   placeholder="https://example.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Image</label>
                            <div class="image-upload-area" onclick="document.getElementById('image').click()">
                                <input type="file" 
                                       id="image" 
                                       name="image" 
                                       class="d-none" 
                                       accept="image/*">
                                <i class="fa fa-cloud-upload fa-3x text-muted mb-2"></i>
                                <p class="mb-0">Click to upload new image or drag and drop</p>
                                <small class="text-muted">JPEG, PNG, JPG, GIF (Max: 2MB)</small>
                            </div>
                            
                            @if($slider->image_path)
                                <div class="mt-3">
                                    <p class="text-muted">Current Image:</p>
                                    <img src="{{ asset($slider->image_path) }}" 
                                         alt="{{ $slider->title }}" 
                                         class="image-preview">
                                </div>
                            @endif
                        </div>
                        
                        <div class="form-group">
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" 
                                           name="is_active" 
                                           value="1" 
                                           {{ old('is_active', $slider->is_enabled) ? 'checked' : '' }}>
                                    Active (Show this slider on the website)
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Update Slider
                            </button>
                            <a href="{{ route('sliders.index') }}" class="btn btn-default">
                                <i class="fa fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="box">
                <div class="box-header">
                    <h4>Image Guidelines</h4>
                </div>
                <div class="box-body">
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-success"></i> Recommended size: 1920x600 pixels</li>
                        <li><i class="fa fa-check text-success"></i> Maximum file size: 2MB</li>
                        <li><i class="fa fa-check text-success"></i> Supported formats: JPEG, PNG, JPG, GIF</li>
                        <li><i class="fa fa-check text-success"></i> Use high-quality images for best results</li>
                        <li><i class="fa fa-check text-success"></i> Keep text minimal on images</li>
                    </ul>
                </div>
            </div>
            
            <div class="box">
                <div class="box-header">
                    <h4>SEO Tips</h4>
                </div>
                <div class="box-body">
                    <ul class="list-unstyled">
                        <li><i class="fa fa-lightbulb text-warning"></i> Use descriptive titles</li>
                        <li><i class="fa fa-lightbulb text-warning"></i> Add relevant descriptions</li>
                        <li><i class="fa fa-lightbulb text-warning"></i> Include proper alt text</li>
                        <li><i class="fa fa-lightbulb text-warning"></i> Link to relevant pages</li>
                    </ul>
                </div>
            </div>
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageUploadArea = document.querySelector('.image-upload-area');
    const imageInput = document.getElementById('image');
    
    // Handle drag and drop
    imageUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });
    
    imageUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });
    
    imageUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            handleImageSelect(files[0]);
        }
    });
    
    // Handle file selection
    imageInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            handleImageSelect(e.target.files[0]);
        }
    });
    
    function handleImageSelect(file) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Please select a valid image file (JPEG, PNG, JPG, GIF).');
            return;
        }
        
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Image size must be less than 2MB.');
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            // Remove existing preview if any
            const existingPreview = document.querySelector('.image-preview');
            if (existingPreview) {
                existingPreview.src = e.target.result;
            } else {
                // Create new preview
                const previewDiv = document.createElement('div');
                previewDiv.className = 'mt-3';
                previewDiv.innerHTML = `
                    <p class="text-muted">New Image Preview:</p>
                    <img src="${e.target.result}" alt="Preview" class="image-preview">
                `;
                imageUploadArea.parentNode.appendChild(previewDiv);
            }
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush