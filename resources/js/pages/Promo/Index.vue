<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ProductCard from '@/components/ProductCard.vue';

import { Ticket } from 'lucide-vue-next';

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
    image_url?: string;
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
        <SEO 
            title="Promo - Daeng Digital Printing"
            description="Temukan promo spesial dan diskon menarik untuk produk cetak di Daeng Digital Printing Makassar. Hemat lebih banyak untuk kebutuhan printing Anda!"
            keywords="promo cetak makassar, diskon printing, promo spanduk, promo banner murah"
            url="https://daengdigitalprinting.com/promo"
        />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Top Promotional Banner -->
            <div class="bg-red-600 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h1 class="text-white font-bold text-lg">Promo spesial hari ini</h1>
                        <p class="text-white text-sm opacity-90">Banyak promo yang pas buat kamu!</p>
                    </div>
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <Ticket class="w-6 h-6 text-white" />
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
                            image: product.image_url || product.image,
                            image_url: product.image_url,
                            stock: product.stock,
                            isLiked: product.isLiked
                        }"
                    />
                </div>
            </div>

        </div>
    </StoreLayout>
</template>

 
