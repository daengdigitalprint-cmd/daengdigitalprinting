<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Blog::with(['author', 'category'])
            ->published()
            ->orderBy('published_at', 'desc');

        // Filter by category
        if ($request->has('category')) {
            $query->byCategory($request->category);
        }

        // Search functionality
        if ($request->has('search')) {
            $query->search($request->search);
        }

        $blogs = $query->paginate(9);

        // Get categories for filter
        $categories = Category::active()->get();

        // Get featured blogs
        $featuredBlogs = Blog::with(['author', 'category'])
            ->published()
            ->featured()
            ->take(3)
            ->get()
            ->map(function($blog) {
                return $this->transformBlogData($blog);
            });

        return Inertia::render('Blog/Index', [
            'blogs' => $blogs,
            'categories' => $categories,
            'featuredBlogs' => $featuredBlogs,
            'filters' => [
                'category' => $request->category,
                'search' => $request->search,
            ],
        ])->withViewData([
            'meta' => [
                'title' => 'Blog - ' . config('app.name'),
                'description' => 'Baca artikel terbaru seputar percetakan digital, tips desain, dan inspirasi kreatif dari ' . config('app.name') . '.',
                'url' => route('blog.index'),
            ]
        ]);
    }

    public function show(Blog $blog): Response
    {
        // Check if blog is published
        if (!$blog->isPublished()) {
            abort(404);
        }

        // Increment view count
        $blog->incrementViewCount();

        // Get related blogs
        $relatedBlogs = Blog::with(['author', 'category'])
            ->published()
            ->where('id', '!=', $blog->id)
            ->where('category_id', $blog->category_id)
            ->take(3)
            ->get()
            ->map(function($blog) {
                return $this->transformBlogData($blog);
            });

        // Get recent blogs
        $recentBlogs = Blog::with(['author', 'category'])
            ->published()
            ->where('id', '!=', $blog->id)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get()
            ->map(function($blog) {
                return $this->transformBlogData($blog);
            });

        // Get popular tags
        $popularTags = $this->getPopularTags();

        return Inertia::render('Blog/Show', [
            'blog' => [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'excerpt' => $blog->excerpt,
                'content' => $blog->content,
                'featured_image' => $blog->featured_image_url,
                'meta_title' => $blog->meta_title,
                'meta_description' => $blog->meta_description,
                'meta_keywords' => $blog->meta_keywords,
                'view_count' => $blog->view_count,
                'published_at' => $blog->published_at,
                'reading_time' => $blog->reading_time,
                'formatted_published_at' => $blog->formatted_published_at,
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
            'relatedBlogs' => $relatedBlogs,
            'recentBlogs' => $recentBlogs,
            'popularTags' => $popularTags,
        ])->withViewData([
            'meta' => [
                'title' => $blog->getMetaTitle(),
                'description' => $blog->getMetaDescription(),
                'image' => $blog->featured_image_url ?: asset('images/og-default.jpg'),
                'url' => route('blog.show', $blog->slug),
                'type' => 'article',
            ]
        ]);
    }

    private function getPopularTags()
    {
        // Get all published blogs with meta_keywords
        $blogs = Blog::published()
            ->whereNotNull('meta_keywords')
            ->where('meta_keywords', '!=', '')
            ->get(['meta_keywords']);

        $tagCounts = [];

        // Process each blog's keywords
        foreach ($blogs as $blog) {
            // Split keywords by comma and clean them
            $keywords = array_map('trim', explode(',', $blog->meta_keywords));
            
            foreach ($keywords as $keyword) {
                if (!empty($keyword)) {
                    $keyword = ucfirst(strtolower($keyword)); // Normalize case
                    $tagCounts[$keyword] = ($tagCounts[$keyword] ?? 0) + 1;
                }
            }
        }

        // Sort by count (descending) and take top 10
        arsort($tagCounts);
        
        return array_slice(array_keys($tagCounts), 0, 10);
    }

    public function category(Category $category): Response
    {
        $blogs = Blog::with(['author', 'category'])
            ->published()
            ->byCategory($category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        return Inertia::render('Blog/Category', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
            ],
            'blogs' => $blogs,
        ])->withViewData([
            'meta' => [
                'title' => 'Kategori: ' . $category->name . ' - Blog',
                'description' => $category->description ?: 'Artikel dalam kategori ' . $category->name . ' dari ' . config('app.name') . '.',
                'url' => route('blog.category', $category->slug),
            ]
        ]);
    }

    public function tag(string $tag): Response
    {
        $decodedTag = urldecode($tag);

        $blogs = Blog::with(['author', 'category'])
            ->published()
            ->where('meta_keywords', 'like', "%{$decodedTag}%")
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        return Inertia::render('Blog/Tag', [
            'tag' => $decodedTag,
            'blogs' => $blogs,
        ])->withViewData([
            'meta' => [
                'title' => 'Tag: ' . $decodedTag . ' - Blog',
                'description' => 'Artikel bertag "' . $decodedTag . '" dari ' . config('app.name') . '.',
                'url' => url()->current(),
            ]
        ]);
    }

    /**
     * Transform blog data to include full featured_image URL
     */
    private function transformBlogData($blog)
    {
        return [
            'id' => $blog->id,
            'title' => $blog->title,
            'slug' => $blog->slug,
            'excerpt' => $blog->excerpt,
            'featured_image' => $blog->featured_image_url,
            'view_count' => $blog->view_count,
            'published_at' => $blog->published_at,
            'reading_time' => $blog->reading_time,
            'formatted_published_at' => $blog->formatted_published_at,
            'author' => [
                'id' => $blog->author->id,
                'name' => $blog->author->name,
            ],
            'category' => $blog->category ? [
                'id' => $blog->category->id,
                'name' => $blog->category->name,
                'slug' => $blog->category->slug,
            ] : null,
        ];
    }
}
