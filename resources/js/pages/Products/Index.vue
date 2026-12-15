<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ProductCard from '@/components/ProductCard.vue';
import { Search, X, ChevronRight, ArrowUpDown } from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    slug: string;
    price: number;
    original_price?: number | null;
    image: string;
    stock: number;
    is_digital?: boolean;
    isLiked?: boolean;
    category: { id: number; name: string };
}

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    products: {
        data: Product[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
        next_page_url: string | null;
    };
    categories: Category[];
    filters: { search: string; category: string; sort: string };
}

const props = defineProps<Props>();

const sortOptions = [
    { value: 'relevan', label: 'Paling sesuai' },
    { value: 'terbaru', label: 'Terbaru' },
    { value: 'terlaris', label: 'Terlaris' },
    { value: 'termurah', label: 'Harga terendah' },
    { value: 'termahal', label: 'Harga tertinggi' },
];

const activeCategory = computed(() => props.categories.find((c) => c.slug === props.filters.category) || null);

const heading = computed(() => {
    if (props.filters.search) return `Hasil untuk "${props.filters.search}"`;
    return activeCategory.value ? activeCategory.value.name : 'Semua Produk';
});

// Produk yang tampil: halaman berikutnya ditambahkan di bawah ("Muat lebih banyak")
const items = ref<Product[]>([...props.products.data]);
const isLoadingMore = ref(false);
let appending = false;

watch(
    () => props.products,
    (products) => {
        items.value = appending ? [...items.value, ...products.data] : [...products.data];
        appending = false;
    },
);

const hasMore = computed(() => !!props.products.next_page_url);

// Filter baru selalu mulai dari halaman 1; nilai kosong tidak dikirim
const visit = (changes: Partial<Props['filters']>) => {
    const next = { ...props.filters, ...changes };
    const query: Record<string, string> = {};
    if (next.search) query.search = next.search;
    if (next.category) query.category = next.category;
    if (next.sort && next.sort !== 'relevan') query.sort = next.sort;
    router.get('/products', query, { preserveState: true, preserveScroll: true, replace: true });
};

const setCategory = (slug: string) => visit({ category: slug });
const setSort = (event: Event) => visit({ sort: (event.target as HTMLSelectElement).value });
const clearSearch = () => visit({ search: '' });
const clearAll = () => visit({ search: '', category: '', sort: 'relevan' });

const loadMore = () => {
    if (!props.products.next_page_url || isLoadingMore.value) return;
    isLoadingMore.value = true;
    appending = true;
    router.get(props.products.next_page_url, {}, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        only: ['products'],
        onCancel: () => {
            isLoadingMore.value = false;
            appending = false;
        },
        onFinish: () => {
            isLoadingMore.value = false;
            appending = false;
        },
    });
};

const pageTitle = computed(() => (props.filters.search ? `Hasil pencarian "${props.filters.search}"` : activeCategory.value?.name || 'Produk'));
const robots = computed(() => (props.filters.search || props.filters.sort !== 'relevan' ? 'noindex, follow' : undefined));
</script>

<template>
    <StoreLayout>
        <SEO
            :title="pageTitle"
            description="Jelajahi katalog produk cetak berkualitas di Daeng Digital Printing Makassar. Spanduk, banner, brosur, stiker, dan media promosi lainnya dengan harga terjangkau."
            keywords="produk cetak makassar, katalog printing, spanduk, banner, brosur, stiker"
            :robots="robots"
        />

        <div class="bg-gray-50 min-h-screen pb-10">
            <div class="max-w-7xl mx-auto px-4 lg:px-6 pt-4 lg:pt-6">
                <nav aria-label="Breadcrumb" class="hidden lg:flex items-center text-sm text-gray-500 mb-3">
                    <Link href="/" class="hover:text-red-600">Beranda</Link>
                    <ChevronRight class="w-4 h-4 mx-2" aria-hidden="true" />
                    <span class="text-gray-900 font-medium" aria-current="page">Produk</span>
                </nav>

                <!-- Judul + jumlah hasil -->
                <div class="flex items-end justify-between gap-3">
                    <div class="min-w-0">
                        <h1 class="text-lg lg:text-2xl font-black text-gray-900 break-words">{{ heading }}</h1>
                        <p class="text-sm text-gray-600" aria-live="polite">{{ products.total }} produk</p>
                    </div>
                    <label class="relative flex-shrink-0">
                        <span class="sr-only">Urutkan</span>
                        <ArrowUpDown class="absolute left-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none" aria-hidden="true" />
                        <select
                            :value="filters.sort"
                            @change="setSort"
                            class="h-10 pl-8 pr-8 rounded-xl border border-gray-200 bg-white text-sm font-medium text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-500"
                        >
                            <option v-for="option in sortOptions" :key="option.value" :value="option.value">{{ option.label }}</option>
                        </select>
                    </label>
                </div>

                <!-- Kata pencarian aktif -->
                <div v-if="filters.search" class="mt-3">
                    <button
                        type="button"
                        @click="clearSearch"
                        class="inline-flex items-center gap-1.5 h-9 pl-3 pr-2 rounded-full bg-red-50 border border-red-100 text-sm text-red-800"
                        :aria-label="`Hapus pencarian ${filters.search}`"
                    >
                        <Search class="w-3.5 h-3.5" aria-hidden="true" />
                        <span class="max-w-[200px] truncate">{{ filters.search }}</span>
                        <X class="w-4 h-4" aria-hidden="true" />
                    </button>
                </div>

                <!-- Kategori: digeser di HP, berbaris di desktop -->
                <div
                    role="group"
                    aria-label="Kategori"
                    class="mt-3 -mx-4 px-4 lg:mx-0 lg:px-0 flex gap-2 overflow-x-auto lg:flex-wrap lg:overflow-visible pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                >
                    <button
                        type="button"
                        @click="setCategory('')"
                        :aria-pressed="!filters.category"
                        :class="[
                            'flex-shrink-0 h-10 px-4 rounded-full border text-sm font-medium transition-colors',
                            !filters.category ? 'bg-red-600 border-red-600 text-white' : 'bg-white border-gray-200 text-gray-700 hover:border-red-300',
                        ]"
                    >
                        Semua
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category.id"
                        type="button"
                        @click="setCategory(category.slug)"
                        :aria-pressed="filters.category === category.slug"
                        :class="[
                            'flex-shrink-0 h-10 px-4 rounded-full border text-sm font-medium transition-colors whitespace-nowrap',
                            filters.category === category.slug ? 'bg-red-600 border-red-600 text-white' : 'bg-white border-gray-200 text-gray-700 hover:border-red-300',
                        ]"
                    >
                        {{ category.name }}
                    </button>
                </div>

                <!-- Produk -->
                <div v-if="items.length" class="mt-4 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 lg:gap-5">
                    <ProductCard v-for="product in items" :key="product.id" :product="product" />
                </div>

                <!-- Kosong -->
                <div v-else class="mt-6 text-center py-12 px-4 bg-white rounded-2xl border border-gray-100">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <Search class="w-10 h-10 text-gray-400" aria-hidden="true" />
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 mb-1">
                        {{ filters.search ? `Tidak ada produk untuk "${filters.search}"` : 'Belum ada produk di kategori ini' }}
                    </h2>
                    <p class="text-sm text-gray-600 mb-6">
                        {{ filters.search ? 'Coba kata lain yang lebih umum, misalnya "spanduk" atau "stiker".' : 'Lihat kategori lain atau semua produk.' }}
                    </p>
                    <button type="button" @click="clearAll" class="h-11 px-6 bg-red-600 text-white rounded-xl font-semibold hover:bg-red-700">
                        Lihat Semua Produk
                    </button>
                </div>

                <!-- Muat lebih banyak: tautan biasa agar halaman berikutnya tetap bisa dirayapi -->
                <div v-if="items.length" class="mt-6 flex flex-col items-center gap-3">
                    <p class="text-sm text-gray-600">Menampilkan {{ items.length }} dari {{ products.total }} produk</p>
                    <a
                        v-if="hasMore"
                        :href="products.next_page_url!"
                        @click.prevent="loadMore"
                        :aria-disabled="isLoadingMore"
                        class="inline-flex items-center justify-center h-11 px-8 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-800 hover:border-red-300 hover:text-red-700"
                    >
                        {{ isLoadingMore ? 'Memuat...' : 'Muat lebih banyak' }}
                    </a>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
