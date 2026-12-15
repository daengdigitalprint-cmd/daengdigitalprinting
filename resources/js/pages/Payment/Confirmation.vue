<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { toast, alertSuccess } from '@/lib/sweetalert';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import { 
    ArrowLeft, 
    CheckCircle, 
    Clock, 
    AlertCircle, 
    Mail, 
    Phone,
    Download,
    Share2,
    Home,
    Package
} from 'lucide-vue-next';

interface PaymentConfirmation {
    orderNumber: string;
    paymentMethod: string;
    total: number;
    status: 'pending' | 'processing' | 'completed' | 'failed';
    estimatedTime: string;
    instructions: string[];
}

interface Props {
    confirmation?: PaymentConfirmation;
}

const props = withDefaults(defineProps<Props>(), {
    confirmation: () => ({
        orderNumber: 'TKK-' + Date.now(),
        paymentMethod: 'bank_transfer',
        total: 0,
        status: 'pending',
        estimatedTime: '1-2 jam',
        instructions: [
            'Transfer sesuai dengan total pembayaran',
            'Simpan bukti transfer',
            'Upload bukti transfer di halaman ini',
            'Tim kami akan memverifikasi dalam 1-2 jam'
        ]
    })
});

const paymentConfirmation = ref<PaymentConfirmation>(props.confirmation);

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
        case 'processing':
            return 'text-blue-600 bg-blue-100';
        case 'completed':
            return 'text-green-600 bg-green-100';
        case 'failed':
            return 'text-red-600 bg-red-100';
        default:
            return 'text-gray-600 bg-gray-100';
    }
};

const getStatusText = (status: string) => {
    switch (status) {
        case 'pending':
            return 'Menunggu Pembayaran';
        case 'processing':
            return 'Memproses Pembayaran';
        case 'completed':
            return 'Pembayaran Berhasil';
        case 'failed':
            return 'Pembayaran Gagal';
        default:
            return status;
    }
};

const getStatusIcon = (status: string) => {
    switch (status) {
        case 'pending':
            return Clock;
        case 'processing':
            return Clock;
        case 'completed':
            return CheckCircle;
        case 'failed':
            return AlertCircle;
        default:
            return Clock;
    }
};

const downloadInvoice = () => {
    // Simulate download
    toast.fire({
        icon: 'info',
        title: 'Invoice akan diunduh...'
    });
};

const shareOrder = async () => {
    try {
        if (navigator.share) {
            await navigator.share({
                title: 'Pesanan Daeng Digital Printing',
                text: `Pesanan ${paymentConfirmation.value.orderNumber} - ${formatPrice(paymentConfirmation.value.total)}`,
                url: window.location.href
            });
        } else {
            // Fallback: copy to clipboard
            await navigator.clipboard.writeText(window.location.href);
            toast.fire({
                icon: 'success',
                title: 'Link berhasil disalin!'
            });
        }
    } catch (error) {
        console.error('Error sharing order:', error);
        // Fallback: try to copy using document.execCommand
        try {
            const textArea = document.createElement('textarea');
            textArea.value = window.location.href;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            toast.fire({
                icon: 'success',
                title: 'Link berhasil disalin!'
            });
        } catch (fallbackError) {
            console.error('Fallback copy also failed:', fallbackError);
        }
    }
};

const goToHome = () => {
    router.visit('/');
};

const goToOrders = () => {
    router.visit('/orders');
};

const goBack = () => {
    router.visit('/payment');
};

onMounted(() => {
    // Get payment method from URL params
    const urlParams = new URLSearchParams(window.location.search);
    const method = urlParams.get('method');
    const orderNumber = urlParams.get('orderNumber');
    
    if (method) {
        paymentConfirmation.value.paymentMethod = method;
    }
    if (orderNumber) {
        paymentConfirmation.value.orderNumber = orderNumber;
    }
});
</script>

<template>
    <CheckoutLayout>
        <Head title="Konfirmasi Pembayaran - Daeng Digital Printing" />

        <div class="bg-gray-50 min-h-screen">
            <!-- Top Promotional Banner -->
            <div class="bg-gradient-to-r from-red-800 to-orange-700 px-4 py-4 lg:py-8">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <div class="flex-1">
                        <h1 class="text-white font-bold text-xl lg:text-3xl">Konfirmasi Pembayaran</h1>
                        <p class="text-white text-sm lg:text-lg opacity-90 mt-1">Selesaikan pembayaran Anda untuk memproses pesanan</p>
                    </div>
                    <div class="relative hidden sm:block">
                        <div class="w-16 h-16 lg:w-20 lg:h-20 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg transform rotate-12">
                            <span class="text-2xl lg:text-3xl text-red-600 font-bold">💰</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 py-8">
                <!-- Header -->
                <div class="mb-6 flex items-center justify-between">
                    <button
                        @click="goBack"
                        class="inline-flex items-center text-gray-600 hover:text-red-600 transition-colors font-medium"
                    >
                        <ArrowLeft class="w-4 h-4 mr-2" />
                        Kembali ke Pembayaran
                    </button>
                    
                    <div class="hidden lg:flex items-center space-x-2 text-sm text-gray-500">
                        <span>Checkout</span>
                        <span>/</span>
                        <span class="text-red-600 font-semibold">Konfirmasi Pembayaran</span>
                    </div>
                </div>

                <div class="grid lg:grid-cols-3 gap-8 items-start">
                    <!-- Main Content (Left) -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Status & Order Summary -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 overflow-hidden relative">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-bl-full -mr-16 -mt-16 opacity-50"></div>
                            
                            <div class="flex flex-col lg:flex-row items-center lg:items-start space-y-4 lg:space-y-0 lg:space-x-6 relative z-10">
                                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <component :is="getStatusIcon(paymentConfirmation.status)" class="w-10 h-10 text-red-600" />
                                </div>
                                <div class="flex-1 text-center lg:text-left">
                                    <h2 class="text-3xl font-black text-gray-900 mb-2">{{ getStatusText(paymentConfirmation.status) }}</h2>
                                    <p class="text-gray-600 mb-6 text-lg">Pesanan ID: <span class="font-bold text-red-600">{{ paymentConfirmation.orderNumber }}</span></p>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                                        <div class="flex flex-col p-4 bg-gray-50 rounded-xl">
                                            <span class="text-xs font-bold text-gray-400 uppercase">Metode Pembayaran</span>
                                            <span class="font-bold text-gray-900 text-lg capitalize">{{ paymentConfirmation.paymentMethod.replace('_', ' ') }}</span>
                                        </div>
                                        <div class="flex flex-col p-4 bg-red-50 rounded-xl border border-red-100">
                                            <span class="text-xs font-bold text-red-400 uppercase">Total Tagihan</span>
                                            <span class="font-black text-red-700 text-2xl">{{ formatPrice(paymentConfirmation.total) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Instructions -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-8 py-5 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                                <h3 class="text-xl font-bold text-gray-900">Instruksi Pembayaran</h3>
                                <div class="flex items-center space-x-2 text-blue-600 bg-blue-50 px-3 py-1 rounded-lg">
                                    <Clock class="w-4 h-4" />
                                    <span class="text-sm font-bold">{{ paymentConfirmation.estimatedTime }}</span>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="space-y-4">
                                        <div
                                            v-for="(instruction, index) in paymentConfirmation.instructions"
                                            :key="index"
                                            class="flex items-start space-x-4 p-4 rounded-xl transition-colors hover:bg-gray-50"
                                        >
                                            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0 font-black text-red-600">
                                                {{ index + 1 }}
                                            </div>
                                            <p class="text-gray-700 font-medium leading-relaxed">{{ instruction }}</p>
                                        </div>
                                    </div>

                                    <div class="bg-red-50 rounded-2xl p-6 border border-red-100 flex flex-col justify-center text-center">
                                        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <AlertCircle class="w-8 h-8 text-red-600" />
                                        </div>
                                        <h4 class="text-lg font-bold text-red-900 mb-2">Penting!</h4>
                                        <p class="text-red-700 text-sm leading-relaxed">
                                            Mohon lakukan pembayaran sesuai nominal hingga 3 digit terakhir untuk mempercepat proses verifikasi otomatis oleh sistem kami.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar (Right) -->
                    <div class="space-y-6">
                        <!-- Upload Proof Section -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                                <div class="flex items-center space-x-3">
                                    <Download class="w-6 h-6 text-red-600" />
                                    <h3 class="text-lg font-bold text-gray-900">Bukti Transfer</h3>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="border-4 border-dashed border-gray-100 rounded-2xl p-8 text-center bg-gray-50 hover:bg-red-50/30 hover:border-red-200 transition-all cursor-pointer group">
                                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm group-hover:scale-110 transition-transform">
                                        <Download class="w-8 h-8 text-red-400" />
                                    </div>
                                    <h4 class="text-gray-900 font-bold mb-1">Klik untuk Upload</h4>
                                    <p class="text-sm text-gray-500 mb-6">JPG, PNG, atau PDF (Max. 5MB)</p>
                                    <button class="w-full bg-red-600 text-white py-3 rounded-xl font-bold hover:bg-red-700 transition-shadow shadow-md">
                                        Pilih File
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            <div class="grid grid-cols-2 gap-3">
                                <button
                                    @click="downloadInvoice"
                                    class="bg-white text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-50 transition-all border border-gray-200 flex items-center justify-center space-x-2"
                                >
                                    <Download class="w-5 h-5" />
                                    <span>Invoice</span>
                                </button>
                                <button
                                    @click="shareOrder"
                                    class="bg-white text-gray-700 py-3 rounded-xl font-bold hover:bg-gray-50 transition-all border border-gray-200 flex items-center justify-center space-x-2"
                                >
                                    <Share2 class="w-5 h-5" />
                                    <span>Bagikan</span>
                                </button>
                            </div>

                            <button
                                @click="goToOrders"
                                class="w-full bg-red-700 text-white py-4 rounded-xl font-black hover:bg-red-800 transition-all shadow-lg flex items-center justify-center space-x-3 text-lg"
                            >
                                <Package class="w-6 h-6" />
                                <span>Lacak Pesanan Saya</span>
                            </button>

                            <button
                                @click="goToHome"
                                class="w-full bg-white text-gray-600 py-4 rounded-xl font-bold hover:bg-gray-50 transition-all border border-gray-100 flex items-center justify-center space-x-3"
                            >
                                <Home class="w-5 h-5" />
                                <span>Kembali ke Beranda</span>
                            </button>
                        </div>

                        <!-- Contact Support -->
                        <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
                            <h4 class="text-lg font-bold text-blue-900 mb-4">Butuh Bantuan?</h4>
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                        <Mail class="w-5 h-5 text-blue-600" />
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-blue-400 uppercase tracking-widest">Email</p>
                                        <p class="text-gray-900 font-semibold text-sm">support@daengdigital.com</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                        <Phone class="w-5 h-5 text-blue-600" />
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-blue-400 uppercase tracking-widest">WhatsApp</p>
                                        <p class="text-gray-900 font-semibold text-sm">+62 812-3456-7890</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </CheckoutLayout>
</template> 
