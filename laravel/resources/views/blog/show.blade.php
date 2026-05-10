@extends('layouts.app')

@section('title', $blog->title . ' - Blog - WorldMakers.in')

@section('content')
    <!-- Page Header -->
    <section class="page-header" style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-white">Blog</a></li>
                            <li class="breadcrumb-item active text-white">{{ $blog->title }}</li>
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
                    
                    <!-- Blog Post -->
                    <article class="blog-post">
                        
                        <!-- Post Header -->
                        <header class="blog-post-header mb-4">
                            @if($blog->feature_image)
                                <div class="blog-feature-image mb-4">
                                    <img src="{{ $blog->feature_image_url }}" alt="{{ $blog->title }}" 
                                         class="img-fluid rounded" style="width: 100%; max-height: 500px; object-fit: cover;">
                                </div>
                            @endif
                            
                            <h1 class="blog-title mb-3">{{ $blog->title }}</h1>
                            
                            <div class="blog-meta mb-3">
                                <div class="d-flex flex-wrap align-items-center text-muted">
                                    <span class="me-3">
                                        <i class="fas fa-user"></i> {{ $blog->author_name }}
                                    </span>
                                    <span class="me-3">
                                        <i class="fas fa-calendar"></i> {{ $blog->formatted_published_at }}
                                    </span>
                                    <span class="me-3">
                                        <i class="fas fa-clock"></i> {{ $blog->reading_time }} min read
                                    </span>
                                    <span class="me-3">
                                        <i class="fas fa-eye"></i> {{ $blog->views }} views
                                    </span>
                                    @if($blog->is_featured)
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-star"></i> Featured
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($blog->tags->count() > 0)
                                <div class="blog-tags mb-3">
                                    @foreach($blog->tags as $tag)
                                        <a href="{{ route('blog.tag', $tag->slug) }}" 
                                           class="badge text-decoration-none me-2" 
                                           style="background-color: {{ $tag->color }}; color: white;">
                                            {{ $tag->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </header>

                        <!-- Post Content -->
                        <div class="blog-content-body">
                            {!! $blog->content !!}
                        </div>

                        <!-- Post Footer -->
                        <footer class="blog-post-footer mt-5 pt-4 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="blog-author-info">
                                    <h6 class="mb-1">Written by {{ $blog->author_name }}</h6>
                                    @if($blog->author_email)
                                        <small class="text-muted">{{ $blog->author_email }}</small>
                                    @endif
                                </div>
                                <div class="blog-share">
                                    <div class="btn-group">
                                        <button class="btn btn-outline-primary btn-sm" onclick="window.print()">
                                            <i class="fas fa-print"></i> Print
                                        </button>
                                        <button class="btn btn-outline-primary btn-sm" onclick="copyToClipboard()">
                                            <i class="fas fa-link"></i> Copy Link
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </footer>
                    </article>

                    <!-- Related Posts -->
                    @if($relatedPosts->count() > 0)
                        <div class="related-posts mt-5">
                            <h3 class="mb-4">Related Posts</h3>
                            <div class="row">
                                @foreach($relatedPosts as $post)
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            @if($post->feature_image)
                                                <img src="{{ $post->feature_image_url }}" class="card-img-top" alt="{{ $post->title }}" style="height: 150px; object-fit: cover;">
                                            @else
                                                <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 150px; background: #f8f9fa;">
                                                    <i class="fas fa-image text-muted" style="font-size: 2rem;"></i>
                                                </div>
                                            @endif
                                            <div class="card-body">
                                                <h6 class="card-title">
                                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark">
                                                        {{ \Illuminate\Support\Str::limit($post->title, 50) }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar"></i> {{ $post->formatted_published_at }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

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

@push('scripts')
<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        // Show success message
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i> Copied!';
        button.classList.remove('btn-outline-primary');
        button.classList.add('btn-success');
        
        setTimeout(function() {
            button.innerHTML = originalHTML;
            button.classList.remove('btn-success');
            button.classList.add('btn-outline-primary');
        }, 2000);
    }).catch(function(err) {
        console.error('Failed to copy: ', err);
    });
}
</script>
@endpush

@push('styles')
<style>
    .blog-post {
        line-height: 1.8;
    }
    .blog-post h1, .blog-post h2, .blog-post h3, .blog-post h4, .blog-post h5, .blog-post h6 {
        margin-top: 2rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }
    .blog-post p {
        margin-bottom: 1.5rem;
    }
    .blog-post img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 1.5rem 0;
    }
    .blog-post blockquote {
        border-left: 4px solid #00b19e;
        padding-left: 1.5rem;
        margin: 1.5rem 0;
        font-style: italic;
        color: #6c757d;
    }
    .blog-post ul, .blog-post ol {
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }
    .blog-post li {
        margin-bottom: 0.5rem;
    }
    .blog-post code {
        background-color: #f8f9fa;
        padding: 0.2rem 0.4rem;
        border-radius: 3px;
        font-size: 0.9em;
    }
    .blog-post pre {
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 5px;
        overflow-x: auto;
        margin: 1.5rem 0;
    }
    .blog-feature-image img {
        transition: transform 0.3s ease;
    }
    .blog-feature-image img:hover {
        transform: scale(1.02);
    }
</style>
@endpush
