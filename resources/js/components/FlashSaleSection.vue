<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Zap, ChevronRight } from 'lucide-vue-next';
import FlashSaleTimer from './FlashSaleTimer.vue';

interface FlashSaleProduct {
    id: number;
    name: string;
    slug?: string;
    originalPrice: number;
    salePrice: number;
    discount: number;
    image: string;
    image_srcset?: string | null;
    stockLeft: number | null;
    lowStock: boolean;
    soldOut: boolean;
    endAt: string;
}

const props = withDefaults(defineProps<{ flashSales?: FlashSaleProduct[]; showPromoLink?: boolean }>(), {
    flashSales: () => [],
    showPromoLink: true,
});

// Satu detik bersama untuk timer dan untuk menyembunyikan promo yang sudah berakhir
const now = ref(Date.now());
let ticker: ReturnType<typeof setInterval> | undefined;
onMounted(() => {
    ticker = setInterval(() => (now.value = Date.now()), 1000);
});
onUnmounted(() => clearInterval(ticker));

const products = computed(() => props.flashSales.filter((p) => new Date(p.endAt).getTime() > now.value));

// Timer di judul = flash sale yang paling cepat berakhir
const nearestEnd = computed(() =>
    products.value.reduce<string | null>(
        (min, p) => (!min || new Date(p.endAt) < new Date(min) ? p.endAt : min),
        null,
    ),
);

const formatPrice = (price: number) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(price);

const formatEnd = (iso: string) =>
    new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', timeZone: 'Asia/Makassar' }).format(new Date(iso));
</script>

<template>
    <section v-if="products.length > 0" class="py-2" aria-labelledby="flash-sale-title">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="rounded-2xl bg-gradient-to-r from-red-600 to-orange-500 p-3 sm:p-5 shadow-sm">
                <!-- Judul + hitung mundur -->
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div class="flex items-center gap-2 text-white">
                        <Zap class="w-5 h-5 fill-yellow-300 text-yellow-300" aria-hidden="true" />
                        <h2 id="flash-sale-title" class="text-lg font-extrabold tracking-wide">FLASH SALE</h2>
                    </div>
                    <div v-if="nearestEnd" class="flex items-center gap-2 text-white">
                        <span class="text-xs sm:text-sm">Berakhir dalam</span>
                        <FlashSaleTimer :end-time="nearestEnd" :now="now" />
                    </div>
                </div>

                <!-- Produk: geser di HP, grid/geser di desktop -->
                <ul class="flex gap-3 overflow-x-auto snap-x snap-mandatory pb-1 -mx-1 px-1 scrollbar-none" role="list">
                    <li
                        v-for="product in products"
                        :key="product.id"
                        class="snap-start shrink-0 w-[44%] sm:w-48 lg:w-52"
                    >
                        <Link
                            :href="`/products/${product.slug || product.id}`"
                            class="flex h-full flex-col rounded-xl bg-white p-2.5 text-gray-900 transition-shadow hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-yellow-300"
                        >
                            <div class="relative mb-2">
                                <img
                                    loading="lazy"
                                    decoding="async"
                                    :srcset="product.image_srcset || undefined"
                                    sizes="(min-width: 1024px) 180px, 40vw"
                                    :src="product.image"
                                    alt=""
                                    class="aspect-square w-full rounded-lg object-cover bg-gray-100"
                                />
                                <span class="absolute left-1.5 top-1.5 rounded-md bg-red-600 px-1.5 py-0.5 text-xs font-bold text-white">
                                    -{{ product.discount }}%
                                </span>
                            </div>

                            <h3 class="line-clamp-2 min-h-[2.5rem] text-sm font-medium leading-5">{{ product.name }}</h3>

                            <div class="mt-1">
                                <p class="text-base font-bold text-red-600">{{ formatPrice(product.salePrice) }}</p>
                                <p class="text-xs text-gray-500 line-through">{{ formatPrice(product.originalPrice) }}</p>
                            </div>

                            <p class="mt-auto pt-2 text-xs">
                                <span v-if="product.soldOut" class="font-semibold text-gray-500">Stok habis</span>
                                <span v-else-if="product.lowStock" class="font-semibold text-red-600">Sisa {{ product.stockLeft }} lagi</span>
                                <span v-else class="text-gray-500">Promo s/d {{ formatEnd(product.endAt) }}</span>
                            </p>
                        </Link>
                    </li>
                </ul>

                <div v-if="showPromoLink" class="mt-3 flex justify-end">
                    <Link href="/promo" class="inline-flex items-center gap-1 text-sm font-semibold text-white hover:underline">
                        Lihat semua promo
                        <ChevronRight class="w-4 h-4" aria-hidden="true" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.scrollbar-none {
    scrollbar-width: none;
}
.scrollbar-none::-webkit-scrollbar {
    display: none;
}
</style>
