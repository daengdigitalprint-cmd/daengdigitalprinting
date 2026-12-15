<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
        /**
     * Display the main sitemap index
     */
    public function index(): Response
    {
        // Try to get cached sitemap data first
        $sitemaps = Cache::get('sitemap.index');
        
        if (!$sitemaps) {
            // Fallback to generating fresh data
            $sitemaps = [
                [
                    'loc' => url('/sitemap-pages.xml'),
                    'lastmod' => now()->toISOString()
                ],
                [
                    'loc' => url('/sitemap-products.xml'),
                    'lastmod' => Product::where('is_digital', false)->latest('updated_at')->first()?->updated_at?->toISOString() ?? now()->toISOString()
                ],
                [
                    'loc' => url('/sitemap-categories.xml'),
                    'lastmod' => Category::latest('updated_at')->first()?->updated_at?->toISOString() ?? now()->toISOString()
                ],
                [
                    'loc' => url('/sitemap-blogs.xml'),
                    'lastmod' => Blog::published()->latest('published_at')->first()?->published_at?->toISOString() ?? now()->toISOString()
                ],
                [
                    'loc' => url('/sitemap-blog-categories.xml'),
                    'lastmod' => Category::whereHas('blogs', function($query) {
                        $query->published();
                    })->latest('updated_at')->first()?->updated_at?->toISOString() ?? now()->toISOString()
                ],
                [
                    'loc' => url('/sitemap-digital-products.xml'),
                    'lastmod' => Product::where('is_digital', true)->latest('updated_at')->first()?->updated_at?->toISOString() ?? now()->toISOString()
                ],
                [
                    'loc' => url('/sitemap-promos.xml'),
                    'lastmod' => now()->toISOString()
                ],
            ];
        }

        return response()->view('sitemap.index', compact('sitemaps'))
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display static pages sitemap
     */
    public function pages(): Response
    {
        // Try to get cached sitemap data first
        $pages = Cache::get('sitemap.pages');
        
        if (!$pages) {
            // Fallback to generating fresh data
            $pages = [
                ['loc' => route('home'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '1.0'],
                ['loc' => route('products.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '0.9'],
                ['loc' => route('categories.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['loc' => route('banner-wisuda-makassar'), 'lastmod' => now()->toISOString(), 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['loc' => route('cetak-spanduk-online-makassar'), 'lastmod' => now()->toISOString(), 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['loc' => route('promo.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '0.8'],
                ['loc' => route('digital-products.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'weekly', 'priority' => '0.8'],
                ['loc' => route('blog.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '0.8'],
                ['loc' => route('about-us'), 'lastmod' => now()->toISOString(), 'changefreq' => 'monthly', 'priority' => '0.7'],
                ['loc' => route('how-to-order'), 'lastmod' => now()->toISOString(), 'changefreq' => 'monthly', 'priority' => '0.6'],
                ['loc' => route('shipping-info'), 'lastmod' => now()->toISOString(), 'changefreq' => 'monthly', 'priority' => '0.6'],
                ['loc' => route('faqs'), 'lastmod' => now()->toISOString(), 'changefreq' => 'monthly', 'priority' => '0.6'],
                ['loc' => route('privacy-policy'), 'lastmod' => now()->toISOString(), 'changefreq' => 'monthly', 'priority' => '0.5'],
                ['loc' => route('help.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ];
        }

        return response()->view('sitemap.pages', compact('pages'))
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display products sitemap
     */
    public function products(): Response
    {
        $products = Product::select(['slug', 'updated_at'])
            ->where('is_digital', false)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn($product) => [
                'loc' => route('products.show', $product->slug),
                'lastmod' => $product->updated_at->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.8'
            ]);

        return response()->view('sitemap.urls', ['urls' => $products])
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display categories sitemap
     */
    public function categories(): Response
    {
        $categories = Category::select(['slug', 'updated_at'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn($category) => [
                'loc' => route('categories.show', $category->slug),
                'lastmod' => $category->updated_at->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.7'
            ]);

        return response()->view('sitemap.urls', ['urls' => $categories])
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display blogs sitemap
     */
    public function blogs(): Response
    {
        $blogs = Blog::select(['slug', 'published_at', 'updated_at'])
            ->published()
            ->orderBy('published_at', 'desc')
            ->get()
            ->map(fn($blog) => [
                'loc' => route('blog.show', $blog->slug),
                'lastmod' => $blog->published_at ? $blog->published_at->toISOString() : $blog->updated_at->toISOString(),
                'changefreq' => 'monthly',
                'priority' => '0.6'
            ]);

        return response()->view('sitemap.urls', ['urls' => $blogs])
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display blog categories sitemap
     */
    public function blogCategories(): Response
    {
        $blogCategories = Category::whereHas('blogs', function($query) {
                $query->published();
            })
            ->select(['slug', 'updated_at'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn($category) => [
                'loc' => route('blog.category', $category->slug),
                'lastmod' => $category->updated_at->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.6'
            ]);

        return response()->view('sitemap.blog-categories', ['urls' => $blogCategories])
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display digital products sitemap
     */
    public function digitalProducts(): Response
    {
        $digitalProducts = Product::select(['slug', 'updated_at'])
            ->where('is_digital', true)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn($product) => [
                'loc' => route('digital-products.show', $product->slug),
                'lastmod' => $product->updated_at->toISOString(),
                'changefreq' => 'monthly',
                'priority' => '0.7'
            ]);

        return response()->view('sitemap.urls', ['urls' => $digitalProducts])
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display promos sitemap
     */
    public function promos(): Response
    {
        $pages = [
            ['loc' => route('promo.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '0.8'],
        ];

        return response()->view('sitemap.pages', compact('pages'))
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Display robots.txt
     */
    public function robots(): Response
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Allow: /cetak-spanduk-online-makassar\n";
        $content .= "Allow: /banner-wisuda-makassar\n";
        $content .= "Allow: /cetak-brosur-murah-makassar\n\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /api/\n";
        $content .= "Disallow: /checkout/\n";
        $content .= "Disallow: /cart/\n";
        $content .= "Disallow: /orders/\n";
        $content .= "Disallow: /account/\n";
        $content .= "Disallow: /settings/\n";
        $content .= "Disallow: /payment/\n";
        $content .= "Disallow: /login\n";
        $content .= "Disallow: /register\n";
        $content .= "Disallow: /digital-products/download/\n";
        $content .= "Disallow: /build/assets/\n\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
