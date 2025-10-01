<template>
  <div class="min-h-screen bg-gray-50 max-w-md mx-auto">
    <!-- Header -->
    <div class="bg-white border-b">
      <div class="px-4 py-4">
        <div class="flex items-center gap-3">
          <button
            @click="goBack"
            class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>
          <div>
            <h1 class="text-xl font-semibold text-gray-900">Pilih Voucher</h1>
            <p class="text-sm text-gray-500">Pilih voucher yang ingin Anda gunakan</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="px-4 py-6">
            <!-- Summary -->
      <div class="bg-white rounded-lg border p-3 mb-4">
        <div class="flex items-center justify-between">
          <div>
            <h2 class="text-base font-semibold text-gray-900">Ringkasan Belanja</h2>
            <p class="text-xs text-gray-500">{{ getCheckoutItemsCount() }} item dipilih</p>
          </div>
          <div class="text-right">
            <div class="text-xs text-gray-500">Total Belanja</div>
            <div class="text-lg font-bold text-gray-900">{{ formatPrice(subtotal) }}</div>
          </div>
        </div>
      </div>

      <!-- Search Voucher -->
      <div class="bg-white rounded-lg border p-3 mb-4">
        <div class="flex gap-3">
          <div class="flex-1">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Cari voucher..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            />
          </div>
          <button
            @click="clearSearch"
            class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors"
          >
            Clear
          </button>
        </div>
      </div>

      <!-- Available Vouchers -->
      <div v-if="filteredVouchers.length > 0" class="space-y-3">
        <h3 class="text-base font-semibold text-gray-900">
          Voucher Tersedia ({{ filteredVouchers.length }})
        </h3>
        
        <div class="grid gap-3">
                    <div
            v-for="voucher in filteredVouchers"
            :key="voucher.id"
            class="bg-white border border-gray-200 rounded-lg p-3 transition-all cursor-pointer hover:border-blue-300 hover:shadow-sm"
            @click="selectVoucher(voucher)"
          >
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                  {{ voucher.code }}
                </div>
                                  <div class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                    {{ voucher.used_count }}/{{ voucher.usage_limit }}
                  </div>
              </div>
              
              <div class="flex items-center gap-3">
                <div class="text-right">
                  <div class="text-lg font-bold text-blue-600">
                    {{ getVoucherValue(voucher) }}
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ getVoucherTypeLabel(voucher.type) }}
                  </div>
                </div>
                
                <button
                  @click.stop="selectVoucher(voucher)"
                  class="px-4 py-1.5 text-xs rounded-lg font-medium transition-colors bg-blue-600 text-white hover:bg-blue-700"
                >
                  Pilih
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- No Vouchers -->
      <div v-else class="text-center py-12">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
          </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">
          {{ searchQuery ? 'Voucher tidak ditemukan' : 'Tidak ada voucher yang bisa digunakan' }}
        </h3>
        <p class="text-gray-500">
          {{ searchQuery ? 'Coba kata kunci lain' : 'Minimal pembelian belum terpenuhi atau voucher sudah habis' }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

interface Voucher {
  id: number;
  code: string;
  name: string;
  description: string;
  type: 'percentage' | 'fixed' | 'shipping';
  value: number;
  min_purchase: number;
  max_discount: number | null;
  usage_limit: number;
  used_count: number;
  status: string;
  start_date: string;
  end_date: string;
}

interface CheckoutItem {
  id: string;
  quantity: number;
  product: {
    id: number;
    name: string;
    price: number;
    image: string;
    stock: number;
  };
}

interface Props {
  activeVouchers: Voucher[];
  checkoutItems: CheckoutItem[];
}

const props = defineProps<Props>();

const searchQuery = ref('');

// Computed properties
const subtotal = computed(() => {
  // Use stored checkout items if props are empty
  let items = props.checkoutItems;
  if (items.length === 0) {
    const storedItems = localStorage.getItem('checkoutItems');
    if (storedItems) {
      try {
        items = JSON.parse(storedItems);
      } catch (error) {
        console.error('Error parsing stored checkout items:', error);
        items = [];
      }
    }
  }
  
  return items.reduce((sum, item) => {
    return sum + (item.product.price * item.quantity);
  }, 0);
});

const filteredVouchers = computed(() => {
  let vouchers = props.activeVouchers.filter(voucher => 
    voucher.status === 'active' && 
    voucher.used_count < voucher.usage_limit &&
    canApplyVoucher(voucher) // Hanya voucher yang bisa digunakan
  );
  
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    vouchers = vouchers.filter(voucher => 
      voucher.code.toLowerCase().includes(query) ||
      voucher.name.toLowerCase().includes(query) ||
      voucher.description.toLowerCase().includes(query)
    );
  }
  
  return vouchers;
});

const canApplyVoucher = (voucher: Voucher) => {
  return subtotal.value >= voucher.min_purchase;
};

const formatPrice = (price: number) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  }).format(price);
};

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  });
};

const getVoucherValue = (voucher: Voucher) => {
  switch (voucher.type) {
    case 'percentage':
      return `${voucher.value}%`;
    case 'fixed':
      return formatPrice(voucher.value);
    case 'shipping':
      return 'Gratis Ongkir';
    default:
      return '';
  }
};

const getVoucherTypeLabel = (type: string) => {
  switch (type) {
    case 'percentage':
      return 'Diskon Persentase';
    case 'fixed':
      return 'Diskon Nominal';
    case 'shipping':
      return 'Gratis Ongkir';
    default:
      return '';
  }
};

const clearSearch = () => {
  searchQuery.value = '';
};

const selectVoucher = (voucher: Voucher) => {
    // Store selected voucher in localStorage
    try {
        localStorage.setItem('selectedVoucher', JSON.stringify(voucher));
    } catch (error) {
        console.error('Error saving selected voucher to localStorage:', error);
    }
    
    // Get checkout items (from props or localStorage)
    let checkoutItems = props.checkoutItems;
    
    if (checkoutItems.length === 0) {
        const storedItems = localStorage.getItem('checkoutItems');
        
        if (storedItems) {
            try {
                checkoutItems = JSON.parse(storedItems);
            } catch (error) {
                console.error('Error parsing stored checkout items:', error);
                checkoutItems = [];
            }
        }
    }
    
    // Store checkout items in localStorage for checkout page
    try {
        localStorage.setItem('checkoutItems', JSON.stringify(checkoutItems));
    } catch (error) {
        console.error('Error saving checkout items to localStorage:', error);
    }
    
    // Go back to checkout page
    router.visit('/checkout');
};

const goBack = () => {
  router.visit('/checkout');
};

const getCheckoutItemsCount = () => {
  // Use stored checkout items if props are empty
  let items = props.checkoutItems;
  if (items.length === 0) {
    try {
      const storedItems = localStorage.getItem('checkoutItems');
      if (storedItems) {
        items = JSON.parse(storedItems);
      }
    } catch (error) {
      console.error('Error parsing stored checkout items:', error);
      items = [];
    }
  }
  
  return items.length;
};

onMounted(() => {
    // Focus search input
    try {
        const searchInput = document.querySelector('input[placeholder="Cari voucher..."]') as HTMLInputElement;
        if (searchInput) {
            searchInput.focus();
        }
    } catch (error) {
        console.error('Error focusing search input:', error);
    }
    
    // Check if we have checkout items from localStorage
    try {
        const storedCheckoutItems = localStorage.getItem('checkoutItems');
        if (storedCheckoutItems && props.checkoutItems.length === 0) {
            const items = JSON.parse(storedCheckoutItems);
            // Update props with stored items (this is a workaround since props are readonly)
            // In a real app, you'd handle this differently
        }
    } catch (error) {
        console.error('Error parsing stored checkout items:', error);
    }
});
</script> 
