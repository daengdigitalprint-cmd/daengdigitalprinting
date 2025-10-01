<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

interface SEOProps {
    title?: string;
    description?: string;
    keywords?: string;
    image?: string;
    url?: string;
    type?: string;
    price?: number;
    currency?: string;
    structuredData?: object;
}

const props = withDefaults(defineProps<SEOProps>(), {
    title: 'Daeng Digital Printing',
    description: 'Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk murah Makassar, banner murah, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!',
    keywords: 'toko online, belanja online, produk berkualitas',
    image: '/images/logo.png',
    type: 'website',
    currency: 'IDR'
});

const fullTitle = props.title.includes('Daeng Digital Printing') ? props.title : `${props.title} - Daeng Digital Printing`;
const currentUrl = props.url || window.location.href;
</script>

<template>
    <Head>
        <!-- Basic Meta Tags -->
        <title>{{ fullTitle }}</title>
        <meta name="description" :content="description" />
        <meta name="keywords" :content="keywords" />
        
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" :content="fullTitle" />
        <meta property="og:description" :content="description" />
        <meta property="og:image" :content="image" />
        <meta property="og:url" :content="currentUrl" />
        <meta property="og:type" :content="type" />
        <meta property="og:site_name" content="Daeng Digital Printing" />
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="fullTitle" />
        <meta name="twitter:description" :content="description" />
        <meta name="twitter:image" :content="image" />
        
        <!-- Product Specific Meta Tags -->
        <meta v-if="price" property="product:price:amount" :content="price.toString()" />
        <meta v-if="currency" property="product:price:currency" :content="currency" />
        
        <!-- Canonical URL -->
        <link rel="canonical" :href="currentUrl" />
        
        <!-- Structured Data -->
        <script v-if="structuredData" type="application/ld+json" v-html="JSON.stringify(structuredData)"></script>
    </Head>
</template>
