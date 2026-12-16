<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import ProductCard from '@/components/ProductCard.vue';

export interface LandingProduct {
    id: number;
    name: string;
    slug: string;
    price: number;
    original_price?: number | null;
    image: string;
    stock: number;
    isLiked?: boolean;
}

export interface LandingFaq {
    q: string;
    a: string;
}

defineProps<{
    products: LandingProduct[];
    productsTitle: string;
    faqs: LandingFaq[];
    faqTitle: string;
    /** Path halaman ini, agar tidak ikut ditautkan ke dirinya sendiri. */
    current: string;
}>();

// Halaman layanan di Makassar yang saling menautkan (internal link untuk SEO).
const serviceLinks = [
    { href: '/banner-wisuda-makassar', label: 'Banner Wisuda Makassar' },
    { href: '/banner-wedding-makassar', label: 'Banner Wedding Makassar' },
    { href: '/cetak-spanduk-online-makassar', label: 'Cetak Spanduk Online Makassar' },
    { href: '/cetak-brosur-murah-makassar', label: 'Cetak Brosur Murah Makassar' },
    { href: '/cetak-stiker-makassar', label: 'Cetak Stiker Makassar' },
    { href: '/cetak-kartu-nama-makassar', label: 'Cetak Kartu Nama Makassar' },
    { href: '/x-banner-makassar', label: 'X-Banner & Roll Up Makassar' },
    { href: '/banner-ulang-tahun-makassar', label: 'Banner Ulang Tahun Makassar' },
    { href: '/products', label: 'Semua Produk Percetakan' },
];
</script>

<template>
    <section v-if="products.length" class="mb-12">
        <h2 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">{{ productsTitle }}</h2>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-6 lg:grid-cols-4">
            <ProductCard v-for="product in products" :key="product.id" :product="product" />
        </div>
    </section>

    <section v-if="faqs.length" class="mb-12">
        <h2 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">{{ faqTitle }}</h2>
        <div class="divide-y divide-gray-200 rounded-xl border border-gray-200 bg-white">
            <details v-for="faq in faqs" :key="faq.q" class="group p-4 md:p-5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-gray-900">
                    <h3 class="text-base md:text-lg">{{ faq.q }}</h3>
                    <span class="text-xl text-red-600 transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 leading-relaxed text-gray-600">{{ faq.a }}</p>
            </details>
        </div>
    </section>

    <nav class="mb-12" aria-label="Layanan percetakan lain di Makassar">
        <h2 class="mb-4 text-xl font-bold text-gray-900">Layanan Percetakan Lain di Makassar</h2>
        <ul class="flex flex-wrap gap-2">
            <li v-for="link in serviceLinks.filter((l) => l.href !== current)" :key="link.href">
                <Link
                    :href="link.href"
                    class="inline-block rounded-full border border-gray-300 px-4 py-2 text-sm text-gray-700 transition-colors hover:border-red-600 hover:text-red-600"
                >
                    {{ link.label }}
                </Link>
            </li>
        </ul>
    </nav>
</template>
