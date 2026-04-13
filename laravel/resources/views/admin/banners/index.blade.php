@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Banners</h4>
                        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Banner
                        </a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Caption</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Date Range</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($banners as $banner)
                                        <tr>
                                            <td>
                                                @if($banner->image_path)
                                                    <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" style="max-width: 150px; max-height: 80px;">
                                                @else
                                                    <span class="text-muted">No image</span>
                                                @endif
                                            </td>
                                            <td>{{ $banner->title }}</td>
                                            <td>{{ Str::limit($banner->caption, 50) ?? '-' }}</td>
                                            <td>{{ $banner->priority }}</td>
                                            <td>
                                                @if($banner->is_enabled)
                                                    <span class="badge bg-success">Enabled</span>
                                                @else
                                                    <span class="badge bg-danger">Disabled</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($banner->from_date && $banner->to_date)
                                                    {{ $banner->from_date->format('M d, Y') }} - {{ $banner->to_date->format('M d, Y') }}
                                                @elseif($banner->from_date)
                                                    From: {{ $banner->from_date->format('M d, Y') }}
                                                @elseif($banner->to_date)
                                                    Until: {{ $banner->to_date->format('M d, Y') }}
                                                @else
                                                    Always
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="btn btn-sm {{ $banner->is_enabled ? 'btn-warning' : 'btn-success' }}">
                                                        {{ $banner->is_enabled ? 'Disable' : 'Enable' }}
                                                    </button>
                                                </form>
                                                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $banners->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
