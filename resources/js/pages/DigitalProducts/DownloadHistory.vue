<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Download, FileText, MessageCircle, ShoppingBag } from 'lucide-vue-next';

interface DigitalItem {
    id: number;
    name: string;
    image: string | null;
    file_name: string | null;
    file_size: string | null;
    instructions: string | null;
    order_id: number;
    order_number: string;
    purchased_at_label: string | null;
    download_count: number;
    downloads_left: number | null;
    last_downloaded_label: string | null;
    expires_at_label: string | null;
    status: 'ready' | 'limit' | 'expired' | 'unavailable';
    download_url: string | null;
}

const props = defineProps<{
    products: DigitalItem[];
    whatsappNumber: string | null;
}>();

const statusText: Record<Exclude<DigitalItem['status'], 'ready'>, string> = {
    limit: 'Batas unduh sudah habis.',
    expired: 'Masa unduh sudah berakhir.',
    unavailable: 'File sedang tidak tersedia.',
};

const helpUrl = (item: DigitalItem) => {
    if (!props.whatsappNumber) return null;
    const text = `Halo, saya perlu bantuan mengunduh ${item.name} (pesanan ${item.order_number}).`;
    return `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(text)}`;
};
</script>

<template>
    <StoreLayout>
        <Head title="Produk Digital Saya - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50 pb-12">
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-3">
                    <Link href="/account" aria-label="Kembali ke Akun" class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-100">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <h1 class="text-lg font-bold text-gray-900">Produk Digital Saya</h1>
                </div>
            </div>

            <div class="max-w-3xl mx-auto px-4 sm:px-6 py-4">
                <div v-if="props.products.length === 0" class="bg-white rounded-2xl border border-gray-200 text-center py-12 px-4">
                    <FileText class="w-12 h-12 text-gray-300 mx-auto mb-3" />
                    <p class="text-gray-900 font-semibold mb-1">Belum ada produk digital</p>
                    <p class="text-sm text-gray-500 mb-5">Produk digital yang sudah dibayar akan muncul di sini dan bisa langsung diunduh.</p>
                    <Link href="/digital-products" class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700">
                        <ShoppingBag class="w-4 h-4" /> Lihat Produk Digital
                    </Link>
                </div>

                <ul v-else class="space-y-3">
                    <li v-for="item in props.products" :key="item.id" class="bg-white rounded-2xl border border-gray-200 p-4">
                        <div class="flex gap-3">
                            <div class="w-16 h-16 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100 flex items-center justify-center">
                                <img v-if="item.image" :src="item.image" alt="" class="w-full h-full object-cover" loading="lazy" />
                                <FileText v-else class="w-7 h-7 text-gray-400" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-gray-900 line-clamp-2">{{ item.name }}</p>
                                <p v-if="item.file_name" class="text-sm text-gray-600 truncate">
                                    {{ item.file_name }}<span v-if="item.file_size"> · {{ item.file_size }}</span>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <Link :href="`/orders/${item.order_id}`" class="hover:text-red-700 underline-offset-2 hover:underline">{{ item.order_number }}</Link>
                                    <span v-if="item.purchased_at_label"> · {{ item.purchased_at_label }}</span>
                                </p>
                            </div>
                        </div>

                        <dl class="mt-3 grid grid-cols-2 gap-x-4 gap-y-1 text-sm">
                            <dt class="text-gray-500">Sudah diunduh</dt>
                            <dd class="text-gray-900 text-right">{{ item.download_count }}×</dd>
                            <template v-if="item.downloads_left !== null">
                                <dt class="text-gray-500">Sisa unduhan</dt>
                                <dd class="text-gray-900 text-right">{{ item.downloads_left }}×</dd>
                            </template>
                            <template v-if="item.expires_at_label">
                                <dt class="text-gray-500">Bisa diunduh sampai</dt>
                                <dd class="text-gray-900 text-right">{{ item.expires_at_label }}</dd>
                            </template>
                            <template v-if="item.last_downloaded_label">
                                <dt class="text-gray-500">Terakhir diunduh</dt>
                                <dd class="text-gray-900 text-right">{{ item.last_downloaded_label }}</dd>
                            </template>
                        </dl>

                        <p v-if="item.instructions" class="mt-3 text-sm text-gray-700 bg-gray-50 rounded-xl p-3 whitespace-pre-line">{{ item.instructions }}</p>

                        <div class="mt-3">
                            <a
                                v-if="item.download_url"
                                :href="item.download_url"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 h-11 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700"
                            >
                                <Download class="w-4 h-4" /> Unduh File
                            </a>
                            <div v-else class="flex flex-col sm:flex-row sm:items-center gap-2">
                                <p class="text-sm text-amber-800 bg-amber-50 rounded-xl px-3 py-2 flex-1">{{ statusText[item.status as Exclude<DigitalItem['status'], 'ready'>] }}</p>
                                <a
                                    v-if="helpUrl(item)"
                                    :href="helpUrl(item)!"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center justify-center gap-2 px-4 h-10 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                                >
                                    <MessageCircle class="w-4 h-4" /> Hubungi Kami
                                </a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </StoreLayout>
</template>
