<template>
  <StoreLayout>
    <SEO
      :title="`Artikel ${category.name} - Tips Cetak di Makassar`"
      :description="category.description || `Kumpulan artikel dan tips seputar ${category.name} dari Daeng Digital Printing, percetakan di Makassar.`"
      :robots="blogs.data && blogs.data.length ? undefined : 'noindex, follow'"
    />
    
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-gray-100 to-gray-200 py-16">
      <div class="max-w-7xl mx-auto px-6 text-center">
        <div class="mb-6">
          <Link 
            href="/blog"
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors"
          >
            ← Kembali ke Blog
          </Link>
        </div>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ category.name }}</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
          {{ category.description || `Artikel-artikel seputar ${category.name}` }}
        </p>
      </div>
    </section>

    <!-- Blog Grid -->
    <section class="py-12 bg-gray-50">
      <div class="max-w-7xl mx-auto px-6">
        <div v-if="blogs.data && blogs.data.length > 0">
          <!-- Blog Count -->
          <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">
              {{ blogs.data.length }} Artikel dalam {{ category.name }}
            </h2>
            <p class="text-gray-600">Temukan artikel terbaik seputar {{ category.name }}</p>
          </div>

          <!-- Blog Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div 
              v-for="blog in blogs.data" 
              :key="blog.id"
              class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300"
            >
              <div class="aspect-video bg-gray-200 overflow-hidden">
                <img 
                  v-if="blog.featured_image" 
                  :src="blog.featured_image" 
                  :alt="blog.title"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                />
                <div v-else class="w-full h-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                  <span class="text-white text-2xl font-bold">{{ blog.title.charAt(0) }}</span>
                </div>
              </div>
              <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3">
                  <span>{{ blog.formatted_published_at }}</span>
                  <span class="mx-2">•</span>
                  <span>{{ blog.reading_time }}</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                  {{ blog.title }}
                </h3>
                <p class="text-gray-600 mb-4 line-clamp-3">{{ blog.excerpt }}</p>
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                      <span class="text-sm font-bold text-gray-600">{{ blog.author.name.charAt(0) }}</span>
                    </div>
                    <span class="text-sm text-gray-700">{{ blog.author.name }}</span>
                  </div>
                  <Link 
                    :href="`/blog/${blog.slug}`"
                    class="text-blue-600 hover:text-blue-700 font-medium text-sm"
                  >
                    Baca Selengkapnya →
                  </Link>
                </div>
              </div>
            </div>
          </div>

          <!-- Pagination -->
          <div class="mt-12">
            <Pagination :links="blogs.links" />
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-16">
          <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
          <h3 class="text-2xl font-medium text-gray-900 mb-4">Belum ada artikel</h3>
          <p class="text-lg text-gray-500 mb-8">
            Kategori {{ category.name }} belum memiliki artikel. Cek kategori lain atau kembali ke halaman utama blog.
          </p>
          <Link 
            href="/blog"
            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors"
          >
            Lihat Semua Artikel
          </Link>
        </div>
      </div>
    </section>
  </StoreLayout>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import Pagination from '@/components/Pagination.vue';

interface Author {
  id: number;
  name: string;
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
}

interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
}

interface PaginationData {
  data: Blog[];
  links: any[];
}

interface Props {
  category: Category;
  blogs: PaginationData;
}

defineProps<Props>();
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
</style>
