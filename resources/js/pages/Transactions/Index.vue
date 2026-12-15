<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Receipt, CheckCircle2, Clock, XCircle, AlertTriangle, ChevronRight, ChevronLeft, CreditCard } from 'lucide-vue-next';

interface Transaction {
    id: number;
    order_number: string;
    total: number;
    payment_status: 'lunas' | 'menunggu' | 'kedaluwarsa' | 'batal';
    order_cancelled: boolean;
    payment_name: string;
    payment_logo_key: string | null;
    created_at_label: string | null;
    paid_at_label: string | null;
    deadline_label: string | null;
    item_summary: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    transactions: {
        data: Transaction[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
        links: PaginationLink[];
    };
    filter: 'semua' | 'lunas' | 'menunggu' | 'batal';
    counts: Record<'semua' | 'lunas' | 'menunggu' | 'batal', number>;
    totalPaid: number;
}

const props = defineProps<Props>();

const filters = [
    { key: 'semua', label: 'Semua' },
    { key: 'lunas', label: 'Lunas' },
    { key: 'menunggu', label: 'Belum Dibayar' },
    { key: 'batal', label: 'Batal' },
] as const;

const formatPrice = (price: number) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(price);

const statusInfo = {
    lunas: { label: 'Lunas', icon: CheckCircle2, cls: 'bg-green-50 text-green-700 border-green-200' },
    menunggu: { label: 'Belum Dibayar', icon: Clock, cls: 'bg-amber-50 text-amber-800 border-amber-200' },
    kedaluwarsa: { label: 'Kedaluwarsa', icon: AlertTriangle, cls: 'bg-red-50 text-red-700 border-red-200' },
    batal: { label: 'Batal', icon: XCircle, cls: 'bg-gray-100 text-gray-600 border-gray-200' },
} as const;

const paymentLogo = (key?: string | null) => {
    const value = key?.toLowerCase() ?? '';
    if (value.includes('bca')) return '/logo/bca.png';
    if (value.includes('mandiri') || value.includes('echannel')) return '/logo/mandiri.png';
    if (value.includes('bni')) return '/logo/BNI.png';
    if (value.includes('bri')) return '/logo/BRI.png';
    if (value.includes('qris')) return '/logo/qris.png';
    return null;
};

const filterHref = (key: string) => (key === 'semua' ? '/transactions' : `/transactions?status=${key}`);

const emptyText = {
    semua: 'Belum ada transaksi.',
    lunas: 'Belum ada pembayaran yang lunas.',
    menunggu: 'Tidak ada tagihan yang menunggu pembayaran.',
    batal: 'Tidak ada transaksi yang batal atau kedaluwarsa.',
} as const;
</script>

<template>
    <StoreLayout>
        <Head title="Riwayat Transaksi - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50 pb-12">
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-3">
                    <Link href="/account" aria-label="Kembali ke Akun" class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-100">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <h1 class="text-lg font-bold text-gray-900">Riwayat Transaksi</h1>
                </div>
            </div>

            <div class="max-w-3xl mx-auto px-4 sm:px-6 py-4 space-y-4">
                <!-- Ringkasan -->
                <div class="bg-white rounded-2xl border border-gray-200 p-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Total yang sudah dibayar</p>
                        <p class="text-xl font-black text-gray-900">{{ formatPrice(props.totalPaid) }}</p>
                        <p class="text-xs text-gray-500">Tidak termasuk pesanan yang dibatalkan</p>
                    </div>
                    <div class="text-right text-sm text-gray-600">
                        <p>{{ props.counts.lunas }} lunas</p>
                        <p v-if="props.counts.menunggu" class="text-amber-700 font-semibold">{{ props.counts.menunggu }} belum dibayar</p>
                    </div>
                </div>

                <!-- Filter -->
                <nav aria-label="Filter status pembayaran" class="flex gap-2 overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0 pb-1">
                    <Link
                        v-for="f in filters"
                        :key="f.key"
                        :href="filterHref(f.key)"
                        preserve-scroll
                        :aria-current="props.filter === f.key ? 'page' : undefined"
                        class="flex-shrink-0 inline-flex items-center gap-1.5 px-4 h-10 rounded-full border text-sm font-semibold transition-colors"
                        :class="props.filter === f.key ? 'bg-red-600 border-red-600 text-white' : 'bg-white border-gray-200 text-gray-700 hover:bg-gray-50'"
                    >
                        {{ f.label }}
                        <span class="text-xs rounded-full px-1.5 min-w-[20px] text-center" :class="props.filter === f.key ? 'bg-white/20' : 'bg-gray-100 text-gray-600'">{{ props.counts[f.key] }}</span>
                    </Link>
                </nav>

                <!-- Kosong -->
                <div v-if="props.transactions.data.length === 0" class="bg-white rounded-2xl border border-gray-200 text-center py-12 px-4">
                    <Receipt class="w-12 h-12 text-gray-300 mx-auto mb-3" />
                    <p class="text-gray-900 font-semibold mb-1">{{ emptyText[props.filter] }}</p>
                    <Link v-if="props.filter === 'semua'" href="/products" class="inline-flex mt-4 items-center px-5 py-2.5 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700">Mulai Belanja</Link>
                    <Link v-else href="/transactions" class="inline-flex mt-3 text-sm font-semibold text-red-700 hover:underline">Lihat semua transaksi</Link>
                </div>

                <!-- Daftar -->
                <ul v-else class="space-y-3">
                    <li v-for="trx in props.transactions.data" :key="trx.id" class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                        <Link :href="`/orders/${trx.id}`" class="block p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-bold text-gray-900">{{ trx.order_number }}</p>
                                    <p class="text-sm text-gray-500">{{ trx.created_at_label }}</p>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="font-black text-gray-900">{{ formatPrice(trx.total) }}</p>
                                    <span class="mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full border text-xs font-semibold" :class="statusInfo[trx.payment_status].cls">
                                        <component :is="statusInfo[trx.payment_status].icon" class="w-3.5 h-3.5" aria-hidden="true" />
                                        {{ statusInfo[trx.payment_status].label }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-3 flex items-center gap-2 text-sm text-gray-700">
                                <img v-if="paymentLogo(trx.payment_logo_key)" :src="paymentLogo(trx.payment_logo_key)!" alt="" class="h-4 w-auto object-contain" />
                                <CreditCard v-else class="w-4 h-4 text-gray-400" aria-hidden="true" />
                                <span>{{ trx.payment_name }}</span>
                            </div>
                            <p v-if="trx.item_summary" class="mt-1 text-sm text-gray-500 truncate">{{ trx.item_summary }}</p>

                            <p v-if="trx.payment_status === 'lunas' && trx.paid_at_label" class="mt-2 text-sm text-green-700">Dibayar {{ trx.paid_at_label }}</p>
                            <p v-if="trx.order_cancelled" class="mt-1 text-sm text-red-700">Pesanan dibatalkan. Hubungi kami untuk pengembalian dana.</p>
                            <p v-if="trx.payment_status === 'kedaluwarsa'" class="mt-2 text-sm text-red-700">
                                Batas bayar berakhir {{ trx.deadline_label }}. Jangan dibayar; pesanan akan dibatalkan otomatis.
                            </p>
                        </Link>

                        <div v-if="trx.payment_status === 'menunggu'" class="px-4 py-3 bg-amber-50 border-t border-amber-100 flex items-center justify-between gap-3">
                            <p class="text-sm text-amber-900">Bayar sebelum {{ trx.deadline_label }}</p>
                            <Link
                                :href="`/orders/${trx.id}`"
                                class="flex-shrink-0 inline-flex items-center px-4 h-10 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700"
                            >
                                Bayar
                            </Link>
                        </div>
                    </li>
                </ul>

                <!-- Halaman -->
                <nav v-if="props.transactions.last_page > 1" aria-label="Halaman" class="flex items-center justify-between gap-3 pt-2">
                    <Link
                        v-if="props.transactions.prev_page_url"
                        :href="props.transactions.prev_page_url"
                        class="inline-flex items-center gap-1 px-4 h-10 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        <ChevronLeft class="w-4 h-4" aria-hidden="true" /> Sebelumnya
                    </Link>
                    <span v-else></span>
                    <span class="text-sm text-gray-500">Halaman {{ props.transactions.current_page }} dari {{ props.transactions.last_page }}</span>
                    <Link
                        v-if="props.transactions.next_page_url"
                        :href="props.transactions.next_page_url"
                        class="inline-flex items-center gap-1 px-4 h-10 rounded-xl border border-gray-200 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Berikutnya <ChevronRight class="w-4 h-4" aria-hidden="true" />
                    </Link>
                    <span v-else></span>
                </nav>
            </div>
        </div>
    </StoreLayout>
</template>
