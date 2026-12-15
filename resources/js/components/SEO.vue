<script setup lang="ts">
import { computed } from 'vue';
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
    structuredData?: object;
}

const page = usePage();
const appName = page.props.name as string || 'Daeng Digital Printing';

const props = withDefaults(defineProps<SEOProps>(), {
    title: '',
    description: 'Solusi percetakan modern dan terpercaya untuk semua kebutuhan Anda.',
    keywords: 'percetakan, digital printing, spanduk, banner, brosur',
    image: '/images/logo.png',
    type: 'website',
    currency: 'IDR'
});

const absoluteImage = computed(() => {
    if (props.image.startsWith('http')) return props.image;
    const origin = typeof window !== 'undefined' ? window.location.origin : 'https://daengdigitalprinting.com';
    return `${origin}${props.image.startsWith('/') ? '' : '/'}${props.image}`;
});

const pageTitle = props.title || appName;
const fullTitle = props.title ? `${props.title} - ${appName}` : `${appName} - Percetakan Murah Makassar`;
const currentUrl = props.url || (typeof window !== 'undefined' ? window.location.origin + window.location.pathname : '');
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
        <meta property="og:image" :content="absoluteImage" />
        <meta property="og:image:secure_url" :content="absoluteImage" />
        <meta property="og:url" :content="currentUrl" />
        <meta property="og:type" :content="type" />
        <meta property="og:site_name" :content="appName" />
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="fullTitle" />
        <meta name="twitter:description" :content="description" />
        <meta name="twitter:image" :content="absoluteImage" />
        
        <!-- Product Specific Meta Tags -->
        <meta v-if="price" property="product:price:amount" :content="price.toString()" />
        <meta v-if="currency" property="product:price:currency" :content="currency" />
        
        <!-- Canonical URL -->
        <link rel="canonical" :href="currentUrl" />
        
        <!-- Structured Data -->
        <template v-if="structuredData">
            <script v-if="Array.isArray(structuredData)" v-for="(sd, index) in structuredData" :key="index" type="application/ld+json" v-html="JSON.stringify(sd)"></script>
            <script v-else type="application/ld+json" v-html="JSON.stringify(structuredData)"></script>
        </template>
    </Head>
</template>
