<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import LandingExtras, { type LandingFaq, type LandingProduct } from '@/components/landing/LandingExtras.vue';
import { landingSchema } from '@/lib/landingSchema';
import { formatPrice } from '@/lib/utils';

interface Section {
    heading: string;
    paragraphs?: string[];
    items?: string[];
    cards?: { title: string; text: string }[];
    table?: { head: string[]; rows: string[][] };
}

interface ServicePage {
    name: string;
    title: string;
    description: string;
    keywords: string;
    intro: string;
    whatsapp: string;
    sections: Section[];
    steps: string[];
    faqs: LandingFaq[];
}

const props = defineProps<{
    slug: string;
    page: ServicePage;
    products: LandingProduct[];
    productsTitle: string;
    minPrice: number | null;
}>();

const inertiaPage = usePage();

const whatsappNumber = computed(() => (inertiaPage.props.storeWhatsapp as string | null) || '6285159205506');
const whatsappUrl = computed(() => `https://wa.me/${whatsappNumber.value}?text=${encodeURIComponent(props.page.whatsapp)}`);

const structuredData = computed(() => {
    const schema = landingSchema({
        url: ((inertiaPage.props as any).ziggy?.location as string) || '',
        name: props.page.name,
        description: props.page.description,
        faqs: props.page.faqs,
    });
    // Harga terendah produk yang cocok sebagai penawaran layanan
    if (props.minPrice) {
        Object.assign(schema[0], {
            offers: { '@type': 'Offer', priceCurrency: 'IDR', price: props.minPrice, availability: 'https://schema.org/InStock' },
        });
    }
    return schema;
});
</script>

<template>
    <StoreLayout>
        <SEO :title="page.title" :description="page.description" :keywords="page.keywords" :structured-data="structuredData" />

        <div class="bg-white">
            <div class="container mx-auto px-4 py-8">
                <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
                    <a href="/" class="hover:text-red-600">Beranda</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-700">{{ page.name }}</span>
                </nav>

                <header class="mx-auto mb-12 max-w-3xl text-center">
                    <h1 class="mb-4 text-3xl font-bold text-gray-900 md:text-5xl">{{ page.name }}</h1>
                    <p class="text-lg text-gray-600 md:text-xl">{{ page.intro }}</p>
                    <p v-if="minPrice" class="mt-4 text-lg font-semibold text-red-600">Harga mulai {{ formatPrice(minPrice) }}</p>
                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener"
                        class="mt-6 inline-flex items-center rounded-lg bg-green-600 px-6 py-3 font-semibold text-white shadow transition-colors hover:bg-green-700"
                    >
                        Tanya via WhatsApp
                    </a>
                </header>

                <section v-for="section in page.sections" :key="section.heading" class="mb-12">
                    <h2 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">{{ section.heading }}</h2>

                    <p v-for="(paragraph, i) in section.paragraphs ?? []" :key="i" class="mb-4 leading-relaxed text-gray-600">{{ paragraph }}</p>

                    <div v-if="section.cards" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div v-for="card in section.cards" :key="card.title" class="rounded-xl border border-gray-200 p-5">
                            <h3 class="mb-2 text-lg font-semibold text-gray-900">{{ card.title }}</h3>
                            <p class="text-gray-600">{{ card.text }}</p>
                        </div>
                    </div>

                    <ul v-if="section.items" class="list-inside list-disc space-y-2 text-gray-700">
                        <li v-for="item in section.items" :key="item">{{ item }}</li>
                    </ul>

                    <div v-if="section.table" class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-sm md:text-base">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th v-for="head in section.table.head" :key="head" class="border border-gray-200 p-3">{{ head }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, r) in section.table.rows" :key="r">
                                    <td v-for="(cell, c) in row" :key="c" class="border border-gray-200 p-3" :class="{ 'font-medium text-gray-900': c === 0 }">
                                        {{ cell }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section v-if="page.steps.length" class="mb-12">
                    <h2 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Cara Pesan {{ page.name }}</h2>
                    <ol class="list-inside list-decimal space-y-2 text-gray-700">
                        <li v-for="step in page.steps" :key="step">{{ step }}</li>
                    </ol>
                </section>

                <LandingExtras
                    :products="products"
                    :products-title="productsTitle"
                    :faqs="page.faqs"
                    :faq-title="`Pertanyaan Seputar ${page.name}`"
                    :current="`/${slug}`"
                />

                <section class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 p-8 text-center text-white">
                    <h2 class="mb-3 text-2xl font-bold md:text-3xl">Siap Pesan {{ page.name }}?</h2>
                    <p class="mb-6 text-lg">Ceritakan kebutuhan Anda, kami bantu dari desain sampai siap dipakai.</p>
                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center rounded-lg bg-green-600 px-6 py-3 font-bold text-white shadow-lg transition-colors hover:bg-green-700"
                    >
                        Chat WhatsApp Sekarang
                    </a>
                </section>
            </div>
        </div>
    </StoreLayout>
</template>
