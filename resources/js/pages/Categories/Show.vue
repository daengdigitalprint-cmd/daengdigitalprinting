<template>
  <StoreLayout>
    <SEO 
      :title="`${category.name} Makassar - Cetak ${category.name} Murah`"
      :description="category.description || `Cetak ${category.name} di Makassar dengan harga terjangkau. Pesan online, ambil di toko atau kirim ke alamat Anda.`"
      :image="category.image || undefined"
      :structuredData="categoryStructuredData"
    />
    
    <!-- Mobile Layout -->
    <div class="lg:hidden">
      <!-- Header -->
      <div class="bg-gray-100 px-4 py-3">
        <div class="flex items-center justify-between">
          <div class="flex-1">
            <p class="text-gray-800 font-bold text-lg">{{ category.name }}</p>
            <p class="text-gray-600 text-sm">{{ category.description }}</p>
          </div>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="px-4 py-6">
        <div v-if="category.products.length > 0" class="grid grid-cols-2 gap-4">
          <ProductCard 
            v-for="product in category.products" 
            :key="product.id"
            :product="{
              id: product.id,
              name: product.name,
              slug: product.slug || product.id.toString(),
              price: product.price,
              image: product.image || '/images/placeholder-product.svg',
              stock: product.stock,
              isLiked: false
            }"
          />
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-12">
          <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada produk</h3>
          <p class="text-sm text-gray-500">Kategori ini belum memiliki produk</p>
        </div>
      </div>
    </div>

    <!-- Desktop Layout -->
    <div class="hidden lg:block">
      <!-- Desktop Header -->
      <div class="bg-gradient-to-r from-gray-100 to-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-12">
          <div class="flex items-center space-x-6">
            <!-- Category Image -->
            <div class="w-24 h-24 bg-white rounded-xl shadow-lg flex items-center justify-center">
              <img 
                v-if="category.image" 
                :src="category.image" 
                :alt="category.name"
                class="w-16 h-16 object-cover rounded-lg"
                @error="($event.target as HTMLImageElement).src = '/images/placeholder-category.svg'"
              />
              <svg v-else class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
              </svg>
            </div>
            
            <!-- Category Info -->
            <div class="flex-1">
              <h1 class="text-gray-800 font-bold text-4xl mb-2">{{ category.name }}</h1>
              <p class="text-gray-600 text-lg max-w-2xl">{{ category.description }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Desktop Products Grid -->
      <div class="max-w-7xl mx-auto px-6 py-12">
        <div v-if="category.products.length > 0">
          <!-- Products Count -->
          <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">
              {{ category.products.length }} Produk
            </h2>
            <p class="text-gray-600">Temukan produk terbaik dalam kategori {{ category.name }}</p>
          </div>

          <!-- Products Grid -->
          <div class="grid grid-cols-5 gap-6">
            <ProductCard 
              v-for="product in category.products" 
              :key="product.id"
              :product="{
                id: product.id,
                name: product.name,
                slug: product.slug || product.id.toString(),
                price: product.price,
                image: product.image || '/images/placeholder-product.svg',
                stock: product.stock,
                isLiked: false
              }"
            />
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-16">
          <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
          </div>
          <h3 class="text-2xl font-medium text-gray-900 mb-4">Belum ada produk</h3>
          <p class="text-lg text-gray-500 mb-8">Kategori ini belum memiliki produk</p>
          <Link 
            href="/products" 
            class="inline-flex items-center px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors"
          >
            Lihat Semua Produk
          </Link>
        </div>
      </div>
    </div>
  </StoreLayout>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import ProductCard from '@/components/ProductCard.vue';

// Alamat situs yang sedang dipakai (bukan domain yang ditulis tetap)
const siteUrl: string = ((usePage().props as any).ziggy?.url as string | undefined) || (typeof window !== 'undefined' ? window.location.origin : '');

interface Product {
  id: number;
  name: string;
  slug?: string;
  description: string;
  price: number;
  image: string | null;
  stock: number;
}

interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
  image: string | null;
  products: Product[];
}

interface Props {
  category: Category;
}

const props = defineProps<Props>();

const categoryStructuredData = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'BreadcrumbList',
    'itemListElement': [
        {
            '@type': 'ListItem',
            'position': 1,
            'name': 'Beranda',
            'item': siteUrl
        },
        {
            '@type': 'ListItem',
            'position': 2,
            'name': 'Kategori',
            'item': `${siteUrl}/categories`
        },
        {
            '@type': 'ListItem',
            'position': 3,
            'name': props.category.name,
            'item': `${siteUrl}/categories/${props.category.slug}`
        }
    ]
}));
</script> 
