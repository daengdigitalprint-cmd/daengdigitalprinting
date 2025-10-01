<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\Category;
use App\Models\Blog;
use Carbon\Carbon;

class GenerateSitemapsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate {--force : Force regeneration of all sitemaps}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate and cache sitemaps for better performance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating sitemaps...');

        $force = $this->option('force');
        
        // Generate main sitemap index
        $this->generateMainSitemap($force);
        
        // Generate individual sitemaps
        $this->generatePagesSitemap($force);
        $this->generateProductsSitemap($force);
        $this->generateCategoriesSitemap($force);
        $this->generateBlogsSitemap($force);
        $this->generateBlogCategoriesSitemap($force);
        $this->generateDigitalProductsSitemap($force);
        $this->generatePromosSitemap($force);

        $this->info('All sitemaps generated successfully!');
        
        // Update last generation timestamp
        Cache::put('sitemap.last_generated', now()->toISOString(), now()->addDays(1));
    }

    /**
     * Generate main sitemap index
     */
    private function generateMainSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.index';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Main sitemap already cached, skipping...');
            return;
        }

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

        Cache::put($cacheKey, $sitemaps, now()->addHours(1));
        $this->info('Main sitemap generated and cached');
    }

    /**
     * Generate pages sitemap
     */
    private function generatePagesSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.pages';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Pages sitemap already cached, skipping...');
            return;
        }

        $pages = [
            ['loc' => route('home'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('products.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('categories.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'weekly', 'priority' => '0.8'],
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

        Cache::put($cacheKey, $pages, now()->addHours(1));
        $this->info('Pages sitemap generated and cached');
    }

    /**
     * Generate products sitemap
     */
    private function generateProductsSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.products';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Products sitemap already cached, skipping...');
            return;
        }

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

        Cache::put($cacheKey, $products, now()->addHours(1));
        $this->info('Products sitemap generated and cached');
    }

    /**
     * Generate categories sitemap
     */
    private function generateCategoriesSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.categories';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Categories sitemap already cached, skipping...');
            return;
        }

        $categories = Category::select(['slug', 'updated_at'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(fn($category) => [
                'loc' => route('categories.show', $category->slug),
                'lastmod' => $category->updated_at->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.7'
            ]);

        Cache::put($cacheKey, $categories, now()->addHours(1));
        $this->info('Categories sitemap generated and cached');
    }

    /**
     * Generate blogs sitemap
     */
    private function generateBlogsSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.blogs';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Blogs sitemap already cached, skipping...');
            return;
        }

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

        Cache::put($cacheKey, $blogs, now()->addHours(1));
        $this->info('Blogs sitemap generated and cached');
    }

    /**
     * Generate blog categories sitemap
     */
    private function generateBlogCategoriesSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.blog-categories';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Blog categories sitemap already cached, skipping...');
            return;
        }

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

        Cache::put($cacheKey, $blogCategories, now()->addHours(1));
        $this->info('Blog categories sitemap generated and cached');
    }

    /**
     * Generate digital products sitemap
     */
    private function generateDigitalProductsSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.digital-products';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Digital products sitemap already cached, skipping...');
            return;
        }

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

        Cache::put($cacheKey, $digitalProducts, now()->addHours(1));
        $this->info('Digital products sitemap generated and cached');
    }

    /**
     * Generate promos sitemap
     */
    private function generatePromosSitemap(bool $force = false): void
    {
        $cacheKey = 'sitemap.promos';
        
        if (!$force && Cache::has($cacheKey)) {
            $this->line('Promos sitemap already cached, skipping...');
            return;
        }

        $promos = [
            ['loc' => route('promo.index'), 'lastmod' => now()->toISOString(), 'changefreq' => 'daily', 'priority' => '0.8'],
        ];

        Cache::put($cacheKey, $promos, now()->addHours(1));
        $this->info('Promos sitemap generated and cached');
    }
}
