<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Daeng Digital Printing') }}</title>
        <meta name="description" content="Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk murah Makassar, banner murah, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!">
        <meta name="keywords" content="toko online, cetak spanduk makassar, banner makassar, digital printing, produk berkualitas">
        <meta property="og:title" content="{{ config('app.name', 'Daeng Digital Printing') }}">
        <meta property="og:description" content="Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk murah Makassar, banner murah, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Daeng Digital Printing">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ config('app.name', 'Daeng Digital Printing') }}">
        <meta name="twitter:description" content="Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk murah Makassar, banner murah, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!">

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
