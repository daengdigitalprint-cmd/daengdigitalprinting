<template>
  <StoreLayout>
    <SEO 
      title="Kategori Produk - Daeng Digital Printing"
      description="Temukan kategori produk cetak lengkap di Daeng Digital Printing Makassar. Print on Paper, Kalender, Stiker, Merchandise, dan lainnya."
      keywords="kategori produk cetak, print on paper, kalender, stiker, merchandise, makassar"
      url="https://daengdigitalprinting.com/categories"
    />
    
    <!-- Mobile Layout -->
    <div class="lg:hidden">
      <!-- Header -->
      <div class="bg-white border-b border-gray-200 px-4 py-4">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-xl font-bold text-gray-900">Kategori</h1>
            <p class="text-sm text-gray-600">Pilih kategori produk yang Anda inginkan</p>
          </div>
        </div>
      </div>

      <!-- Categories Grid -->
      <div class="px-4 py-6">
        <div class="grid grid-cols-2 gap-4">
          <div 
            v-for="category in categories" 
            :key="category.id"
            class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-200"
          >
            <Link :href="`/categories/${category.slug}`" class="block">
              <!-- Category Image -->
              <div class="relative aspect-square overflow-hidden">
                <img 
                  :src="category.image || '/images/placeholder-category.svg'" 
                  :alt="category.name"
                  class="w-full h-full object-cover"
                  @error="($event.target as HTMLImageElement).src = '/images/placeholder-category.svg'"
                />
                <!-- Overlay for better text readability -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
              </div>

              <!-- Category Info -->
              <div class="p-4">
                <h3 class="font-semibold text-gray-900 text-sm mb-1">
                  {{ category.name }}
                </h3>
                <p class="text-xs text-gray-600 line-clamp-2">
                  {{ category.description }}
                </p>
              </div>
            </Link>
          </div>
        </div>
      </div>
    </div>

    <!-- Desktop Layout -->
    <div class="hidden lg:block">
      <!-- Desktop Header -->
      <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-8">
          <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Kategori Produk</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
              Temukan produk yang Anda butuhkan berdasarkan kategori yang tersedia
            </p>
          </div>
        </div>
      </div>

      <!-- Desktop Categories Grid -->
      <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-4 gap-8">
          <div 
            v-for="category in categories" 
            :key="category.id"
            class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2"
          >
            <Link :href="`/categories/${category.slug}`" class="block">
              <!-- Category Image -->
              <div class="relative aspect-square overflow-hidden">
                <img 
                  :src="category.image || '/images/placeholder-category.svg'" 
                  :alt="category.name"
                  class="w-full h-full object-cover transition-transform duration-300 hover:scale-110"
                  @error="($event.target as HTMLImageElement).src = '/images/placeholder-category.svg'"
                />
                <!-- Overlay for better text readability -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
              </div>

              <!-- Category Info -->
              <div class="p-6">
                <h3 class="font-bold text-gray-900 text-lg mb-2">
                  {{ category.name }}
                </h3>
                <p class="text-sm text-gray-600 line-clamp-3">
                  {{ category.description }}
                </p>
              </div>
            </Link>
          </div>
        </div>
      </div>
    </div>
  </StoreLayout>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';

interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
  image: string | null;
}

interface Props {
  categories: Category[];
}

defineProps<Props>();
</script> 
