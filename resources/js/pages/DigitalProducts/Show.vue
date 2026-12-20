<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Heart, Share2, FileText, Info, ShoppingCart, MessageCircle, ChevronDown, Download, ShieldCheck } from 'lucide-vue-next';
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import { formatPrice } from '@/lib/utils';
import { useLike } from '@/composables/useLike';
import { showSuccessMessage, showErrorMessage } from '@/lib/authHelpers';

interface Product {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: number;
    original_price?: number | null;
    discount?: number;
    image: string;
    images: string[];
    digital_file_name?: string | null;
    digital_file_size?: string | null;
    digital_instructions?: string | null;
    has_digital_file?: boolean;
    digital_download_limit?: number | null;
    digital_expires_at_label?: string | null;
    category?: string | null;
    productDetails: Record<string, string>;
    specifications: Record<string, string>;
}

const props = withDefaults(defineProps<{
    product: Product;
    isLiked?: boolean;
    whatsappNumber?: string | null;
}>(), {
    isLiked: false,
    whatsappNumber: null,
});

// Galeri: gambar utama + gambar tambahan (tanpa duplikat)
const gallery = computed(() => {
    const list = [props.product.image, ...(props.product.images || [])].filter(Boolean);
    return [...new Set(list)];
});
const activeImage = ref(0);

const isWishlisted = ref(props.isLiked);
const isLiking = ref(false);
const isBuying = ref(false);
const showDetails = ref(false);

const { toggleLike } = useLike();

const toggleWishlist = async () => {
    if (isLiking.value) return;
    isLiking.value = true;
    const result = await toggleLike(props.product.id);
    if (result.success) isWishlisted.value = !isWishlisted.value;
    isLiking.value = false;
};

// Produk digital langsung ke checkout (beli 1)
const buyNow = () => {
    if (isBuying.value) return;
    isBuying.value = true;
    router.visit('/checkout', {
        method: 'post',
        data: { products: [{ id: props.product.id, quantity: 1 }] },
        onFinish: () => { isBuying.value = false; },
    });
};

const shareProduct = async () => {
    const url = window.location.href;
    try {
        if (navigator.share) {
            await navigator.share({ title: props.product.name, text: `Lihat produk digital ini: ${props.product.name}`, url });
            return;
        }
        await navigator.clipboard.writeText(url);
        showSuccessMessage('Berhasil', 'Link produk berhasil disalin!');
    } catch (error: any) {
        if (error?.name === 'AbortError') return; // dibatalkan pengguna
        showErrorMessage('Gagal', 'Link produk belum bisa dibagikan.');
    }
};

// Tombol WhatsApp hanya tampil bila nomor toko sudah diisi di pengaturan
const whatsappUrl = computed(() => {
    if (!props.whatsappNumber) return null;
    const lines = [
        'Halo, saya ingin membeli produk digital ini:',
        '',
        `*${props.product.name}*`,
        `Harga: ${formatPrice(props.product.price)}`,
        typeof window !== 'undefined' ? `Link: ${window.location.origin}/digital-products/${props.product.slug}` : '',
    ].filter((line, i) => line !== '' || i === 1);
    return `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
});

const hasDetails = computed(() =>
    !!props.product.description
    || Object.keys(props.product.productDetails || {}).length > 0
    || Object.keys(props.product.specifications || {}).length > 0
);
</script>

<template>
    <StoreLayout>
        <SEO
            :title="product.name"
            :description="product.description"
            :image="product.image"
            type="product"
            :price="product.price"
        />

        <div class="min-h-screen bg-gray-50/50">
            <!-- Baris aksi (layout toko sudah punya header lengket) -->
            <div class="bg-white border-b border-gray-100">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 py-2 flex items-center justify-between">
                    <Link
                        href="/digital-products"
                        aria-label="Kembali ke daftar produk digital"
                        class="w-10 h-10 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-100"
                    >
                        <ArrowLeft class="w-5 h-5" aria-hidden="true" />
                    </Link>
                    <div class="flex items-center gap-1">
                        <button
                            type="button"
                            :aria-label="isWishlisted ? 'Hapus dari favorit' : 'Simpan ke favorit'"
                            :aria-pressed="isWishlisted"
                            :disabled="isLiking"
                            class="w-10 h-10 rounded-full flex items-center justify-center hover:bg-gray-100 disabled:opacity-60"
                            @click="toggleWishlist"
                        >
                            <Heart class="w-5 h-5" :class="isWishlisted ? 'text-red-600 fill-current' : 'text-gray-600'" aria-hidden="true" />
                        </button>
                        <button
                            type="button"
                            aria-label="Bagikan produk"
                            class="w-10 h-10 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-100"
                            @click="shareProduct"
                        >
                            <Share2 class="w-5 h-5" aria-hidden="true" />
                        </button>
                    </div>
                </div>
            </div>

            <div class="max-w-6xl mx-auto lg:px-6 lg:py-8 lg:grid lg:grid-cols-2 lg:gap-10 lg:items-start">
                <!-- Galeri -->
                <div class="bg-white lg:rounded-2xl lg:border lg:border-gray-100 lg:overflow-hidden">
                    <div class="aspect-square bg-gray-50">
                        <img
                            v-if="gallery.length"
                            :src="gallery[activeImage]"
                            :alt="product.name"
                            class="w-full h-full object-cover"
                        />
                        <div v-else class="w-full h-full flex items-center justify-center">
                            <FileText class="w-24 h-24 text-gray-300" aria-hidden="true" />
                        </div>
                    </div>
                    <div v-if="gallery.length > 1" class="px-4 py-3 flex gap-2 overflow-x-auto no-scrollbar" role="group" aria-label="Pilih gambar">
                        <button
                            v-for="(image, index) in gallery"
                            :key="image"
                            type="button"
                            :aria-label="`Gambar ${index + 1} dari ${gallery.length}`"
                            :aria-pressed="activeImage === index"
                            class="flex-shrink-0 w-16 h-16 rounded-xl overflow-hidden border-2 transition-colors"
                            :class="activeImage === index ? 'border-red-600' : 'border-gray-200 hover:border-gray-300'"
                            @click="activeImage = index"
                        >
                            <img :src="image" alt="" class="w-full h-full object-cover" loading="lazy" />
                        </button>
                    </div>
                </div>

                <!-- Info -->
                <div class="px-4 py-5 lg:p-0 space-y-5">
                    <div>
                        <p class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                            <Download class="w-3.5 h-3.5" aria-hidden="true" /> Produk Digital<template v-if="product.category"> · {{ product.category }}</template>
                        </p>
                        <h1 class="mt-2 text-xl sm:text-2xl font-black text-gray-900">{{ product.name }}</h1>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="text-2xl font-black text-red-700">{{ formatPrice(product.price) }}</span>
                            <span v-if="product.original_price && product.original_price > product.price" class="text-base text-gray-400 line-through">
                                {{ formatPrice(product.original_price) }}
                            </span>
                            <span v-if="product.discount" class="px-2 py-0.5 rounded-full bg-red-600 text-white text-xs font-bold">-{{ product.discount }}%</span>
                        </div>
                    </div>

                    <!-- Informasi file -->
                    <section v-if="product.has_digital_file" aria-labelledby="digital-info-title" class="bg-white rounded-2xl border border-gray-100 p-4">
                        <h2 id="digital-info-title" class="font-bold text-gray-900 flex items-center gap-2 mb-3">
                            <FileText class="w-5 h-5 text-red-600" aria-hidden="true" /> Informasi File
                        </h2>
                        <dl class="space-y-2 text-sm">
                            <div v-if="product.digital_file_name" class="flex justify-between gap-3">
                                <dt class="text-gray-500">Nama file</dt>
                                <dd class="font-medium text-gray-900 text-right break-all">{{ product.digital_file_name }}</dd>
                            </div>
                            <div v-if="product.digital_file_size" class="flex justify-between gap-3">
                                <dt class="text-gray-500">Ukuran</dt>
                                <dd class="font-medium text-gray-900">{{ product.digital_file_size }}</dd>
                            </div>
                            <div v-if="product.digital_download_limit" class="flex justify-between gap-3">
                                <dt class="text-gray-500">Batas unduh</dt>
                                <dd class="font-medium text-gray-900">{{ product.digital_download_limit }} kali</dd>
                            </div>
                            <div v-if="product.digital_expires_at_label" class="flex justify-between gap-3">
                                <dt class="text-gray-500">Bisa diunduh sampai</dt>
                                <dd class="font-medium text-gray-900">{{ product.digital_expires_at_label }}</dd>
                            </div>
                        </dl>
                        <p class="mt-3 flex items-start gap-2 text-sm text-gray-600">
                            <ShieldCheck class="w-4 h-4 text-green-600 flex-shrink-0 mt-0.5" aria-hidden="true" />
                            Tombol unduh muncul di halaman pesanan setelah pembayaran diterima.
                        </p>
                    </section>

                    <section v-if="product.digital_instructions" aria-labelledby="digital-howto-title" class="bg-amber-50 border border-amber-100 rounded-2xl p-4">
                        <h2 id="digital-howto-title" class="font-bold text-amber-900 flex items-center gap-2 mb-2">
                            <Info class="w-5 h-5" aria-hidden="true" /> {{ product.has_digital_file ? 'Petunjuk Penggunaan' : 'Cara Pemesanan & Pengiriman' }}
                        </h2>
                        <p class="text-sm text-amber-900 whitespace-pre-line">{{ product.digital_instructions }}</p>
                    </section>

                    <!-- Aksi -->
                    <div class="space-y-3">
                        <button
                            type="button"
                            :disabled="isBuying"
                            class="w-full h-12 bg-red-700 text-white rounded-xl font-bold hover:bg-red-800 disabled:opacity-60 transition-colors flex items-center justify-center gap-2"
                            @click="buyNow"
                        >
                            <span v-if="isBuying" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
                            <ShoppingCart v-else class="w-5 h-5" aria-hidden="true" />
                            Beli Sekarang
                        </button>
                        <a
                            v-if="whatsappUrl"
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener"
                            class="w-full h-12 border border-green-600 text-green-700 rounded-xl font-bold hover:bg-green-50 transition-colors flex items-center justify-center gap-2"
                        >
                            <MessageCircle class="w-5 h-5" aria-hidden="true" />
                            Tanya via WhatsApp
                        </a>
                    </div>

                    <!-- Detail -->
                    <section v-if="hasDetails" class="bg-white rounded-2xl border border-gray-100">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between p-4 text-left font-bold text-gray-900"
                            :aria-expanded="showDetails"
                            aria-controls="digital-details"
                            @click="showDetails = !showDetails"
                        >
                            Detail Produk
                            <ChevronDown class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': showDetails }" aria-hidden="true" />
                        </button>
                        <div v-show="showDetails" id="digital-details" class="px-4 pb-4 space-y-4">
                            <p v-if="product.description" class="text-sm text-gray-700 leading-relaxed whitespace-pre-line break-words">{{ product.description }}</p>
                            <dl v-if="Object.keys(product.productDetails || {}).length" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                                <div v-for="(value, key) in product.productDetails" :key="key" class="flex justify-between gap-3">
                                    <dt class="text-gray-500 capitalize">{{ key }}</dt>
                                    <dd class="font-medium text-gray-900 text-right">{{ value }}</dd>
                                </div>
                            </dl>
                            <div v-if="Object.keys(product.specifications || {}).length">
                                <h3 class="font-semibold text-gray-900 mb-2">Spesifikasi</h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                                    <div v-for="(value, key) in product.specifications" :key="key" class="flex justify-between gap-3">
                                        <dt class="text-gray-500 capitalize">{{ key }}</dt>
                                        <dd class="font-medium text-gray-900 text-right">{{ value }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>

<style scoped>
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
</style>
