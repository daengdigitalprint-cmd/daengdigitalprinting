<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Blog::with(['author', 'category']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category !== '') {
            $query->where('category_id', $request->category);
        }

        // Search functionality
        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('excerpt', 'like', "%{$request->search}%");
            });
        }

        $blogs = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get categories for filter
        $categories = Category::active()->get();

        return Inertia::render('Admin/Blog/Index', [
            'blogs' => $blogs,
            'categories' => $categories,
            'filters' => [
                'status' => $request->status,
                'category' => $request->category,
                'search' => $request->search,
            ],
        ]);
    }

    public function create(): Response
    {
        $categories = Category::active()->get();
        $authors = User::where('is_admin', true)->get();

        return Inertia::render('Admin/Blog/Create', [
            'categories' => $categories,
            'authors' => $authors,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable|in:0,1,true,false',
            'published_at' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Convert is_featured to boolean
        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? false);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blog-images', 'public');
        }

        // Set author
        $validated['author_id'] = Auth::id();

        // Set published_at if status is published and no date provided
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        Blog::create($validated);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog berhasil dibuat.');
    }

    public function show(Blog $blog): Response
    {
        $blog->load(['author', 'category']);

        return Inertia::render('Admin/Blog/Show', [
            'blog' => [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'excerpt' => $blog->excerpt,
                'content' => $blog->content,
                'featured_image' => $blog->getRawOriginal('featured_image'),
                'meta_title' => $blog->meta_title,
                'meta_description' => $blog->meta_description,
                'meta_keywords' => $blog->meta_keywords,
                'status' => $blog->status,
                'is_featured' => $blog->is_featured,
                'view_count' => $blog->view_count,
                'published_at' => $blog->published_at,
                'reading_time' => $blog->reading_time,
                'formatted_published_at' => $blog->formatted_published_at,
                'created_at' => $blog->created_at,
                'updated_at' => $blog->updated_at,
                'author' => [
                    'id' => $blog->author->id,
                    'name' => $blog->author->name,
                ],
                'category' => $blog->category ? [
                    'id' => $blog->category->id,
                    'name' => $blog->category->name,
                    'slug' => $blog->category->slug,
                ] : null,
            ],
        ]);
    }

    public function edit(Blog $blog): Response
    {
        $categories = Category::active()->get();
        $authors = User::where('is_admin', true)->get();

        return Inertia::render('Admin/Blog/Edit', [
            'blog' => [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'excerpt' => $blog->excerpt,
                'content' => $blog->content,
                'featured_image' => $blog->getRawOriginal('featured_image'),
                'meta_title' => $blog->meta_title,
                'meta_description' => $blog->meta_description,
                'meta_keywords' => $blog->meta_keywords,
                'status' => $blog->status,
                'is_featured' => $blog->is_featured,
                'published_at' => $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : null,
                'category_id' => $blog->category_id,
                'author_id' => $blog->author_id,
            ],
            'categories' => $categories,
            'authors' => $authors,
        ]);
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $blog->id,
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'status' => 'nullable|in:draft,published,archived',
            'is_featured' => 'nullable|in:0,1,true,false',
            'published_at' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
            'author_id' => 'nullable|exists:users,id',
        ]);

        // Set default values if not provided
        $validated['title'] = $validated['title'] ?? $blog->title;
        $validated['content'] = $validated['content'] ?? $blog->content;
        $validated['status'] = $validated['status'] ?? $blog->status;
        $validated['author_id'] = $validated['author_id'] ?? $blog->author_id;

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = $validated['title'] ? Str::slug($validated['title']) : $blog->slug;
        }

        // Convert is_featured to boolean
        $validated['is_featured'] = (bool) ($validated['is_featured'] ?? $blog->is_featured);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($blog->getRawOriginal('featured_image')) {
                Storage::disk('public')->delete($blog->getRawOriginal('featured_image'));
            }
            $validated['featured_image'] = $request->file('featured_image')->store('blog-images', 'public');
        }

        // Set published_at if status is published and no date provided
        if ($validated['status'] === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $blog->update($validated);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog berhasil diperbarui.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        // Delete featured image
        if ($blog->getRawOriginal('featured_image')) {
            Storage::disk('public')->delete($blog->getRawOriginal('featured_image'));
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog berhasil dihapus.');
    }

    public function toggleFeatured(Blog $blog): RedirectResponse
    {
        $blog->update(['is_featured' => !$blog->is_featured]);

        $status = $blog->is_featured ? 'ditampilkan' : 'disembunyikan';
        return redirect()->back()
            ->with('success', "Blog berhasil {$status} dari featured.");
    }

    public function updateStatus(Request $request, Blog $blog): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,published,archived',
        ]);

        // Set published_at if status is published and not set
        if ($validated['status'] === 'published' && !$blog->published_at) {
            $validated['published_at'] = now();
        }

        $blog->update($validated);

        return redirect()->back()
            ->with('success', 'Status blog berhasil diperbarui.');
    }
}
