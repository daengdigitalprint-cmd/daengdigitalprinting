<script setup lang="ts">
import { ref, watch, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import { FileText, Search, ChevronLeft, ChevronRight } from 'lucide-vue-next';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { formatPrice } from '@/lib/utils';

interface Product {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: number;
    original_price?: number | null;
    image?: string | null;
    digital_file_size?: string | null;
    category: { id: number; name: string } | null;
}

interface Props {
    products: {
        data: Product[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    filters: { search?: string; category?: string };
    categories: Array<{ id: number; name: string }>;
}

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
});

const search = ref(props.filters.search || '');
const selectedCategory = ref(props.filters.category || '');

// Satu permintaan per perubahan (pencarian ditunda 350 ms setelah berhenti mengetik)
const applyFilters = () => {
    const params: Record<string, string> = {};
    if (search.value.trim()) params.search = search.value.trim();
    if (selectedCategory.value) params.category = selectedCategory.value;
    router.get('/digital-products', params, { preserveState: true, preserveScroll: true, replace: true });
};

let searchTimeout: ReturnType<typeof setTimeout> | undefined;
watch(search, () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(applyFilters, 350);
});
watch(selectedCategory, applyFilters);
onUnmounted(() => clearTimeout(searchTimeout));

const resetFilters = () => {
    search.value = '';
    selectedCategory.value = '';
};
</script>

<template>
    <StoreLayout>
        <SEO
            title="Produk Digital"
            description="Template, mockup, dan file desain siap unduh dari Daeng Digital Printing."
        />

        <div class="min-h-screen bg-gray-50/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
                <div class="mb-6">
                    <h1 class="text-2xl sm:text-3xl font-black text-gray-900">Produk Digital</h1>
                    <p class="text-gray-600 mt-1">Template dan file desain siap unduh setelah pembayaran diterima.</p>
                </div>

                <!-- Cari & filter -->
                <div class="mb-6 flex flex-col sm:flex-row gap-3" role="search">
                    <div class="relative flex-1">
                        <label for="digital-search" class="sr-only">Cari produk digital</label>
                        <Search class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" />
                        <input
                            id="digital-search"
                            v-model="search"
                            type="search"
                            maxlength="100"
                            placeholder="Cari produk digital..."
                            class="w-full h-12 pl-10 pr-4 border border-gray-200 rounded-xl bg-white text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        />
                    </div>
                    <div v-if="categories.length" class="sm:w-56">
                        <label for="digital-category" class="sr-only">Kategori</label>
                        <select
                            id="digital-category"
                            v-model="selectedCategory"
                            class="w-full h-12 px-4 border border-gray-200 rounded-xl bg-white text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        >
                            <option value="">Semua Kategori</option>
                            <option v-for="category in categories" :key="category.id" :value="String(category.id)">
                                {{ category.name }}
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Daftar -->
                <ul v-if="products.data.length" class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-6">
                    <li v-for="product in products.data" :key="product.id" class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                        <Link :href="`/digital-products/${product.slug}`" class="block h-full">
                            <div class="aspect-square bg-gray-50">
                                <img
                                    v-if="product.image"
                                    :src="product.image"
                                    :alt="product.name"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full h-full object-cover"
                                />
                                <div v-else class="w-full h-full flex items-center justify-center">
                                    <FileText class="w-12 h-12 text-gray-300" aria-hidden="true" />
                                </div>
                            </div>
                            <div class="p-3 sm:p-4">
                                <h2 class="text-sm sm:text-base font-bold text-gray-900 line-clamp-2">{{ product.name }}</h2>
                                <p v-if="product.description" class="hidden sm:block text-sm text-gray-500 mt-1 line-clamp-2">{{ product.description }}</p>
                                <div class="mt-2 flex flex-wrap items-baseline gap-x-2">
                                    <span class="text-base sm:text-lg font-black text-red-700">{{ formatPrice(product.price) }}</span>
                                    <span v-if="product.original_price && product.original_price > product.price" class="text-xs sm:text-sm text-gray-400 line-through">
                                        {{ formatPrice(product.original_price) }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-gray-500 truncate">
                                    {{ [product.category?.name, product.digital_file_size].filter(Boolean).join(' · ') }}
                                </p>
                            </div>
                        </Link>
                    </li>
                </ul>

                <!-- Kosong -->
                <div v-else class="bg-white rounded-2xl border border-gray-100 text-center py-12 px-4">
                    <FileText class="w-14 h-14 text-gray-300 mx-auto mb-3" aria-hidden="true" />
                    <template v-if="filters.search || filters.category">
                        <p class="font-semibold text-gray-900">Produk digital tidak ditemukan</p>
                        <p class="text-sm text-gray-500 mt-1">Coba kata kunci atau kategori lain.</p>
                        <button type="button" class="mt-4 inline-flex items-center h-10 px-4 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50" @click="resetFilters">
                            Hapus filter
                        </button>
                    </template>
                    <template v-else>
                        <p class="font-semibold text-gray-900">Belum ada produk digital</p>
                        <p class="text-sm text-gray-500 mt-1">Produk digital akan tampil di sini setelah tersedia.</p>
                        <Link href="/products" class="mt-4 inline-flex items-center h-10 px-4 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800">Lihat Produk Cetak</Link>
                    </template>
                </div>

                <!-- Halaman -->
                <nav v-if="products.last_page > 1" aria-label="Halaman" class="mt-8 flex items-center justify-between gap-3">
                    <Link
                        v-if="products.prev_page_url"
                        :href="products.prev_page_url"
                        class="inline-flex items-center gap-1 px-4 h-10 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        <ChevronLeft class="w-4 h-4" aria-hidden="true" /> Sebelumnya
                    </Link>
                    <span v-else></span>
                    <span class="text-sm text-gray-500">Halaman {{ products.current_page }} dari {{ products.last_page }}</span>
                    <Link
                        v-if="products.next_page_url"
                        :href="products.next_page_url"
                        class="inline-flex items-center gap-1 px-4 h-10 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Berikutnya <ChevronRight class="w-4 h-4" aria-hidden="true" />
                    </Link>
                    <span v-else></span>
                </nav>
            </div>
        </div>
    </StoreLayout>
</template>
