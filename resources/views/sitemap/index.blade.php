{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}{{-- dipisah: dengan short_open_tag=On, PHP membaca tanda pembuka XML sebagai kode --}}
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($sitemaps as $sitemap)
    <sitemap>
        <loc>{{ $sitemap['loc'] }}</loc>
        <lastmod>{{ $sitemap['lastmod'] }}</lastmod>
    </sitemap>
@endforeach
</sitemapindex>