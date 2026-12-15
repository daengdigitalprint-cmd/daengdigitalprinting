<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import { Ticket, Search, ArrowLeft, X, ShoppingBag, Clock, Percent, Banknote, Truck, Check } from 'lucide-vue-next';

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
    canApplyVoucher(voucher)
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
    try {
        localStorage.setItem('selectedVoucher', JSON.stringify(voucher));
    } catch (error) {
        console.error('Error saving selected voucher to localStorage:', error);
    }
    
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
    
    try {
        localStorage.setItem('checkoutItems', JSON.stringify(items));
    } catch (error) {
        console.error('Error saving checkout items to localStorage:', error);
    }
    
    router.visit('/checkout');
};

const goBack = () => {
  router.visit('/checkout');
};

const getCheckoutItemsCount = () => {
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
    try {
        const searchInput = document.querySelector('input[placeholder="Masukkan kode voucher..."]') as HTMLInputElement;
        if (searchInput) searchInput.focus();
    } catch (error) {
        console.error('Error focusing search input:', error);
    }
});
</script>

<template>
    <CheckoutLayout>
        <Head title="Pilih Voucher - Daeng Digital Printing" />

        <div class="bg-gray-50 min-h-screen">
            <!-- Top Banner -->
            <div class="bg-red-700">
                <div class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h1 class="text-white font-bold text-xl lg:text-3xl">Pilih Voucher</h1>
                            <p class="text-white text-sm lg:text-lg opacity-90 mt-1">Gunakan voucher koleksi Anda untuk belanja lebih hemat!</p>
                        </div>
                        <div class="relative hidden sm:block">
                            <div class="w-16 h-16 lg:w-20 lg:h-20 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg transform rotate-12">
                                <Ticket class="w-8 h-8 lg:w-10 lg:h-10 text-red-600" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">
                <!-- Back Button & Breadcrumbs -->
                <div class="mb-6 flex items-center justify-between">
                    <button
                        @click="goBack"
                        class="inline-flex items-center text-gray-600 hover:text-red-600 transition-colors font-medium group"
                    >
                        <ArrowLeft class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" />
                        Kembali ke Checkout
                    </button>
                    
                    <div class="hidden lg:flex items-center space-x-2 text-sm text-gray-500">
                        <span>Checkout</span>
                        <span>/</span>
                        <span class="text-red-600 font-semibold">Voucher</span>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Left: Voucher Selection -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Search Bar -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                            <div class="relative">
                                <Search class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
                                <input
                                    v-model="searchQuery"
                                    type="text"
                                    placeholder="Masukkan kode voucher..."
                                    class="w-full pl-12 pr-24 py-3 bg-gray-50 border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                                />
                                <button
                                    v-if="searchQuery"
                                    @click="clearSearch"
                                    class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                >
                                    <X class="w-5 h-5" />
                                </button>
                            </div>
                        </div>

                        <!-- Voucher List -->
                        <div v-if="filteredVouchers.length > 0" class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h2 class="text-lg font-bold text-gray-900 flex items-center">
                                    <Ticket class="w-5 h-5 mr-2 text-red-600" />
                                    Voucher Tersedia
                                </h2>
                                <span class="bg-red-50 text-red-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                                    {{ filteredVouchers.length }} Voucher
                                </span>
                            </div>

                            <div class="grid gap-4">
                                <div
                                    v-for="voucher in filteredVouchers"
                                    :key="voucher.id"
                                    @click="selectVoucher(voucher)"
                                    class="group relative bg-white border border-gray-100 rounded-2xl p-5 hover:border-red-500 hover:shadow-xl transition-all cursor-pointer overflow-hidden"
                                >
                                    <!-- Selection Decorator -->
                                    <div class="absolute top-0 right-0 w-16 h-16 bg-red-50 rounded-bl-full -mr-8 -mt-8 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pt-4 pl-4">
                                        <Check class="w-5 h-5 text-red-600" />
                                    </div>

                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div class="flex items-start space-x-4">
                                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center">
                                                <Percent v-if="voucher.type === 'percentage'" class="w-6 h-6 text-red-600" />
                                                <Banknote v-else-if="voucher.type === 'fixed'" class="w-6 h-6 text-red-600" />
                                                <Truck v-else class="w-6 h-6 text-red-600" />
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center space-x-2">
                                                    <span class="font-black text-gray-900 text-lg uppercase group-hover:text-red-700 transition-colors">
                                                        {{ voucher.code }}
                                                    </span>
                                                </div>
                                                <h3 class="font-bold text-gray-900">{{ voucher.name }}</h3>
                                                <p class="text-sm text-gray-500 line-clamp-2 mt-1">{{ voucher.description }}</p>
                                                
                                                <div class="flex items-center mt-3 space-x-4">
                                                    <div class="flex items-center text-xs text-gray-400">
                                                        <Clock class="w-3.5 h-3.5 mr-1" />
                                                        Berakhir: {{ new Date(voucher.end_date).toLocaleDateString('id-ID') }}
                                                    </div>
                                                    <div class="text-xs font-bold" :class="canApplyVoucher(voucher) ? 'text-green-600' : 'text-gray-400'">
                                                        {{ canApplyVoucher(voucher) ? '✓ Bisa digunakan' : '(!) S&K tidak terpenuhi' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between sm:flex-col sm:items-end sm:text-right border-t sm:border-0 pt-4 sm:pt-0">
                                            <div class="text-2xl font-black text-red-700">
                                                {{ getVoucherValue(voucher) }}
                                            </div>
                                            <button 
                                                class="px-6 py-2 bg-red-700 text-white rounded-xl font-bold text-sm hover:bg-red-800 transition-colors shadow-sm"
                                            >
                                                Gunakan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div v-else class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm">
                            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <Ticket class="w-12 h-12 text-gray-300" />
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                {{ searchQuery ? 'Voucher tidak ditemukan' : 'Belum ada voucher tersedia' }}
                            </h3>
                            <p class="text-gray-500 max-w-sm mx-auto">
                                {{ searchQuery ? 'Coba periksa kembali kode voucher Anda atau cari voucher lainnya.' : 'Tingkatkan terus belanjamu untuk mendapatkan berbagai penawaran menarik!' }}
                            </p>
                            <button 
                                v-if="searchQuery"
                                @click="clearSearch"
                                class="mt-8 px-8 py-3 bg-gray-900 text-white font-bold rounded-2xl hover:bg-gray-800 transition-all"
                            >
                                Lihat Semua Voucher
                            </button>
                        </div>
                    </div>

                    <!-- Right: Summary Sidebar -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                                <div class="flex items-center space-x-3">
                                    <ShoppingBag class="w-6 h-6 text-red-600" />
                                    <h3 class="text-lg font-bold text-gray-900">Ringkasan Checkout</h3>
                                </div>
                            </div>
                            
                            <div class="p-6 space-y-4">
                                <div class="flex justify-between text-gray-600">
                                    <span>Total Barang ({{ getCheckoutItemsCount() }} item)</span>
                                    <span class="font-medium text-gray-900">{{ formatPrice(subtotal) }}</span>
                                </div>
                                
                                <div class="pt-4 border-t border-gray-100">
                                    <div class="flex justify-between items-center mb-6">
                                        <span class="text-gray-900 font-bold">Total Belanja</span>
                                        <span class="text-xl font-black text-red-700">{{ formatPrice(subtotal) }}</span>
                                    </div>
                                    
                                    <p class="text-xs text-gray-400 text-center mb-4">
                                        * Voucher akan memotong total belanja setelah berhasil diterapkan di halaman checkout.
                                    </p>
                                    
                                    <button 
                                        @click="goBack"
                                        class="w-full bg-gray-100 text-gray-900 py-4 px-6 rounded-2xl font-bold hover:bg-gray-200 transition-all flex items-center justify-center space-x-2"
                                    >
                                        <span>Batal & Kembali</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Promo Tips -->
                        <div class="bg-gradient-to-br from-red-600 to-orange-500 rounded-2xl p-6 text-white shadow-lg overflow-hidden relative">
                            <div class="absolute top-0 right-0 w-20 h-20 bg-white opacity-10 rounded-full -mr-10 -mt-10"></div>
                            <h4 class="font-black text-lg mb-2 relative z-10">Tips Hemat!</h4>
                            <p class="text-sm text-white/90 leading-relaxed relative z-10">
                                Periksa Syarat & Ketentuan setiap voucher seperti minimal pembelian agar voucher dapat digunakan dengan sukses.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </CheckoutLayout>
</template>
