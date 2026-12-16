<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Package, Clock, CheckCircle, XCircle, Truck, MapPin, User, Star, CreditCard, Copy, Check, MessageCircle, Wallet, Download, AlertTriangle, Mail, RefreshCw, HelpCircle } from 'lucide-vue-next';
import { alertConfirm, alertError } from '@/lib/sweetalert';
import { shouldRedirectToSnap, snapRedirectUrl } from '@/lib/midtrans';

interface OrderItem {
    id: number;
    product_name: string;
    product_slug?: string | null;
    product_image: string;
    quantity: number;
    price: number;
    subtotal: number;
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
    shipping_method_name?: string | null;
    discount: number;
    voucher_code?: string | null;
    total: number;
    created_at_label: string;
    paid_at_label?: string | null;
    delivered_at_label?: string | null;
    payment_method: string;
    tracking_number?: string | null;
    is_digital_only?: boolean;
    shipping_address: Record<string, any>;
    items: OrderItem[];
    bank_account?: {
        bank_name: string;
        account_number: string;
        account_name: string;
    } | null;
    rating?: {
        rating: number;
        comment: string;
        created_at_label: string;
    } | null;
    midtrans_payment_type?: string | null;
    payment_name?: string;
    payment_code?: { label: string; value: string } | null;
    payment_deadline_label?: string | null;
    is_expired?: boolean;
    notes?: string | null;
}

interface Props {
    order: Order;
    isGuest: boolean;
    whatsappNumber: string | null;
    storeEmail?: string | null;
    midtransClientKey?: string;
    paymentTestMode?: boolean;
    midtransSnapUrl?: string;
}

declare global {
    interface Window {
        snap?: {
            pay: (token: string, options?: any) => void;
            embed: (token: string, options?: any) => void;
            hide: () => void;
        };
    }
}

const props = defineProps<Props>();

const isMarkingAsDelivered = ref(false);
const isPaying = ref(false);
const isMidtransLoaded = ref(false);

const isMidtrans = computed(() => props.order.payment_method === 'midtrans');
const isBankTransfer = computed(() => props.order.payment_method === 'bank_transfer');
const isCancelled = computed(() => props.order.status === 'cancelled');
const needsPayment = computed(() => props.order.status === 'pending' && !props.order.is_paid);
// Lewat batas bayar: pesanan akan dibatalkan otomatis, jangan minta bayar lagi
const isExpired = computed(() => needsPayment.value && !!props.order.is_expired);
const canPay = computed(() => needsPayment.value && !isExpired.value);
const isDelivered = computed(() => ['delivered', 'completed'].includes(props.order.status));
const totalQuantity = computed(() => props.order.items.reduce((sum, item) => sum + item.quantity, 0));
const address = computed(() => props.order.shipping_address || {});
const isDigitalOnly = computed(() => !!props.order.is_digital_only || address.value.province === 'Produk Digital');
const regionLine = computed(() =>
    [[address.value.subdistrict, address.value.district, address.value.city, address.value.province].filter(Boolean).join(', '), address.value.postal_code].filter(Boolean).join(' ')
);

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

const loadMidtransSnap = () => {
    if (isMidtransLoaded.value || !props.midtransClientKey || !props.midtransSnapUrl) return;
    if (window.snap) {
        isMidtransLoaded.value = true;
        return;
    }
    const script = document.createElement('script');
    script.src = props.midtransSnapUrl;
    script.setAttribute('data-client-key', props.midtransClientKey);
    script.onload = () => { isMidtransLoaded.value = true; };
    document.head.appendChild(script);
};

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
    loadMidtransSnap();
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

const payNow = async () => {
    if (isPaying.value) return;
    isPaying.value = true;

    try {
        // Token baru tiap kali: token Snap lama bisa sudah kedaluwarsa
        const response = await fetch('/midtrans/create-transaction', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                order_id: props.order.id,
                payment_type: props.order.midtrans_payment_type,
            }),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || !data.success || !data.snap_token) {
            throw new Error(data.message || 'Gagal menyiapkan pembayaran. Silakan coba lagi.');
        }
        const snapToken: string = data.snap_token;

        // Di HP/tablet popup Snap bisa tampil terpotong; arahkan ke halaman
        // pembayaran Midtrans (lihat lib/midtrans.ts).
        if (shouldRedirectToSnap()) {
            const url = snapRedirectUrl(props.midtransSnapUrl, snapToken);
            if (url) {
                window.location.href = url;
                return;
            }
        }

        if (!window.snap) {
            throw new Error('Halaman pembayaran belum siap. Silakan muat ulang halaman.');
        }

        window.snap.pay(snapToken, {
            onSuccess: () => router.reload(),
            onPending: () => router.reload(),
            onError: () => alertError('Pembayaran Gagal', 'Pembayaran gagal diproses. Silakan coba lagi.'),
        });
    } catch (error: any) {
        alertError('Gagal', error?.message || 'Terjadi kesalahan.');
    } finally {
        isPaying.value = false;
    }
};

const markAsDelivered = async () => {
    const result = await alertConfirm(
        'Pesanan Sudah Diterima?',
        'Pastikan barang sudah Anda terima dalam keadaan baik.',
        'Ya, Sudah Diterima'
    );
    if (!result.isConfirmed) return;

    isMarkingAsDelivered.value = true;
    try {
        const response = await fetch(`/orders/${props.order.id}/mark-delivered`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'Accept': 'application/json',
            },
            body: JSON.stringify({}),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Gagal menandai pesanan sebagai diterima.');
        }
        router.reload();
    } catch (error: any) {
        alertError('Gagal', error?.message || 'Terjadi kesalahan.');
    } finally {
        isMarkingAsDelivered.value = false;
    }
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(price);
};

const statusInfo = computed(() => {
    switch (props.order.status) {
        case 'pending':
            if (isExpired.value) {
                return { text: 'Batas Pembayaran Terlewat', hint: `Batas bayar berakhir ${props.order.payment_deadline_label}. Pesanan ini akan dibatalkan otomatis.`, icon: AlertTriangle, color: 'text-red-700 bg-red-100' };
            }
            return isBankTransfer.value
                ? { text: 'Menunggu Pembayaran', hint: 'Sudah transfer? Kirim bukti transfer agar admin segera memverifikasi.', icon: Clock, color: 'text-yellow-700 bg-yellow-100' }
                : { text: 'Menunggu Pembayaran', hint: 'Selesaikan pembayaran agar pesanan diproses.', icon: Clock, color: 'text-yellow-700 bg-yellow-100' };
        case 'processing':
            return isDigitalOnly.value
                ? { text: 'Pembayaran Diterima', hint: 'File siap diunduh di bagian Daftar Produk.', icon: Download, color: 'text-green-700 bg-green-100' }
                : { text: 'Sedang Diproses', hint: 'Pembayaran diterima. Pesanan sedang kami siapkan.', icon: Package, color: 'text-blue-700 bg-blue-100' };
        case 'shipped':
            return { text: 'Sedang Dikirim', hint: 'Pesanan dalam perjalanan ke alamat Anda.', icon: Truck, color: 'text-purple-700 bg-purple-100' };
        case 'delivered':
        case 'completed':
            return { text: 'Pesanan Selesai', hint: 'Pesanan sudah diterima. Terima kasih telah berbelanja!', icon: CheckCircle, color: 'text-green-700 bg-green-100' };
        case 'cancelled':
            return {
                text: 'Pesanan Dibatalkan',
                hint: props.order.is_paid
                    ? 'Pesanan ini dibatalkan setelah dibayar. Hubungi kami dengan menyertakan nomor pesanan untuk pengembalian dana.'
                    : 'Pesanan ini dibatalkan dan tidak perlu dibayar. Silakan buat pesanan baru bila masih ingin membeli.',
                icon: XCircle,
                color: 'text-red-700 bg-red-100',
            };
        default:
            return { text: props.order.status, hint: '', icon: Clock, color: 'text-gray-700 bg-gray-100' };
    }
});

// Langkah pesanan: dibuat → dibayar → diproses → dikirim → diterima.
// Produk digital: dibuat → dibayar → diunduh (tidak ada pengiriman).
const steps = computed(() => (isDigitalOnly.value ? ['Dibuat', 'Dibayar', 'Siap Diunduh'] : ['Dibuat', 'Dibayar', 'Diproses', 'Dikirim', 'Diterima']));
const currentStep = computed(() => {
    if (isDigitalOnly.value) {
        return props.order.is_paid ? 2 : 0;
    }
    switch (props.order.status) {
        case 'processing':
            return 2;
        case 'shipped':
            return 3;
        case 'delivered':
        case 'completed':
            return 4;
        default:
            return props.order.is_paid ? 1 : 0;
    }
});

// Logo lokal (public/logo)
const paymentLogo = computed(() => {
    const value = (isBankTransfer.value ? props.order.bank_account?.bank_name : props.order.midtrans_payment_type)?.toLowerCase() ?? '';
    if (value.includes('bca')) return '/logo/bca.png';
    if (value.includes('mandiri') || value.includes('echannel')) return '/logo/mandiri.png';
    if (value.includes('bni')) return '/logo/BNI.png';
    if (value.includes('bri')) return '/logo/BRI.png';
    if (value.includes('qris')) return '/logo/qris.png';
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

const whatsappUrl = (text: string) =>
    props.whatsappNumber ? `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(text)}` : null;

const proofWhatsappUrl = computed(() =>
    whatsappUrl(`Halo, saya ingin mengirim bukti transfer untuk pesanan ${props.order.order_number} sebesar ${formatPrice(props.order.total)}.`)
);
const helpWhatsappUrl = computed(() =>
    whatsappUrl(`Halo, saya ingin bertanya tentang pesanan ${props.order.order_number}.`)
);

// Cadangan bila nomor WhatsApp toko belum diisi
const mailUrl = (subject: string, body: string) =>
    props.storeEmail ? `mailto:${props.storeEmail}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}` : null;
const page = usePage();
const pageTitle = computed(() => `Detail Pesanan ${props.order.order_number} - ${(page.props as any).name || 'Daeng Digital Printing'}`);

const proofEmailUrl = computed(() =>
    mailUrl(`Bukti transfer pesanan ${props.order.order_number}`, `Halo, saya mengirim bukti transfer untuk pesanan ${props.order.order_number} sebesar ${formatPrice(props.order.total)}. Foto bukti transfer saya lampirkan.`)
);
</script>

<template>
    <StoreLayout>
        <Head :title="pageTitle">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50/50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-100 py-3 px-4 sm:px-6">
                <div class="max-w-7xl mx-auto flex items-center gap-3">
                    <Link
                        :href="isGuest ? '/orders/tracking' : '/orders'"
                        :aria-label="isGuest ? 'Kembali ke Lacak Pesanan' : 'Kembali ke daftar pesanan'"
                        class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center flex-shrink-0 text-gray-600 hover:bg-red-50 hover:text-red-600 transition-colors"
                    >
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                    <div class="min-w-0">
                        <h1 class="text-base font-black text-gray-900">Detail Pesanan</h1>
                        <p class="text-xs font-semibold text-gray-500 truncate">{{ order.order_number }}</p>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 lg:py-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

                    <!-- Status -->
                    <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-100 overflow-hidden">
                        <div class="p-4 sm:p-6 flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0" :class="statusInfo.color">
                                <component :is="statusInfo.icon" class="w-6 h-6" aria-hidden="true" />
                            </div>
                            <div class="min-w-0">
                                <p class="text-lg font-black text-gray-900 leading-tight">{{ statusInfo.text }}</p>
                                <p v-if="statusInfo.hint" class="text-sm text-gray-600 mt-1">{{ statusInfo.hint }}</p>
                                <template v-if="isExpired">
                                    <p class="text-sm text-gray-600 mt-1">Jangan membayar pesanan ini; silakan buat pesanan baru. Sudah terlanjur membayar? Hubungi kami dengan menyertakan nomor pesanan.</p>
                                    <div class="flex flex-wrap gap-2 mt-3">
                                        <Link href="/products" class="inline-flex items-center h-10 px-4 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800">Belanja Lagi</Link>
                                        <Link href="/help" class="inline-flex items-center h-10 px-4 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">Hubungi Kami</Link>
                                    </div>
                                </template>
                                <p v-else-if="canPay && order.payment_deadline_label" class="text-sm text-amber-800 mt-1">Bayar sebelum <strong>{{ order.payment_deadline_label }}</strong>.</p>
                                <div v-if="isCancelled" class="flex flex-wrap gap-2 mt-3">
                                    <Link href="/products" class="inline-flex items-center h-10 px-4 rounded-xl bg-red-700 text-white text-sm font-semibold hover:bg-red-800">Belanja Lagi</Link>
                                    <Link v-if="order.is_paid" href="/help" class="inline-flex items-center h-10 px-4 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">Hubungi Kami</Link>
                                </div>
                                <p class="text-sm text-gray-500 mt-2">Dipesan {{ order.created_at_label }}</p>
                                <p v-if="order.paid_at_label" class="text-sm text-gray-500">Dibayar {{ order.paid_at_label }}</p>
                                <p v-if="order.delivered_at_label" class="text-sm text-gray-500">Diterima {{ order.delivered_at_label }}</p>
                            </div>
                        </div>

                        <!-- Langkah pesanan -->
                        <ol
                            v-if="!isCancelled"
                            aria-label="Tahapan pesanan"
                            class="px-4 sm:px-6 pb-5 grid gap-1"
                            :class="steps.length === 3 ? 'grid-cols-3' : 'grid-cols-5'"
                        >
                            <li
                                v-for="(step, index) in steps"
                                :key="step"
                                class="flex flex-col items-center text-center"
                                :aria-current="index === currentStep ? 'step' : undefined"
                            >
                                <div
                                    class="w-full h-1.5 rounded-full mb-2"
                                    :class="index <= currentStep ? 'bg-red-600' : 'bg-gray-200'"
                                    aria-hidden="true"
                                ></div>
                                <span
                                    class="text-xs sm:text-sm font-semibold"
                                    :class="index === currentStep ? 'text-red-700' : index < currentStep ? 'text-gray-800' : 'text-gray-500'"
                                >{{ step }}<span class="sr-only">{{ index < currentStep ? ' (selesai)' : index === currentStep ? ' (tahap saat ini)' : ' (belum)' }}</span></span>
                            </li>
                        </ol>

                        <!-- Nomor resi -->
                        <div v-if="!isDigitalOnly && ['shipped', 'delivered', 'completed'].includes(order.status)" class="px-4 sm:px-6 pb-5">
                            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                                <p class="text-sm text-gray-500">Nomor resi<span v-if="order.shipping_method_name"> ({{ order.shipping_method_name }})</span></p>
                                <div v-if="order.tracking_number" class="flex items-center justify-between gap-3">
                                    <p class="text-lg font-mono font-bold text-gray-900 break-all">{{ order.tracking_number }}</p>
                                    <button
                                        type="button"
                                        aria-label="Salin nomor resi"
                                        @click="copyText('resi', order.tracking_number)"
                                        class="inline-flex flex-shrink-0 items-center gap-1.5 px-3 py-2 rounded-lg border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50"
                                    >
                                        <Check v-if="copied === 'resi'" class="w-4 h-4 text-green-600" />
                                        <Copy v-else class="w-4 h-4" />
                                        {{ copied === 'resi' ? 'Tersalin' : 'Salin' }}
                                    </button>
                                </div>
                                <p v-else class="text-sm text-gray-700">Belum tersedia. Kami akan mengisinya segera; hubungi kami bila Anda membutuhkannya.</p>
                                <p v-if="order.tracking_number" class="text-sm text-gray-500 mt-1">Lacak di situs atau aplikasi kurir dengan nomor ini.</p>
                            </div>
                        </div>

                        <!-- Dikirim: konfirmasi diterima -->
                        <div v-if="order.status === 'shipped'" class="p-4 sm:p-6 bg-purple-50/50 border-t border-purple-100">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <p class="text-sm font-semibold text-purple-900">Sudah menerima pesanan? Konfirmasi setelah barang Anda periksa.</p>
                                <button
                                    type="button"
                                    @click="markAsDelivered"
                                    :disabled="isMarkingAsDelivered"
                                    class="w-full sm:w-auto px-5 py-3 bg-purple-700 text-white rounded-xl font-bold text-sm hover:bg-purple-800 disabled:opacity-50 transition-all flex items-center justify-center gap-2"
                                >
                                    <CheckCircle v-if="!isMarkingAsDelivered" class="w-4 h-4" />
                                    <span v-else class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                    <span>Pesanan Diterima</span>
                                </button>
                            </div>
                        </div>

                        <!-- Penilaian (khusus akun: ulasan tersimpan per pengguna) -->
                        <div v-if="isDelivered && !order.rating && !isGuest" class="p-4 sm:p-6 border-t border-gray-50">
                            <Link
                                :href="`/rating/${order.id}`"
                                class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-yellow-400 to-orange-400 text-white rounded-xl font-bold text-sm active:scale-95 transition-all"
                            >
                                <Star class="w-5 h-5" />
                                <span>Berikan Penilaian & Ulasan</span>
                            </Link>
                        </div>

                        <div v-if="isDelivered && order.rating" class="p-4 sm:p-6 border-t border-gray-50">
                            <div class="bg-gray-50 rounded-2xl p-4 sm:p-6 border border-gray-100">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="font-bold text-gray-900 text-sm">Penilaian Anda</span>
                                    <div class="flex gap-0.5" :aria-label="`${order.rating.rating} dari 5 bintang`">
                                        <Star v-for="s in 5" :key="s" class="w-4 h-4" :class="s <= order.rating.rating ? 'text-yellow-400 fill-current' : 'text-gray-300'" />
                                    </div>
                                </div>
                                <p v-if="order.rating.comment" class="text-gray-700 italic text-sm mb-3">"{{ order.rating.comment }}"</p>
                                <p class="text-sm text-gray-500">Diberikan {{ order.rating.created_at_label }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pembayaran (di HP tampil tepat setelah status) -->
                    <div class="lg:col-span-4 lg:row-span-2 space-y-6 lg:sticky lg:top-24">
                        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden" :class="canPay ? 'border-2 border-red-200' : ''">
                            <div class="px-4 sm:px-6 py-4 border-b border-gray-50 bg-gray-50/30">
                                <h2 class="text-base font-bold text-gray-900 flex items-center">
                                    <Wallet class="w-4 h-4 mr-2 text-red-600" />
                                    Pembayaran
                                </h2>
                            </div>
                            <div class="p-4 sm:p-6 space-y-5">
                                <!-- Rincian -->
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between gap-3">
                                        <span class="text-gray-600">Subtotal ({{ totalQuantity }} barang)</span>
                                        <span class="font-medium text-gray-900">{{ formatPrice(order.subtotal) }}</span>
                                    </div>
                                    <div v-if="!isDigitalOnly" class="flex justify-between gap-3">
                                        <span class="text-gray-600">Ongkos Kirim<span v-if="order.shipping_method_name"> ({{ order.shipping_method_name }})</span></span>
                                        <span class="font-medium text-gray-900">{{ formatPrice(order.shipping_cost) }}</span>
                                    </div>
                                    <div v-if="order.discount > 0" class="flex justify-between gap-3">
                                        <span class="text-gray-600">Diskon Voucher<span v-if="order.voucher_code"> ({{ order.voucher_code }})</span></span>
                                        <span class="font-medium text-green-700">-{{ formatPrice(order.discount) }}</span>
                                    </div>
                                    <div class="flex justify-between items-center border-t border-dashed border-gray-200 pt-3">
                                        <span class="font-bold text-gray-900">Total</span>
                                        <span class="text-xl font-black text-red-700">{{ formatPrice(order.total) }}</span>
                                    </div>
                                </div>

                                <!-- Metode -->
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-8 bg-white rounded border border-gray-100 flex items-center justify-center p-1 flex-shrink-0">
                                        <img v-if="paymentLogo" :src="paymentLogo" alt="" class="max-w-full max-h-full object-contain" />
                                        <CreditCard v-else class="w-5 h-5 text-gray-400" />
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Metode Pembayaran</p>
                                        <p class="text-sm font-bold text-gray-900">{{ order.payment_name || order.payment_method }}</p>
                                    </div>
                                </div>

                                <!-- Belum bayar: Midtrans -->
                                <div v-if="canPay && isMidtrans" class="space-y-2">
                                    <p v-if="paymentTestMode" role="note" class=" rounded-xl border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900"><strong>MODE UJI COBA</strong> – pembayaran VA/QRIS di sini tidak sungguhan dan tidak akan diproses.</p>
                                    <!-- Nomor VA / kode bayar yang sudah dibuat Midtrans -->
                                    <div v-if="order.payment_code" class="bg-amber-50 rounded-xl p-4 border border-amber-100 mb-2">
                                        <p class="text-xs text-amber-800">{{ order.payment_code.label }}</p>
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-lg font-mono font-black text-amber-950 break-all">{{ order.payment_code.value }}</p>
                                            <button
                                                type="button"
                                                aria-label="Salin nomor pembayaran"
                                                @click="copyText('code', order.payment_code.value)"
                                                class="inline-flex flex-shrink-0 items-center gap-1.5 px-3 py-2 rounded-lg border border-amber-200 bg-white text-sm font-semibold text-amber-900"
                                            >
                                                <Check v-if="copied === 'code'" class="w-4 h-4 text-green-600" />
                                                <Copy v-else class="w-4 h-4" />
                                                {{ copied === 'code' ? 'Tersalin' : 'Salin' }}
                                            </button>
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="payNow"
                                        :disabled="isPaying"
                                        class="w-full py-3 bg-red-700 text-white rounded-xl font-bold text-sm hover:bg-red-800 disabled:opacity-60 transition-all flex items-center justify-center gap-2 active:scale-95"
                                    >
                                        <CreditCard v-if="!isPaying" class="w-5 h-5" />
                                        <span v-else class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                        <span>{{ order.payment_code ? 'Lihat Cara Bayar' : 'Bayar Sekarang' }}</span>
                                    </button>
                                    <button
                                        type="button"
                                        :disabled="isRefreshing"
                                        @click="refreshStatus"
                                        class="w-full h-11 inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:opacity-60"
                                    >
                                        <RefreshCw class="w-4 h-4" :class="{ 'animate-spin': isRefreshing }" aria-hidden="true" />
                                        Saya sudah bayar, cek status
                                    </button>
                                    <p class="text-xs text-gray-500 text-center">Setelah membayar, status di halaman ini diperbarui otomatis dalam beberapa menit.</p>
                                </div>

                                <!-- Belum bayar: transfer manual -->
                                <div v-if="canPay && isBankTransfer && order.bank_account" class="space-y-4">
                                    <div class="bg-amber-50 rounded-xl p-4 border border-amber-100 space-y-3">
                                        <div>
                                            <p class="text-xs text-amber-800">Transfer tepat sebesar</p>
                                            <div class="flex items-center justify-between gap-3">
                                                <p class="text-lg font-black text-amber-950">{{ formatPrice(order.total) }}</p>
                                                <button
                                                    type="button"
                                                    aria-label="Salin jumlah transfer"
                                                    @click="copyText('total', String(order.total))"
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-amber-200 bg-white text-sm font-semibold text-amber-900"
                                                >
                                                    <Check v-if="copied === 'total'" class="w-4 h-4 text-green-600" />
                                                    <Copy v-else class="w-4 h-4" />
                                                    {{ copied === 'total' ? 'Tersalin' : 'Salin' }}
                                                </button>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-xs text-amber-800">Ke rekening {{ order.bank_account.bank_name }}</p>
                                            <div class="flex items-center justify-between gap-3">
                                                <p class="text-lg font-mono font-black text-amber-950 break-all">{{ order.bank_account.account_number }}</p>
                                                <button
                                                    type="button"
                                                    aria-label="Salin nomor rekening"
                                                    @click="copyText('account', order.bank_account.account_number)"
                                                    class="inline-flex flex-shrink-0 items-center gap-1.5 px-3 py-2 rounded-lg border border-amber-200 bg-white text-sm font-semibold text-amber-900"
                                                >
                                                    <Check v-if="copied === 'account'" class="w-4 h-4 text-green-600" />
                                                    <Copy v-else class="w-4 h-4" />
                                                    {{ copied === 'account' ? 'Tersalin' : 'Salin' }}
                                                </button>
                                            </div>
                                            <p class="text-sm text-amber-900">a.n. <span class="font-bold">{{ order.bank_account.account_name }}</span></p>
                                        </div>
                                    </div>
                                    <a
                                        v-if="proofWhatsappUrl"
                                        :href="proofWhatsappUrl"
                                        target="_blank"
                                        rel="noopener"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-xl text-sm"
                                    >
                                        <MessageCircle class="w-5 h-5" />
                                        Kirim Bukti Transfer via WhatsApp
                                    </a>
                                    <a
                                        v-else-if="proofEmailUrl"
                                        :href="proofEmailUrl"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-gray-900 hover:bg-black text-white font-bold py-3 px-4 rounded-xl text-sm"
                                    >
                                        <Mail class="w-5 h-5" />
                                        Kirim Bukti Transfer via Email
                                    </a>
                                    <p v-if="!proofWhatsappUrl && storeEmail" class="text-xs text-gray-500 text-center">Kirim ke {{ storeEmail }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Bantuan -->
                        <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-6 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold text-gray-900">Ada pertanyaan tentang pesanan ini?</p>
                                <p class="text-xs text-gray-500">Hubungi kami dan sebutkan nomor pesanan.</p>
                            </div>
                            <a
                                v-if="helpWhatsappUrl"
                                :href="helpWhatsappUrl"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex flex-shrink-0 items-center gap-1.5 px-3 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                            >
                                <MessageCircle class="w-4 h-4 text-green-600" />
                                Hubungi
                            </a>
                            <Link
                                v-else
                                href="/help"
                                class="inline-flex flex-shrink-0 items-center gap-1.5 px-3 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                            >
                                <HelpCircle class="w-4 h-4 text-red-600" />
                                Bantuan
                            </Link>
                        </div>
                    </div>

                    <!-- Produk & pengiriman -->
                    <div class="lg:col-span-8 lg:col-start-1 space-y-6">
                        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="px-4 sm:px-6 py-4 border-b border-gray-50 bg-gray-50/30 flex items-center justify-between">
                                <h2 class="text-base font-bold text-gray-900">Daftar Produk</h2>
                                <span class="text-xs font-bold text-gray-500">{{ totalQuantity }} barang</span>
                            </div>
                            <div class="divide-y divide-gray-50">
                                <div v-for="item in order.items" :key="item.id" class="p-4 sm:p-6 flex items-start gap-3 sm:gap-4">
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden flex-shrink-0 bg-gray-50 border border-gray-100">
                                        <img
                                            :src="item.product_image"
                                            :alt="item.product_name"
                                            class="w-full h-full object-cover"
                                            @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                        />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm sm:text-base font-bold text-gray-900 line-clamp-2">
                                            <Link v-if="item.product_slug" :href="`/products/${item.product_slug}`" class="hover:text-red-600">{{ item.product_name }}</Link>
                                            <template v-else>{{ item.product_name }}</template>
                                        </h3>
                                        <p class="text-xs sm:text-sm text-gray-500 mt-1">{{ item.quantity }} × {{ formatPrice(item.price) }}</p>
                                        <p class="text-sm sm:text-base font-black text-gray-900 mt-1">{{ formatPrice(item.subtotal) }}</p>
                                        <!-- Produk digital: unduh setelah dibayar -->
                                        <a
                                            v-if="item.download_url"
                                            :href="item.download_url"
                                            class="mt-2 inline-flex items-center gap-1.5 px-4 h-10 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700"
                                        >
                                            <Download class="w-4 h-4" /> Unduh File
                                        </a>
                                        <p v-else-if="item.is_digital && !order.is_paid" class="mt-2 text-xs sm:text-sm text-gray-500">File bisa diunduh setelah pembayaran diterima.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="!isDigitalOnly" class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="px-4 sm:px-6 py-4 border-b border-gray-50 bg-gray-50/30">
                                <h2 class="text-base font-bold text-gray-900 flex items-center">
                                    <MapPin class="w-4 h-4 mr-2 text-green-600" />
                                    Informasi Pengiriman
                                </h2>
                            </div>
                            <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-2">Penerima</p>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 flex-shrink-0">
                                            <User class="w-5 h-5" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-gray-900">{{ address.name }}</p>
                                            <p class="text-sm text-gray-500">{{ address.phone }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500 mb-2">Alamat</p>
                                    <p class="text-sm text-gray-700 leading-relaxed">
                                        {{ address.address }}<br />
                                        {{ regionLine }}
                                    </p>
                                </div>
                                <div v-if="order.shipping_method_name" class="sm:col-span-2 flex items-center gap-3 pt-4 border-t border-gray-100">
                                    <Truck class="w-5 h-5 text-gray-400" />
                                    <div>
                                        <p class="text-xs text-gray-500">Kurir</p>
                                        <p class="text-sm font-bold text-gray-900">{{ order.shipping_method_name }}</p>
                                    </div>
                                </div>
                                <div v-if="order.notes" class="sm:col-span-2">
                                    <p class="text-sm font-medium text-gray-500 mb-1">Catatan</p>
                                    <p class="text-sm text-gray-700">{{ order.notes }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
