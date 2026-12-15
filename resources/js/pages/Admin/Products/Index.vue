<template>
    <AdminLayout page-title="Manajemen Produk">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Produk</h1>
                <p class="text-sm text-gray-600">Kelola semua produk toko</p>
            </div>
            <Link 
                href="/admin/products/create"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center"
            >
                <Plus class="w-4 h-4 mr-2" />
                Tambah Produk
            </Link>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Produk</label>
                    <input 
                        v-model="searchQuery"
                        type="text" 
                        placeholder="Nama produk..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select 
                        v-model="selectedCategory"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">Semua Kategori</option>
                        <option v-for="category in props.categories" :key="category.id" :value="category.name">
                            {{ category.name }}
                        </option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select 
                        v-model="selectedStatus"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                    <select 
                        v-model="selectedStock"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">Semua Stok</option>
                        <option value="in_stock">Tersedia (>10)</option>
                        <option value="low_stock">Stok Menipis (1-10)</option>
                        <option value="out_of_stock">Habis (0)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk Pilihan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Dibuat</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="product in filteredProducts" :key="product.id">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-12">
                                        <img 
                                            :src="product.image || '/images/placeholder-product.svg'" 
                                            :alt="product.name"
                                            class="h-12 w-12 rounded-lg object-cover"
                                        >
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ product.name }}</div>
                                        <div class="text-sm text-gray-500">
                                            {{ product.images ? product.images.length : 0 }} gambar
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ product.category }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ formatPrice(product.price || 0) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="getStockClass(product.stock)" class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                                    {{ product.stock || 0 }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="getStatusClass(product.status)" class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                                    {{ getStatusText(product.status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span v-if="product.is_featured" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    Produk Pilihan
                                </span>
                                <span v-else class="text-gray-400">-</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ formatDate(product.created_at) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <Link 
                                        :href="`/admin/products/${product.id}/edit`"
                                        class="text-green-600 hover:text-green-900"
                                    >
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <button 
                                        @click="deleteProduct(product.id)"
                                        class="text-red-600 hover:text-red-900"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="props.products.last_page > 1" class="bg-white rounded-lg shadow px-6 py-4 mt-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center text-sm text-gray-700">
                    <span>
                        Menampilkan {{ props.products.from }} sampai {{ props.products.to }} dari {{ props.products.total }} produk
                    </span>
                </div>
                
                <div class="flex items-center space-x-2">
                    <!-- Previous Page -->
                    <Link
                        v-if="props.products.prev_page_url"
                        :href="props.products.prev_page_url"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700"
                    >
                        Sebelumnya
                    </Link>
                    <span v-else class="px-3 py-2 text-sm font-medium text-gray-300 bg-gray-100 border border-gray-200 rounded-md cursor-not-allowed">
                        Sebelumnya
                    </span>

                    <!-- Page Numbers -->
                    <div class="flex items-center space-x-1">
                        <Link
                            v-for="link in props.products.links"
                            :key="link.label"
                            :href="link.url || '#'"
                            v-show="link.url && !link.label.includes('Previous') && !link.label.includes('Next')"
                            :class="[
                                'px-3 py-2 text-sm font-medium rounded-md',
                                link.active
                                    ? 'bg-green-600 text-white border border-green-600'
                                    : 'text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700'
                            ]"
                        >
                            {{ link.label }}
                        </Link>
                    </div>

                    <!-- Next Page -->
                    <Link
                        v-if="props.products.next_page_url"
                        :href="props.products.next_page_url"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700"
                    >
                        Selanjutnya
                    </Link>
                    <span v-else class="px-3 py-2 text-sm font-medium text-gray-300 bg-gray-100 border border-gray-200 rounded-md cursor-not-allowed">
                        Selanjutnya
                    </span>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { alertConfirm } from '@/lib/sweetalert';
import { Plus, Edit, Trash2 } from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    price: number | null;
    originalPrice: number | null;
    stock: number | null;
    status: string | null;
    category: string | null;
    image: string | null;
    images: string[] | null;
    is_featured?: boolean;
    created_at: string | null;
}

interface PaginationData {
    current_page: number;
    data: Product[];
    first_page_url: string;
    from: number;
    last_page: number;
    last_page_url: string;
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string | null;
    to: number;
    total: number;
}

interface Props {
    products: PaginationData;
    categories: Array<{id: number; name: string}>;
    filters: {
        search?: string;
        category?: string;
        status?: string;
        stock?: string;
    };
}

const props = defineProps<Props>();

const searchQuery = ref(props.filters.search || '');
const selectedCategory = ref(props.filters.category || '');
const selectedStatus = ref(props.filters.status || '');
const selectedStock = ref(props.filters.stock || '');

// Remove frontend filtering since it's now handled by backend
const filteredProducts = computed(() => {
    return props.products.data;
});

// Function to apply filters
const applyFilters = () => {
    try {
        const params = new URLSearchParams();
        
        if (searchQuery.value) params.append('search', searchQuery.value);
        if (selectedCategory.value) params.append('category', selectedCategory.value);
        if (selectedStatus.value) params.append('status', selectedStatus.value);
        if (selectedStock.value) params.append('stock', selectedStock.value);
        
        router.visit('/admin/products' + (params.toString() ? `?${params.toString()}` : ''));
    } catch (error) {
        console.error('Error applying filters:', error);
    }
};

// Watch for filter changes and apply them
watch([selectedCategory, selectedStatus, selectedStock], () => {
    applyFilters();
}, { deep: true });

// Debounced search
let searchTimeout: number;
watch(searchQuery, (newValue) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500); // 500ms delay
});

const getStockClass = (stock: number | null) => {
    const stockValue = stock || 0;
    if (stockValue === 0) return 'bg-red-100 text-red-800';
    if (stockValue <= 10) return 'bg-yellow-100 text-yellow-800';
    return 'bg-green-100 text-green-800';
};

const getStatusClass = (status: string | null) => {
    return status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
};

const getStatusText = (status: string | null) => {
    return status === 'active' ? 'Aktif' : 'Tidak Aktif';
};

const formatDate = (date: string | null) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID');
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const deleteProduct = (id: number) => {
    alertConfirm('Hapus Produk', 'Apakah Anda yakin ingin menghapus produk ini?').then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/products/${id}`);
        }
    });
};
</script> 
