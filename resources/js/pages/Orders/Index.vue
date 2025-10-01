<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Package, Clock, CheckCircle, XCircle, Search, Truck } from 'lucide-vue-next';

interface Order {
    id: number;
    order_number: string;
    status: string;
    total: number;
    created_at: string;
    items_count: number;
    delivered_at?: string | null;
}

interface Props {
    orders: Order[];
    whatsapp?: {
        number: string;
        business_name: string;
    };
}

const props = defineProps<Props>();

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

const contactViaWhatsApp = (order: Order) => {
    const message = `Halo! Saya ingin menanyakan tentang pesanan saya:

Order ID: ${order.order_number}
Status: ${getStatusText(order.status)}
Total: ${formatPrice(order.total)}

Mohon informasi status pesanan. Terima kasih!`;

    const encodedMessage = encodeURIComponent(message);
    const whatsappNumber = props.whatsapp?.number || '6281234567890';
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
    window.open(whatsappUrl, '_blank');
};
</script>

<template>
    <StoreLayout>
        <Head title="Pesanan Saya - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <Link href="/" class="text-gray-600 hover:text-gray-800">
                            <ArrowLeft class="w-5 h-5" />
                        </Link>
                        <div class="flex items-center space-x-2">
                            <Package class="w-6 h-6 text-green-600" />
                            <h1 class="text-lg font-bold text-gray-900">Pesanan Saya</h1>
                        </div>
                    </div>
                    <Link 
                        href="/orders/tracking"
                        class="flex items-center space-x-2 px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                    >
                        <Search class="w-4 h-4" />
                        <span class="text-sm font-medium">Lacak</span>
                    </Link>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <div v-if="orders.length === 0" class="text-center py-12">
                    <Package class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada pesanan</h3>
                    <p class="text-gray-500 mb-6">Mulai berbelanja untuk melihat pesanan Anda di sini</p>
                    <Link 
                        href="/products" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                    >
                        Mulai Belanja
                    </Link>
                </div>

                <div v-else>
                    <div class="space-y-4">
                        <div 
                            v-for="order in orders" 
                            :key="order.id"
                            class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                        >
                            <Link :href="`/orders/${order.id}`" class="block">
                                <div class="p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center space-x-2">
                                            <Package class="w-5 h-5 text-gray-400" />
                                            <span class="font-medium text-gray-900">{{ order.order_number }}</span>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ order.created_at }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center space-x-2">
                                            <component 
                                                :is="getStatusIcon(order.status)" 
                                                class="w-4 h-4"
                                                :class="getStatusColor(order.status).split(' ')[0]"
                                            />
                                            <span 
                                                class="text-sm px-2 py-1 rounded-full"
                                                :class="getStatusColor(order.status)"
                                            >
                                                {{ getStatusText(order.status) }}
                                            </span>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ order.items_count }} item</span>
                                    </div>
                                    
                                    <!-- Delivery Date for Delivered Orders -->
                                    <div v-if="order.status === 'delivered' && order.delivered_at" class="mb-3">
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
                                    
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Total:</span>
                                        <span class="font-bold text-green-600">{{ formatPrice(order.total) }}</span>
                                    </div>
                                    
                                    <!-- WhatsApp Button -->
                                    <div class="mt-3 pt-3 border-t border-gray-100">
                                        <button
                                            @click.stop="contactViaWhatsApp(order)"
                                            class="w-full flex items-center justify-center space-x-2 px-3 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors text-sm mb-2"
                                        >
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                            </svg>
                                            <span>Tanya Status via WhatsApp</span>
                                        </button>
                                        
                                        <!-- Mark as Delivered Button (only for shipped orders) -->
                                        <Link
                                            v-if="order.status === 'shipped'"
                                            :href="`/orders/${order.id}`"
                                            class="w-full flex items-center justify-center space-x-2 px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors text-sm"
                                        >
                                            <CheckCircle class="w-4 h-4" />
                                            <span>Pesanan Diterima</span>
                                        </Link>
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
