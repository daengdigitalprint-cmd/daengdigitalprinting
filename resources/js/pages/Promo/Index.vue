<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ProductCard from '@/components/ProductCard.vue';
import FlashSaleSection from '@/components/FlashSaleSection.vue';
import { Ticket, Copy, Check, Tag } from 'lucide-vue-next';

interface FlashSaleProduct {
    id: number;
    name: string;
    slug?: string;
    originalPrice: number;
    salePrice: number;
    discount: number;
    image: string;
    stockLeft: number | null;
    lowStock: boolean;
    soldOut: boolean;
    endAt: string;
}

interface PromoProduct {
    id: number;
    name: string;
    slug: string;
    price: number;
    originalPrice: number;
    discount: number;
    image: string;
    image_url?: string;
    stock: number | null;
    isLiked: boolean;
}

interface Voucher {
    id: number;
    code: string;
    name: string;
    description?: string | null;
    type: 'percentage' | 'fixed' | 'shipping' | string;
    value: number;
    min_purchase: number;
    max_discount: number | null;
    end_date: string | null;
}

const props = withDefaults(defineProps<{
    flashSales?: FlashSaleProduct[];
    promoProducts: PromoProduct[];
    vouchers?: Voucher[];
}>(), {
    flashSales: () => [],
    vouchers: () => [],
});

type SortKey = 'discount' | 'cheapest';
const sortBy = ref<SortKey>('discount');

const sortedProducts = computed(() => {
    const list = [...props.promoProducts];
    return sortBy.value === 'cheapest'
        ? list.sort((a, b) => a.price - b.price)
        : list.sort((a, b) => b.discount - a.discount);
});

const biggestDiscount = computed(() =>
    Math.max(0, ...props.promoProducts.map((p) => p.discount), ...props.flashSales.map((p) => p.discount)),
);
const totalPromos = computed(() => props.promoProducts.length + props.flashSales.length);

const formatPrice = (price: number) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(price);

const formatDate = (date: string) =>
    new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(new Date(`${date}T00:00:00`));

const voucherTitle = (v: Voucher) => {
    if (v.type === 'percentage') return `Diskon ${v.value}%`;
    if (v.type === 'shipping') return 'Gratis ongkir';
    return `Potongan ${formatPrice(v.value)}`;
};

const voucherTerms = (v: Voucher) => {
    const terms: string[] = [];
    terms.push(v.min_purchase > 0 ? `Min. belanja ${formatPrice(v.min_purchase)}` : 'Tanpa minimum belanja');
    if (v.type === 'percentage' && v.max_discount) terms.push(`maks. ${formatPrice(v.max_discount)}`);
    return terms.join(', ');
};

const copiedId = ref<number | null>(null);
const copyCode = async (v: Voucher) => {
    try {
        await navigator.clipboard.writeText(v.code);
    } catch {
        // Clipboard bisa ditolak (mis. bukan HTTPS); kode tetap terlihat untuk diketik manual
        const input = document.createElement('textarea');
        input.value = v.code;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        input.remove();
    }
    copiedId.value = v.id;
    setTimeout(() => {
        if (copiedId.value === v.id) copiedId.value = null;
    }, 2000);
};
</script>

<template>
    <StoreLayout>
        <SEO
            title="Promo"
            description="Temukan promo spesial dan diskon menarik untuk produk cetak di Daeng Digital Printing Makassar. Hemat lebih banyak untuk kebutuhan printing Anda!"
            keywords="promo cetak makassar, diskon printing, promo spanduk, promo banner murah"
        />

        <div class="min-h-screen bg-gray-50 pb-8">
            <!-- Judul -->
            <div class="bg-red-600">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
                    <div>
                        <h1 class="text-white font-bold text-lg sm:text-2xl">Promo &amp; Diskon</h1>
                        <p v-if="totalPromos > 0" class="text-white/90 text-sm">
                            {{ totalPromos }} produk sedang diskon<span v-if="biggestDiscount > 0">, hemat sampai {{ biggestDiscount }}%</span>
                        </p>
                        <p v-else class="text-white/90 text-sm">Pantau terus halaman ini untuk promo berikutnya.</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-lg flex items-center justify-center shrink-0">
                        <Ticket class="w-6 h-6 text-white" aria-hidden="true" />
                    </div>
                </div>
            </div>

            <!-- Flash sale -->
            <div v-if="flashSales.length > 0" class="pt-3">
                <FlashSaleSection :flash-sales="flashSales" :show-promo-link="false" />
            </div>

            <!-- Voucher -->
            <section v-if="vouchers.length > 0" class="max-w-7xl mx-auto px-4 sm:px-6 pt-4" aria-labelledby="voucher-title">
                <h2 id="voucher-title" class="text-lg font-bold text-gray-800 mb-3">Voucher belanja</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" role="list">
                    <li
                        v-for="v in vouchers"
                        :key="v.id"
                        class="flex items-stretch rounded-xl border border-red-200 bg-white overflow-hidden"
                    >
                        <div class="flex w-16 shrink-0 items-center justify-center bg-red-50 border-r border-dashed border-red-200">
                            <Tag class="w-6 h-6 text-red-600" aria-hidden="true" />
                        </div>
                        <div class="flex-1 min-w-0 p-3">
                            <p class="font-bold text-gray-900">{{ voucherTitle(v) }}</p>
                            <p class="text-xs text-gray-600">{{ voucherTerms(v) }}</p>
                            <p v-if="v.end_date" class="text-xs text-gray-500">Berlaku s/d {{ formatDate(v.end_date) }}</p>
                            <div class="mt-2 flex items-center gap-2">
                                <code class="rounded bg-gray-100 px-2 py-1 font-mono text-sm font-semibold tracking-wide text-gray-800">{{ v.code }}</code>
                                <button
                                    type="button"
                                    class="inline-flex h-9 items-center gap-1 rounded-md border border-red-600 px-3 text-sm font-medium text-red-600 hover:bg-red-50"
                                    :aria-label="`Salin kode voucher ${v.code}`"
                                    @click="copyCode(v)"
                                >
                                    <Check v-if="copiedId === v.id" class="w-4 h-4" aria-hidden="true" />
                                    <Copy v-else class="w-4 h-4" aria-hidden="true" />
                                    {{ copiedId === v.id ? 'Tersalin' : 'Salin' }}
                                </button>
                            </div>
                        </div>
                    </li>
                </ul>
                <p class="mt-2 text-xs text-gray-500">Masukkan kode voucher di halaman checkout.</p>
            </section>

            <!-- Produk diskon -->
            <section v-if="promoProducts.length > 0" class="max-w-7xl mx-auto px-4 sm:px-6 pt-5" aria-labelledby="promo-products-title">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <h2 id="promo-products-title" class="text-lg font-bold text-gray-800">
                        Produk diskon <span class="text-sm font-normal text-gray-500">({{ promoProducts.length }})</span>
                    </h2>
                    <div class="flex rounded-lg border border-gray-200 bg-white p-0.5 text-sm" role="group" aria-label="Urutkan produk">
                        <button
                            type="button"
                            class="h-9 rounded-md px-3"
                            :class="sortBy === 'discount' ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100'"
                            :aria-pressed="sortBy === 'discount'"
                            @click="sortBy = 'discount'"
                        >Diskon terbesar</button>
                        <button
                            type="button"
                            class="h-9 rounded-md px-3"
                            :class="sortBy === 'cheapest' ? 'bg-red-600 text-white' : 'text-gray-700 hover:bg-gray-100'"
                            :aria-pressed="sortBy === 'cheapest'"
                            @click="sortBy = 'cheapest'"
                        >Termurah</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3">
                    <ProductCard
                        v-for="product in sortedProducts"
                        :key="product.id"
                        :product="{
                            id: product.id,
                            name: product.name,
                            slug: product.slug,
                            price: product.price,
                            original_price: product.originalPrice,
                            image: product.image_url || product.image,
                            image_url: product.image_url,
                            stock: product.stock ?? 0,
                            is_digital: product.stock === null,
                            isLiked: product.isLiked,
                        }"
                    />
                </div>
            </section>

            <!-- Belum ada promo -->
            <div v-if="totalPromos === 0 && vouchers.length === 0" class="max-w-md mx-auto px-4 py-16 text-center">
                <Ticket class="mx-auto mb-3 w-12 h-12 text-gray-300" aria-hidden="true" />
                <p class="font-semibold text-gray-800">Belum ada promo saat ini</p>
                <p class="mt-1 text-sm text-gray-500">Promo dan diskon berikutnya akan tampil di sini.</p>
                <Link href="/products" class="mt-4 inline-flex h-11 items-center rounded-lg bg-red-600 px-5 text-sm font-medium text-white hover:bg-red-700">
                    Lihat semua produk
                </Link>
            </div>
        </div>
    </StoreLayout>
</template>
