<template>
  <SEO 
    :title="product.name"
    :description="product.description?.substring(0, 160)"
    :image="product.image"
    :url="`https://daengdigitalprinting.com/digital-products/${product.slug}`"
    type="product"
    :price="product.price"
  />
  
  <StoreLayout>
    <div class="bg-white">
      <!-- Header -->
      <div class="sticky top-0 z-40 bg-white border-b border-gray-200">
        <div class="flex items-center justify-between px-3 py-2">
          <button
            @click="goBack"
            class="w-10 h-10 bg-white rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-gray-600">
              <path d="m12 19-7-7 7-7"></path>
              <path d="M19 12H5"></path>
            </svg>
          </button>
          <div class="flex items-center space-x-2">
            <button
              @click="toggleWishlist"
              class="w-10 h-10 bg-white rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center"
            >
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5" :class="isWishlisted ? 'text-red-500 fill-current' : 'text-gray-600'">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
              </svg>
            </button>
            <button
              @click="shareProduct"
              class="w-10 h-10 bg-white rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center"
            >
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-gray-600">
                <circle cx="18" cy="5" r="3"></circle>
                <circle cx="6" cy="12" r="3"></circle>
                <circle cx="18" cy="19" r="3"></circle>
                <line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line>
                <line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line>
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Product Images -->
      <div class="relative">
        <!-- Main Image -->
        <div class="aspect-square">
          <img
            v-if="product.image"
            :src="product.image"
            :alt="product.name"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
            <FileText class="w-24 h-24 text-gray-400" />
          </div>
        </div>
        
        <!-- Thumbnail Images -->
        <div v-if="product.images && product.images.length > 1" class="px-3 py-2 bg-white border-t border-gray-200">
          <div class="flex space-x-2 overflow-x-auto no-scrollbar">
            <div
              v-for="(image, index) in product.images"
              :key="index"
              class="flex-shrink-0 w-16 h-16 border-2 rounded-lg overflow-hidden cursor-pointer transition-all duration-200"
              :class="index === 0 ? 'border-green-500' : 'border-gray-200'"
            >
              <img
                :src="image"
                :alt="`${product.name} - Gambar ${index + 1}`"
                class="w-full h-full object-cover"
              />
            </div>
          </div>
        </div>
      </div>

      <!-- Product Info -->
      <div class="px-3 py-4 space-y-4">
        <!-- Price and Discount -->
        <div class="flex items-center space-x-2">
          <span class="text-2xl font-bold text-green-600">
            {{ formatPrice(product.price) }}
          </span>
          <span v-if="product.original_price && product.original_price > product.price" class="text-lg text-gray-400 line-through">
            {{ formatPrice(product.original_price) }}
          </span>
          <span v-if="product.discount" class="bg-red-500 text-white text-xs px-2 py-1 rounded-full font-bold">
            {{ product.discount }}%
          </span>
        </div>

        <!-- Product Name -->
        <h1 class="text-lg font-bold text-gray-900">{{ product.name }}</h1>

        <!-- Digital Badge -->
        <div class="flex items-center space-x-2">
          <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
            Digital
          </span>
        </div>

        <!-- Digital Product Info -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
          <h3 class="font-semibold text-blue-900 mb-3 flex items-center">
            <FileText class="w-5 h-5 mr-2" />
            Informasi Produk Digital
          </h3>
          
          <div class="space-y-2 text-sm">
            <div class="flex justify-between">
              <span class="text-gray-600">Nama File:</span>
              <span class="font-medium">{{ product.digital_file_name }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Ukuran File:</span>
              <span class="font-medium">{{ product.digital_file_size }}</span>
            </div>
            <div v-if="product.digital_download_limit" class="flex justify-between">
              <span class="text-gray-600">Batas Download:</span>
              <span class="font-medium">{{ product.digital_download_limit }}x</span>
            </div>
            <div v-if="product.digital_expires_at" class="flex justify-between">
              <span class="text-gray-600">Berlaku Sampai:</span>
              <span class="font-medium">{{ formatDate(product.digital_expires_at) }}</span>
            </div>
          </div>
        </div>

        <!-- Instructions -->
        <div v-if="product.digital_instructions" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
          <h3 class="font-semibold text-yellow-900 mb-2 flex items-center">
            <Info class="w-5 h-5 mr-2" />
            Petunjuk Penggunaan
          </h3>
          <p class="text-sm text-yellow-800 whitespace-pre-line">{{ product.digital_instructions }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="space-y-3">
          <button
            @click="addToCart"
            class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-700 transition-colors flex items-center justify-center space-x-2"
          >
            <ShoppingCart class="w-5 h-5" />
            <span>Beli Sekarang</span>
          </button>
          <button
            @click="checkoutViaWhatsApp"
            class="w-full bg-green-500 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-600 transition-colors flex items-center justify-center space-x-2"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
            </svg>
            <span>Beli via WhatsApp</span>
          </button>
        </div>

        <!-- Seller Info -->
        <div class="bg-gray-50 rounded-lg p-3">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
              <span class="text-green-600 font-bold text-sm">T</span>
            </div>
            <div>
              <h3 class="font-medium text-gray-900">Daeng Digital Printing</h3>
              <div class="flex items-center space-x-2 text-xs text-gray-600">
                <Star class="w-3 h-3 text-yellow-400" />
                <span>4.8</span>
                <span>•</span>
                <span>Indonesia</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Product Details -->
      <div class="border-t border-gray-200">
        <div class="px-3 py-4">
          <button 
            @click="showProductDetails = !showProductDetails"
            class="flex items-center justify-between w-full text-left group hover:bg-gray-50 rounded-lg p-3 transition-all duration-200"
          >
            <span class="font-medium text-gray-900">Detail Produk</span>
            <svg 
              class="w-5 h-5 text-gray-400 transition-transform duration-200" 
              :class="{ 'rotate-180': showProductDetails }"
              fill="none" 
              stroke="currentColor" 
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
          </button>
          
          <div v-if="showProductDetails" class="mt-4 space-y-4">
            <div class="text-sm text-gray-600 leading-relaxed">
              {{ product.description }}
            </div>
            
            <!-- Product Details -->
            <div v-if="product.productDetails && Object.keys(product.productDetails).length > 0" class="space-y-3">
              <h4 class="font-medium text-gray-900">Detail Produk</h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div v-for="(value, key) in product.productDetails" :key="key" class="flex justify-between">
                  <span class="text-gray-600 capitalize">{{ key }}:</span>
                  <span class="font-medium">{{ value }}</span>
                </div>
              </div>
            </div>

            <!-- Specifications -->
            <div v-if="product.specifications && Object.keys(product.specifications).length > 0" class="space-y-3">
              <h4 class="font-medium text-gray-900">Spesifikasi</h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div v-for="(value, key) in product.specifications" :key="key" class="flex justify-between">
                  <span class="text-gray-600 capitalize">{{ key }}:</span>
                  <span class="font-medium">{{ value }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </StoreLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { FileText, ShoppingCart, Info, Star } from 'lucide-vue-next';
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';

import { formatPrice } from '@/lib/utils';
import { showSuccessMessage, showErrorMessage } from '@/lib/authHelpers';

interface Product {
  id: number;
  name: string;
  slug: string;
  description: string;
  price: number;
  original_price?: number;
  discount?: number;
  image: string;
  images: string[];
  digital_file_name?: string;
  digital_file_size?: string;
  digital_instructions?: string;
  digital_download_limit?: number;
  digital_expires_at?: string;
  category: string;
  productDetails: Record<string, string>;
  specifications: Record<string, string>;
}

interface Props {
  product: Product;
}

const props = defineProps<Props>();


const isWishlisted = ref(false);
const showProductDetails = ref(false);

const addToCart = () => {
  // Untuk produk digital, langsung arahkan ke checkout
  router.visit('/checkout', {
    method: 'post',
    data: {
      products: [{
        id: props.product.id,
        quantity: 1,
        is_digital: true
      }]
    }
  });
};

const toggleWishlist = () => {
  isWishlisted.value = !isWishlisted.value;
  // TODO: Implement wishlist functionality
};

const goBack = () => {
  router.visit(route('digital-products.index'));
};

const shareProduct = async () => {
  try {
    if (navigator.share) {
      await navigator.share({
        title: props.product.name,
        text: `Lihat produk digital ini: ${props.product.name}`,
        url: window.location.href
      });
    } else {
      await navigator.clipboard.writeText(window.location.href);
      showSuccessMessage('Berhasil', 'Link produk berhasil disalin!');
    }
  } catch (error) {
    console.error('Error sharing product:', error);
    try {
      const textArea = document.createElement('textarea');
      textArea.value = window.location.href;
      document.body.appendChild(textArea);
      textArea.select();
      document.execCommand('copy');
      document.body.removeChild(textArea);
      showSuccessMessage('Berhasil', 'Link produk berhasil disalin!');
    } catch (fallbackError) {
      console.error('Fallback copy also failed:', fallbackError);
      showErrorMessage('Error', 'Gagal menyalin link produk');
    }
  }
};

const checkoutViaWhatsApp = () => {
  const message = `Halo! Saya ingin membeli produk digital ini:

*${props.product.name}*
Harga: ${formatPrice(props.product.price)}
Tipe: Produk Digital
File: ${props.product.digital_file_name}
Ukuran: ${props.product.digital_file_size}

Link produk: ${window.location.href}

Mohon informasi lebih lanjut untuk proses pembayaran. Terima kasih!`;

  const encodedMessage = encodeURIComponent(message);
  const whatsappNumber = '6281234567890'; // Default WhatsApp number
  const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
  window.open(whatsappUrl, '_blank');
};

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};
</script>

<style scoped>
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
</style> 
