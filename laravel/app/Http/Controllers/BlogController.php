<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogTag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of blog posts.
     */
    public function index(Request $request)
    {
        $query = Blog::with('tags')->published()->latest('published_at');

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by tag
        if ($request->filled('tag')) {
            $tag = BlogTag::where('slug', $request->tag)->firstOrFail();
            $query->whereHas('tags', function($q) use ($tag) {
                $q->where('blog_tags.id', $tag->id);
            });
        }

        // Filter by author
        if ($request->filled('author')) {
            $query->where('author_name', 'like', '%' . $request->author . '%');
        }

        // Get featured posts for sidebar
        $featuredPosts = Blog::with('tags')->published()->featured()->latest('published_at')->take(3)->get();

        // Get all tags for sidebar
        $tags = BlogTag::withCount('blogs')->has('blogs')->orderBy('name')->get();

        // Get recent posts for sidebar
        $recentPosts = Blog::with('tags')->published()->latest('published_at')->take(5)->get();

        // Paginate the main query
        $blogs = $query->paginate(9);

        // Get view type from request or session
        $viewType = $request->get('view', 'grid');

        return view('blog.index', compact('blogs', 'featuredPosts', 'tags', 'recentPosts', 'viewType'));
    }

    /**
     * Display the specified blog post.
     */
    public function show($slug)
    {
        $blog = Blog::with('tags')->published()->where('slug', $slug)->firstOrFail();
        
        // Increment view count
        $blog->incrementViews();

        // Get related posts based on tags
        $relatedPosts = Blog::with('tags')
            ->published()
            ->where('id', '!=', $blog->id)
            ->whereHas('tags', function($query) use ($blog) {
                $query->whereIn('blog_tags.id', $blog->tags->pluck('id'));
            })
            ->latest('published_at')
            ->take(4)
            ->get();

        // Get featured posts for sidebar
        $featuredPosts = Blog::with('tags')->published()->featured()->latest('published_at')->take(3)->get();

        // Get all tags for sidebar
        $tags = BlogTag::withCount('blogs')->has('blogs')->orderBy('name')->get();

        // Get recent posts for sidebar
        $recentPosts = Blog::with('tags')->published()->latest('published_at')->take(5)->get();

        return view('blog.show', compact('blog', 'relatedPosts', 'featuredPosts', 'tags', 'recentPosts'));
    }

    /**
     * Display posts by tag.
     */
    public function tag($slug)
    {
        $tag = BlogTag::where('slug', $slug)->firstOrFail();
        
        $blogs = Blog::with('tags')
            ->published()
            ->whereHas('tags', function($query) use ($tag) {
                $query->where('blog_tags.id', $tag->id);
            })
            ->latest('published_at')
            ->paginate(9);

        // Get featured posts for sidebar
        $featuredPosts = Blog::with('tags')->published()->featured()->latest('published_at')->take(3)->get();

        // Get all tags for sidebar
        $tags = BlogTag::withCount('blogs')->has('blogs')->orderBy('name')->get();

        // Get recent posts for sidebar
        $recentPosts = Blog::with('tags')->published()->latest('published_at')->take(5)->get();

        return view('blog.tag', compact('blogs', 'tag', 'featuredPosts', 'tags', 'recentPosts'));
    }

    /**
     * Display posts by author.
     */
    public function author($authorName)
    {
        $blogs = Blog::with('tags')
            ->published()
            ->where('author_name', $authorName)
            ->latest('published_at')
            ->paginate(9);

        // Get featured posts for sidebar
        $featuredPosts = Blog::with('tags')->published()->featured()->latest('published_at')->take(3)->get();

        // Get all tags for sidebar
        $tags = BlogTag::withCount('blogs')->has('blogs')->orderBy('name')->get();

        // Get recent posts for sidebar
        $recentPosts = Blog::with('tags')->published()->latest('published_at')->take(5)->get();

        return view('blog.author', compact('blogs', 'authorName', 'featuredPosts', 'tags', 'recentPosts'));
    }
}
