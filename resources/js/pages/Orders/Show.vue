<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Package, Clock, CheckCircle, XCircle, Truck, MapPin, Phone, User, Star } from 'lucide-vue-next';
import Swal from 'sweetalert2';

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
    shipping_address: {
        name: string;
        phone: string;
        address: string;
        city: string;
        province: string;
        postal_code: string;
    };
    items: OrderItem[];
    delivered_at?: string | null;
    bank_account?: {
        bank_name: string;
        account_number: string;
        account_name: string;
    };
    rating?: {
        rating: number;
        comment: string;
        created_at: string;
    } | null;
}

interface Props {
    order: Order;
}

const props = defineProps<Props>();

// Loading state for mark as delivered
const isMarkingAsDelivered = ref(false);

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'text-yellow-600 bg-yellow-100';
        case 'processing':
            return 'text-blue-600 bg-blue-100';
        case 'shipped':
            return 'text-purple-600 bg-purple-100';
        case 'delivered':
            return 'text-green-600 bg-green-100';
        case 'cancelled':
            return 'text-red-600 bg-red-100';
        default:
            return 'text-gray-600 bg-gray-100';
    }
};

const getStatusIcon = (status: string) => {
    switch (status) {
        case 'pending':
            return Clock;
        case 'processing':
            return Package;
        case 'shipped':
            return Truck;
        case 'delivered':
            return CheckCircle;
        case 'cancelled':
            return XCircle;
        default:
            return Clock;
    }
};

const getStatusText = (status: string) => {
    switch (status) {
        case 'pending':
            return 'Menunggu Pembayaran';
        case 'processing':
            return 'Diproses';
        case 'shipped':
            return 'Dikirim';
        case 'delivered':
            return 'Diterima';
        case 'cancelled':
            return 'Dibatalkan';
        default:
            return status;
    }
};

const markAsDelivered = async () => {
    // Show SweetAlert confirmation
    const result = await Swal.fire({
        title: 'Konfirmasi Pesanan Diterima',
        text: 'Apakah Anda yakin pesanan sudah diterima?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Pesanan Diterima',
        cancelButtonText: 'Batal'
    });

    if (!result.isConfirmed) {
        return;
    }

    // Add to loading state
    isMarkingAsDelivered.value = true;

    try {
        // Get CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            throw new Error('CSRF token tidak ditemukan');
        }

        console.log('Sending request to mark order as delivered:', {
            orderId: props.order.id,
            csrfToken: csrfToken.substring(0, 10) + '...',
            url: `/orders/${props.order.id}/mark-delivered`
        });

        const response = await fetch(`/orders/${props.order.id}/mark-delivered`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({})
        });

        console.log('Response status:', response.status);
        console.log('Response headers:', Object.fromEntries(response.headers.entries()));

        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            console.error('Error response data:', errorData);
            throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        console.log('Success response data:', data);

        if (data.success) {
            // Show success SweetAlert
            await Swal.fire({
                title: 'Berhasil!',
                text: 'Pesanan berhasil ditandai sebagai diterima',
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
            
            // Reload the page to update the status
            window.location.reload();
        } else {
            // Show error SweetAlert
            await Swal.fire({
                title: 'Gagal!',
                text: data.message || 'Terjadi kesalahan saat menandai pesanan sebagai diterima',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        }
    } catch (error) {
        console.error('Error marking order as delivered:', error);
        const errorMessage = error instanceof Error ? error.message : 'Terjadi kesalahan saat menandai pesanan sebagai diterima';
        
        // Show error SweetAlert
        await Swal.fire({
            title: 'Gagal!',
            text: errorMessage,
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    } finally {
        // Remove from loading state
        isMarkingAsDelivered.value = false;
    }
};
</script>

<template>
    <StoreLayout>
        <Head :title="`Detail Pesanan ${order.order_number} - Daeng Digital Printing`" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <Link href="/orders" class="text-gray-600 hover:text-gray-800">
                            <ArrowLeft class="w-5 h-5" />
                        </Link>
                        <div class="flex items-center space-x-2">
                            <Package class="w-6 h-6 text-green-600" />
                            <h1 class="text-lg font-bold text-gray-900">Detail Pesanan</h1>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500">{{ order.order_number }}</span>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <!-- Order Status -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <component 
                                :is="getStatusIcon(order.status)" 
                                class="w-6 h-6"
                                :class="getStatusColor(order.status).split(' ')[0]"
                            />
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Status Pesanan</h2>
                                <span 
                                    class="text-sm px-3 py-1 rounded-full"
                                    :class="getStatusColor(order.status)"
                                >
                                    {{ getStatusText(order.status) }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Total Pembayaran</p>
                            <p class="text-xl font-bold text-green-600">{{ formatPrice(order.total) }}</p>
                        </div>
                    </div>
                    
                    <!-- Delivery Date for Delivered Orders -->
                    <div v-if="order.status === 'delivered' && order.delivered_at" class="mb-4">
                        <div class="flex items-center space-x-2 text-sm text-green-600">
                            <CheckCircle class="w-4 h-4" />
                            <span>Diterima pada: {{ new Date(order.delivered_at).toLocaleDateString('id-ID', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            }) }}</span>
                        </div>
                    </div>

                    <!-- Mark as Delivered Button (only for shipped orders) -->
                    <button
                        v-if="order.status === 'shipped'"
                        @click="markAsDelivered"
                        class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="isMarkingAsDelivered"
                    >
                        <CheckCircle v-if="!isMarkingAsDelivered" class="w-5 h-5" />
                        <svg v-if="isMarkingAsDelivered" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>{{ isMarkingAsDelivered ? 'Memproses...' : 'Pesanan Diterima' }}</span>
                    </button>

                    <!-- Give Rating Button (only for delivered orders without rating) -->
                    <Link
                        v-if="order.status === 'delivered' && !order.rating"
                        :href="`/rating/${order.id}`"
                        class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors"
                    >
                        <Star class="w-5 h-5" />
                        <span>Berikan Penilaian</span>
                    </Link>

                    <!-- Rating Display (for delivered orders with rating) -->
                    <div v-if="order.status === 'delivered' && order.rating" class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center space-x-2 mb-2">
                            <Star class="w-5 h-5 text-yellow-500" />
                            <span class="font-medium text-green-800">Penilaian Anda</span>
                        </div>
                        <div class="flex items-center space-x-2 mb-3">
                            <div class="flex space-x-1">
                                <Star 
                                    v-for="star in 5" 
                                    :key="star"
                                    class="w-4 h-4"
                                    :class="star <= order.rating.rating ? 'text-yellow-400 fill-current' : 'text-gray-300'"
                                />
                            </div>
                            <span class="text-sm text-green-700">{{ order.rating.rating }}/5</span>
                        </div>
                        <div v-if="order.rating.comment" class="text-sm text-green-700">
                            <p class="font-medium mb-1">Komentar:</p>
                            <p class="italic">"{{ order.rating.comment }}"</p>
                        </div>
                        <p class="text-xs text-green-600 mt-2">
                            Diberikan pada {{ new Date(order.rating.created_at).toLocaleDateString('id-ID', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            }) }}
                        </p>
                    </div>
                </div>

                <!-- Payment Information (only for pending orders) -->
                <div v-if="order.status === 'pending' && order.bank_account" class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center space-x-2">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <span>Informasi Pembayaran</span>
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Bank:</span>
                            <span class="font-medium">{{ order.bank_account.bank_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nomor Rekening:</span>
                            <span class="font-medium font-mono">{{ order.bank_account.account_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Atas Nama:</span>
                            <span class="font-medium">{{ order.bank_account.account_name }}</span>
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between">
                                <span class="text-lg font-semibold">Total Pembayaran:</span>
                                <span class="text-lg font-bold text-green-600">{{ formatPrice(order.total) }}</span>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                <span class="text-sm text-yellow-800">
                                    Silakan transfer ke rekening di atas sesuai dengan total pembayaran. Pesanan akan diproses setelah pembayaran diterima.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center space-x-2">
                        <MapPin class="w-5 h-5 text-gray-600" />
                        <span>Alamat Pengiriman</span>
                    </h3>
                    <div class="space-y-2">
                        <div class="flex items-center space-x-2">
                            <User class="w-4 h-4 text-gray-400" />
                            <span class="text-gray-900">{{ order.shipping_address.name }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <Phone class="w-4 h-4 text-gray-400" />
                            <span class="text-gray-900">{{ order.shipping_address.phone }}</span>
                        </div>
                        <div class="text-gray-700">
                            {{ order.shipping_address.address }}, {{ order.shipping_address.city }}, {{ order.shipping_address.province }} {{ order.shipping_address.postal_code }}
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                    <div class="space-y-4">
                        <div 
                            v-for="item in order.items" 
                            :key="item.id"
                            class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg"
                        >
                            <img 
                                :src="item.product_image" 
                                :alt="item.product_name"
                                class="w-16 h-16 object-cover rounded-lg"
                            />
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ item.product_name }}</h4>
                                <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                                <p class="text-sm text-gray-600">{{ formatPrice(item.price) }} x {{ item.quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-green-600">{{ formatPrice(item.subtotal) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Information -->
                <div class="bg-white rounded-lg border border-gray-200 p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pesanan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nomor Pesanan:</span>
                            <span class="font-medium">{{ order.order_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Pesanan:</span>
                            <span class="font-medium">{{ new Date(order.created_at).toLocaleDateString('id-ID', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            }) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Metode Pembayaran:</span>
                            <span class="font-medium">{{ order.payment_method }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Item:</span>
                            <span class="font-medium">{{ order.items.length }} item</span>
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between">
                                <span class="text-lg font-semibold">Total Pembayaran:</span>
                                <span class="text-lg font-bold text-green-600">{{ formatPrice(order.total) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
