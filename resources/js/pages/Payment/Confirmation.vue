<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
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
    alert('Invoice akan diunduh...');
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
            alert('Link berhasil disalin!');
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
            alert('Link berhasil disalin!');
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

        <div class="px-3 py-4">
            <!-- Header -->
            <div class="mb-4">
                <button
                    @click="goBack"
                    class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-2"
                >
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Kembali ke Pembayaran
                </button>
                <h1 class="text-xl font-bold text-gray-900">Konfirmasi Pembayaran</h1>
            </div>

            <!-- Status Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <CheckCircle class="w-6 h-6 text-green-600" />
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-900">Pesanan Berhasil Dibuat</h2>
                        <p class="text-xs text-gray-600">Pembayaran sedang diproses</p>
                    </div>
                </div>

                <!-- Order Details -->
                <div class="space-y-2 mb-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-xs">No. Pesanan</span>
                        <span class="font-medium text-xs">{{ paymentConfirmation.orderNumber }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-xs">Metode Pembayaran</span>
                        <span class="font-medium text-xs capitalize">{{ paymentConfirmation.paymentMethod.replace('_', ' ') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-xs">Total Pembayaran</span>
                        <span class="font-bold text-green-600 text-sm">{{ formatPrice(paymentConfirmation.total) }}</span>
                    </div>
                </div>

                <!-- Status Badge -->
                <div class="flex items-center space-x-2">
                    <component 
                        :is="getStatusIcon(paymentConfirmation.status)" 
                        class="w-4 h-4"
                        :class="getStatusColor(paymentConfirmation.status).split(' ')[0]"
                    />
                    <span 
                        class="text-xs font-medium px-2 py-1 rounded-full"
                        :class="getStatusColor(paymentConfirmation.status)"
                    >
                        {{ getStatusText(paymentConfirmation.status) }}
                    </span>
                </div>
            </div>

            <!-- Payment Instructions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Instruksi Pembayaran</h2>
                
                <div class="space-y-2 mb-3">
                    <div
                        v-for="(instruction, index) in paymentConfirmation.instructions"
                        :key="index"
                        class="flex items-start space-x-2"
                    >
                        <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <span class="text-xs font-bold text-green-600">{{ index + 1 }}</span>
                        </div>
                        <p class="text-xs text-gray-700">{{ instruction }}</p>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <div class="flex items-start space-x-2">
                        <Clock class="w-4 h-4 text-blue-600 mt-0.5" />
                        <div>
                            <h4 class="text-xs font-medium text-blue-800">Estimasi Waktu</h4>
                            <p class="text-xs text-blue-700 mt-1">
                                Pembayaran akan diproses dalam {{ paymentConfirmation.estimatedTime }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Proof -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Upload Bukti Transfer</h2>
                
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                        <Download class="w-6 h-6 text-gray-400" />
                    </div>
                    <p class="text-xs text-gray-600 mb-2">Upload bukti transfer Anda</p>
                    <button class="bg-green-600 text-white px-4 py-2 rounded-lg text-xs font-medium hover:bg-green-700 transition-colors">
                        Pilih File
                    </button>
                    <p class="text-xs text-gray-500 mt-2">JPG, PNG, PDF (Max 5MB)</p>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Butuh Bantuan?</h2>
                
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <Mail class="w-4 h-4 text-gray-400" />
                        <span class="text-xs text-gray-600">support@Daeng Digital Printing.com</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <Phone class="w-4 h-4 text-gray-400" />
                        <span class="text-xs text-gray-600">+62 21 1234 5678</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-2">
                <div class="grid grid-cols-2 gap-2">
                    <button
                        @click="downloadInvoice"
                        class="bg-gray-100 text-gray-700 py-2 px-3 rounded-lg font-medium hover:bg-gray-200 transition-colors flex items-center justify-center space-x-2 text-xs"
                    >
                        <Download class="w-4 h-4" />
                        <span>Invoice</span>
                    </button>
                    <button
                        @click="shareOrder"
                        class="bg-gray-100 text-gray-700 py-2 px-3 rounded-lg font-medium hover:bg-gray-200 transition-colors flex items-center justify-center space-x-2 text-xs"
                    >
                        <Share2 class="w-4 h-4" />
                        <span>Bagikan</span>
                    </button>
                </div>

                <button
                    @click="goToOrders"
                    class="w-full bg-green-600 text-white py-2 px-3 rounded-lg font-semibold hover:bg-green-700 transition-colors flex items-center justify-center space-x-2 text-sm"
                >
                    <Package class="w-4 h-4" />
                    <span>Lihat Pesanan</span>
                </button>

                <button
                    @click="goToHome"
                    class="w-full text-center text-gray-600 hover:text-gray-800 transition-colors text-xs"
                >
                    Kembali ke Beranda
                </button>
            </div>
        </div>
    </CheckoutLayout>
</template> 
