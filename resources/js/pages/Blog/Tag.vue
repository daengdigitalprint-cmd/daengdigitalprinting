<template>
  <StoreLayout>
    <SEO 
      :title="`Tag: ${tag} - Blog Daeng Digital Printing`"
      :description="`Artikel bertag ${tag} dari Daeng Digital Printing. Tips, tutorial, dan informasi seputar digital printing.`"
      :url="`https://daengdigitalprinting.com/blog/tag/${tag}`"
    />
    
    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-3">
      <div class="max-w-6xl mx-auto px-6">
        <nav class="flex items-center space-x-2 text-sm text-gray-600">
          <Link href="/" class="hover:text-red-600">Beranda</Link>
          <span>›</span>
          <Link href="/blog" class="hover:text-red-600">Blog</Link>
          <span>›</span>
          <span class="text-gray-900">Tag: {{ tag }}</span>
        </nav>
      </div>
    </section>

    <!-- Header -->
    <section class="bg-white py-8">
      <div class="max-w-6xl mx-auto px-6">
        <div class="text-center">
          <h1 class="text-3xl font-bold text-gray-900 mb-4">
            Artikel dengan Tag: <span class="text-red-600">{{ tag }}</span>
          </h1>
          <p class="text-gray-600">
            Menampilkan {{ blogs.total }} artikel dengan tag "{{ tag }}"
          </p>
        </div>
      </div>
    </section>

    <!-- Blog Grid -->
    <section class="py-8 bg-gray-50">
      <div class="max-w-6xl mx-auto px-6">
        <div v-if="blogs.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <article 
            v-for="blog in blogs.data" 
            :key="blog.id"
            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
          >
            <div class="aspect-video bg-gray-200 overflow-hidden">
              <img 
                v-if="blog.featured_image" 
                :src="blog.featured_image" 
                :alt="blog.title"
                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
              />
              <div v-else class="w-full h-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center">
                <span class="text-white text-2xl font-bold">{{ blog.title.charAt(0) }}</span>
              </div>
            </div>
            
            <div class="p-6">
              <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs font-medium">
                  {{ blog.category?.name || 'Uncategorized' }}
                </span>
                <span>{{ blog.formatted_published_at }}</span>
              </div>
              
              <h2 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">
                {{ blog.title }}
              </h2>
              
              <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                {{ blog.excerpt }}
              </p>
              
              <div class="flex items-center justify-between">
                <div class="flex items-center text-sm text-gray-500">
                  <span>{{ blog.author.name }}</span>
                  <span class="mx-2">•</span>
                  <span>{{ blog.reading_time }}</span>
                </div>
                
                <Link 
                  :href="`/blog/${blog.slug}`"
                  class="text-red-600 hover:text-red-700 font-medium text-sm"
                >
                  Baca →
                </Link>
              </div>
            </div>
          </article>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-12">
          <div class="text-gray-400 text-6xl mb-4">📝</div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak ada artikel ditemukan</h3>
          <p class="text-gray-600 mb-6">Belum ada artikel dengan tag "{{ tag }}"</p>
          <Link 
            href="/blog"
            class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
          >
            Lihat Semua Artikel
          </Link>
        </div>

        <!-- Pagination -->
        <div v-if="blogs.data.length > 0 && blogs.last_page > 1" class="mt-12">
          <Pagination :links="blogs.links" />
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

interface PaginatedBlogs {
  data: Blog[];
  total: number;
  last_page: number;
  links: any[];
}

interface Props {
  tag: string;
  blogs: PaginatedBlogs;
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
