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
                    'lastmod' => Product::where('is_active', true)->where('is_digital', false)->latest('updated_at')->first()?->updated_at?->toISOString() ?? now()->toISOString()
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
                    'lastmod' => Product::where('is_active', true)->where('is_digital', true)->latest('updated_at')->first()?->updated_at?->toISOString() ?? now()->toISOString()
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
        $pages = self::staticPages();

        return response()->view('sitemap.pages', compact('pages'))
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Daftar halaman statis publik yang boleh diindeks. Satu sumber untuk
     * controller ini dan command sitemap:generate. Hanya halaman yang bisa
     * dibuka tanpa login. lastmod sengaja tidak diisi karena tanggal "sekarang"
     * di setiap request tidak akurat dan diabaikan Google.
     */
    public static function staticPages(): array
    {
        $page = fn (string $route, string $changefreq, string $priority) => [
            'loc' => route($route),
            'lastmod' => null,
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];

        return [
            $page('home', 'daily', '1.0'),
            $page('products.index', 'daily', '0.9'),
            $page('categories.index', 'weekly', '0.8'),
            $page('cetak-spanduk-online-makassar', 'weekly', '0.9'),
            $page('cetak-brosur-murah-makassar', 'weekly', '0.9'),
            $page('banner-wisuda-makassar', 'weekly', '0.9'),
            $page('banner-wedding-makassar', 'weekly', '0.9'),
            ...array_map(
                fn (string $slug) => $page('service.' . $slug, 'weekly', '0.9'),
                array_keys(\App\Support\ServiceLandings::all()),
            ),
            $page('promo.index', 'daily', '0.8'),
            $page('digital-products.index', 'weekly', '0.8'),
            $page('blog.index', 'daily', '0.8'),
            $page('about-us', 'monthly', '0.7'),
            $page('how-to-order', 'monthly', '0.6'),
            $page('shipping-info', 'monthly', '0.6'),
            $page('faqs', 'monthly', '0.6'),
            $page('terms', 'yearly', '0.3'),
            $page('privacy-policy', 'yearly', '0.3'),
            $page('refund-policy', 'yearly', '0.3'),
        ];
    }

    /**
     * Display products sitemap
     */
    public function products(): Response
    {
        $products = Product::select(['slug', 'updated_at'])
            ->where('is_active', true)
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
            ->where('is_active', true)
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
                'lastmod' => ($blog->published_at && $blog->published_at->gt($blog->updated_at) ? $blog->published_at : $blog->updated_at)->toISOString(),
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
            ->where('is_active', true)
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
        // Catatan:
        // - Tanpa garis miring di akhir agar "/cart" ikut terblokir (bukan hanya "/cart/...").
        // - /build/assets TIDAK diblokir: Google butuh JS/CSS untuk me-render halaman.
        // - /api/products tetap boleh (dipakai infinite scroll saat render).
        $disallow = [
            '/admin',
            '/api/shipping',
            '/checkout',
            '/cart',
            '/orders',
            '/account',
            '/settings',
            '/payment',
            '/transactions',
            '/liked-products',
            '/help',
            '/rating',
            '/midtrans',
            '/login',
            '/register',
            '/forgot-password',
            '/reset-password',
            '/digital-products/download',
        ];

        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        foreach ($disallow as $path) {
            $content .= "Disallow: {$path}\n";
        }
        $content .= "Disallow: /*?*search=\n\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
