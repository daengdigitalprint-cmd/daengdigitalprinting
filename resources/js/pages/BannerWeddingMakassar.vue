<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import LandingExtras, { type LandingFaq, type LandingProduct } from '@/components/landing/LandingExtras.vue';
import { landingSchema } from '@/lib/landingSchema';

const props = defineProps<{
    products: LandingProduct[];
    productsTitle: string;
}>();

const page = usePage();

const title = 'Banner Wedding Makassar - Cetak Backdrop & Welcome Sign Pernikahan';
const description =
    'Cetak banner wedding di Makassar: backdrop pelaminan, welcome sign, banner photobooth dan spanduk pernikahan. Ukuran custom, bisa bantu desain, pesan lewat WhatsApp.';

const whatsappNumber = computed(() => (page.props.storeWhatsapp as string | null) || '6285159205506');
const whatsappUrl = computed(
    () =>
        `https://wa.me/${whatsappNumber.value}?text=${encodeURIComponent(
            'Halo Daeng Digital Printing, saya mau tanya cetak banner wedding untuk acara pernikahan.',
        )}`,
);

const types = [
    {
        name: 'Backdrop Pelaminan',
        text: 'Banner besar di belakang pelaminan atau meja akad, berisi nama kedua mempelai, tanggal dan ornamen sesuai tema adat maupun modern.',
    },
    {
        name: 'Welcome Sign / Standing Banner',
        text: 'Papan sambutan di pintu masuk gedung atau rumah, biasanya dipasang di stand banner agar tamu langsung tahu lokasi acara.',
    },
    {
        name: 'Banner Photobooth',
        text: 'Latar foto untuk tamu undangan, lengkap dengan nama mempelai dan tagar pernikahan agar foto tamu mudah dicari di media sosial.',
    },
    {
        name: 'Spanduk Petunjuk Arah',
        text: 'Spanduk penunjuk jalan menuju lokasi resepsi, berguna untuk acara di rumah atau gedung yang sulit ditemukan tamu dari luar kota.',
    },
];

const sizes = [
    { use: 'Welcome sign (stand banner)', size: '60 x 160 cm atau 80 x 200 cm' },
    { use: 'Banner photobooth', size: '2 x 2 m sampai 3 x 2 m' },
    { use: 'Backdrop pelaminan', size: '3 x 2 m sampai 6 x 3 m' },
    { use: 'Spanduk petunjuk arah', size: '1 x 3 m atau 1 x 4 m' },
];

const faqs: LandingFaq[] = [
    {
        q: 'Berapa lama proses cetak banner wedding di Makassar?',
        a: 'Setelah desain disetujui, banner umumnya selesai dalam 1 hari kerja. Untuk ukuran besar atau pesanan banyak, kami konfirmasi jadwalnya lewat WhatsApp. Sebaiknya pesan paling lambat 3 hari sebelum acara.',
    },
    {
        q: 'Apakah bisa dibantu membuat desain banner pernikahan?',
        a: 'Bisa. Kirimkan nama mempelai, tanggal, lokasi acara, tema warna dan foto (jika ada) lewat WhatsApp. Kami kirimkan contoh desain untuk Anda periksa sebelum dicetak.',
    },
    {
        q: 'Ukuran banner wedding apa yang paling sering dipesan?',
        a: 'Untuk welcome sign biasanya 60 x 160 cm dengan stand banner, untuk photobooth 2 x 2 m sampai 3 x 2 m, dan untuk backdrop pelaminan menyesuaikan lebar panggung. Ukuran custom juga bisa.',
    },
    {
        q: 'Bahan apa yang dipakai untuk banner wedding?',
        a: 'Untuk backdrop dan spanduk kami memakai bahan flexi yang kuat dan warnanya tajam. Untuk welcome sign yang dilihat dari dekat, tersedia bahan dengan hasil cetak lebih halus. Tanyakan pilihan bahan sesuai anggaran Anda.',
    },
    {
        q: 'Apakah banner bisa diantar ke gedung atau rumah di Makassar?',
        a: 'Bisa diambil di toko atau dikirim ke alamat Anda di Makassar dan sekitarnya. Ongkos kirim dihitung saat checkout atau dikonfirmasi lewat WhatsApp.',
    },
];

const structuredData = computed(() =>
    landingSchema({
        url: ((page.props as any).ziggy?.location as string) || '',
        name: 'Banner Wedding Makassar',
        description,
        faqs,
    }),
);
</script>

<template>
    <StoreLayout>
        <SEO
            :title="title"
            :description="description"
            keywords="banner wedding makassar, banner pernikahan makassar, backdrop pelaminan makassar, welcome sign wedding makassar, cetak banner wedding"
            :structured-data="structuredData"
        />

        <div class="bg-white">
            <div class="container mx-auto px-4 py-8">
                <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
                    <a href="/" class="hover:text-red-600">Beranda</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-700">Banner Wedding Makassar</span>
                </nav>

                <header class="mx-auto mb-12 max-w-3xl text-center">
                    <h1 class="mb-4 text-3xl font-bold text-gray-900 md:text-5xl">Banner Wedding Makassar</h1>
                    <p class="text-lg text-gray-600 md:text-xl">
                        Cetak backdrop pelaminan, welcome sign, banner photobooth dan spanduk pernikahan di Makassar. Ukuran
                        bisa custom, desain bisa kami bantu, dan hasil cetak siap dipasang di hari bahagia Anda.
                    </p>
                    <a
                        :href="whatsappUrl"
                        target="_blank"
                        rel="noopener"
                        class="mt-6 inline-flex items-center rounded-lg bg-green-600 px-6 py-3 font-semibold text-white shadow transition-colors hover:bg-green-700"
                    >
                        Konsultasi Banner Wedding via WhatsApp
                    </a>
                </header>

                <section class="mb-12">
                    <h2 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Jenis Banner Pernikahan yang Bisa Dicetak</h2>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div v-for="item in types" :key="item.name" class="rounded-xl border border-gray-200 p-5">
                            <h3 class="mb-2 text-lg font-semibold text-gray-900">{{ item.name }}</h3>
                            <p class="text-gray-600">{{ item.text }}</p>
                        </div>
                    </div>
                </section>

                <section class="mb-12">
                    <h2 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Ukuran Banner Wedding yang Umum Dipakai</h2>
                    <p class="mb-4 text-gray-600">
                        Ukuran di bawah ini bisa jadi patokan. Ukur dulu lebar panggung atau area photobooth di gedung, lalu
                        sampaikan kepada kami agar banner pas saat dipasang.
                    </p>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-sm md:text-base">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-200 p-3">Kegunaan</th>
                                    <th class="border border-gray-200 p-3">Ukuran umum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="row in sizes" :key="row.use">
                                    <td class="border border-gray-200 p-3">{{ row.use }}</td>
                                    <td class="border border-gray-200 p-3">{{ row.size }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="mb-12">
                    <h2 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Cara Pesan Banner Wedding di Makassar</h2>
                    <ol class="list-inside list-decimal space-y-2 text-gray-700">
                        <li>Hubungi kami lewat WhatsApp dan sebutkan jenis banner, ukuran serta tanggal acara.</li>
                        <li>Kirim data desain: nama mempelai, tanggal, lokasi, tema warna dan foto bila ada.</li>
                        <li>Periksa contoh desain yang kami kirim, lalu minta revisi bila perlu.</li>
                        <li>Lakukan pembayaran, banner dicetak setelah desain disetujui.</li>
                        <li>Ambil banner di toko atau kami kirim ke alamat Anda di Makassar.</li>
                    </ol>
                </section>

                <LandingExtras
                    :products="props.products"
                    :products-title="props.productsTitle"
                    :faqs="faqs"
                    faq-title="Pertanyaan Seputar Banner Wedding Makassar"
                    current="/banner-wedding-makassar"
                />

                <section class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 p-8 text-center text-white">
                    <h2 class="mb-3 text-2xl font-bold md:text-3xl">Siap Cetak Banner Wedding Anda?</h2>
                    <p class="mb-6 text-lg">Ceritakan konsep pernikahan Anda, kami bantu sampai banner siap dipasang.</p>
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
