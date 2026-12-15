<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import { CheckCircle, Clock, MapPin, CreditCard, Truck, ArrowLeft, Home, ShoppingBag, Copy, Check, MessageCircle, Wallet } from 'lucide-vue-next';

interface OrderItem {
    id: number;
    product: {
        name: string;
        slug?: string | null;
        price: number;
        image: string;
    };
    quantity: number;
}

interface Order {
    id: number;
    order_number: string;
    status: string;
    is_paid: boolean;
    subtotal: number;
    shipping_cost: number;
    discount: number;
    total: number;
    created_at: string;
    created_at_label: string;
    items: OrderItem[];
    shipping_address: Record<string, any>;
    payment_method: string;
    midtrans_payment_type?: string | null;
    bank_account?: { bank_name: string; account_number: string; account_name: string } | null;
    shipping_method?: { name?: string; price?: number } | null;
    voucher_data?: { code?: string; discount?: number } | null;
}

const props = defineProps<{
    order: Order;
    isGuest: boolean;
    whatsappNumber: string | null;
}>();

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const isBankTransfer = computed(() => props.order.payment_method === 'bank_transfer');
const isMidtrans = computed(() => props.order.payment_method === 'midtrans');
const isCancelled = computed(() => props.order.status === 'cancelled');
const needsPayment = computed(() => !props.order.is_paid && !isCancelled.value);

const totalQuantity = computed(() => props.order.items.reduce((sum, item) => sum + item.quantity, 0));

// Tamu tidak bisa membuka /orders (wajib login): arahkan ke detail pesanannya.
const orderDetailUrl = computed(() => `/orders/${props.order.id}`);

// Status yang dilihat pembeli: yang ditunggu dari pesanan belum bayar adalah
// pembayarannya, bukan "konfirmasi".
const statusInfo = computed(() => {
    if (isCancelled.value) return { text: 'Pesanan Dibatalkan', color: 'text-red-700 bg-red-100' };
    if (needsPayment.value) return { text: 'Menunggu Pembayaran', color: 'text-yellow-700 bg-yellow-100' };
    switch (props.order.status) {
        case 'shipped':
            return { text: 'Sedang Dikirim', color: 'text-purple-700 bg-purple-100' };
        case 'delivered':
        case 'completed':
            return { text: 'Pesanan Selesai', color: 'text-green-700 bg-green-100' };
        case 'processing':
            return { text: 'Pembayaran Diterima, Sedang Diproses', color: 'text-blue-700 bg-blue-100' };
        default:
            return { text: 'Menunggu Verifikasi Pembayaran', color: 'text-yellow-700 bg-yellow-100' };
    }
});

const headline = computed(() => {
    if (isCancelled.value) return 'Pesanan Dibatalkan';
    if (needsPayment.value) return 'Pesanan Dibuat, Selesaikan Pembayaran';
    return 'Pembayaran Berhasil!';
});

const midtransNames: Record<string, string> = {
    bca_va: 'BCA Virtual Account',
    bni_va: 'BNI Virtual Account',
    bri_va: 'BRI Virtual Account',
    permata_va: 'Permata Virtual Account',
    echannel: 'Mandiri Bill Payment',
    qris: 'QRIS',
    other_qris: 'QRIS',
    gopay: 'GoPay',
    shopeepay: 'ShopeePay',
    credit_card: 'Kartu Kredit/Debit',
    bank_transfer: 'Virtual Account',
};

const paymentName = computed(() => {
    if (isBankTransfer.value) return 'Transfer Bank (Manual)';
    if (isMidtrans.value) {
        const type = props.order.midtrans_payment_type?.toLowerCase() ?? '';
        return midtransNames[type] ? `${midtransNames[type]} (Otomatis)` : 'Pembayaran Otomatis';
    }
    if (props.order.payment_method === 'cod') return 'Bayar di Tempat (COD)';
    return props.order.payment_method;
});

// Logo lokal (public/logo), bukan hotlink ke situs lain
const paymentLogo = (name: string) => {
    const value = name.toLowerCase();
    if (value.includes('bca')) return '/logo/bca.png';
    if (value.includes('mandiri') || value.includes('echannel')) return '/logo/mandiri.png';
    if (value.includes('bni')) return '/logo/BNI.png';
    if (value.includes('bri')) return '/logo/BRI.png';
    if (value.includes('qris')) return '/logo/qris.png';
    return null;
};

const logo = computed(() => {
    if (isBankTransfer.value && props.order.bank_account) return paymentLogo(props.order.bank_account.bank_name);
    if (isMidtrans.value) return paymentLogo(props.order.midtrans_payment_type ?? '');
    return null;
});

const copied = ref<string | null>(null);
let copiedTimer: ReturnType<typeof setTimeout> | undefined;
const copyText = async (key: string, value: string) => {
    try {
        await navigator.clipboard.writeText(value);
    } catch {
        const textArea = document.createElement('textarea');
        textArea.value = value;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
    }
    copied.value = key;
    clearTimeout(copiedTimer);
    copiedTimer = setTimeout(() => { copied.value = null; }, 2000);
};

// Kirim bukti transfer lewat WhatsApp (belum ada fitur upload di situs)
const whatsappUrl = computed(() => {
    if (!props.whatsappNumber) return null;
    const text = `Halo, saya ingin mengirim bukti transfer untuk pesanan ${props.order.order_number} sebesar ${formatPrice(props.order.total)}.`;
    return `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(text)}`;
});

const address = computed(() => props.order.shipping_address || {});
const regionLine = computed(() =>
    [[address.value.subdistrict, address.value.district, address.value.city, address.value.province].filter(Boolean).join(', '), address.value.postal_code].filter(Boolean).join(' ')
);
const isDigitalOnly = computed(() => address.value.province === 'Produk Digital');
</script>

<template>
    <CheckoutLayout>
        <Head title="Konfirmasi Pesanan - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="bg-gray-50">
            <!-- Top Banner -->
            <div class="bg-red-700">
                <div class="max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h1 class="text-white font-bold text-lg">Konfirmasi Pesanan</h1>
                            <p class="text-white text-sm opacity-90">
                                {{ needsPayment ? 'Pesanan Anda sudah kami terima. Selesaikan pembayaran agar segera diproses.' : 'Terima kasih, pesanan Anda kami terima!' }}
                            </p>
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
                            :href="isGuest ? '/' : '/orders'"
                            class="inline-flex items-center text-gray-600 hover:text-red-600 transition-colors font-medium"
                        >
                            <ArrowLeft class="w-4 h-4 mr-2" />
                            {{ isGuest ? 'Kembali ke Beranda' : 'Kembali ke Daftar Pesanan' }}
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
                            <!-- Status -->
                            <div class="bg-white rounded-3xl border border-gray-100 p-4 sm:p-8 text-center lg:text-left overflow-hidden relative">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-bl-full -mr-16 -mt-16 opacity-50"></div>
                                <div class="flex flex-col lg:flex-row items-center lg:items-start space-y-4 lg:space-y-0 lg:space-x-6 relative z-10">
                                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <Clock v-if="needsPayment" class="w-10 h-10 text-red-600" />
                                        <CheckCircle v-else class="w-10 h-10 text-red-600" />
                                    </div>
                                    <div class="flex-1">
                                        <h2 class="text-xl sm:text-3xl font-black text-gray-900 mb-2 tracking-tight">{{ headline }}</h2>
                                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 mb-1">
                                            <p class="text-gray-500 text-sm sm:text-lg">
                                                Nomor pesanan: <span class="font-black text-red-600">{{ order.order_number }}</span>
                                            </p>
                                            <button
                                                type="button"
                                                @click="copyText('order', order.order_number)"
                                                :aria-label="`Salin nomor pesanan ${order.order_number}`"
                                                class="inline-flex items-center gap-1 px-2 py-1 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:bg-gray-50"
                                            >
                                                <Check v-if="copied === 'order'" class="w-3.5 h-3.5 text-green-600" />
                                                <Copy v-else class="w-3.5 h-3.5" />
                                                {{ copied === 'order' ? 'Tersalin' : 'Salin' }}
                                            </button>
                                        </div>
                                        <p class="text-gray-400 mb-3 text-xs sm:text-sm">{{ order.created_at_label }}</p>
                                        <p v-if="isGuest" class="text-xs sm:text-sm text-gray-600 bg-gray-50 border border-gray-100 rounded-xl px-3 py-2 mb-4 sm:mb-6">
                                            Simpan nomor pesanan ini. Anda bisa memantau pesanan kapan saja lewat
                                            <Link href="/orders/tracking" class="font-semibold text-red-700 hover:underline">Lacak Pesanan</Link>
                                            dengan nomor ini dan email atau nomor HP Anda.
                                        </p>

                                        <div class="inline-flex items-center px-4 sm:px-6 py-2 sm:py-2.5 rounded-full" :class="statusInfo.color">
                                            <Clock class="w-4 h-4 sm:w-5 sm:h-5 mr-2" />
                                            <span class="font-black uppercase tracking-widest text-[10px] sm:text-xs">{{ statusInfo.text }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Instruksi pembayaran: transfer manual -->
                            <div v-if="needsPayment && isBankTransfer && order.bank_account" class="bg-white rounded-3xl border-2 border-red-200 overflow-hidden">
                                <div class="px-4 sm:px-8 py-4 bg-red-50 border-b border-red-100 flex items-center space-x-3">
                                    <Wallet class="w-5 h-5 text-red-600" />
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Selesaikan Pembayaran</h3>
                                </div>
                                <div class="p-4 sm:p-8 space-y-5">
                                    <div>
                                        <p class="text-xs sm:text-sm text-gray-500 font-medium mb-1">Transfer tepat sebesar</p>
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-2xl sm:text-3xl font-black text-red-700">{{ formatPrice(order.total) }}</p>
                                            <button
                                                type="button"
                                                @click="copyText('total', String(order.total))"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                                            >
                                                <Check v-if="copied === 'total'" class="w-4 h-4 text-green-600" />
                                                <Copy v-else class="w-4 h-4" />
                                                {{ copied === 'total' ? 'Tersalin' : 'Salin' }}
                                            </button>
                                        </div>
                                    </div>

                                    <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                        <p class="text-xs sm:text-sm text-gray-500 font-medium mb-2">Ke rekening</p>
                                        <div class="flex items-center gap-3 mb-2">
                                            <div v-if="logo" class="w-12 h-8 bg-white rounded border border-gray-100 flex items-center justify-center p-1">
                                                <img :src="logo" :alt="order.bank_account.bank_name" class="max-w-full max-h-full object-contain" />
                                            </div>
                                            <p class="font-black text-gray-900 text-base sm:text-lg">{{ order.bank_account.bank_name }}</p>
                                        </div>
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-lg sm:text-xl font-mono font-bold text-gray-900 break-all">{{ order.bank_account.account_number }}</p>
                                            <button
                                                type="button"
                                                @click="copyText('account', order.bank_account.account_number)"
                                                class="inline-flex flex-shrink-0 items-center gap-1.5 px-3 py-2 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50"
                                            >
                                                <Check v-if="copied === 'account'" class="w-4 h-4 text-green-600" />
                                                <Copy v-else class="w-4 h-4" />
                                                {{ copied === 'account' ? 'Tersalin' : 'Salin' }}
                                            </button>
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">a.n. <span class="font-bold">{{ order.bank_account.account_name }}</span></p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-600 mb-3">Setelah transfer, kirim foto bukti transfer beserta nomor pesanan agar pesanan segera kami proses.</p>
                                        <a
                                            v-if="whatsappUrl"
                                            :href="whatsappUrl"
                                            target="_blank"
                                            rel="noopener"
                                            class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-2xl"
                                        >
                                            <MessageCircle class="w-5 h-5" />
                                            Kirim Bukti Transfer via WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Instruksi pembayaran: Midtrans belum dibayar -->
                            <div v-if="needsPayment && isMidtrans" class="bg-white rounded-3xl border-2 border-red-200 p-4 sm:p-8">
                                <div class="flex items-center space-x-3 mb-3">
                                    <Wallet class="w-5 h-5 text-red-600" />
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Selesaikan Pembayaran</h3>
                                </div>
                                <p class="text-sm text-gray-600 mb-4">
                                    Pembayaran sebesar <span class="font-bold text-gray-900">{{ formatPrice(order.total) }}</span> belum kami terima.
                                    Jika sudah membayar, status akan diperbarui otomatis dalam beberapa menit.
                                </p>
                                <Link
                                    :href="orderDetailUrl"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-4 rounded-2xl"
                                >
                                    <CreditCard class="w-5 h-5" />
                                    Bayar Sekarang
                                </Link>
                            </div>

                            <!-- Rincian Pembayaran -->
                            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <div class="px-4 sm:px-8 py-4 sm:py-5 bg-gray-50 border-b border-gray-50">
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Rincian Pembayaran</h3>
                                </div>

                                <div class="p-4 sm:p-8 space-y-3">
                                    <div class="flex justify-between text-sm sm:text-base">
                                        <span class="text-gray-600">Subtotal ({{ totalQuantity }} barang)</span>
                                        <span class="font-medium text-gray-900">{{ formatPrice(order.subtotal) }}</span>
                                    </div>
                                    <div v-if="!isDigitalOnly" class="flex justify-between text-sm sm:text-base">
                                        <span class="text-gray-600">Ongkos Kirim<span v-if="order.shipping_method?.name"> ({{ order.shipping_method.name }})</span></span>
                                        <span class="font-medium text-gray-900">{{ formatPrice(order.shipping_cost) }}</span>
                                    </div>
                                    <div v-if="order.discount > 0" class="flex justify-between text-sm sm:text-base">
                                        <span class="text-gray-600">Diskon Voucher<span v-if="order.voucher_data?.code"> ({{ order.voucher_data.code }})</span></span>
                                        <span class="font-medium text-green-700">-{{ formatPrice(order.discount) }}</span>
                                    </div>
                                    <div class="pt-4 border-t border-dashed border-gray-200 flex justify-between items-center">
                                        <span class="text-base sm:text-xl font-bold text-gray-900">Total</span>
                                        <span class="text-xl sm:text-3xl font-black text-red-700">{{ formatPrice(order.total) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-2 text-sm">
                                        <span class="text-gray-500">Metode Pembayaran</span>
                                        <span class="flex items-center gap-2 font-semibold text-gray-900">
                                            <img v-if="logo && isMidtrans" :src="logo" alt="" class="h-5 w-auto object-contain" />
                                            {{ paymentName }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <div class="px-4 sm:px-8 py-4 sm:py-5 bg-gray-50 border-b border-gray-50 flex items-center justify-between">
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Produk yang Dibeli</h3>
                                    <span class="bg-red-100 text-red-700 px-2 sm:px-3 py-1 rounded-lg text-xs sm:text-sm font-black">{{ totalQuantity }} barang</span>
                                </div>

                                <div class="divide-y divide-gray-100">
                                    <div
                                        v-for="item in order.items"
                                        :key="item.id"
                                        class="p-3 sm:p-6"
                                    >
                                        <div class="flex items-center space-x-3 sm:space-x-6">
                                            <img
                                                :src="item.product.image"
                                                :alt="item.product.name"
                                                class="w-16 h-16 sm:w-20 sm:h-20 lg:w-24 lg:h-24 object-cover rounded-2xl border border-gray-100"
                                                @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                            />

                                            <div class="flex-1 min-w-0">
                                                <h4 class="text-sm sm:text-lg font-bold text-gray-900 line-clamp-2">
                                                    <Link v-if="item.product.slug" :href="`/products/${item.product.slug}`" class="hover:text-red-600">{{ item.product.name }}</Link>
                                                    <template v-else>{{ item.product.name }}</template>
                                                </h4>
                                                <p class="text-gray-500 font-medium text-xs sm:text-base">{{ item.quantity }} × {{ formatPrice(item.product.price) }}</p>
                                            </div>

                                            <div class="text-right">
                                                <p class="hidden sm:block text-sm text-gray-400 font-medium mb-1">Subtotal</p>
                                                <p class="text-sm sm:text-xl font-black text-red-700">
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
                            <div v-if="!isDigitalOnly" class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <div class="px-6 py-4 bg-gray-50 border-b border-gray-50">
                                    <div class="flex items-center space-x-3">
                                        <MapPin class="w-5 h-5 text-red-600" />
                                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Alamat Pengiriman</h3>
                                    </div>
                                </div>

                                <div class="p-4 sm:p-6 space-y-3 sm:space-y-4">
                                    <div>
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Penerima</span>
                                        <p class="text-gray-900 font-bold text-base sm:text-lg">{{ address.name }}</p>
                                        <p v-if="address.phone" class="text-gray-600 text-sm">{{ address.phone }}</p>
                                    </div>

                                    <div>
                                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Alamat</span>
                                        <p class="text-gray-700 text-sm sm:text-base leading-relaxed mt-1">
                                            {{ address.address }}<br />
                                            {{ regionLine }}
                                        </p>
                                    </div>

                                    <div v-if="order.shipping_method?.name" class="pt-4 border-t border-gray-100 flex items-center justify-between">
                                        <div>
                                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Metode Pengiriman</span>
                                            <p class="text-gray-900 font-bold">{{ order.shipping_method.name }}</p>
                                        </div>
                                        <Truck class="w-8 h-8 text-red-100" />
                                    </div>
                                </div>
                            </div>

                            <!-- Next Steps -->
                            <div v-if="!isCancelled" class="bg-gradient-to-br from-red-700 to-orange-600 rounded-3xl p-4 sm:p-8 text-white relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-white opacity-10 rounded-full -mr-12 -mt-12"></div>
                                <h3 class="text-lg sm:text-xl font-black mb-4 sm:mb-6 relative z-10">Langkah Selanjutnya</h3>
                                <ol class="space-y-4 sm:space-y-6 relative z-10">
                                    <li v-if="needsPayment" class="flex items-start space-x-3 sm:space-x-4">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0 font-black">1</div>
                                        <div>
                                            <p class="font-bold text-base sm:text-lg">{{ isBankTransfer ? 'Transfer & Kirim Bukti' : 'Selesaikan Pembayaran' }}</p>
                                            <p class="text-xs sm:text-sm text-white/80 leading-relaxed">
                                                {{ isBankTransfer ? 'Transfer sesuai total, lalu kirim bukti transfer lewat WhatsApp. Admin akan memverifikasinya.' : 'Pembayaran otomatis terverifikasi begitu Anda membayar.' }}
                                            </p>
                                        </div>
                                    </li>
                                    <li class="flex items-start space-x-3 sm:space-x-4">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0 font-black">{{ needsPayment ? 2 : 1 }}</div>
                                        <div>
                                            <p class="font-bold text-base sm:text-lg">Proses & Produksi</p>
                                            <p class="text-xs sm:text-sm text-white/80 leading-relaxed">Setelah pembayaran terverifikasi, pesanan Anda masuk ke antrean cetak.</p>
                                        </div>
                                    </li>
                                    <li class="flex items-start space-x-3 sm:space-x-4">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0 font-black">{{ needsPayment ? 3 : 2 }}</div>
                                        <div>
                                            <p class="font-bold text-base sm:text-lg">Pengiriman</p>
                                            <p class="text-xs sm:text-sm text-white/80 leading-relaxed">Pantau status dan nomor resi di halaman detail pesanan.</p>
                                        </div>
                                    </li>
                                </ol>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-1 gap-4">
                                <Link
                                    :href="orderDetailUrl"
                                    class="w-full bg-red-700 text-white py-3 sm:py-4 px-4 sm:px-6 rounded-2xl font-black hover:bg-red-800 transition-all border border-red-600 flex items-center justify-center space-x-2 sm:space-x-3 text-base sm:text-lg active:scale-95"
                                >
                                    <ShoppingBag class="w-6 h-6" />
                                    <span>Lihat Detail Pesanan</span>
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
