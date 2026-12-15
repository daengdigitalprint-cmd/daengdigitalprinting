<script setup lang="ts">
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import { CheckCircle, Clock, MapPin, CreditCard, Truck, ArrowLeft, Home, ShoppingBag, Copy, Check, MessageCircle, Wallet, XCircle, AlertTriangle, Mail, Download, RefreshCw, Package } from 'lucide-vue-next';

interface OrderItem {
    id: number;
    product: {
        name: string;
        slug?: string | null;
        price: number;
        image: string;
    };
    quantity: number;
    is_digital?: boolean;
    download_url?: string | null;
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
    payment_name?: string;
    payment_code?: { label: string; value: string } | null;
    payment_deadline?: string | null;
    payment_deadline_label?: string | null;
    is_expired?: boolean;
    bank_account?: { bank_name: string; account_number: string; account_name: string } | null;
    shipping_method?: { name?: string; price?: number } | null;
    voucher_data?: { code?: string; discount?: number } | null;
}

const props = defineProps<{
    order: Order;
    isGuest: boolean;
    whatsappNumber: string | null;
    storeEmail?: string | null;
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
// Lewat batas bayar: pesanan akan dibatalkan otomatis, jangan minta transfer lagi
const isExpired = computed(() => needsPayment.value && !!props.order.is_expired);
const canPay = computed(() => needsPayment.value && !isExpired.value);

const totalQuantity = computed(() => props.order.items.reduce((sum, item) => sum + item.quantity, 0));

// Tamu tidak bisa membuka /orders (wajib login): arahkan ke detail pesanannya.
const orderDetailUrl = computed(() => `/orders/${props.order.id}`);

// Status yang dilihat pembeli: yang ditunggu dari pesanan belum bayar adalah
// pembayarannya, bukan "konfirmasi".
const statusInfo = computed(() => {
    if (isCancelled.value) return { text: 'Pesanan Dibatalkan', color: 'text-red-700 bg-red-100', icon: XCircle };
    if (isExpired.value) return { text: 'Batas Pembayaran Terlewat', color: 'text-red-700 bg-red-100', icon: AlertTriangle };
    if (needsPayment.value) return { text: 'Menunggu Pembayaran', color: 'text-yellow-700 bg-yellow-100', icon: Clock };
    switch (props.order.status) {
        case 'shipped':
            return { text: 'Sedang Dikirim', color: 'text-purple-700 bg-purple-100', icon: Truck };
        case 'delivered':
        case 'completed':
            return { text: 'Pesanan Selesai', color: 'text-green-700 bg-green-100', icon: CheckCircle };
        case 'processing':
            return { text: 'Pembayaran Diterima, Sedang Diproses', color: 'text-blue-700 bg-blue-100', icon: Package };
        default:
            return { text: 'Menunggu Verifikasi Pembayaran', color: 'text-yellow-700 bg-yellow-100', icon: Clock };
    }
});

const headline = computed(() => {
    if (isCancelled.value) return 'Pesanan Dibatalkan';
    if (isExpired.value) return 'Batas Pembayaran Sudah Lewat';
    if (needsPayment.value) return 'Pesanan Dibuat, Selesaikan Pembayaran';
    return 'Pembayaran Berhasil!';
});

// Nama metode dari server (sama dengan halaman detail pesanan; VA menyebut banknya)
const paymentName = computed(() => {
    const name = props.order.payment_name || props.order.payment_method;
    return isMidtrans.value ? `${name} (Otomatis)` : name;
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

// Cadangan bila nomor WhatsApp toko belum diisi
const emailUrl = computed(() => {
    if (!props.storeEmail) return null;
    const subject = `Bukti transfer pesanan ${props.order.order_number}`;
    const body = `Halo, saya mengirim bukti transfer untuk pesanan ${props.order.order_number} sebesar ${formatPrice(props.order.total)}. Foto bukti transfer saya lampirkan.`;
    return `mailto:${props.storeEmail}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
});

// Midtrans: status berubah setelah notifikasi pembayaran tiba. Muat ulang
// data pesanan berkala (maks. ~3 menit) supaya pembeli tidak perlu refresh.
const isRefreshing = ref(false);
let pollTimer: ReturnType<typeof setInterval> | undefined;
let pollCount = 0;
const refreshStatus = () => {
    if (isRefreshing.value) return;
    isRefreshing.value = true;
    router.reload({ only: ['order'], onFinish: () => { isRefreshing.value = false; } });
};
onMounted(() => {
    if (!(canPay.value && isMidtrans.value)) return;
    pollTimer = setInterval(() => {
        pollCount++;
        if (!canPay.value || pollCount > 18) {
            clearInterval(pollTimer);
            return;
        }
        if (document.visibilityState === 'visible') refreshStatus();
    }, 10000);
});
onUnmounted(() => clearInterval(pollTimer));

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
                                {{ isCancelled ? 'Pesanan ini sudah dibatalkan.' : isExpired ? 'Batas pembayaran pesanan ini sudah lewat.' : needsPayment ? 'Pesanan Anda sudah kami terima. Selesaikan pembayaran agar segera diproses.' : 'Terima kasih, pesanan Anda kami terima!' }}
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

                        <nav aria-label="Breadcrumb" class="hidden lg:flex items-center space-x-2 text-sm text-gray-500">
                            <Link href="/" class="hover:text-red-600">Home</Link>
                            <span aria-hidden="true">/</span>
                            <Link :href="isGuest ? '/orders/tracking' : '/orders'" class="hover:text-red-600">{{ isGuest ? 'Lacak Pesanan' : 'Pesanan Saya' }}</Link>
                            <span aria-hidden="true">/</span>
                            <span class="text-red-600 font-semibold" aria-current="page">Konfirmasi</span>
                        </nav>
                    </div>

                    <div class="grid lg:grid-cols-3 gap-8 items-start">
                        <!-- Main Content (Left) -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- Status -->
                            <div class="bg-white rounded-3xl border border-gray-100 p-4 sm:p-8 text-center lg:text-left overflow-hidden relative">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-bl-full -mr-16 -mt-16 opacity-50"></div>
                                <div class="flex flex-col lg:flex-row items-center lg:items-start space-y-4 lg:space-y-0 lg:space-x-6 relative z-10">
                                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <component :is="statusInfo.icon" class="w-10 h-10 text-red-600" aria-hidden="true" />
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
                                            <component :is="statusInfo.icon" class="w-4 h-4 sm:w-5 sm:h-5 mr-2" aria-hidden="true" />
                                            <span class="font-bold text-xs sm:text-sm">{{ statusInfo.text }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Lewat batas bayar -->
                            <div v-if="isExpired" class="bg-white rounded-3xl border-2 border-red-200 p-4 sm:p-8">
                                <div class="flex items-start gap-3">
                                    <AlertTriangle class="w-6 h-6 text-red-600 flex-shrink-0" aria-hidden="true" />
                                    <div class="text-sm text-gray-700 space-y-2">
                                        <p class="font-bold text-gray-900">Batas pembayaran berakhir {{ order.payment_deadline_label }}.</p>
                                        <p>Pesanan ini akan dibatalkan otomatis, jadi jangan melakukan pembayaran untuk pesanan ini. Silakan buat pesanan baru.</p>
                                        <p>Jika Anda sudah terlanjur membayar, hubungi kami dengan menyertakan nomor pesanan.</p>
                                        <div class="flex flex-wrap gap-2 pt-1">
                                            <Link href="/products" class="inline-flex items-center h-10 px-4 rounded-xl bg-red-700 text-white font-semibold hover:bg-red-800">Belanja Lagi</Link>
                                            <Link href="/help" class="inline-flex items-center h-10 px-4 rounded-xl border border-gray-200 font-semibold text-gray-700 hover:bg-gray-50">Hubungi Kami</Link>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Instruksi pembayaran: transfer manual -->
                            <div v-if="canPay && isBankTransfer && order.bank_account" class="bg-white rounded-3xl border-2 border-red-200 overflow-hidden">
                                <div class="px-4 sm:px-8 py-4 bg-red-50 border-b border-red-100 flex items-center space-x-3">
                                    <Wallet class="w-5 h-5 text-red-600" />
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Selesaikan Pembayaran</h3>
                                </div>
                                <div class="p-4 sm:p-8 space-y-5">
                                    <p v-if="order.payment_deadline_label" class="flex items-center gap-2 rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-sm text-amber-900">
                                        <Clock class="w-4 h-4 flex-shrink-0" aria-hidden="true" />
                                        <span>Bayar sebelum <strong>{{ order.payment_deadline_label }}</strong>. Lewat dari itu pesanan dibatalkan otomatis.</span>
                                    </p>
                                    <div>
                                        <p class="text-xs sm:text-sm text-gray-500 font-medium mb-1">Transfer tepat sebesar</p>
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-2xl sm:text-3xl font-black text-red-700">{{ formatPrice(order.total) }}</p>
                                            <button
                                                type="button"
                                                @click="copyText('total', String(order.total))"
                                                aria-label="Salin jumlah transfer"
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
                                                aria-label="Salin nomor rekening"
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
                                        <a
                                            v-else-if="emailUrl"
                                            :href="emailUrl"
                                            class="w-full inline-flex items-center justify-center gap-2 bg-gray-900 hover:bg-black text-white font-bold py-3 px-4 rounded-2xl"
                                        >
                                            <Mail class="w-5 h-5" />
                                            Kirim Bukti Transfer via Email
                                        </a>
                                        <p v-if="!whatsappUrl" class="text-xs text-gray-500 mt-2 text-center">
                                            <template v-if="storeEmail">Kirim ke {{ storeEmail }}. </template>Butuh bantuan? Buka <Link href="/help" class="font-semibold text-red-700 hover:underline">Pusat Bantuan</Link>.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Instruksi pembayaran: Midtrans belum dibayar -->
                            <div v-if="canPay && isMidtrans" class="bg-white rounded-3xl border-2 border-red-200 p-4 sm:p-8">
                                <div class="flex items-center space-x-3 mb-3">
                                    <Wallet class="w-5 h-5 text-red-600" />
                                    <h3 class="text-sm sm:text-base font-black text-gray-900 uppercase tracking-widest">Selesaikan Pembayaran</h3>
                                </div>
                                <p v-if="order.payment_deadline_label" class="flex items-center gap-2 rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 mb-3 text-sm text-amber-900">
                                    <Clock class="w-4 h-4 flex-shrink-0" aria-hidden="true" />
                                    <span>Bayar sebelum <strong>{{ order.payment_deadline_label }}</strong>.</span>
                                </p>
                                <p class="text-sm text-gray-600 mb-4">
                                    Pembayaran sebesar <span class="font-bold text-gray-900">{{ formatPrice(order.total) }}</span> belum kami terima.
                                    Jika sudah membayar, status di halaman ini diperbarui otomatis dalam beberapa menit.
                                </p>

                                <!-- Nomor VA / kode bayar yang sudah dibuat Midtrans -->
                                <div v-if="order.payment_code" class="bg-gray-50 rounded-2xl p-4 border border-gray-100 mb-4">
                                    <p class="text-xs sm:text-sm text-gray-500 font-medium mb-1">{{ order.payment_code.label }}</p>
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="text-lg sm:text-xl font-mono font-bold text-gray-900 break-all">{{ order.payment_code.value }}</p>
                                        <button
                                            type="button"
                                            aria-label="Salin nomor pembayaran"
                                            class="inline-flex flex-shrink-0 items-center gap-1.5 px-3 py-2 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50"
                                            @click="copyText('code', order.payment_code.value)"
                                        >
                                            <Check v-if="copied === 'code'" class="w-4 h-4 text-green-600" />
                                            <Copy v-else class="w-4 h-4" />
                                            {{ copied === 'code' ? 'Tersalin' : 'Salin' }}
                                        </button>
                                    </div>
                                </div>

                                <Link
                                    :href="orderDetailUrl"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-4 rounded-2xl"
                                >
                                    <CreditCard class="w-5 h-5" />
                                    {{ order.payment_code ? 'Lihat Cara Bayar' : 'Bayar Sekarang' }}
                                </Link>
                                <button
                                    type="button"
                                    :disabled="isRefreshing"
                                    class="mt-2 w-full inline-flex items-center justify-center gap-2 h-11 rounded-2xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-60"
                                    @click="refreshStatus"
                                >
                                    <RefreshCw class="w-4 h-4" :class="{ 'animate-spin': isRefreshing }" aria-hidden="true" />
                                    Saya sudah bayar, cek status
                                </button>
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
                                                <a
                                                    v-if="item.download_url"
                                                    :href="item.download_url"
                                                    class="mt-2 inline-flex items-center gap-1.5 h-9 px-3 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800"
                                                >
                                                    <Download class="w-4 h-4" aria-hidden="true" /> Unduh File
                                                </a>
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
                            <div v-if="!isCancelled && !isExpired" class="bg-gradient-to-br from-red-700 to-orange-600 rounded-3xl p-4 sm:p-8 text-white relative overflow-hidden">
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
                                    class="w-full bg-white text-gray-900 py-3 sm:py-4 px-4 sm:px-6 rounded-2xl font-black uppercase tracking-widest transition-all border border-gray-100 flex items-center justify-center space-x-2 sm:space-x-3 text-xs sm:text-sm active:scale-95"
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
