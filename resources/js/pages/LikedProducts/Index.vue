<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { Heart, ArrowLeft } from 'lucide-vue-next';
import { addToCart as addToCartComposable } from '@/composables/useCart';
import { showLoginRequiredForCart, showErrorMessage } from '@/lib/authHelpers';

interface LikedProduct {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: number;
    original_price?: number;
    stock: number;
    image: string;
    category: {
        id: number;
        name: string;
        slug: string;
    };
}

interface Props {
    likedProducts: LikedProduct[];
}

const props = defineProps<Props>();



const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);
};

const addToCartHandler = async (product: any, quantity: number) => {
    try {
        const result = await addToCartComposable(product.id, quantity);
        if (result.success) {
            // Produk berhasil ditambahkan ke keranjang
        } else {
            if (result.message.includes('login')) {
                showLoginRequiredForCart();
            } else {
                showErrorMessage('Gagal', result.message || 'Gagal menambahkan produk ke keranjang');
            }
        }
    } catch {
        showErrorMessage('Error', 'Terjadi kesalahan saat menambahkan produk ke keranjang');
    }
};

</script>

<template>
    <StoreLayout>
        <Head title="Produk Favorit - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center space-x-3">
                    <Link href="/" class="text-gray-600 hover:text-gray-800">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <div class="flex items-center space-x-2">
                        <Heart class="w-6 h-6 text-red-500 fill-current" />
                        <h1 class="text-lg font-bold text-gray-900">Produk Favorit</h1>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <div v-if="props.likedProducts.length === 0" class="text-center py-12">
                    <Heart class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada produk favorit</h3>
                    <p class="text-gray-500 mb-6">Sukai produk yang kamu inginkan untuk melihatnya di sini</p>
                    <Link 
                        href="/products" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                    >
                        Jelajahi Produk
                    </Link>
                </div>

                <div v-else>
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-900">
                            {{ props.likedProducts.length }} Produk Favorit
                        </h2>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div 
                            v-for="product in props.likedProducts" 
                            :key="product.id"
                            class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                        >
                            <Link :href="`/products/${product.slug}`" class="block">
                                <div class="relative aspect-square">
                                    <img
                                        :src="product.image"
                                        :alt="product.name"
                                        class="w-full h-full object-cover"
                                    />
                                    <div class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full">
                                        <Heart class="w-4 h-4 fill-current" />
                                    </div>
                                </div>
                            </Link>
                            
                            <div class="p-3">
                                <Link :href="`/products/${product.slug}`" class="block">
                                    <h4 class="font-medium text-gray-900 text-sm mb-1 line-clamp-2 hover:text-green-600 transition-colors">
                                        {{ product.name }}
                                    </h4>
                                </Link>
                                
                                <div class="flex flex-col space-y-1 mb-2">
                                    <span class="text-green-600 font-bold text-sm">
                                        {{ formatPrice(product.price) }}
                                    </span>
                                    <span v-if="product.original_price" class="text-gray-400 line-through text-xs">
                                        {{ formatPrice(product.original_price) }}
                                    </span>
                                </div>
                                
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                        {{ product.category.name }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        Stok: {{ product.stock }}
                                    </span>
                                </div>
                                
                                <button
                                    @click="addToCartHandler({
                                        id: product.id,
                                        name: product.name,
                                        price: product.price,
                                        image: product.image,
                                        stock: product.stock
                                    }, 1)"
                                    class="w-full bg-green-600 text-white py-2 px-3 rounded text-sm font-medium hover:bg-green-700 transition-colors"
                                >
                                    Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
