<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    /**
     * Display a listing of the blog posts.
     */
    public function index(Request $request)
    {
        $query = Blog::with('tags')->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by featured
        if ($request->filled('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $blogs = $query->paginate(10);
        $statuses = ['draft', 'published', 'archived'];

        return view('maker.admin.blogs.index', compact('blogs', 'statuses'));
    }

    /**
     * Show the form for creating a new blog post.
     */
    public function create()
    {
        $tags = BlogTag::orderBy('name')->get();
        return view('maker.admin.blogs.create', compact('tags'));
    }

    /**
     * Store a newly created blog post in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'feature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author_name' => 'required|string|max:255',
            'author_email' => 'nullable|email|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:blog_tags,id',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Handle feature image upload
        if ($request->hasFile('feature_image')) {
            $imagePath = $request->file('feature_image')->store('blogs/feature-images', 'public');
            $validated['feature_image'] = $imagePath;
        }

        // Set published_at if status is published and not already set
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Set author_id if authenticated user
        if (auth()->check()) {
            $validated['author_id'] = auth()->id();
        }

        $blog = Blog::create($validated);

        // Sync tags
        if (!empty($validated['tags'])) {
            $blog->tags()->sync($validated['tags']);
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog post created successfully!');
    }

    /**
     * Show the form for editing the specified blog post.
     */
    public function edit(Blog $blog)
    {
        $blog->load('tags');
        $tags = BlogTag::orderBy('name')->get();
        return view('maker.admin.blogs.edit', compact('blog', 'tags'));
    }

    /**
     * Update the specified blog post in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($blog->id),
            ],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'feature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author_name' => 'required|string|max:255',
            'author_email' => 'nullable|email|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:blog_tags,id',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Handle feature image upload
        if ($request->hasFile('feature_image')) {
            // Delete old image
            if ($blog->feature_image) {
                Storage::disk('public')->delete($blog->feature_image);
            }
            
            $imagePath = $request->file('feature_image')->store('blogs/feature-images', 'public');
            $validated['feature_image'] = $imagePath;
        }

        // Set published_at if status is published and not already set
        if ($validated['status'] === 'published' && empty($validated['published_at']) && !$blog->published_at) {
            $validated['published_at'] = now();
        }

        $blog->update($validated);

        // Sync tags
        if (isset($validated['tags'])) {
            $blog->tags()->sync($validated['tags']);
        } else {
            $blog->tags()->detach();
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified blog post from storage.
     */
    public function destroy(Blog $blog)
    {
        // Delete feature image
        if ($blog->feature_image) {
            Storage::disk('public')->delete($blog->feature_image);
        }

        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog post deleted successfully!');
    }

    /**
     * Toggle featured status of a blog post.
     */
    public function toggleFeatured(Blog $blog)
    {
        $blog->update(['is_featured' => !$blog->is_featured]);

        $status = $blog->is_featured ? 'featured' : 'unfeatured';
        
        return redirect()
            ->route('admin.blogs.index')
            ->with('success', "Blog post {$status} successfully!");
    }

    /**
     * Toggle status of a blog post.
     */
    public function toggleStatus(Blog $blog)
    {
        $statusFlow = [
            'draft' => 'published',
            'published' => 'archived',
            'archived' => 'draft',
        ];

        $newStatus = $statusFlow[$blog->status] ?? 'draft';
        $blog->update(['status' => $newStatus]);

        if ($newStatus === 'published' && !$blog->published_at) {
            $blog->update(['published_at' => now()]);
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', "Blog post status changed to {$newStatus}!");
    }
}
