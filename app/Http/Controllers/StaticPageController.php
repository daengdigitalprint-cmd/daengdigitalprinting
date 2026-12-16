<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Support\ServiceLandings;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class StaticPageController extends Controller
{
    public function aboutUs(): Response
    {
        return Inertia::render('StaticPages/AboutUs')->withViewData([
            'meta' => [
                'title' => 'Tentang Kami - ' . config('app.name'),
                'description' => 'Kenali lebih dekat ' . config('app.name') . ', percetakan digital terpercaya di Makassar yang melayani cetak spanduk, banner, brosur, dan kebutuhan promosi Anda.',
                'url' => route('about-us'),
            ]
        ]);
    }

    public function howToOrder(): Response
    {
        return Inertia::render('StaticPages/HowToOrder')->withViewData([
            'meta' => [
                'title' => 'Cara Pemesanan - ' . config('app.name'),
                'description' => 'Panduan lengkap cara melakukan pemesanan di ' . config('app.name') . '. Mudah, cepat, dan praktis!',
                'url' => route('how-to-order'),
            ]
        ]);
    }

    public function shipping(): Response
    {
        return Inertia::render('StaticPages/Shipping')->withViewData([
            'meta' => [
                'title' => 'Informasi Pengiriman - ' . config('app.name'),
                'description' => 'Informasi lengkap pengiriman dan pengambilan pesanan di ' . config('app.name') . '. Tersedia pengiriman ke seluruh Indonesia.',
                'url' => route('shipping-info'),
            ]
        ]);
    }

    public function faqs(): Response
    {
        return Inertia::render('StaticPages/FAQs')->withViewData([
            'meta' => [
                'title' => 'FAQ - ' . config('app.name'),
                'description' => 'Pertanyaan yang sering diajukan tentang layanan cetak digital di ' . config('app.name') . '. Temukan jawaban Anda di sini.',
                'url' => route('faqs'),
            ]
        ]);
    }

    public function privacyPolicy(): Response
    {
        return Inertia::render('StaticPages/PrivacyPolicy', [
            'contact' => $this->policyContact(),
        ])->withViewData([
            'meta' => [
                'title' => 'Kebijakan Privasi & Perlindungan Data - ' . config('app.name'),
                'description' => 'Kebijakan privasi ' . config('app.name') . ' Makassar: data yang kami kumpulkan saat Anda memesan, cara kami memakai dan melindunginya, dan hak Anda sesuai UU PDP.',
                'url' => route('privacy-policy'),
            ]
        ]);
    }

    public function terms(): Response
    {
        return Inertia::render('StaticPages/Terms', [
            'contact' => $this->policyContact(),
            'unpaidHours' => config('store.unpaid_order_hours'),
        ])->withViewData([
            'meta' => [
                'title' => 'Syarat & Ketentuan Pemesanan Cetak - ' . config('app.name'),
                'description' => 'Syarat & ketentuan pemesanan di ' . config('app.name') . ' Makassar: file desain, warna dan ukuran cetak, pembayaran, produksi, pengiriman, dan produk digital.',
                'url' => route('terms'),
            ]
        ]);
    }

    public function refundPolicy(): Response
    {
        return Inertia::render('StaticPages/RefundPolicy', [
            'contact' => $this->policyContact(),
            'unpaidHours' => config('store.unpaid_order_hours'),
        ])->withViewData([
            'meta' => [
                'title' => 'Kebijakan Refund, Pembatalan & Cetak Ulang - ' . config('app.name'),
                'description' => 'Kebijakan refund ' . config('app.name') . ' Makassar: pembatalan pesanan, keluhan hasil cetak, cetak ulang gratis, syarat pengajuan, dan lama pengembalian dana.',
                'url' => route('refund-policy'),
            ]
        ]);
    }

    /** Kontak toko untuk halaman kebijakan (kosong = tidak ditampilkan) */
    private function policyContact(): array
    {
        return [
            'email' => config('store.contact.email') ?: null,
            'address' => config('store.contact.address') ?: null,
            'hours' => config('store.contact.hours') ?: null,
        ];
    }

    // ------------------------------------------------------------------
    // Landing page kata kunci lokal (judul & deskripsi sama dengan SEO.vue
    // di halaman masing-masing, supaya HTML server sudah lengkap).
    // ------------------------------------------------------------------

    public function bannerWisudaMakassar(): Response
    {
        return Inertia::render('BannerWisudaMakassar', [
            'products' => $this->landingProducts(['wisuda', 'graduation']),
        ])->withViewData([
            'meta' => [
                'title' => 'Banner Wisuda Makassar Murah & Unik - Template Terbaik - ' . config('app.name'),
                'description' => 'Banner wisuda Makassar murah dengan desain unik dan berkualitas tinggi. Pilih dari berbagai template menarik untuk wisuda Anda. Harga terjangkau, kualitas premium.',
                'url' => route('banner-wisuda-makassar'),
            ]
        ]);
    }

    public function bannerWeddingMakassar(): Response
    {
        $products = $this->landingProducts(['wedding', 'nikah', 'pernikahan', 'pelaminan', 'backdrop']);
        $matched = $products->isNotEmpty();
        if (! $matched) {
            // Belum ada produk khusus wedding: tampilkan banner/spanduk umum (bukan banner wisuda).
            $products = $this->landingProducts(['banner', 'spanduk', 'backdrop'], exclude: ['wisuda']);
        }

        return Inertia::render('BannerWeddingMakassar', [
            'products' => $products,
            'productsTitle' => $matched ? 'Produk Banner untuk Acara Pernikahan' : 'Pilihan Banner & Spanduk',
        ])->withViewData([
            'meta' => [
                'title' => 'Banner Wedding Makassar - Cetak Backdrop & Welcome Sign Pernikahan - ' . config('app.name'),
                'description' => 'Cetak banner wedding di Makassar: backdrop pelaminan, welcome sign, banner photobooth dan spanduk pernikahan. Ukuran custom, bisa bantu desain, pesan lewat WhatsApp.',
                'url' => route('banner-wedding-makassar'),
            ],
        ]);
    }

    /**
     * Halaman layanan lokal dari App\Support\ServiceLandings (slug dari default rute).
     */
    public function service(string $slug): Response
    {
        $page = ServiceLandings::find($slug);
        abort_if($page === null, 404);

        $products = $this->landingProducts($page['terms'], $page['exclude'] ?? []);
        $matched = $products->isNotEmpty();
        if (! $matched && ! empty($page['fallback'])) {
            $products = $this->landingProducts($page['fallback'], $page['fallbackExclude'] ?? []);
        }

        $url = route('service.' . $slug);

        return Inertia::render('ServiceLanding', [
            'slug' => $slug,
            'page' => collect($page)->except(['terms', 'exclude', 'fallback', 'fallbackExclude'])->all(),
            'products' => $products,
            'productsTitle' => $matched ? 'Produk ' . $page['name'] : 'Pilihan Banner & Spanduk',
            'minPrice' => $matched ? $products->min('price') : null,
        ])->withViewData([
            'meta' => [
                'title' => $page['title'] . ' - ' . config('app.name'),
                'description' => $page['description'],
                'url' => $url,
            ],
        ]);
    }

    public function cetakSpandukOnlineMakassar(): Response
    {
        return Inertia::render('CetakSpandukOnlineMakassar')->withViewData([
            'meta' => [
                'title' => 'Cetak Spanduk Online Makassar Murah & Berkualitas - ' . config('app.name'),
                'description' => 'Jasa cetak spanduk online Makassar dengan harga murah dan kualitas premium. Pengerjaan cepat, desain custom, dan hasil tahan lama. Hubungi sekarang!',
                'url' => route('cetak-spanduk-online-makassar'),
            ]
        ]);
    }

    public function cetakBrosurMurahMakassar(): Response
    {
        return Inertia::render('CetakBrosurMurahMakassar')->withViewData([
            'meta' => [
                'title' => 'Cetak Brosur Murah Makassar Berkualitas - ' . config('app.name'),
                'description' => 'Jasa cetak brosur murah Makassar dengan harga terjangkau dan kualitas premium. Pengerjaan cepat, desain custom, dan hasil tahan lama. Hubungi sekarang!',
                'url' => route('cetak-brosur-murah-makassar'),
            ]
        ]);
    }

    /**
     * Produk fisik aktif yang namanya memuat salah satu kata kunci, dalam format
     * yang sama dengan ProductCard (lihat produk terkait di ProductController).
     *
     * @param  list<string>  $terms
     * @param  list<string>  $exclude
     */
    private function landingProducts(array $terms, array $exclude = [], int $limit = 8): Collection
    {
        $products = Product::query()
            ->active()
            ->where('is_digital', false)
            ->where(function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $query->orWhere('name', 'like', '%' . $term . '%');
                }
            })
            ->when($exclude, function ($query) use ($exclude) {
                foreach ($exclude as $term) {
                    $query->where('name', 'not like', '%' . $term . '%');
                }
            })
            ->latest()
            ->take($limit)
            ->get();

        /** @var User|null $user */
        $user = Auth::user();
        $likedIds = $user && $products->isNotEmpty()
            ? $user->likedProducts()->whereIn('products.id', $products->pluck('id'))->pluck('products.id')->all()
            : [];

        return $products->map(fn (Product $product) => [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->sellingPrice(),
            'original_price' => $product->strikePrice(),
            'image' => $product->image ? asset('storage/' . $product->image) : '/images/placeholder-product.svg',
            'stock' => $product->availableStock() ?? 0,
            'isLiked' => in_array($product->id, $likedIds),
        ])->values();
    }
}
