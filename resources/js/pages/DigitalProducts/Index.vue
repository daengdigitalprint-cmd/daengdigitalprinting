<template>
  <StoreLayout>
    <SEO 
      title="Produk Digital"
      description="Temukan produk digital berkualitas untuk kebutuhan desain dan bisnis Anda. Download template, mockup, dan file desain dari Daeng Digital Printing."
      keywords="produk digital, template desain, download file, digital printing makassar"
      url="https://daengdigitalprinting.com/digital-products"
    />
    <div class="container mx-auto px-4 py-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Produk Digital</h1>
        <p class="text-gray-600">Temukan produk digital berkualitas untuk kebutuhan Anda</p>
      </div>

      <!-- Search and Filter -->
      <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Cari produk digital..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            @input="handleSearch"
          />
        </div>
        <div class="sm:w-48">
          <select
            v-model="selectedCategory"
            @change="handleCategoryChange"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          >
            <option value="">Semua Kategori</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>
      </div>

      <!-- Products Grid -->
      <div v-if="products.data.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div
          v-for="product in products.data"
          :key="product.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300"
        >
          <Link :href="route('digital-products.show', product.slug)">
            <div class="aspect-square bg-gray-200">
              <img loading="lazy" decoding="async"
                v-if="product.image"
                :src="product.image"
                :alt="product.name"
                class="w-full h-full object-cover"
              />
              <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
                <FileText class="w-12 h-12 text-gray-400" />
              </div>
            </div>
          </Link>
          
          <div class="p-4">
            <Link :href="route('digital-products.show', product.slug)">
              <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ product.name }}</h3>
            </Link>
            
            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ product.description }}</p>
            
            <div class="flex items-center justify-between mb-3">
              <div class="flex items-center space-x-2">
                <span class="text-lg font-bold text-blue-600">
                  Rp {{ formatPrice(product.price) }}
                </span>
                <span v-if="product.original_price && product.original_price > product.price" class="text-sm text-gray-500 line-through">
                  Rp {{ formatPrice(product.original_price) }}
                </span>
              </div>
            </div>
            
            <div class="flex items-center justify-between text-sm text-gray-500">
              <span>{{ product.category.name }}</span>
              <span v-if="product.digital_file_size">{{ product.digital_file_size }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <FileText class="w-16 h-16 text-gray-400 mx-auto mb-4" />
        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada produk digital</h3>
        <p class="text-gray-600">Belum ada produk digital yang tersedia saat ini.</p>
      </div>

      <!-- Pagination -->
      <div v-if="products.data.length > 0" class="mt-8 flex justify-center">
        <nav class="flex items-center space-x-2">
          <template v-for="(link, index) in products.links" :key="index">
            <Link
              v-if="link.url"
              :href="link.url"
              :class="[
                'px-3 py-2 text-sm rounded-md',
                link.active
                  ? 'bg-blue-600 text-white'
                  : 'text-gray-700 hover:bg-gray-100'
              ]"
              v-html="link.label"
            />
            <span
              v-else
              :class="[
                'px-3 py-2 text-sm text-gray-400 cursor-not-allowed',
                link.active ? 'bg-blue-600 text-white' : ''
              ]"
              v-html="link.label"
            />
          </template>
        </nav>
      </div>
    </div>
  </StoreLayout>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import { FileText } from 'lucide-vue-next';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { formatPrice } from '@/lib/utils';

interface Product {
  id: number;
  name: string;
  slug: string;
  description: string;
  price: number;
  original_price?: number;
  image?: string;
  digital_file_name?: string;
  digital_file_size?: string;
  digital_instructions?: string;
  category: {
    id: number;
    name: string;
  };
}

interface PaginatedData {
  data: Product[];
  links: any[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

interface Props {
  products: PaginatedData;
  filters: {
    search?: string;
    category?: string;
  };
  categories: Array<{
    id: number;
    name: string;
  }>;
}

const props = defineProps<Props>();

const search = ref(props.filters.search || '');
const selectedCategory = ref(props.filters.category || '');

const handleSearch = () => {
  router.get(route('digital-products.index'), {
    search: search.value,
    category: selectedCategory.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  });
};

const handleCategoryChange = () => {
  router.get(route('digital-products.index'), {
    search: search.value,
    category: selectedCategory.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  });
};



// Debounce search
let searchTimeout: number;
watch(search, () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    handleSearch();
  }, 300);
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  line-clamp: 2;
  overflow: hidden;
}
</style> 
