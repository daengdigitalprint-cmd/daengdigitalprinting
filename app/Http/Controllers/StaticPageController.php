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
}