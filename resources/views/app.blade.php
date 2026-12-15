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
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" crossorigin="anonymous" />

        {{-- Production Assets - No Vite --}}
        @if(app()->environment('production'))
            {{-- Check if build assets exist --}}
            @if(file_exists(public_path('build/manifest.json')))
                @php
                    $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
                    $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
                    $jsFile = $manifest['resources/js/app.ts']['file'] ?? null;
                @endphp

                @if($cssFile)
                    <link rel="stylesheet" href="{{ asset('build/' . $cssFile) }}">
                @endif

                @if($jsFile)
                    <script type="module" src="{{ asset('build/' . $jsFile) }}"></script>
                @endif
            @else
                {{-- Fallback: direct asset loading --}}
                <link rel="stylesheet" href="{{ asset('css/app.css') }}">
                <script type="module" src="{{ asset('js/app.js') }}"></script>
            @endif
        @else
            {{-- Development: Use Vite --}}
            @vite(['resources/css/app.css', 'resources/js/app.ts'])
        @endif

        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
