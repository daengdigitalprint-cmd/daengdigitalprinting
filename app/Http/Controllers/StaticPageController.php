<?php

namespace App\Http\Controllers;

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
        return Inertia::render('StaticPages/PrivacyPolicy')->withViewData([
            'meta' => [
                'title' => 'Kebijakan Privasi - ' . config('app.name'),
                'description' => 'Kebijakan privasi ' . config('app.name') . '. Pelajari bagaimana kami melindungi data dan informasi pribadi Anda.',
                'url' => route('privacy-policy'),
            ]
        ]);
    }

    // ------------------------------------------------------------------
    // Landing page kata kunci lokal (judul & deskripsi sama dengan SEO.vue
    // di halaman masing-masing, supaya HTML server sudah lengkap).
    // ------------------------------------------------------------------

    public function bannerWisudaMakassar(): Response
    {
        return Inertia::render('BannerWisudaMakassar')->withViewData([
            'meta' => [
                'title' => 'Banner Wisuda Makassar Murah & Unik - Template Terbaik - ' . config('app.name'),
                'description' => 'Banner wisuda Makassar murah dengan desain unik dan berkualitas tinggi. Pilih dari berbagai template menarik untuk wisuda Anda. Harga terjangkau, kualitas premium.',
                'url' => route('banner-wisuda-makassar'),
            ]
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
}