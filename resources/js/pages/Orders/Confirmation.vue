<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import { CheckCircle, Clock, Package, MapPin, CreditCard, Banknote, Truck, ArrowLeft, Home, ShoppingBag } from 'lucide-vue-next';

interface OrderItem {
    id: number;
    product: {
        name: string;
        price: number;
        image: string;
    };
    quantity: number;
}

interface Order {
    id: number;
    order_number: string;
    status: string;
    total: number;
    created_at: string;
    items: OrderItem[];
    shipping_address: any;
    payment_method: string;
    bank_account?: any;
    shipping_method?: any;
    voucher_data?: any;
}

interface Props {
    order: Order;
}

const props = defineProps<Props>();

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'text-yellow-600 bg-yellow-100';
        case 'confirmed':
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

const getStatusText = (status: string) => {
    switch (status) {
        case 'pending':
            return 'Menunggu Konfirmasi';
        case 'confirmed':
            return 'Pesanan Dikonfirmasi';
        case 'shipped':
            return 'Sedang Dikirim';
        case 'delivered':
            return 'Pesanan Diterima';
        case 'cancelled':
            return 'Pesanan Dibatalkan';
        default:
            return 'Status Tidak Diketahui';
    }
};

const getPaymentMethodText = (method: string) => {
    switch (method) {
        case 'bank_transfer':
            return 'Transfer Bank';
        case 'e_wallet':
            return 'E-Wallet';
        case 'cod':
            return 'Bayar di Tempat (COD)';
        case 'credit_card':
            return 'Kartu Kredit/Debit';
        default:
            return method;
    }
};
</script>

<template>
    <CheckoutLayout>
        <Head title="Konfirmasi Pesanan - Daeng Digital Printing" />

        <div class="bg-gray-50">
            <!-- Top Promotional Banner -->
            <div class="bg-green-700 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h1 class="text-white font-bold text-lg">Konfirmasi Pesanan</h1>
                        <p class="text-white text-sm opacity-90">Pesanan berhasil dibuat</p>
                    </div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center">
                            <span class="text-red-500 font-bold text-lg">✅</span>
                        </div>
                        <!-- Confetti elements -->
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-400 rounded-full"></div>
                        <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-blue-400 rounded-full"></div>
                        <div class="absolute top-0 left-0 w-2 h-2 bg-pink-400 rounded-full"></div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-8">
                <!-- Header -->
                <div class="mb-4">
                    <Link
                        href="/orders"
                        class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-2"
                    >
                        <ArrowLeft class="w-4 h-4 mr-2" />
                        Kembali ke Pesanan
                    </Link>
                </div>

                <div class="max-w-2xl mx-auto space-y-6">
                    <!-- Success Message -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <CheckCircle class="w-8 h-8 text-green-600" />
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Pesanan Berhasil Dibuat!</h2>
                            <p class="text-gray-600 mb-4">Terima kasih telah berbelanja di Daeng Digital Printing</p>
                            
                            <!-- Order Status -->
                            <div class="inline-flex items-center px-4 py-2 rounded-full mb-4" :class="getStatusColor(order.status)">
                                <Clock class="w-4 h-4 mr-2" />
                                <span class="font-medium">{{ getStatusText(order.status) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Order Details -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Detail Pesanan</h3>
                        </div>
                        
                        <div class="p-6 space-y-4">
                            <!-- Order Number -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Nomor Pesanan</span>
                                <span class="font-semibold text-gray-900">{{ order.order_number }}</span>
                            </div>
                            
                            <!-- Order Date -->
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Tanggal Pesanan</span>
                                <span class="font-medium text-gray-900">{{ order.created_at }}</span>
                            </div>
                            
                            <!-- Total -->
                            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                <span class="text-lg font-semibold text-gray-900">Total Pembayaran</span>
                                <span class="text-xl font-bold text-green-600">{{ formatPrice(order.total) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Item Pesanan</h3>
                        </div>
                        
                        <div class="divide-y divide-gray-200">
                            <div
                                v-for="item in order.items"
                                :key="item.id"
                                class="p-6"
                            >
                                <div class="flex items-center space-x-4">
                                    <img
                                        :src="item.product.image"
                                        :alt="item.product.name"
                                        class="w-16 h-16 object-cover rounded-lg"
                                    />
                                    
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">{{ item.product.name }}</h4>
                                        <p class="text-sm text-gray-600">Qty: {{ item.quantity }}</p>
                                        <p class="text-sm font-semibold text-green-600">{{ formatPrice(item.product.price) }}</p>
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="font-semibold text-green-600">
                                            {{ formatPrice(item.product.price * item.quantity) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Information -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2">
                                <MapPin class="w-5 h-5 text-green-600" />
                                <h3 class="text-lg font-semibold text-gray-900">Informasi Pengiriman</h3>
                            </div>
                        </div>
                        
                        <div class="p-6 space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-600">Nama Penerima</span>
                                <p class="text-gray-900">{{ order.shipping_address.name }}</p>
                            </div>
                            
                            <div>
                                <span class="text-sm font-medium text-gray-600">Alamat</span>
                                <p class="text-gray-900">{{ order.shipping_address.address }}</p>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="text-sm font-medium text-gray-600">Kota</span>
                                    <p class="text-gray-900">{{ order.shipping_address.city }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-600">Kode Pos</span>
                                    <p class="text-gray-900">{{ order.shipping_address.postal_code }}</p>
                                </div>
                            </div>
                            
                            <div v-if="order.shipping_method">
                                <span class="text-sm font-medium text-gray-600">Metode Pengiriman</span>
                                <p class="text-gray-900">{{ order.shipping_method.name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Information -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2">
                                <CreditCard class="w-5 h-5 text-green-600" />
                                <h3 class="text-lg font-semibold text-gray-900">Informasi Pembayaran</h3>
                            </div>
                        </div>
                        
                        <div class="p-6 space-y-3">
                            <div>
                                <span class="text-sm font-medium text-gray-600">Metode Pembayaran</span>
                                <p class="text-gray-900">{{ getPaymentMethodText(order.payment_method) }}</p>
                            </div>
                            
                            <!-- Bank Account Details -->
                            <div v-if="order.bank_account && order.payment_method === 'bank_transfer'">
                                <span class="text-sm font-medium text-gray-600">Rekening Bank</span>
                                <div class="mt-2 p-3 bg-gray-50 rounded-lg">
                                    <p class="font-medium text-gray-900">{{ order.bank_account.bank_name }}</p>
                                    <p class="text-sm text-gray-600">No. Rekening: {{ order.bank_account.account_number }}</p>
                                    <p class="text-sm text-gray-600">Atas Nama: {{ order.bank_account.account_name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div class="bg-blue-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-blue-900 mb-3">Langkah Selanjutnya</h3>
                        <div class="space-y-3">
                            <div class="flex items-start space-x-3">
                                <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-white text-xs font-bold">1</span>
                                </div>
                                <div>
                                    <p class="font-medium text-blue-900">Konfirmasi Pembayaran</p>
                                    <p class="text-sm text-blue-700">Tim kami akan memverifikasi pembayaran Anda dalam 1-2 jam kerja</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-white text-xs font-bold">2</span>
                                </div>
                                <div>
                                    <p class="font-medium text-blue-900">Pesanan Diproses</p>
                                    <p class="text-sm text-blue-700">Pesanan akan diproses dan dikemas setelah pembayaran dikonfirmasi</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="text-white text-xs font-bold">3</span>
                                </div>
                                <div>
                                    <p class="font-medium text-blue-900">Pengiriman</p>
                                    <p class="text-sm text-blue-700">Pesanan akan dikirim sesuai metode pengiriman yang dipilih</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-2">
                        <Link
                            href="/orders"
                            class="flex-1 bg-green-600 text-white py-2 px-3 rounded-lg font-medium hover:bg-green-700 transition-colors flex items-center justify-center space-x-2 text-sm"
                        >
                            <ShoppingBag class="w-4 h-4" />
                            <span>Lihat Pesanan Saya</span>
                        </Link>
                        
                        <Link
                            href="/products"
                            class="flex-1 bg-gray-600 text-white py-2 px-3 rounded-lg font-medium hover:bg-gray-700 transition-colors flex items-center justify-center space-x-2 text-sm"
                        >
                            <Home class="w-4 h-4" />
                            <span>Lanjutkan Belanja</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </CheckoutLayout>
</template> 
