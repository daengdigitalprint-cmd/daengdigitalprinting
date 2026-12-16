<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @if (config('services.google.site_verification'))
            <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}" />
        @endif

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
        {{-- Font dimuat tanpa memblokir render; teks tampil dulu dengan font sistem --}}
        <link rel="preload" as="style" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" crossorigin="anonymous" onload="this.onload=null;this.rel='stylesheet'" />
        <noscript><link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" crossorigin="anonymous" /></noscript>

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
        {{--
            Penjaga file gagal dimuat. Di sinyal HP yang putus sesaat, file JS/CSS
            (termasuk app.js) bisa gagal diunduh dan hasilnya layar putih tanpa
            pesan. Skrip ini dipasang sebelum @vite agar tetap berjalan walau
            app.js gagal: halaman dimuat ulang otomatis sekali, bila masih gagal
            tampil pesan dengan tombol "Muat ulang". app.ts memakai fungsi yang sama.
        --}}
        <script>
            (function () {
                var KEY = 'chunk-reload-at', reloading = false;
                function showFailure() {
                    if (document.getElementById('load-failure')) return;
                    var box = document.createElement('div');
                    box.id = 'load-failure';
                    box.setAttribute('role', 'alert');
                    box.style.cssText = 'position:fixed;inset:0;z-index:9999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:24px;background:#fff;font-family:system-ui,sans-serif;text-align:center;color:#111827';
                    box.innerHTML = '<p style="font-size:18px;font-weight:700;margin:0">Halaman gagal dimuat</p>'
                        + '<p style="font-size:14px;color:#6b7280;margin:0;max-width:320px">Koneksi internet Anda sepertinya terputus sebentar. Periksa koneksi, lalu muat ulang.</p>'
                        + '<button type="button" style="margin-top:8px;height:44px;padding:0 20px;border:0;border-radius:10px;background:#dc2626;color:#fff;font-size:15px;font-weight:700">Muat ulang</button>';
                    box.querySelector('button').addEventListener('click', function () { window.location.reload(); });
                    (document.body || document.documentElement).appendChild(box);
                }
                window.__onAssetLoadFailed = function () {
                    if (reloading) return;
                    var last = 0;
                    try { last = Number(sessionStorage.getItem(KEY) || 0); } catch (e) {}
                    if (Date.now() - last > 15000) {
                        try { sessionStorage.setItem(KEY, String(Date.now())); } catch (e) {}
                        reloading = true;
                        window.location.reload();
                        return;
                    }
                    if (document.body) showFailure();
                    else document.addEventListener('DOMContentLoaded', showFailure);
                };
                window.addEventListener('error', function (event) {
                    var el = event.target;
                    if (!el || (el.tagName !== 'SCRIPT' && el.tagName !== 'LINK')) return;
                    var url = el.src || el.href || '';
                    if (url.indexOf('/build/assets/') !== -1) window.__onAssetLoadFailed();
                }, true);
            })();
        </script>
        @vite($viteEntries)

        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
