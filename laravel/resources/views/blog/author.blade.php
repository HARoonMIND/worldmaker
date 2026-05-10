@extends('layouts.app')

@section('title', 'Author: ' . $authorName . ' - Blog - WorldMakers.in')

@section('content')
    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="display-4 fw-bold">Author: {{ $authorName }}</h1>
                    <p class="lead">{{ $blogs->count() }} posts published</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-white">Blog</a></li>
                            <li class="breadcrumb-item active text-white">{{ $authorName }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Content -->
    <section class="blog-content py-5">
        <div class="container">
            <div class="row">
                
                <!-- Main Content -->
                <div class="col-lg-8">
                    
                    <!-- Blog Posts Grid -->
                    <div class="row">
                        @forelse($blogs as $blog)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 blog-card">
                                    @if($blog->feature_image)
                                        <img src="{{ $blog->feature_image_url }}" class="card-img-top" alt="{{ $blog->title }}" style="height: 200px; object-fit: cover;">
                                    @else
                                        <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px; background: #f8f9fa;">
                                            <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                                        </div>
                                    @endif
                                    <div class="card-body d-flex flex-column">
                                        <div class="mb-2">
                                            @foreach($blog->tags as $tag)
                                                <span class="badge badge-secondary me-1" style="background-color: {{ $tag->color }};">
                                                    {{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                        <h5 class="card-title">
                                            <a href="{{ route('blog.show', $blog->slug) }}" class="text-decoration-none text-dark">
                                                {{ \Illuminate\Support\Str::limit($blog->title, 60) }}
                                            </a>
                                        </h5>
                                        <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($blog->excerpt_or_generated, 100) }}</p>
                                        <div class="mt-auto">
                                            <small class="text-muted">
                                                <i class="fas fa-user"></i> {{ $blog->author_name }} • 
                                                <i class="fas fa-calendar"></i> {{ $blog->formatted_published_at }} • 
                                                <i class="fas fa-eye"></i> {{ $blog->views }} views
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fas fa-user-edit fa-3x text-muted mb-3"></i>
                                    <h4>No posts found by {{ $authorName }}</h4>
                                    <p class="text-muted">This author hasn't published any posts yet.</p>
                                    <a href="{{ route('blog.index') }}" class="btn btn-primary">Back to Blog</a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $blogs->links() }}
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    
                    <!-- Featured Posts -->
                    @if($featuredPosts->count() > 0)
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-star"></i> Featured Posts</h6>
                            </div>
                            <div class="card-body">
                                @foreach($featuredPosts as $post)
                                    <div class="d-flex mb-3">
                                        @if($post->feature_image)
                                            <img src="{{ $post->feature_image_url }}" alt="{{ $post->title }}" 
                                                 class="me-3" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                        @else
                                            <div class="me-3 d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px; background: #f8f9fa; border-radius: 5px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">
                                                    {{ \Illuminate\Support\Str::limit($post->title, 40) }}
                                                </a>
                                            </h6>
                                            <small class="text-muted">{{ $post->formatted_published_at }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Search -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0"><i class="fas fa-search"></i> Search Blog</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('blog.index') }}">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control form-control-sm" 
                                           placeholder="Search posts...">
                                    <input type="hidden" name="author" value="{{ $authorName }}">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tags -->
                    @if($tags->count() > 0)
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="fas fa-tags"></i> Popular Tags</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($tags as $tag)
                                        <a href="{{ route('blog.tag', $tag->slug) }}" 
                                           class="badge text-decoration-none" 
                                           style="background-color: {{ $tag->color }}; color: white;">
                                            {{ $tag->name }} ({{ $tag->published_blogs_count }})
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Recent Posts -->
                    @if($recentPosts->count() > 0)
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-clock"></i> Recent Posts</h6>
                            </div>
                            <div class="card-body">
                                @foreach($recentPosts as $post)
                                    <div class="mb-3">
                                        <h6 class="mb-1">
                                            <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">
                                                {{ \Illuminate\Support\Str::limit($post->title, 45) }}
                                            </a>
                                        </h6>
                                        <small class="text-muted">{{ $post->formatted_published_at }}</small>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
<style>
    .blog-card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
</style>
@endpush
