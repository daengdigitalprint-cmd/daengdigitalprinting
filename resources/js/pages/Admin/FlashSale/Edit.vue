<template>
  <AdminLayout page-title="Edit Flash Sale">
    <div class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Edit Flash Sale</h2>
        
        <form @submit.prevent="submitForm">
          <!-- Pilih Produk -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Pilih Produk
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
              <div 
                v-for="product in products" 
                :key="product.id"
                class="border rounded-lg p-4 cursor-pointer transition-all"
                :class="form.product_id === product.id ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-gray-300'"
                @click="form.product_id = product.id"
              >
                <div class="flex items-center space-x-3">
                  <input 
                    type="radio" 
                    :value="product.id" 
                    v-model="form.product_id"
                    class="text-green-600 focus:ring-green-500"
                  />
                  <img 
                    :src="product.image || 'https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80'" 
                    :alt="product.name"
                    class="w-16 h-16 rounded-lg object-cover"
                  />
                  <div class="flex-1">
                    <h3 class="text-sm font-medium text-gray-900">{{ product.name }}</h3>
                    <p class="text-sm text-gray-500">{{ formatPrice(Number(product.price)) }}</p>
                  </div>
                </div>
              </div>
            </div>
            <div v-if="form.product_id === 0" class="mt-2 text-sm text-red-600">
              Silakan pilih produk untuk flash sale
            </div>
          </div>

          <!-- Harga Diskon -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Harga Diskon
            </label>
            <input 
              v-model="form.discount_price"
              type="number"
              min="0"
              step="1000"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
              placeholder="Masukkan harga diskon"
              required
            />
          </div>

          <!-- Waktu Mulai -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Waktu Mulai
            </label>
            <input 
              v-model="form.start_at"
              type="datetime-local"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
              required
            />
          </div>

          <!-- Waktu Selesai -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Waktu Selesai
            </label>
            <input 
              v-model="form.end_at"
              type="datetime-local"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
              required
            />
          </div>

          <!-- Status Aktif -->
          <div class="mb-6">
            <label class="flex items-center">
              <input 
                v-model="form.is_active"
                type="checkbox"
                class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50"
              />
              <span class="ml-2 text-sm text-gray-700">Aktifkan Flash Sale</span>
            </label>
          </div>

          <!-- Tombol Submit -->
          <div class="flex justify-end space-x-3">
            <Link
              href="/admin/flash-sales"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
              Batal
            </Link>
            <button
              type="submit"
              class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
              :disabled="isSubmitting"
            >
              {{ isSubmitting ? 'Menyimpan...' : 'Update Flash Sale' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

interface Product {
  id: number;
  name: string;
  price: number;
  image?: string; // Added image property
}

interface FlashSale {
  id: number;
  product_id: number;
  discount_price: number;
  start_at: string;
  end_at: string;
  is_active: boolean;
  product: Product;
}

interface Props {
  flashSale: FlashSale;
  products: Product[];
}

const props = defineProps<Props>();

const form = ref({
  product_id: 0,
  discount_price: '',
  start_at: '',
  end_at: '',
  is_active: true,
});

const isSubmitting = ref(false);

onMounted(() => {
  // Set form data from props
  form.value = {
    product_id: props.flashSale.product_id,
    discount_price: props.flashSale.discount_price.toString(),
    start_at: formatDateTimeForInput(props.flashSale.start_at),
    end_at: formatDateTimeForInput(props.flashSale.end_at),
    is_active: props.flashSale.is_active,
  };
});

const formatDateTimeForInput = (dateTime: string) => {
  return new Date(dateTime).toISOString().slice(0, 16);
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const submitForm = () => {
  isSubmitting.value = true;
  
  router.put(`/admin/flash-sales/${props.flashSale.id}`, form.value, {
    onSuccess: () => {
      isSubmitting.value = false;
    },
    onError: () => {
      isSubmitting.value = false;
    },
  });
};
</script> 
