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
    payment_name?: string;
    midtrans_payment_type?: string | null;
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
const getBankLogo = (bankName: string, paymentType?: string | null) => {
    const name = bankName.toLowerCase();
    const type = paymentType?.toLowerCase();
    
    // Check by payment type first (Midtrans)
    if (type) {
        if (type.includes('bca')) return 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg';
        if (type.includes('bni')) return 'https://upload.wikimedia.org/wikipedia/commons/2/27/BNI_logo.svg';
        if (type.includes('bri')) return 'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_Logo.svg';
        if (type.includes('mandiri') || type.includes('echannel')) return 'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg';
        if (type.includes('gopay')) return 'https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg';
        if (type.includes('shopeepay')) return 'https://upload.wikimedia.org/wikipedia/commons/f/fe/ShopeePay_logo.svg';
        if (type.includes('qris')) return 'https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg';
        if (type.includes('permata')) return 'https://upload.wikimedia.org/wikipedia/commons/9/9e/Logo_Bank_Permata.svg';
    }

    // Fallback to bank name check
    if (name.includes('bca')) return 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg';
    if (name.includes('mandiri')) return 'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg';
    if (name.includes('bni')) return 'https://upload.wikimedia.org/wikipedia/commons/2/27/BNI_logo.svg';
    if (name.includes('bri')) return 'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_Logo.svg';
    return null;
};
</script>

<template>
    <CheckoutLayout>
        <Head title="Konfirmasi Pesanan - Daeng Digital Printing" />

        <div class="bg-gray-50">
            <!-- Top Promotional Banner -->
            <div class="bg-red-700">
                <div class="max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h1 class="text-white font-bold text-lg">Konfirmasi Pesanan</h1>
                            <p class="text-white text-sm opacity-90">Terima kasih, pesanan Anda berhasil kami terima!</p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                            <CheckCircle class="w-6 h-6 text-white" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-3 py-4 sm:px-4 sm:py-8">
                <div class="max-w-7xl mx-auto">
                    <div class="mb-6 flex items-center justify-between">
                        <Link
                            href="/orders"
                            class="inline-flex items-center text-gray-600 hover:text-red-600 transition-colors font-medium"
                        >
                            <ArrowLeft class="w-4 h-4 mr-2" />
                            Kembali ke Daftar Pesanan
                        </Link>
                        
                        <div class="hidden lg:flex items-center space-x-2 text-sm text-gray-500">
                            <span>Home</span>
                            <span>/</span>
                            <span>Checkout</span>
                            <span>/</span>
                            <span class="text-red-600 font-semibold">Konfirmasi</span>
                        </div>
                    </div>

                    <div class="grid lg:grid-cols-3 gap-8 items-start">
                        <!-- Main Content (Left) -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Success Message -->
                            <div class="bg-white rounded-3xl border border-gray-100 p-4 sm:p-8 text-center lg:text-left overflow-hidden relative">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-bl-full -mr-16 -mt-16 opacity-50"></div>
                                <div class="flex flex-col lg:flex-row items-center lg:items-start space-y-4 lg:space-y-0 lg:space-x-6 relative z-10">
                                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <CheckCircle class="w-10 h-10 text-red-600" />
                                    </div>
                                    <div class="flex-1">
                                        <h2 class="text-xl sm:text-3xl font-black text-gray-900 mb-2 uppercase tracking-tight">Pesanan Berhasil!</h2>
                                        <p class="text-gray-500 mb-4 sm:mb-6 text-sm sm:text-lg">Nomor pesanan Anda: <span class="font-black text-red-600">{{ order.order_number }}</span></p>
                                        
                                        <!-- Order Status -->
                                        <div class="inline-flex items-center px-4 sm:px-6 py-2 sm:py-2.5 rounded-full border border-gray-100/50" :class="getStatusColor(order.status)">
                                            <Clock class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3" />
                                            <span class="font-black uppercase tracking-widest text-[10px] sm:text-xs">{{ getStatusText(order.status) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Summary Details -->
                            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <div class="px-4 sm:px-8 py-4 sm:py-5 bg-gray-50 border-b border-gray-50">
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Ringkasan Pesanan</h3>
                                </div>
                                
                                <div class="p-4 sm:p-8 space-y-4 sm:space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                        <div class="space-y-4">
                                            <div class="flex flex-col">
                                                <span class="text-xs sm:text-sm text-gray-500 font-medium">Nomor Pesanan</span>
                                                <span class="text-base sm:text-lg font-bold text-gray-900">{{ order.order_number }}</span>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-xs sm:text-sm text-gray-500 font-medium">Metode Pembayaran</span>
                                                <span class="text-base sm:text-lg font-black text-gray-900 uppercase tracking-tight">{{ order.payment_name || getPaymentMethodText(order.payment_method) }}</span>
                                            </div>
                                        </div>
                                        <div class="space-y-4">
                                            <div class="flex flex-col md:text-right">
                                                <span class="text-xs sm:text-sm text-gray-500 font-medium">Tanggal Pesanan</span>
                                                <span class="text-base sm:text-lg font-semibold text-gray-900">{{ order.created_at }}</span>
                                            </div>
                                            <div class="flex flex-col md:text-right">
                                                <span class="text-xs sm:text-sm text-gray-500 font-medium">Status</span>
                                                <span class="text-base sm:text-lg font-bold text-red-600 uppercase">{{ getStatusText(order.status) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="pt-6 border-t border-dashed border-gray-200">
                                        <div class="flex justify-between items-center">
                                            <span class="text-base sm:text-xl font-bold text-gray-900">Total Pembayaran</span>
                                            <span class="text-xl sm:text-3xl font-black text-red-700">{{ formatPrice(order.total) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <div class="px-4 sm:px-8 py-4 sm:py-5 bg-gray-50 border-b border-gray-50 flex items-center justify-between">
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Produk yang Dibeli</h3>
                                    <span class="bg-red-100 text-red-700 px-2 sm:px-3 py-1 rounded-lg text-xs sm:text-sm font-black">{{ order.items.length }} Item</span>
                                </div>
                                
                                <div class="divide-y divide-gray-100">
                                    <div
                                        v-for="item in order.items"
                                        :key="item.id"
                                        class="p-3 sm:p-6 hover:bg-gray-50 transition-colors"
                                    >
                                        <div class="flex items-center space-x-3 sm:space-x-6">
                                            <img
                                                :src="item.product.image"
                                                :alt="item.product.name"
                                                class="w-16 h-16 sm:w-20 sm:h-20 lg:w-24 lg:h-24 object-cover rounded-2xl border border-gray-100"
                                            />
                                            
                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-sm sm:text-lg font-bold text-gray-900 line-clamp-2">{{ item.product.name }}</h4>
                                                <p class="text-gray-500 font-medium text-xs sm:text-base">Jumlah: {{ item.quantity }}</p>
                                                <p class="text-red-700 font-bold mt-1 text-sm sm:text-lg">{{ formatPrice(item.product.price) }}</p>
                                            </div>
                                            
                                            <div class="text-right hidden sm:block">
                                                <p class="text-sm text-gray-400 font-medium mb-1">Subtotal</p>
                                                <p class="text-base sm:text-xl font-black text-red-700">
                                                    {{ formatPrice(item.product.price * item.quantity) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar (Right) -->
                        <div class="space-y-6">
                            <!-- Shipping Information -->
                            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <div class="px-6 py-4 bg-gray-50 border-b border-gray-50">
                                    <div class="flex items-center space-x-3">
                                        <MapPin class="w-5 h-5 text-red-600" />
                                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Alamat Pengiriman</h3>
                                    </div>
                                </div>
                                
                                <div class="p-4 sm:p-6 space-y-3 sm:space-y-4">
                                    <div>
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Penerima</span>
                                        <p class="text-gray-900 font-bold text-base sm:text-lg">{{ order.shipping_address.name }}</p>
                                    </div>
                                    
                                    <div>
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Alamat</span>
                                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed mt-1">{{ order.shipping_address.address }}</p>
                                    </div>
                                    
                                    <div class="flex flex-wrap gap-4">
                                        <div class="flex-1 min-w-[120px]">
                                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Kota</span>
                                            <p class="text-gray-800 font-semibold">{{ order.shipping_address.city }}</p>
                                        </div>
                                        <div>
                                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Kode Pos</span>
                                            <p class="text-gray-800 font-semibold font-mono">{{ order.shipping_address.postal_code }}</p>
                                        </div>
                                    </div>
                                    
                                    <div v-if="order.shipping_method" class="pt-4 border-t border-gray-100 flex items-center justify-between">
                                        <div>
                                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Metode Pengiriman</span>
                                            <p class="text-gray-900 font-bold">{{ order.shipping_method.name }}</p>
                                        </div>
                                        <Truck class="w-8 h-8 text-red-100" />
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Information -->
                            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <div class="px-6 py-4 bg-gray-50 border-b border-gray-50">
                                    <div class="flex items-center space-x-3">
                                        <CreditCard class="w-5 h-5 text-red-600" />
                                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Detail Pembayaran</h3>
                                    </div>
                                </div>
                                
                                <div class="p-4 sm:p-6 space-y-3 sm:space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-6 bg-white rounded border border-gray-100 flex items-center justify-center p-0.5" v-if="order.payment_method === 'midtrans' && getBankLogo('', order.midtrans_payment_type)">
                                             <img :src="getBankLogo('', order.midtrans_payment_type)!" class="max-w-full max-h-full object-contain" />
                                        </div>
                                        <p class="text-gray-900 font-black text-base sm:text-lg uppercase tracking-tight">{{ order.payment_name || getPaymentMethodText(order.payment_method) }}</p>
                                    </div>
                                    
                                    <!-- Bank Account Details -->
                                    <div v-if="order.bank_account && order.payment_method === 'bank_transfer'" class="bg-red-50 rounded-xl p-3 sm:p-5 border border-red-100">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center space-x-3">
                                               <div class="w-10 h-6 bg-white rounded border border-red-100 flex items-center justify-center p-0.5" v-if="getBankLogo(order.bank_account.bank_name)">
                                                   <img :src="getBankLogo(order.bank_account.bank_name)!" class="max-w-full max-h-full object-contain" />
                                               </div>
                                               <p class="font-black text-gray-900 text-base sm:text-xl uppercase tracking-tighter">{{ order.bank_account.bank_name }}</p>
                                            </div>
                                        </div>
                                        <p class="text-sm sm:text-lg font-mono font-bold text-red-700 mt-1 select-all break-all">{{ order.bank_account.account_number }}</p>
                                        <p class="text-sm text-gray-600 mt-2">A/N: <span class="font-bold">{{ order.bank_account.account_name }}</span></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Next Steps -->
                            <div class="bg-gradient-to-br from-red-700 to-orange-600 rounded-3xl p-4 sm:p-8 text-white relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-white opacity-10 rounded-full -mr-12 -mt-12"></div>
                                <h3 class="text-lg sm:text-xl font-black mb-4 sm:mb-6 relative z-10">Langkah Selanjutnya</h3>
                                <div class="space-y-4 sm:space-y-6 relative z-10">
                                    <div class="flex items-start space-x-3 sm:space-x-4">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0 font-black text-base sm:text-lg">1</div>
                                        <div>
                                            <p class="font-bold text-base sm:text-lg">Konfirmasi Pembayaran</p>
                                            <p class="text-xs sm:text-sm text-white/80 leading-relaxed">Tim admin kami akan memverifikasi bukti pembayaran Anda dalam hitungan menit.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start space-x-3 sm:space-x-4">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0 font-black text-base sm:text-lg">2</div>
                                        <div>
                                            <p class="font-bold text-base sm:text-lg">Proses & Produksi</p>
                                            <p class="text-xs sm:text-sm text-white/80 leading-relaxed">Setelah terverifikasi, pesanan Anda akan segera masuk ke antrean cetak.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-1 gap-4">
                                <Link
                                    href="/orders"
                                    class="w-full bg-red-700 text-white py-3 sm:py-4 px-4 sm:px-6 rounded-2xl font-black hover:bg-red-800 transition-all border border-red-600 flex items-center justify-center space-x-2 sm:space-x-3 text-base sm:text-lg active:scale-95"
                                >
                                    <ShoppingBag class="w-6 h-6" />
                                    <span>Lacak Pesanan Saya</span>
                                </Link>
                                
                                <Link
                                    href="/products"
                                    class="w-full bg-white text-gray-900 py-3 sm:py-4 px-4 sm:px-6 rounded-2xl font-black uppercase tracking-widest transition-all border border-gray-100 flex items-center justify-center space-x-2 sm:space-x-3 text-[10px] sm:text-xs active:scale-95"
                                >
                                    <Home class="w-4 h-4 sm:w-5 sm:h-5" />
                                    <span>Terus Berbelanja</span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </CheckoutLayout>
</template> 
