@extends('maker.layouts.app')

@section('htmlheader')
    @parent
    <title>Edit Blog Post - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endsection

@section('main-content')

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Blog Post</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/admin-dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.blogs.index') }}">Blog Posts</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Blog Post: {{ $blog->title }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        
                        <div class="row">
                            <div class="col-md-8">
                                
                                <!-- Title -->
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="{{ old('title', $blog->title) }}" required>
                                </div>

                                <!-- Slug -->
                                <div class="form-group">
                                    <label for="slug">Slug (Optional)</label>
                                    <input type="text" class="form-control" id="slug" name="slug" 
                                           value="{{ old('slug', $blog->slug) }}" placeholder="auto-generated from title">
                                    <small class="form-text text-muted">Leave empty to auto-generate from title</small>
                                </div>

                                <!-- Excerpt -->
                                <div class="form-group">
                                    <label for="excerpt">Excerpt</label>
                                    <textarea class="form-control" id="excerpt" name="excerpt" rows="3">{{ old('excerpt', $blog->excerpt) }}</textarea>
                                    <small class="form-text text-muted">Brief description (max 500 characters)</small>
                                </div>

                                <!-- Content -->
                                <div class="form-group">
                                    <label for="content">Content <span class="text-danger">*</span></label>
                                    <textarea id="content" name="content">{{ old('content', $blog->content) }}</textarea>
                                </div>

                            </div>
                            <div class="col-md-4">
                                
                                <!-- Feature Image -->
                                <div class="form-group">
                                    <label for="feature_image">Feature Image</label>
                                    <input type="file" class="form-control" id="feature_image" name="feature_image" 
                                           accept="image/*">
                                    <small class="form-text text-muted">Max size: 2MB, Formats: JPG, PNG, GIF</small>
                                    
                                    @if($blog->feature_image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $blog->feature_image) }}" 
                                                 alt="Feature image" style="max-width: 100%; height: 150px; object-fit: cover;">
                                            <br>
                                            <small class="text-muted">Current image</small>
                                        </div>
                                    @endif
                                </div>

                                <!-- Author Name -->
                                <div class="form-group">
                                    <label for="author_name">Author Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="author_name" name="author_name" 
                                           value="{{ old('author_name', $blog->author_name) }}" required>
                                </div>

                                <!-- Author Email -->
                                <div class="form-group">
                                    <label for="author_email">Author Email</label>
                                    <input type="email" class="form-control" id="author_email" name="author_email" 
                                           value="{{ old('author_email', $blog->author_email) }}">
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status', $blog->status) == 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="archived" {{ old('status', $blog->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                                    </select>
                                </div>

                                <!-- Published At -->
                                <div class="form-group">
                                    <label for="published_at">Published At</label>
                                    <input type="datetime-local" class="form-control" id="published_at" name="published_at" 
                                           value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
                                    <small class="form-text text-muted">Leave empty to use current time when published</small>
                                </div>

                                <!-- Is Featured -->
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" 
                                               value="1" {{ old('is_featured', $blog->is_featured) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_featured">Featured Post</label>
                                    </div>
                                </div>

                                <!-- Tags -->
                                <div class="form-group">
                                    <label for="tags">Tags</label>
                                    <select class="form-control" id="tags" name="tags[]" multiple>
                                        @foreach($tags as $tag)
                                            <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $blog->tags->pluck('id')->toArray())) ? 'selected' : '' }}>
                                                {{ $tag->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select multiple tags</small>
                                </div>

                                <!-- Blog Info -->
                                <div class="form-group">
                                    <label>Blog Information</label>
                                    <div class="small text-muted">
                                        <strong>ID:</strong> {{ $blog->id }}<br>
                                        <strong>Views:</strong> {{ $blog->views }}<br>
                                        <strong>Created:</strong> {{ $blog->created_at->format('M d, Y H:i') }}<br>
                                        <strong>Updated:</strong> {{ $blog->updated_at->format('M d, Y H:i') }}
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Post
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-default">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
            <!-- /.card -->

        </div>
    </section>
    <!-- /.content -->

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 for tags
        $('#tags').select2({
            placeholder: 'Select tags',
            allowClear: true
        });

        // Initialize Summernote for content editor
        $('#content').summernote({
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Auto-generate slug from title (only if slug is empty)
        $('#title').on('input', function() {
            if ($('#slug').val() === '') {
                var title = $(this).val();
                var slug = title.toLowerCase()
                    .replace(/[^\w\s-]/g, '')  // Remove special characters
                    .replace(/\s+/g, '-')       // Replace spaces with hyphens
                    .replace(/-+/g, '-');       // Replace multiple hyphens with single
                
                $('#slug').val(slug);
            }
        });

        // Show/hide published_at based on status
        $('#status').on('change', function() {
            if ($(this).val() === 'published') {
                $('#published_at').closest('.form-group').show();
            } else {
                $('#published_at').closest('.form-group').hide();
            }
        });

        // Initialize state
        $('#status').trigger('change');
    });
</script>
@endpush
