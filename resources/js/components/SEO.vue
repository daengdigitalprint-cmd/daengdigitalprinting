<script setup lang="ts">
import { computed, Fragment, h } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';

interface SEOProps {
    title?: string;
    description?: string;
    keywords?: string;
    image?: string;
    url?: string;
    type?: string;
    price?: number;
    currency?: string;
    robots?: string;
    structuredData?: object | object[];
}

const page = usePage();

const props = withDefaults(defineProps<SEOProps>(), {
    title: '',
    description: 'Solusi percetakan modern dan terpercaya untuk semua kebutuhan Anda.',
    keywords: 'percetakan, digital printing, spanduk, banner, brosur',
    image: '/images/logo.png',
    type: 'website',
    currency: 'IDR',
});

const appName = computed(() => (page.props.name as string) || 'Daeng Digital Printing');

// URL request dari server (tanpa query string) — tersedia juga saat SSR,
// dan otomatis mengikuti domain yang sedang dipakai.
const requestUrl = computed(() => {
    const location = (page.props as any).ziggy?.location as string | undefined;
    if (location) return location;
    return typeof window !== 'undefined' ? window.location.origin + window.location.pathname : '';
});

const origin = computed(() => {
    try {
        return new URL(requestUrl.value).origin;
    } catch {
        return '';
    }
});

const absoluteImage = computed(() => {
    if (/^https?:\/\//.test(props.image)) return props.image;
    return `${origin.value}${props.image.startsWith('/') ? '' : '/'}${props.image}`;
});

const fullTitle = computed(() =>
    props.title ? `${props.title} - ${appName.value}` : `${appName.value} - Percetakan Murah Makassar`,
);

// Deskripsi produk/blog sering berisi HTML dari editor: bersihkan & batasi 160 karakter
const cleanDescription = computed(() => {
    const text = (props.description || '')
        .replace(/<[^>]*>/g, ' ')
        .replace(/&nbsp;/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
    return text.length > 160 ? `${text.slice(0, 157).trimEnd()}...` : text;
});

const canonicalUrl = computed(() => props.url || requestUrl.value);

const structuredDataList = computed(() => {
    if (!props.structuredData) return [];
    return Array.isArray(props.structuredData) ? props.structuredData : [props.structuredData];
});

// <Head> Inertia tidak mendukung v-html maupun komponen biasa, tetapi menerima
// functional component yang mengembalikan vnode dengan teks anak. "<" di-escape
// agar isi JSON tidak bisa menutup tag <script> lebih awal.
const StructuredData = () =>
    h(
        Fragment,
        structuredDataList.value.map((sd, index) =>
            h(
                'script',
                { type: 'application/ld+json', 'head-key': `ld-json-${index}` },
                JSON.stringify(sd).replace(/</g, '\\u003c'),
            ),
        ),
    );
</script>

<template>
    <Head>
        <!-- Basic Meta Tags -->
        <title>{{ fullTitle }}</title>
        <meta head-key="description" name="description" :content="cleanDescription" />
        <meta head-key="keywords" name="keywords" :content="keywords" />
        <meta v-if="robots" head-key="robots" name="robots" :content="robots" />

        <!-- Open Graph Meta Tags -->
        <meta head-key="og:site_name" property="og:site_name" :content="appName" />
        <meta head-key="og:locale" property="og:locale" content="id_ID" />
        <meta head-key="og:title" property="og:title" :content="fullTitle" />
        <meta head-key="og:description" property="og:description" :content="cleanDescription" />
        <meta head-key="og:image" property="og:image" :content="absoluteImage" />
        <meta head-key="og:url" property="og:url" :content="canonicalUrl" />
        <meta head-key="og:type" property="og:type" :content="type" />

        <!-- Twitter Card Meta Tags -->
        <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
        <meta head-key="twitter:title" name="twitter:title" :content="fullTitle" />
        <meta head-key="twitter:description" name="twitter:description" :content="cleanDescription" />
        <meta head-key="twitter:image" name="twitter:image" :content="absoluteImage" />

        <!-- Product Specific Meta Tags -->
        <meta v-if="price" head-key="product:price:amount" property="product:price:amount" :content="price.toString()" />
        <meta v-if="price" head-key="product:price:currency" property="product:price:currency" :content="currency" />

        <!-- Canonical URL -->
        <link head-key="canonical" rel="canonical" :href="canonicalUrl" />

        <!-- Structured Data -->
        <StructuredData />
    </Head>
</template>
