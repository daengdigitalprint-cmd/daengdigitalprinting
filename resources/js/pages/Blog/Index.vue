<template>
  <StoreLayout>
    <SEO 
      :title="seoTitle"
      description="Tips cetak banner, spanduk, stiker, brosur dan desain siap cetak dari Daeng Digital Printing, percetakan di Makassar. Panduan bahan, ukuran dan harga."
      keywords="blog digital printing, tips desain, tutorial cetak, artikel printing makassar"
      :url="canonicalUrl"
      :robots="filters.search ? 'noindex, follow' : undefined"
    />
    
    <!-- Hero Section -->
    <section class="py-12 bg-gray-50">
      <div class="max-w-7xl mx-auto px-6">
        <div class="bg-gradient-to-br from-red-600 via-red-700 to-red-800 rounded-3xl py-16 text-center">
          <div class="mb-8">
            <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm text-white text-sm font-medium rounded-full border border-white/30">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              Digital Printing & Design
            </div>
          </div>
          <h1 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight px-4">
            Blog Tips Cetak &amp; Desain
          </h1>
          <p class="text-xl text-red-100 max-w-3xl mx-auto leading-relaxed">
            Temukan tips, tutorial, dan informasi terbaru seputar digital printing, desain grafis, dan inovasi produk
          </p>
        </div>
      </div>
    </section>



    <!-- Main Content Section -->
    <section class="py-8 md:py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="flex flex-col lg:flex-row gap-4 lg:gap-8">
          <!-- Sidebar -->
          <div class="hidden lg:block lg:w-1/4">
            <!-- Search -->
            <div class="bg-gradient-to-br from-gray-50 to-red-50 rounded-2xl p-6 border border-gray-200 mb-6">
              <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari Artikel
              </h2>
              <form @submit.prevent="searchBlogs" class="space-y-4">
                <div class="relative">
                  <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Cari artikel..."
                    class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200"
                  />
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                </div>
                <button
                  type="submit"
                  class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-3 px-4 rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                >
                  Cari Artikel
                </button>
              </form>
            </div>

            <!-- Categories -->
            <div class="bg-gradient-to-br from-gray-50 to-red-50 rounded-2xl p-6 border border-gray-200">
              <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Kategori
              </h2>
              <div class="space-y-2">
                <Link
                  href="/blog"
                  :class="[
                    'flex items-center px-4 py-3 rounded-xl transition-all duration-200 font-medium',
                    !filters.category 
                      ? 'bg-red-600 text-white shadow-lg' 
                      : 'text-gray-600 hover:bg-white hover:text-red-600'
                  ]"
                >
                  <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 7V9a2 2 0 002 2m0 0V9a2 2 0 00-2-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                  </svg>
                  Semua Kategori
                </Link>
                <Link
                  v-for="category in categories"
                  :key="category.id"
                  :href="`/blog/category/${category.slug}`"
                  :class="[
                    'flex items-center px-4 py-3 rounded-xl transition-all duration-200 font-medium',
                    filters.category == category.id 
                      ? 'bg-red-600 text-white shadow-lg' 
                      : 'text-gray-600 hover:bg-white hover:text-red-600'
                  ]"
                >
                  <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                  </svg>
                  {{ category.name }}
                </Link>
              </div>
            </div>
          </div>

          <!-- Main Content -->
          <div class="w-full lg:w-3/4">
            <!-- Blog Grid -->
            <div v-if="blogs.data && blogs.data.length > 0" class="space-y-4 md:space-y-6">
              <h2 class="sr-only">Artikel terbaru</h2>
              <Link 
                v-for="blog in blogs.data" 
                :key="blog.id"
                :href="`/blog/${blog.slug}`"
                class="block group cursor-pointer bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100"
              >
                <div class="flex flex-col md:flex-row">
                  <div class="md:w-1/3">
                    <div class="h-48 bg-gradient-to-br from-red-500 to-red-600 rounded-l-2xl md:rounded-l-2xl md:rounded-r-none relative">
                      <img loading="lazy" decoding="async" 
                        v-if="blog.featured_image && isValidImageUrl(blog.featured_image)" 
                        :src="getImageUrl(blog.featured_image)" 
                        :data-original-src="blog.featured_image"
                        :alt="blog.title"
                        class="w-full h-full object-cover rounded-l-2xl md:rounded-l-2xl md:rounded-r-none group-hover:scale-110 transition-transform duration-500"
                        @error="handleImageError"
                        @load="handleImageLoad"
                      />
                      <div v-else class="w-full h-full flex items-center justify-center rounded-l-2xl md:rounded-l-2xl md:rounded-r-none bg-gradient-to-br from-red-500 to-red-600">
                        <div class="text-center">
                          <svg class="w-16 h-16 mx-auto mb-2 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                          </svg>
                          <span class="text-white text-2xl font-bold block">{{ blog.title.charAt(0) }}</span>
                          <span class="text-white/80 text-sm block mt-1">No Image</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="md:w-2/3 p-4 md:p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                      <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        {{ blog.formatted_published_at }}
                      </span>
                      <span class="mx-2">•</span>
                      <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ blog.reading_time }}
                      </span>
                      <span v-if="blog.category" class="mx-2">•</span>
                      <span v-if="blog.category" class="inline-flex items-center px-2 py-1 bg-red-100 text-red-700 text-xs font-medium rounded-full">
                        {{ blog.category.name }}
                      </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-red-600 transition-colors">
                      {{ blog.title }}
                    </h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">{{ blog.excerpt }}</p>

                  </div>
                </div>
              </Link>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-20">
              <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-br from-gray-100 to-red-100 rounded-full flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
              <h3 class="text-3xl font-bold text-gray-900 mb-4">Tidak ada artikel ditemukan</h3>
              <p class="text-lg text-gray-500 mb-8 max-w-md mx-auto">
                Coba ubah filter pencarian atau kategori untuk menemukan artikel yang sesuai dengan kebutuhan Anda
              </p>
              <button 
                @click="clearFilters"
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Reset Filter
              </button>
            </div>

            <!-- Pagination -->
            <div v-if="blogs.data && blogs.data.length > 0" class="mt-8 md:mt-12">
              <Pagination :links="blogs.links" />
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="hidden md:block bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 mt-16">
      <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-4 gap-8">
          <!-- Download App -->
          <div>
            <img 
              src="/logo.png" 
              alt="Daeng Digital Printing" 
              class="w-16 h-16 object-contain mb-3"
            />
            <p class="text-sm text-gray-600 leading-tight">
              Solusi digital printing<br>terpercaya untuk kebutuhan<br>cetak Anda
            </p>
          </div>
          
          <!-- My Account -->
          <div>
            <h4 class="text-lg font-semibold mb-4">My Account</h4>
            <ul class="space-y-2">
              <li><Link href="/account" class="text-gray-600 hover:text-gray-800 transition-colors">Detail Akun</Link></li>
              <li><Link href="/orders" class="text-gray-600 hover:text-gray-800 transition-colors">Pesanan saya</Link></li>
            </ul>
          </div>
          
          <!-- Product Categories -->
          <div>
            <h4 class="text-lg font-semibold mb-4">PRODUCT CATEGORIES</h4>
            <ul class="space-y-2">
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Print on Paper</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Kalender</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Large Sticker</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Perlengkapan Bisnis</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Merchandise</Link></li>
            </ul>
          </div>
          
          <!-- Help -->
          <div>
            <h4 class="text-lg font-semibold mb-4">Help</h4>
            <ul class="space-y-2">
              <li><Link href="/about-us" class="text-gray-600 hover:text-gray-800 transition-colors">About Us</Link></li>
              <li><Link href="/how-to-order" class="text-gray-600 hover:text-gray-800 transition-colors">How to Order</Link></li>
              <li><Link href="/shipping-info" class="text-gray-600 hover:text-gray-800 transition-colors">Shipping</Link></li>
              <li><Link href="/faqs" class="text-gray-600 hover:text-gray-800 transition-colors">FAQs</Link></li>
              <li><Link href="/privacy-policy" class="text-gray-600 hover:text-gray-800 transition-colors">Kebijakan Privasi</Link></li>
              <li><Link href="/syarat-ketentuan" class="text-gray-600 hover:text-gray-800 transition-colors">Syarat &amp; Ketentuan</Link></li>
              <li><Link href="/kebijakan-refund" class="text-gray-600 hover:text-gray-800 transition-colors">Kebijakan Refund</Link></li>
            </ul>
          </div>
        </div>
        
        <div class="border-t border-gray-300 mt-8 pt-8">
          <div class="flex items-center justify-between">
            <div>
              <h5 class="font-semibold mb-2">Find Us</h5>
              <p class="text-gray-600 text-sm">Jl. Batua Raya No. 16, Makassar</p>
              <p class="text-gray-600 text-sm">Phone: +62 851 5920 5506</p>
            </div>
            <div class="flex space-x-4">
              <a
                v-if="$page.props.storeWhatsapp"
                :href="`https://wa.me/${$page.props.storeWhatsapp}`"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center h-10 px-4 rounded-full bg-green-600 text-sm font-semibold text-white hover:bg-green-700 transition-colors"
              >
                Chat WhatsApp
              </a>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </StoreLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import Pagination from '@/components/Pagination.vue';

interface Author {
  id: number;
  name: string;
}

interface Category {
  id: number;
  name: string;
  slug: string;
}

interface Blog {
  id: number;
  title: string;
  slug: string;
  excerpt: string;
  featured_image: string | null;
  formatted_published_at: string;
  reading_time: string;
  author: Author;
  category: Category | null;
}

interface PaginationData {
  data: Blog[];
  links: any[];
  current_page?: number;
}

interface Props {
  blogs: PaginationData;
  categories: Category[];
  featuredBlogs: Blog[];
  filters: {
    category?: number;
    search?: string;
  };
}

const props = defineProps<Props>();



const searchQuery = ref(props.filters.search || '');

const searchBlogs = () => {
  router.get('/blog', {
    search: searchQuery.value,
    category: props.filters.category
  }, {
    preserveState: true,
    preserveScroll: true
  });
};

// Halaman 2 dst. punya canonical sendiri agar artikel lama tetap ditemukan Google;
// filter kategori lewat query diarahkan ke halaman kategorinya.
const SITE_URL: string = ((usePage().props as any).ziggy?.url as string | undefined) || (typeof window !== 'undefined' ? window.location.origin : '');
const currentPage = computed(() => props.blogs.current_page || 1);
const canonicalUrl = computed(() => {
  const category = props.categories.find((c) => c.id == props.filters.category);
  if (category) return `${SITE_URL}/blog/category/${category.slug}`;
  return currentPage.value > 1 ? `${SITE_URL}/blog?page=${currentPage.value}` : `${SITE_URL}/blog`;
});
const seoTitle = computed(() =>
  currentPage.value > 1
    ? `Blog Tips Cetak & Desain Makassar - Halaman ${currentPage.value}`
    : 'Blog Tips Cetak & Desain Makassar',
);

const clearFilters = () => {
  searchQuery.value = '';
  router.get('/blog', {}, {
    preserveState: false,
    preserveScroll: false
  });
};

// Image handling functions
const isValidImageUrl = (url: string | null): boolean => {
  if (!url) return false;
  return url.trim() !== '' && url !== 'null' && url !== 'undefined';
};

const getImageUrl = (url: string): string => {
  if (!url) return '';
  
  // If it's already a full URL, return as is
  if (url.startsWith('http://') || url.startsWith('https://')) {
    return url;
  }
  
  // If it's a relative path, prepend the base URL
  if (url.startsWith('/')) {
    return url;
  }
  
  // Check if we're in production/hosting environment
  const isProduction = typeof window !== 'undefined' && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1';
  
  if (isProduction) {
    // For hosting, try different storage paths based on common hosting configurations
    const possiblePaths = [
      `/storage/${url}`,
      `/public/storage/${url}`,
      `/${url}`,
      `/images/${url}`,
      `/uploads/${url}`,
      `/blog-images/${url}`,
      `/storage/blog-images/${url}`,
      `/public/storage/blog-images/${url}`
    ];
    
    // Return the most likely path first, let error handler try alternatives
    return possiblePaths[0];
  } else {
    // For local development
    return `/storage/${url}`;
  }
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  const originalSrc = img.getAttribute('data-original-src');
  
  // Try alternative paths if this is the first attempt
  if (!img.hasAttribute('data-fallback-attempted')) {
    img.setAttribute('data-fallback-attempted', 'true');
    
    if (originalSrc) {
      const alternativePaths = [
        `/public/storage/${originalSrc}`,
        `/${originalSrc}`,
        `/images/${originalSrc}`,
        `/uploads/${originalSrc}`,
        `/blog-images/${originalSrc}`
      ];
      
      // Try the first alternative path
      img.src = alternativePaths[0];
      return;
    }
  }
  
  // If all attempts failed, hide the image
  img.style.display = 'none';
};

const handleImageLoad = (event: Event) => {
  const img = event.target as HTMLImageElement;
  img.style.display = 'block';
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>
