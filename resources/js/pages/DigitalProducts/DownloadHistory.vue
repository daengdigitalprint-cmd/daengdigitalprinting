<template>
  <Head title="Riwayat Download" />
  
  <StoreLayout>
    <div class="container mx-auto px-4 py-8">
      <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
          <h1 class="text-3xl font-bold text-gray-900 mb-2">Riwayat Download</h1>
          <p class="text-gray-600">Kelola dan pantau download produk digital Anda</p>
        </div>

        <!-- Downloads List -->
        <div v-if="downloads.length > 0" class="space-y-4">
          <div
            v-for="download in downloads"
            :key="download.id"
            class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow"
          >
            <div class="flex items-start space-x-4">
              <!-- Product Image -->
              <div class="flex-shrink-0">
                <div class="w-16 h-16 bg-gray-200 rounded-lg overflow-hidden">
                  <img
                    v-if="download.product.image"
                    :src="download.product.image"
                    :alt="download.product.name"
                    class="w-full h-full object-cover"
                  />
                  <div v-else class="w-full h-full flex items-center justify-center bg-gray-100">
                    <FileText class="w-8 h-8 text-gray-400" />
                  </div>
                </div>
              </div>

              <!-- Product Info -->
              <div class="flex-1 min-w-0">
                <h3 class="text-lg font-semibold text-gray-900 mb-1">
                  {{ download.product.name }}
                </h3>
                <p class="text-sm text-gray-600 mb-2">
                  Order: {{ download.order_number }}
                </p>
                
                <div class="flex items-center space-x-6 text-sm text-gray-500">
                  <div class="flex items-center">
                    <Download class="w-4 h-4 mr-1" />
                    <span>{{ download.download_count }}x download</span>
                  </div>
                  <div class="flex items-center">
                    <Clock class="w-4 h-4 mr-1" />
                    <span v-if="download.last_downloaded_at">
                      Terakhir: {{ formatDate(download.last_downloaded_at) }}
                    </span>
                    <span v-else>Belum didownload</span>
                  </div>
                </div>
              </div>

              <!-- Status and Actions -->
              <div class="flex-shrink-0 flex flex-col items-end space-y-2">
                <div class="flex items-center">
                  <div
                    v-if="download.is_valid"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"
                  >
                    <CheckCircle class="w-3 h-3 mr-1" />
                    Aktif
                  </div>
                  <div
                    v-else
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"
                  >
                    <XCircle class="w-3 h-3 mr-1" />
                    Expired
                  </div>
                </div>

                <button
                  v-if="download.is_valid"
                  @click="downloadFile(download.product.id)"
                  class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200 transition-colors"
                >
                  <Download class="w-3 h-3 mr-1" />
                  Download
                </button>
                <span
                  v-else
                  class="text-xs text-gray-500"
                >
                  Tidak dapat didownload
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-12">
          <Download class="w-16 h-16 text-gray-400 mx-auto mb-4" />
          <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada riwayat download</h3>
          <p class="text-gray-600 mb-6">Anda belum memiliki produk digital yang didownload.</p>
          <Link
            :href="route('digital-products.index')"
            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors"
          >
            <ShoppingBag class="w-4 h-4 mr-2" />
            Jelajahi Produk Digital
          </Link>
        </div>
      </div>
    </div>
  </StoreLayout>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { FileText, Download, Clock, CheckCircle, XCircle, ShoppingBag } from 'lucide-vue-next';
import StoreLayout from '@/layouts/StoreLayout.vue';

interface Product {
  id: number;
  name: string;
  image?: string;
}

interface Download {
  id: number;
  product: Product;
  download_count: number;
  last_downloaded_at?: string;
  is_valid: boolean;
  order_number?: string;
}

interface Props {
  downloads: Download[];
}

const props = defineProps<Props>();

const downloadFile = (productId: number) => {
  window.open(route('digital.download', productId), '_blank');
};

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
};
</script> 
