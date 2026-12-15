<template>
  <Head title="Produk Digital - Admin" />
  
  <AdminLayout>
    <div class="p-6">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Produk Digital</h1>
          <p class="text-gray-600">Kelola produk digital Anda</p>
        </div>
        <Link
          :href="route('admin.digital-products.create')"
          class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Produk Digital
        </Link>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
            <input
              v-model="filters.search"
              type="text"
              placeholder="Cari produk..."
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
              @input="handleSearch"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
            <select
              v-model="filters.category"
              @change="handleFilter"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Semua Kategori</option>
              <option v-for="category in categories" :key="category.id" :value="category.name">
                {{ category.name }}
              </option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select
              v-model="filters.status"
              @change="handleFilter"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Semua Status</option>
              <option value="active">Aktif</option>
              <option value="inactive">Tidak Aktif</option>
            </select>
          </div>
          <div class="flex items-end">
            <button
              @click="clearFilters"
              class="w-full px-4 py-2 text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 transition-colors"
            >
              Reset Filter
            </button>
          </div>
        </div>
      </div>

      <!-- Products Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Produk
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Kategori
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Harga
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  File
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Dibuat
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Aksi
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <img
                        v-if="product.image"
                        :src="product.image"
                        :alt="product.name"
                        class="h-10 w-10 rounded-lg object-cover"
                      />
                      <div v-else class="h-10 w-10 bg-gray-200 rounded-lg flex items-center justify-center">
                        <FileText class="w-5 h-5 text-gray-400" />
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ product.name }}</div>
                      <div class="text-sm text-gray-500">{{ product.digital_file_name }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ product.category }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">Rp {{ formatPrice(product.price) }}</div>
                  <div v-if="product.originalPrice > product.price" class="text-sm text-gray-500 line-through">
                    Rp {{ formatPrice(product.originalPrice) }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  <div>{{ product.digital_file_size }}</div>
                  <div v-if="product.digital_download_limit" class="text-xs text-gray-500">
                    Limit: {{ product.digital_download_limit }}x
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span
                    :class="[
                      'inline-flex px-2 py-1 text-xs font-semibold rounded-full',
                      product.status === 'active'
                        ? 'bg-green-100 text-green-800'
                        : 'bg-red-100 text-red-800'
                    ]"
                  >
                    {{ product.status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(product.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <div class="flex items-center justify-end space-x-2">
                    <Link
                      :href="route('admin.digital-products.edit', product.id)"
                      class="text-blue-600 hover:text-blue-900"
                    >
                      Edit
                    </Link>
                    <Link
                      :href="route('admin.digital-products.download-stats', product.id)"
                      class="text-green-600 hover:text-green-900"
                    >
                      Statistik
                    </Link>
                    <button
                      @click="deleteProduct(product.id)"
                      class="text-red-600 hover:text-red-900"
                    >
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="products.links.length > 3" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
          <!-- Pagination component will be added later -->
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Plus, FileText } from 'lucide-vue-next';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { formatPrice } from '@/lib/utils';
import { alertConfirm } from '@/lib/sweetalert';

interface Product {
  id: number;
  name: string;
  price: number;
  originalPrice: number;
  status: string;
  category: string;
  image?: string;
  digital_file_name?: string;
  digital_file_size?: string;
  digital_download_limit?: number;
  created_at: string;
}

interface PaginatedData {
  data: Product[];
  links: any[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

interface Category {
  id: number;
  name: string;
}

interface Props {
  products: PaginatedData;
  categories: Category[];
  filters: {
    search?: string;
    category?: string;
    status?: string;
  };
}

const props = defineProps<Props>();

const filters = ref({
  search: props.filters.search || '',
  category: props.filters.category || '',
  status: props.filters.status || '',
});

const handleSearch = () => {
  router.get(route('admin.digital-products.index'), filters.value, {
    preserveState: true,
    preserveScroll: true,
  });
};

const handleFilter = () => {
  router.get(route('admin.digital-products.index'), filters.value, {
    preserveState: true,
    preserveScroll: true,
  });
};

const clearFilters = () => {
  filters.value = {
    search: '',
    category: '',
    status: '',
  };
  router.get(route('admin.digital-products.index'), {}, {
    preserveState: true,
    preserveScroll: true,
  });
};

const deleteProduct = (productId: number) => {
  alertConfirm('Hapus Produk Digital', 'Apakah Anda yakin ingin menghapus produk ini?').then((result) => {
    if (result.isConfirmed) {
      router.delete(route('admin.digital-products.destroy', productId));
    }
  });
};



const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  });
};

// Debounce search
let searchTimeout: number;
watch(() => filters.value.search, () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    handleSearch();
  }, 300);
});
</script>
