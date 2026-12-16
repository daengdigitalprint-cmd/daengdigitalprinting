<?php

use Inertia\Testing\AssertableInertia as Assert;

test('policy pages render with their own meta and canonical', function (string $url, string $component, string $title) {
    $this->get($url)
        ->assertOk()
        ->assertSee('<title inertia>' . $title, false)
        ->assertSee('<link inertia rel="canonical" href="' . url($url) . '">', false)
        ->assertInertia(fn (Assert $page) => $page->component($component)->has('contact'));
})->with([
    ['/syarat-ketentuan', 'StaticPages/Terms', 'Syarat &amp; Ketentuan Pemesanan Cetak'],
    ['/privacy-policy', 'StaticPages/PrivacyPolicy', 'Kebijakan Privasi &amp; Perlindungan Data'],
    ['/kebijakan-refund', 'StaticPages/RefundPolicy', 'Kebijakan Refund, Pembatalan &amp; Cetak Ulang'],
]);

test('short policy urls redirect permanently', function () {
    $this->get('/terms')->assertRedirect('/syarat-ketentuan')->assertStatus(301);
    $this->get('/refund')->assertRedirect('/kebijakan-refund')->assertStatus(301);
    $this->get('/privacy')->assertRedirect('/privacy-policy')->assertStatus(301);
});

test('policy pages are in the sitemap', function () {
    $this->get('/sitemap-pages.xml')
        ->assertOk()
        ->assertSee(url('/syarat-ketentuan'))
        ->assertSee(url('/kebijakan-refund'))
        ->assertSee(url('/privacy-policy'));
});
