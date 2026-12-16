<script setup lang="ts">
/**
 * Kerangka halaman kebijakan (Syarat & Ketentuan, Privasi, Refund):
 * H1, tanggal pembaruan tetap, daftar isi berjangkar, bagian bernomor,
 * kontak, tautan ke kebijakan lain, dan data terstruktur WebPage.
 */
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';

export interface PolicySection {
    id: string;
    title: string;
    /** HTML statis yang ditulis di kode (bukan masukan pengguna) */
    html: string;
}

interface Contact {
    whatsapp?: string | null;
    email?: string | null;
    address?: string | null;
    hours?: string | null;
}

const props = defineProps<{
    title: string;
    seoTitle: string;
    description: string;
    intro: string;
    path: string;
    /** Tanggal pembaruan, format YYYY-MM-DD */
    updated: string;
    sections: PolicySection[];
    contact?: Contact;
}>();

const page = usePage();
const siteUrl = computed<string>(() => ((page.props as any).ziggy?.url as string | undefined) || '');
const pageUrl = computed(() => `${siteUrl.value}${props.path}`);
const storeName = computed(() => (page.props.name as string) || 'Daeng Digital Printing');
const whatsapp = computed(() => props.contact?.whatsapp || ((page.props as any).storeWhatsapp as string | null) || '');

const updatedLabel = computed(() =>
    new Date(`${props.updated}T00:00:00+08:00`).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone: 'Asia/Makassar',
    }),
);

const otherPolicies = computed(() =>
    [
        { href: '/syarat-ketentuan', label: 'Syarat & Ketentuan' },
        { href: '/privacy-policy', label: 'Kebijakan Privasi' },
        { href: '/kebijakan-refund', label: 'Kebijakan Refund' },
    ].filter((p) => p.href !== props.path),
);

const structuredData = computed(() => [
    {
        '@context': 'https://schema.org',
        '@type': 'WebPage',
        '@id': pageUrl.value,
        url: pageUrl.value,
        name: props.title,
        description: props.description,
        inLanguage: 'id-ID',
        dateModified: props.updated,
        isPartOf: { '@type': 'WebSite', name: storeName.value, url: siteUrl.value },
        publisher: {
            '@type': 'Organization',
            name: storeName.value,
            url: siteUrl.value,
            logo: { '@type': 'ImageObject', url: `${siteUrl.value}/images/logo.png` },
        },
    },
    {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
            { '@type': 'ListItem', position: 1, name: 'Beranda', item: siteUrl.value },
            { '@type': 'ListItem', position: 2, name: props.title, item: pageUrl.value },
        ],
    },
]);
</script>

<template>
    <StoreLayout>
        <SEO :title="seoTitle" :description="description" :url="pageUrl" :structured-data="structuredData" />

        <div class="bg-gray-50 py-6 md:py-10">
            <div class="max-w-4xl mx-auto px-4 md:px-6">
                <nav aria-label="Breadcrumb" class="mb-4 text-sm text-gray-600">
                    <Link href="/" class="hover:text-red-600">Beranda</Link>
                    <span class="mx-2" aria-hidden="true">›</span>
                    <span class="text-gray-900">{{ title }}</span>
                </nav>

                <header class="mb-6">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">{{ title }}</h1>
                    <p class="text-gray-700 leading-relaxed">{{ intro }}</p>
                    <p class="mt-3 text-sm text-gray-600">
                        Terakhir diperbarui: <time :datetime="updated">{{ updatedLabel }}</time>
                    </p>
                </header>

                <nav aria-labelledby="toc-heading" class="mb-6 bg-white rounded-2xl border border-gray-200 p-5">
                    <h2 id="toc-heading" class="text-base font-bold text-gray-900 mb-3">Lompat ke topik</h2>
                    <ol class="grid sm:grid-cols-2 gap-x-6 gap-y-1.5 list-decimal list-inside text-sm">
                        <li v-for="section in sections" :key="section.id">
                            <a :href="`#${section.id}`" class="text-red-700 hover:underline">{{ section.title }}</a>
                        </li>
                    </ol>
                </nav>

                <article class="bg-white rounded-2xl border border-gray-200 p-5 md:p-8 policy-content">
                    <section v-for="(section, index) in sections" :id="section.id" :key="section.id" class="scroll-mt-24 mb-8 last:mb-0">
                        <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-3">{{ index + 1 }}. {{ section.title }}</h2>
                        <div class="text-gray-700 leading-relaxed" v-html="section.html"></div>
                    </section>
                </article>

                <aside class="mt-6 grid md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl border border-gray-200 p-5">
                        <h2 class="text-lg font-bold text-gray-900 mb-2">Ada pertanyaan?</h2>
                        <p class="text-sm text-gray-700 mb-3">Tim {{ storeName }} siap membantu.</p>
                        <ul class="text-sm text-gray-700 space-y-1 mb-4">
                            <li v-if="contact?.address">Alamat: {{ contact.address }}</li>
                            <li v-if="contact?.hours">Jam layanan: {{ contact.hours }}</li>
                            <li v-if="contact?.email">
                                Email: <a :href="`mailto:${contact.email}`" class="text-red-700 hover:underline">{{ contact.email }}</a>
                            </li>
                        </ul>
                        <a
                            v-if="whatsapp"
                            :href="`https://wa.me/${whatsapp}`"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center h-11 px-5 rounded-xl bg-green-600 text-white text-sm font-semibold hover:bg-green-700"
                        >
                            Chat WhatsApp
                        </a>
                    </div>
                    <div class="bg-white rounded-2xl border border-gray-200 p-5">
                        <h2 class="text-lg font-bold text-gray-900 mb-2">Kebijakan lainnya</h2>
                        <ul class="text-sm space-y-2 mb-4">
                            <li v-for="policy in otherPolicies" :key="policy.href">
                                <Link :href="policy.href" class="text-red-700 hover:underline">{{ policy.label }}</Link>
                            </li>
                            <li><Link href="/shipping-info" class="text-red-700 hover:underline">Informasi Pengiriman</Link></li>
                            <li><Link href="/faqs" class="text-red-700 hover:underline">Pertanyaan Umum (FAQ)</Link></li>
                        </ul>
                        <Link
                            href="/products"
                            class="inline-flex items-center h-11 px-5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700"
                        >
                            Lihat Produk Cetak
                        </Link>
                    </div>
                </aside>
            </div>
        </div>
    </StoreLayout>
</template>

<style scoped>
.policy-content :deep(p) {
    margin-bottom: 0.75rem;
}
.policy-content :deep(ul),
.policy-content :deep(ol) {
    margin: 0 0 0.75rem 1.25rem;
}
.policy-content :deep(ul) {
    list-style: disc;
}
.policy-content :deep(ol) {
    list-style: decimal;
}
.policy-content :deep(li) {
    margin-bottom: 0.35rem;
}
.policy-content :deep(h3) {
    font-weight: 600;
    color: #111827;
    margin: 1rem 0 0.5rem;
}
.policy-content :deep(a) {
    color: #b91c1c;
    text-decoration: underline;
}
.policy-content :deep(strong) {
    color: #111827;
}
</style>
