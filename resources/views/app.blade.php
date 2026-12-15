<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{--
            Meta SEO dirender di server agar terbaca crawler tanpa menjalankan JS.
            Atribut `inertia` membuat tag ini diganti (bukan diduplikasi) oleh
            <Head> / komponen SEO.vue setelah aplikasi Vue berjalan.
        --}}
        @php
            // Jalankan SSR lebih awal (sama seperti @inertiaHead). Jika SSR aktif,
            // head dari SSR sudah lengkap sehingga meta fallback di bawah dilewati.
            if (!isset($__inertiaSsrDispatched)) {
                $__inertiaSsrDispatched = true;
                $__inertiaSsrResponse = app(\Inertia\Ssr\Gateway::class)->dispatch($page);
            }
            $siteName = config('app.name');
            $meta = $meta ?? [];
            $metaTitle = $meta['title'] ?? ($siteName . ' - Percetakan Murah Makassar');
            $metaDescription = $meta['description'] ?? 'Percetakan digital terpercaya di Makassar. Cetak spanduk, banner, brosur, kartu nama, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau.';
            $metaUrl = $meta['url'] ?? url()->current();
            $metaImage = $meta['image'] ?? asset('images/logo.png');
            $metaRobots = $meta['robots'] ?? null;
        @endphp
        @unless($__inertiaSsrResponse)
        <title inertia>{{ $metaTitle }}</title>
        <meta inertia name="description" content="{{ $metaDescription }}">
        @if($metaRobots)
            <meta inertia name="robots" content="{{ $metaRobots }}">
        @endif
        <link inertia rel="canonical" href="{{ $metaUrl }}">

        <!-- Open Graph / Facebook -->
        <meta inertia property="og:site_name" content="{{ $siteName }}">
        <meta inertia property="og:locale" content="id_ID">
        <meta inertia property="og:type" content="{{ $meta['type'] ?? 'website' }}">
        <meta inertia property="og:url" content="{{ $metaUrl }}">
        <meta inertia property="og:title" content="{{ $metaTitle }}">
        <meta inertia property="og:description" content="{{ $metaDescription }}">
        <meta inertia property="og:image" content="{{ $metaImage }}">

        <!-- Twitter -->
        <meta inertia name="twitter:card" content="summary_large_image">
        <meta inertia name="twitter:title" content="{{ $metaTitle }}">
        <meta inertia name="twitter:description" content="{{ $metaDescription }}">
        <meta inertia name="twitter:image" content="{{ $metaImage }}">

        @if(isset($meta['price']))
            <meta inertia property="product:price:amount" content="{{ $meta['price'] }}">
            <meta inertia property="product:price:currency" content="IDR">
        @endif
        @endunless

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" crossorigin="anonymous" />

        {{--
            @vite membaca public/build/manifest.json di production (atau dev server
            saat `npm run dev`) dan menambahkan <link rel="modulepreload"> untuk
            chunk JS yang dibutuhkan, sehingga browser mengunduhnya paralel.
        --}}
        @php
            $pageEntry = "resources/js/pages/{$page['component']}.vue";
            $viteEntries = ['resources/css/app.css', 'resources/js/app.ts'];
            if (is_file(base_path($pageEntry))) {
                $viteEntries[] = $pageEntry; // preload chunk halaman aktif
            }
        @endphp
        @vite($viteEntries)

        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
