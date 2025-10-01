<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref, reactive } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { 
    ArrowLeft, 
    Search, 
    Package, 
    ShoppingCart, 
    CreditCard, 
    Truck, 
    MapPin, 
    CheckCircle, 
    Calendar,
    Clock,
    User,
    Phone,
    MapPin as MapPinIcon
} from 'lucide-vue-next';

interface TimelineItem {
    status: string;
    title: string;
    description: string;
    time: string;
    icon: string;
    completed: boolean;
}

interface OrderItem {
    id: number;
    product_name: string;
    product_image: string;
    quantity: number;
    price: number;
    subtotal: number;
}

interface Order {
    id: number;
    order_number: string;
    status: string;
    total: number;
    created_at: string;
    updated_at: string;
    payment_method: string;
    shipping_address: any;
    items: OrderItem[];
    timeline: TimelineItem[];
}

const orderNumber = ref('');
const isLoading = ref(false);
const order = ref<Order | null>(null);
const error = ref('');

const getIcon = (iconName: string) => {
    switch (iconName) {
        case 'shopping-cart':
            return ShoppingCart;
        case 'credit-card':
            return CreditCard;
        case 'package':
            return Package;
        case 'truck':
            return Truck;
        case 'map-pin':
            return MapPin;
        case 'check-circle':
            return CheckCircle;
        case 'calendar':
            return Calendar;
        default:
            return Package;
    }
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'processing':
            return 'bg-blue-100 text-blue-800';
        case 'shipped':
            return 'bg-purple-100 text-purple-800';
        case 'delivered':
            return 'bg-green-100 text-green-800';
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'cancelled':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const getStatusText = (status: string) => {
    switch (status) {
        case 'pending':
            return 'Menunggu Pembayaran';
        case 'processing':
            return 'Sedang Diproses';
        case 'shipped':
            return 'Dikirim';
        case 'delivered':
            return 'Diterima';
        case 'completed':
            return 'Selesai';
        case 'cancelled':
            return 'Dibatalkan';
        default:
            return 'Tidak Diketahui';
    }
};

const searchOrder = async () => {
    if (!orderNumber.value.trim()) {
        error.value = 'Masukkan nomor pesanan';
        return;
    }

    isLoading.value = true;
    error.value = '';
    order.value = null;

    try {
        const response = await fetch('/orders/search', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                order_number: orderNumber.value.trim()
            })
        });

        const data = await response.json();

        if (data.success) {
            order.value = data.order;
        } else {
            error.value = data.message;
        }
    } catch (err) {
        error.value = 'Terjadi kesalahan saat mencari pesanan';
        console.error('Error searching order:', err);
    } finally {
        isLoading.value = false;
    }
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
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <StoreLayout>
        <Head title="Lacak Pesanan - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center space-x-3">
                    <Link href="/account" class="text-gray-600 hover:text-gray-800">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <div class="flex items-center space-x-2">
                        <Package class="w-6 h-6 text-green-600" />
                        <h1 class="text-lg font-bold text-gray-900">Lacak Pesanan</h1>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <!-- Search Form -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Cari Pesanan Anda</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Pesanan
                            </label>
                            <div class="flex space-x-2">
                                <input 
                                    v-model="orderNumber"
                                    type="text"
                                    placeholder="Masukkan nomor pesanan (contoh: TKK-1753549666014)"
                                    class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    @keyup.enter="searchOrder"
                                />
                                <button 
                                    @click="searchOrder"
                                    :disabled="isLoading"
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center space-x-2"
                                >
                                    <Search class="w-4 h-4" />
                                    <span>{{ isLoading ? 'Mencari...' : 'Cari' }}</span>
                                </button>
                            </div>
                        </div>

                        <div v-if="error" class="bg-red-50 border border-red-200 rounded-lg p-3">
                            <p class="text-red-600 text-sm">{{ error }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div v-if="order" class="space-y-6">
                    <!-- Order Info -->
                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Detail Pesanan</h3>
                            <span class="px-3 py-1 rounded-full text-sm font-medium" :class="getStatusColor(order.status)">
                                {{ getStatusText(order.status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <span class="text-sm text-gray-500">Nomor Pesanan</span>
                                <p class="font-medium text-gray-900">{{ order.order_number }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Tanggal Pesanan</span>
                                <p class="font-medium text-gray-900">{{ formatDate(order.created_at) }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Total Pembayaran</span>
                                <p class="font-medium text-green-600">{{ formatPrice(order.total) }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Metode Pembayaran</span>
                                <p class="font-medium text-gray-900">{{ order.payment_method }}</p>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div v-if="order.shipping_address && Object.keys(order.shipping_address).length > 0" class="border-t border-gray-100 pt-4">
                            <h4 class="font-medium text-gray-900 mb-2">Alamat Pengiriman</h4>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <div class="flex items-start space-x-2">
                                    <MapPinIcon class="w-4 h-4 text-gray-400 mt-0.5" />
                                    <div class="text-sm text-gray-600">
                                        <p class="font-medium">{{ order.shipping_address.name }}</p>
                                        <p>{{ order.shipping_address.phone }}</p>
                                        <p>{{ order.shipping_address.address }}</p>
                                        <p>{{ order.shipping_address.city }}, {{ order.shipping_address.postal_code }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                        <div class="space-y-3">
                            <div 
                                v-for="item in order.items" 
                                :key="item.id"
                                class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg"
                            >
                                <img 
                                    :src="item.product_image" 
                                    :alt="item.product_name"
                                    class="w-12 h-12 object-cover rounded"
                                />
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900 text-sm">{{ item.product_name }}</h4>
                                    <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium text-gray-900 text-sm">{{ formatPrice(item.subtotal) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking Timeline -->
                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pengiriman</h3>
                        
                        <div class="relative">
                            <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                            
                            <div 
                                v-for="(item, index) in order.timeline" 
                                :key="item.status"
                                class="relative flex items-start space-x-4 mb-6"
                            >
                                <div class="flex-shrink-0">
                                    <div 
                                        class="w-12 h-12 rounded-full flex items-center justify-center"
                                        :class="item.completed ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400'"
                                    >
                                        <component :is="getIcon(item.icon)" class="w-5 h-5" />
                                    </div>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <h4 class="font-medium text-gray-900">{{ item.title }}</h4>
                                        <span class="text-xs text-gray-500">{{ formatDate(item.time) }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">{{ item.description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else-if="!isLoading && !error" class="text-center py-12">
                    <Package class="w-16 h-16 text-gray-400 mx-auto mb-4" />
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Lacak Pesanan Anda</h3>
                    <p class="text-gray-500 mb-6">
                        Masukkan nomor pesanan untuk melihat status pengiriman dan detail pesanan Anda
                    </p>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
