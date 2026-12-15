<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { Heart, ArrowLeft, ShoppingCart, Check } from 'lucide-vue-next';
import { addToCart } from '@/composables/useCart';
import { useLike } from '@/composables/useLike';
import { showErrorMessage } from '@/lib/authHelpers';

interface LikedProduct {
    id: number;
    name: string;
    slug: string;
    price: number;
    original_price: number | null;
    stock: number;
    is_digital: boolean;
    image: string;
    category_name: string | null;
}

const props = defineProps<{ likedProducts: LikedProduct[] }>();

const { toggleLike } = useLike();

const formatPrice = (price: number) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(price);

const isAvailable = (product: LikedProduct) => product.is_digital || product.stock > 0;

// Status tombol per produk
const addingId = ref<number | null>(null);
const addedId = ref<number | null>(null);
const removingId = ref<number | null>(null);
let addedTimer: ReturnType<typeof setTimeout> | undefined;

const handleAddToCart = async (product: LikedProduct) => {
    if (addingId.value !== null || !isAvailable(product)) return;
    addingId.value = product.id;
    try {
        const result = await addToCart(product.id, 1);
        if (result.success) {
            addedId.value = product.id;
            clearTimeout(addedTimer);
            addedTimer = setTimeout(() => { addedId.value = null; }, 2000);
        } else {
            showErrorMessage('Gagal', result.message || 'Gagal menambahkan produk ke keranjang');
        }
    } catch {
        showErrorMessage('Gagal', 'Terjadi kesalahan saat menambahkan produk ke keranjang');
    } finally {
        addingId.value = null;
    }
};

// Server mengembalikan daftar terbaru, jadi produk langsung hilang dari daftar
const removeFromFavorites = async (product: LikedProduct) => {
    if (removingId.value !== null) return;
    removingId.value = product.id;
    await toggleLike(product.id);
    removingId.value = null;
};
</script>

<template>
    <StoreLayout>
        <Head title="Produk Favorit - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50 pb-12">
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-3">
                    <Link href="/account" aria-label="Kembali ke Akun" class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-100">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <Heart class="w-6 h-6 text-red-500 fill-current" aria-hidden="true" />
                    <h1 class="text-lg font-bold text-gray-900">Produk Favorit</h1>
                    <span v-if="props.likedProducts.length" class="ml-auto text-sm text-gray-500">{{ props.likedProducts.length }} produk</span>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
                <div v-if="props.likedProducts.length === 0" class="text-center py-12">
                    <Heart class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                    <h2 class="text-lg font-semibold text-gray-900 mb-2">Belum ada produk favorit</h2>
                    <p class="text-gray-500 mb-6">Tekan ikon hati pada produk untuk menyimpannya di sini.</p>
                    <Link href="/products" class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition-colors">
                        Jelajahi Produk
                    </Link>
                </div>

                <ul v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
                    <li
                        v-for="product in props.likedProducts"
                        :key="product.id"
                        class="bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col hover:shadow-md transition-shadow"
                    >
                        <div class="relative aspect-square bg-gray-100">
                            <Link :href="`/products/${product.slug}`" tabindex="-1" aria-hidden="true">
                                <img
                                    :src="product.image"
                                    alt=""
                                    loading="lazy"
                                    class="w-full h-full object-cover"
                                    @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                />
                            </Link>
                            <button
                                type="button"
                                @click="removeFromFavorites(product)"
                                :disabled="removingId === product.id"
                                :aria-label="`Hapus ${product.name} dari favorit`"
                                title="Hapus dari favorit"
                                class="absolute top-2 right-2 w-9 h-9 flex items-center justify-center rounded-full bg-white/95 text-red-500 shadow hover:bg-white disabled:opacity-50"
                            >
                                <Heart class="w-5 h-5 fill-current" />
                            </button>
                            <span v-if="!isAvailable(product)" class="absolute bottom-2 left-2 bg-gray-900/80 text-white text-xs font-semibold px-2 py-1 rounded-lg">Stok habis</span>
                        </div>

                        <div class="p-3 flex flex-col flex-1">
                            <Link :href="`/products/${product.slug}`" class="font-medium text-gray-900 text-sm line-clamp-2 hover:text-red-700 transition-colors mb-1">
                                {{ product.name }}
                            </Link>
                            <p v-if="product.category_name" class="text-xs text-gray-500 mb-1">{{ product.category_name }}</p>

                            <div class="mt-auto">
                                <p class="text-red-600 font-bold text-sm">{{ formatPrice(product.price) }}</p>
                                <p v-if="product.original_price" class="text-gray-400 line-through text-xs">{{ formatPrice(product.original_price) }}</p>

                                <button
                                    type="button"
                                    @click="handleAddToCart(product)"
                                    :disabled="!isAvailable(product) || addingId === product.id"
                                    class="mt-2 w-full h-10 inline-flex items-center justify-center gap-1.5 rounded-lg text-sm font-semibold transition-colors disabled:cursor-not-allowed"
                                    :class="!isAvailable(product)
                                        ? 'bg-gray-100 text-gray-400'
                                        : addedId === product.id
                                            ? 'bg-green-600 text-white'
                                            : 'bg-red-600 text-white hover:bg-red-700 disabled:opacity-70'"
                                >
                                    <template v-if="!isAvailable(product)">Stok habis</template>
                                    <template v-else-if="addingId === product.id">Menambahkan…</template>
                                    <template v-else-if="addedId === product.id"><Check class="w-4 h-4" /> Ditambahkan</template>
                                    <template v-else><ShoppingCart class="w-4 h-4" /> Keranjang</template>
                                </button>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </StoreLayout>
</template>
