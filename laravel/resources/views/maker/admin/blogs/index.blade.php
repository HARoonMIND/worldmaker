@extends('maker.layouts.app')

@section('htmlheader')
    @parent
    <title>Blog Posts - Admin Dashboard</title>
@endsection

@section('main-content')

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Blog Posts</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/admin-dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Blog Posts</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Blog Posts Management</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> Add New Post
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    
                    <!-- Filters -->
                    <form method="GET" action="{{ route('admin.blogs.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <select name="status" class="form-control form-control-sm">
                                    <option value="">All Status</option>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="featured" class="form-control form-control-sm">
                                    <option value="">All Posts</option>
                                    <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>Featured</option>
                                    <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Not Featured</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control form-control-sm" 
                                       placeholder="Search by title..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-default btn-sm btn-block">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 50px">ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Featured</th>
                                    <th>Views</th>
                                    <th>Published</th>
                                    <th style="width: 150px">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blogs as $blog)
                                <tr>
                                    <td>{{ $blog->id }}</td>
                                    <td>
                                        @if($blog->feature_image)
                                            <img src="{{ asset('storage/' . $blog->feature_image) }}" 
                                                 alt="{{ $blog->title }}" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div style="width: 50px; height: 50px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                                <i class="fa fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ \Illuminate\Support\Str::limit($blog->title, 50) }}</strong>
                                        @if($blog->tags->count() > 0)
                                            <br>
                                            <small>
                                                @foreach($blog->tags as $tag)
                                                    <span class="badge badge-secondary" style="background-color: {{ $tag->color }};">
                                                        {{ $tag->name }}
                                                    </span>
                                                @endforeach
                                            </small>
                                        @endif
                                    </td>
                                    <td>{{ $blog->author_name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $blog->status == 'published' ? 'success' : ($blog->status == 'draft' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($blog->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($blog->is_featured)
                                            <span class="badge badge-primary">Featured</span>
                                        @else
                                            <span class="text-muted">No</span>
                                        @endif
                                    </td>
                                    <td>{{ $blog->views }}</td>
                                    <td>{{ $blog->formatted_published_at }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.blogs.edit', $blog) }}" 
                                               class="btn btn-sm btn-info" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.blogs.toggle-status', $blog) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning" title="Toggle Status">
                                                    <i class="fa fa-exchange"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.blogs.toggle-featured', $blog) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-{{ $blog->is_featured ? 'secondary' : 'primary' }}" title="Toggle Featured">
                                                    <i class="fa fa-star"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this post?')" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No blog posts found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="row">
                        <div class="col-sm-5">
                            <div class="dataTables_info">
                                Showing {{ $blogs->firstItem() }} to {{ $blogs->lastItem() }} of {{ $blogs->total() }} entries
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="dataTables_paginate paging_simple_numbers">
                                {{ $blogs->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card -->

        </div>
    </section>
    <!-- /.content -->

@endsection
