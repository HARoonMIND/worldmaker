@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Edit Banner</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Caption</label>
                                <textarea name="caption" class="form-control" rows="3">{{ old('caption', $banner->caption) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Current Image</label>
                                @if($banner->image_path)
                                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" style="max-width: 300px; max-height: 150px; margin-bottom: 10px;">
                                @endif
                                <label class="form-label">Change Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <small class="text-muted">Leave empty to keep current image. Recommended size: 1920x600px, Max size: 2MB</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Link URL</label>
                                <input type="url" name="link_url" class="form-control" value="{{ old('link_url', $banner->link_url) }}" placeholder="https://example.com">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Link Target</label>
                                <select name="link_target" class="form-select">
                                    <option value="_self" {{ old('link_target', $banner->link_target) == '_self' ? 'selected' : '' }}>Same Window (_self)</option>
                                    <option value="_blank" {{ old('link_target', $banner->link_target) == '_blank' ? 'selected' : '' }}>New Window (_blank)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Priority *</label>
                                <input type="number" name="priority" class="form-control" value="{{ old('priority', $banner->priority) }}" min="0" required>
                                <small class="text-muted">Lower number shows first</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">From Date</label>
                                <input type="datetime-local" name="from_date" class="form-control" value="{{ old('from_date', $banner->from_date ? $banner->from_date->format('Y-m-d\TH:i') : '') }}">
                                <small class="text-muted">Leave empty for no start date</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">To Date</label>
                                <input type="datetime-local" name="to_date" class="form-control" value="{{ old('to_date', $banner->to_date ? $banner->to_date->format('Y-m-d\TH:i') : '') }}">
                                <small class="text-muted">Leave empty for no end date</small>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" name="is_enabled" class="form-check-input" id="is_enabled" {{ old('is_enabled', $banner->is_enabled) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_enabled">Enable Banner</label>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Update Banner</button>
                                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
