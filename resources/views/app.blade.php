<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Dynamic Meta Tags for Social Sharing (Server-side) --}}
        @if(isset($meta))
            <title>{{ $meta['title'] ?? config('app.name') }}</title>
            <meta name="description" content="{{ $meta['description'] ?? '' }}">
            <link rel="canonical" href="{{ $meta['url'] ?? url()->current() }}">

            <!-- Open Graph / Facebook -->
            <meta property="og:type" content="{{ $meta['type'] ?? 'website' }}">
            <meta property="og:url" content="{{ $meta['url'] ?? url()->current() }}">
            <meta property="og:title" content="{{ $meta['title'] ?? config('app.name') }}">
            <meta property="og:description" content="{{ $meta['description'] ?? '' }}">
            <meta property="og:image" content="{{ $meta['image'] ?? asset('images/og-default.jpg') }}">
            @if(isset($meta['image']))
                <meta property="og:image:secure_url" content="{{ $meta['image'] }}">
            @endif

            <!-- Twitter -->
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:url" content="{{ $meta['url'] ?? url()->current() }}">
            <meta name="twitter:title" content="{{ $meta['title'] ?? config('app.name') }}">
            <meta name="twitter:description" content="{{ $meta['description'] ?? '' }}">
            <meta name="twitter:image" content="{{ $meta['image'] ?? asset('images/og-default.jpg') }}">

            @if(isset($meta['price']))
                <meta property="product:price:amount" content="{{ $meta['price'] }}">
                <meta property="product:price:currency" content="IDR">
            @endif
        @endif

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
