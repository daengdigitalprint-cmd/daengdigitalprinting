<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, CreditCard, Clock, CheckCircle, XCircle, Package } from 'lucide-vue-next';

interface TransactionItem {
    id: number;
    product_name: string;
    quantity: number;
    price: number;
    subtotal: number;
}

interface Transaction {
    id: number;
    order_number: string;
    status: string;
    total: number;
    payment_method: string;
    created_at: string;
    updated_at: string;
    items_count: number;
    items: TransactionItem[];
}

interface Props {
    transactions: Transaction[];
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
            return Package;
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

</script>

<template>
    <StoreLayout>
        <Head title="Riwayat Transaksi - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center space-x-3">
                    <Link href="/account" class="text-gray-600 hover:text-gray-800">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <div class="flex items-center space-x-2">
                        <CreditCard class="w-6 h-6 text-green-600" />
                        <h1 class="text-lg font-bold text-gray-900">Riwayat Transaksi</h1>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <div v-if="transactions.length === 0" class="text-center py-12">
                    <CreditCard class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada transaksi</h3>
                    <p class="text-gray-500 mb-6">Mulai berbelanja untuk melihat riwayat transaksi Anda</p>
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
                            v-for="transaction in transactions" 
                            :key="transaction.id"
                            class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                        >
                            <Link :href="`/orders/${transaction.id}`" class="block">
                                <div class="p-4">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center space-x-2">
                                            <CreditCard class="w-5 h-5 text-gray-400" />
                                            <span class="font-medium text-gray-900">{{ transaction.order_number }}</span>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ transaction.created_at }}</span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center space-x-2">
                                            <component 
                                                :is="getStatusIcon(transaction.status)" 
                                                class="w-4 h-4"
                                                :class="getStatusColor(transaction.status).split(' ')[0]"
                                            />
                                            <span 
                                                class="text-sm px-2 py-1 rounded-full"
                                                :class="getStatusColor(transaction.status)"
                                            >
                                                {{ getStatusText(transaction.status) }}
                                            </span>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ transaction.items_count }} item</span>
                                    </div>
                                    
                                    <div class="space-y-2 mb-3">
                                        <div class="text-sm text-gray-600">
                                            Metode Pembayaran: {{ transaction.payment_method }}
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            Total: <span class="font-bold text-green-600">{{ formatPrice(transaction.total) }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Transaction Items Preview -->
                                    <div class="border-t border-gray-100 pt-3">
                                        <div class="text-xs text-gray-500 mb-2">Item yang dibeli:</div>
                                        <div class="space-y-1">
                                            <div 
                                                v-for="item in transaction.items.slice(0, 2)" 
                                                :key="item.id"
                                                class="text-xs text-gray-600"
                                            >
                                                {{ item.product_name }} ({{ item.quantity }}x) - {{ formatPrice(item.subtotal) }}
                                            </div>
                                            <div v-if="transaction.items.length > 2" class="text-xs text-gray-400">
                                                +{{ transaction.items.length - 2 }} item lainnya
                                            </div>
                                        </div>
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
