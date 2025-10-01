<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ProductCard from '@/components/ProductCard.vue';

interface PromoProduct {
    id: number;
    name: string;
    slug: string;
    price: number;
    originalPrice: number;
    discount: number;
    rating: number;
    soldCount: number;
    location: string;
    image: string;
    badge: string;
    badgeColor: string;
    stock: number;
    isLiked: boolean;
}

interface Props {
    promoProducts: PromoProduct[];
}

defineProps<Props>();

</script>

<template>
    <StoreLayout>
        <Head title="Promo - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Top Promotional Banner -->
            <div class="bg-red-600 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h1 class="text-white font-bold text-lg">Promo spesial hari ini</h1>
                        <p class="text-white text-sm opacity-90">Banyak promo yang pas buat kamu!</p>
                    </div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-lg">%</span>
                        </div>
                        <!-- Confetti elements -->
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-400 rounded-full"></div>
                        <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-red-400 rounded-full"></div>
                        <div class="absolute top-0 left-0 w-2 h-2 bg-red-400 rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Promo Products Section -->
            <div class="px-4 py-3 bg-gray-50">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-lg font-bold text-gray-800">Produk Promo</h3>
                    <Link 
                        href="/products" 
                        class="text-red-600 text-sm font-medium hover:text-red-700 transition-colors"
                    >
                        Lihat Semua
                    </Link>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-2 gap-3">
                    <ProductCard 
                        v-for="product in promoProducts" 
                        :key="product.id"
                        :product="{
                            id: product.id,
                            name: product.name,
                            slug: product.slug,
                            price: product.price,
                            original_price: product.originalPrice,
                            image: product.image,
                            stock: product.stock,
                            isLiked: product.isLiked
                        }"
                    />
                </div>
            </div>

        </div>
    </StoreLayout>
</template>

 
