<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ProductCard from '@/components/ProductCard.vue';
import { Search, X, Grid, List } from 'lucide-vue-next';
import { Listbox, ListboxButton, ListboxOptions, ListboxOption } from '@headlessui/vue';

interface Product {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: number;
    image: string;
    stock: number;
    category: {
        id: number;
        name: string;
    };
}

interface Category {
    id: number;
    name: string;
}

interface Props {
    products: {
        data: Product[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    categories: Category[];
    filters: {
        search?: string;
        category?: string;
    };
}

const props = defineProps<Props>();

const selectedCategory = ref(props.filters.category || '');
const viewMode = ref<'grid' | 'list'>('grid');

const updateFilters = () => {
    router.get('/products', {
        category: selectedCategory.value,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const clearFilters = () => {
    selectedCategory.value = '';
    updateFilters();
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);
};
</script>

<template>
    <StoreLayout>
        <SEO 
            title="Produk" 
            description="Jelajahi katalog produk cetak berkualitas di Daeng Digital Printing Makassar. Spanduk, banner, brosur, stiker, dan media promosi lainnya dengan harga terjangkau."
            keywords="produk cetak makassar, katalog printing, spanduk, banner, brosur, stiker"
        />
        
        <!-- Desktop Layout -->
        <div class="hidden lg:block">
            <!-- Desktop Header -->
            <div class="bg-white border-b border-gray-200 py-6">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Produk</h1>
                            <p class="text-gray-600 mt-1">Temukan produk berkualitas dengan harga terbaik</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- View Mode Toggle -->
                            <div class="flex items-center bg-gray-100 rounded-lg p-1">
                                <button
                                    @click="viewMode = 'grid'"
                                    :class="[
                                        viewMode === 'grid' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500',
                                        'p-2 rounded-md transition-colors'
                                    ]"
                                >
                                    <Grid class="w-4 h-4" />
                                </button>
                                <button
                                    @click="viewMode = 'list'"
                                    :class="[
                                        viewMode === 'list' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500',
                                        'p-2 rounded-md transition-colors'
                                    ]"
                                >
                                    <List class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Content -->
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex gap-8">
                    <!-- Desktop Sidebar Filters -->
                    <div class="w-64 flex-shrink-0">
                        <div class="bg-white rounded-lg border border-gray-200 p-6 sticky top-24">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Filter</h3>
                            
                            <!-- Category Filter -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                                <Listbox v-model="selectedCategory" @update:model-value="updateFilters">
                                    <div class="relative">
                                        <ListboxButton class="relative w-full text-left bg-white border border-gray-300 rounded-lg py-2 px-3 focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                                            <span class="block truncate">
                                                {{ selectedCategory ? categories.find(c => c.id.toString() === selectedCategory)?.name : 'Semua Kategori' }}
                                            </span>
                                            <span class="absolute inset-y-0 right-0 flex items-center pr-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </span>
                                        </ListboxButton>
                                        <ListboxOptions class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-auto">
                                            <ListboxOption value="" class="cursor-pointer select-none relative py-2 px-3 hover:bg-gray-100 text-sm">
                                                Semua Kategori
                                            </ListboxOption>
                                            <ListboxOption 
                                                v-for="category in categories" 
                                                :key="category.id" 
                                                :value="category.id.toString()"
                                                class="cursor-pointer select-none relative py-2 px-3 hover:bg-gray-100 text-sm"
                                            >
                                                {{ category.name }}
                                            </ListboxOption>
                                        </ListboxOptions>
                                    </div>
                                </Listbox>
                            </div>

                            <!-- Clear Filters -->
                            <button 
                                v-if="selectedCategory"
                                @click="clearFilters"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors flex items-center justify-center text-sm"
                            >
                                <X class="w-4 h-4 mr-2" />
                                Bersihkan Filter
                            </button>
                        </div>
                    </div>

                    <!-- Desktop Main Content -->
                    <div class="flex-1">
                        <!-- Results Info -->
                        <div class="mb-6 flex items-center justify-between">
                            <p class="text-gray-600">
                                Menampilkan {{ products.data.length }} dari {{ products.total }} produk
                            </p>
                            <div class="text-sm text-gray-500">
                                Halaman {{ products.current_page }} dari {{ products.last_page }}
                            </div>
                        </div>

                        <!-- Products Grid/List -->
                        <div v-if="products.data.length > 0" class="mb-8">
                            <!-- Grid View -->
                            <div v-if="viewMode === 'grid'" class="grid grid-cols-4 gap-6">
                                <ProductCard 
                                    v-for="product in products.data" 
                                    :key="product.id" 
                                    :product="product" 
                                />
                            </div>
                            
                            <!-- List View -->
                            <div v-else class="space-y-4">
                                <div 
                                    v-for="product in products.data" 
                                    :key="product.id"
                                    class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-shadow"
                                >
                                    <div class="flex items-center space-x-4">
                                        <div class="w-20 h-20 flex-shrink-0">
                                            <img loading="lazy" decoding="async" 
                                                :src="product.image" 
                                                :alt="product.name"
                                                class="w-full h-full object-cover rounded-lg"
                                            />
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-lg font-medium text-gray-900 truncate">{{ product.name }}</h3>
                                            <p class="text-sm text-gray-500 mt-1">{{ product.category.name }}</p>
                                            <p class="text-red-600 font-bold text-lg mt-2">{{ formatPrice(product.price) }}</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <Link 
                                                :href="`/products/${product.slug}`"
                                                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors text-sm font-medium"
                                            >
                                                Lihat Detail
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div v-else class="text-center py-16">
                            <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <Search class="w-16 h-16 text-gray-400" />
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-900 mb-3">Tidak ada produk ditemukan</h3>
                            <p class="text-gray-600 mb-8 text-lg">Coba ubah filter kategori Anda</p>
                            <button 
                                @click="clearFilters"
                                class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition-colors font-medium"
                            >
                                Bersihkan Filter
                            </button>
                        </div>

                        <!-- Pagination -->
                        <div v-if="products.last_page > 1" class="flex items-center justify-center space-x-3">
                            <Link 
                                v-if="products.current_page > 1"
                                :href="`/products?page=${products.current_page - 1}&category=${selectedCategory}`"
                                class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-medium"
                            >
                                Sebelumnya
                            </Link>
                            
                            <span class="px-6 py-3 text-gray-600 font-medium">
                                {{ products.current_page }} dari {{ products.last_page }}
                            </span>
                            
                            <Link 
                                v-if="products.current_page < products.last_page"
                                :href="`/products?page=${products.current_page + 1}&category=${selectedCategory}`"
                                class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors font-medium"
                            >
                                Selanjutnya
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Layout (Existing) -->
        <div class="lg:hidden">
            <!-- Header -->
                            <div class="bg-red-700 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h1 class="text-white font-bold text-lg">Produk</h1>
                        <p class="text-white text-sm opacity-90">Temukan produk berkualitas dengan harga terbaik</p>
                    </div>
                </div>
            </div>

            <div class="px-4 py-6">
                <!-- Filter -->
                <div class="mb-6">
                    <div class="flex flex-col space-y-4">
                        <!-- Category Filter -->
                        <div>
                            <Listbox v-model="selectedCategory" @update:model-value="updateFilters">
                                <div class="relative">
                                    <ListboxButton class="relative w-full text-left bg-white border border-gray-300 rounded-lg py-3 px-4 focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                        <span class="block truncate">
                                            {{ selectedCategory ? categories.find(c => c.id.toString() === selectedCategory)?.name : 'Semua Kategori' }}
                                        </span>
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-2">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </span>
                                    </ListboxButton>
                                    <ListboxOptions class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-auto">
                                        <ListboxOption value="" class="cursor-pointer select-none relative py-2 px-4 hover:bg-gray-100">
                                            Semua Kategori
                                        </ListboxOption>
                                        <ListboxOption 
                                            v-for="category in categories" 
                                            :key="category.id" 
                                            :value="category.id.toString()"
                                            class="cursor-pointer select-none relative py-2 px-4 hover:bg-gray-100"
                                        >
                                            {{ category.name }}
                                        </ListboxOption>
                                    </ListboxOptions>
                                </div>
                            </Listbox>
                        </div>

                        <!-- Clear Filters -->
                        <button 
                            v-if="selectedCategory"
                            @click="clearFilters"
                            class="px-4 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors flex items-center justify-center"
                        >
                            <X class="w-4 h-4 mr-2" />
                            Bersihkan Filter
                        </button>
                    </div>
                </div>

                <!-- Results Info -->
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-gray-600">
                        Menampilkan {{ products.data.length }} dari {{ products.total }} produk
                    </p>
                    <div class="text-sm text-gray-500">
                        Halaman {{ products.current_page }} dari {{ products.last_page }}
                    </div>
                </div>

                <!-- Products Grid -->
                <div v-if="products.data.length > 0" class="grid grid-cols-2 gap-4 mb-6">
                    <ProductCard 
                        v-for="product in products.data" 
                        :key="product.id" 
                        :product="product" 
                    />
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <Search class="w-12 h-12 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada produk ditemukan</h3>
                    <p class="text-gray-600 mb-6">Coba ubah filter kategori Anda</p>
                    <button 
                        @click="clearFilters"
                                                    class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition-colors"
                    >
                        Bersihkan Filter
                    </button>
                </div>

                <!-- Pagination -->
                <div v-if="products.last_page > 1" class="flex items-center justify-center space-x-2">
                    <Link 
                        v-if="products.current_page > 1"
                        :href="`/products?page=${products.current_page - 1}&category=${selectedCategory}`"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        Sebelumnya
                    </Link>
                    
                    <span class="px-4 py-2 text-gray-600">
                        {{ products.current_page }} dari {{ products.last_page }}
                    </span>
                    
                    <Link 
                        v-if="products.current_page < products.last_page"
                        :href="`/products?page=${products.current_page + 1}&category=${selectedCategory}`"
                        class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        Selanjutnya
                    </Link>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
