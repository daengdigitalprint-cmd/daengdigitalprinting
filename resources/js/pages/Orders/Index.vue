<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Package, Clock, CheckCircle, XCircle, Search, Truck, ChevronRight, ChevronLeft, MessageCircle, CreditCard } from 'lucide-vue-next';

interface Order {
    id: number;
    order_number: string;
    status: string;
    needs_payment: boolean;
    total: number;
    created_at_label: string;
    total_quantity: number;
    product_names: string[];
    first_image: string | null;
    payment_method: string;
    payment_name?: string;
    payment_logo_key?: string | null;
}

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    orders: {
        data: Order[];
        current_page: number;
        last_page: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
        links: PaginationLink[];
    };
    tab: string;
    counts: Record<string, number>;
    whatsappNumber: string | null;
}

const props = defineProps<Props>();

const tabs = [
    { key: 'semua', label: 'Semua' },
    { key: 'berlangsung', label: 'Berlangsung' },
    { key: 'selesai', label: 'Selesai' },
    { key: 'dibatalkan', label: 'Dibatalkan' },
];

const tabUrl = (key: string) => (key === 'semua' ? '/orders' : `/orders?tab=${key}`);
const hasAnyOrder = computed(() => (props.counts.semua ?? 0) > 0);
const currentTabLabel = computed(() => tabs.find((t) => t.key === props.tab)?.label ?? 'Semua');

// Nomor halaman saja (tanpa tautan "« Previous"/"Next »" bawaan Laravel)
const pageLinks = computed(() => props.orders.links.slice(1, -1));

const formatPrice = (price: number) =>
    new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(price);

const statusInfo = (order: Order) => {
    switch (order.status) {
        case 'pending':
            return order.needs_payment
                ? { text: 'Menunggu Pembayaran', icon: Clock, color: 'text-yellow-800 bg-yellow-50 border-yellow-200' }
                : { text: 'Menunggu Verifikasi', icon: Clock, color: 'text-yellow-800 bg-yellow-50 border-yellow-200' };
        case 'processing':
            return { text: 'Diproses', icon: Package, color: 'text-blue-800 bg-blue-50 border-blue-200' };
        case 'shipped':
            return { text: 'Dikirim', icon: Truck, color: 'text-purple-800 bg-purple-50 border-purple-200' };
        case 'delivered':
        case 'completed':
            return { text: 'Selesai', icon: CheckCircle, color: 'text-green-800 bg-green-50 border-green-200' };
        case 'cancelled':
            return { text: 'Dibatalkan', icon: XCircle, color: 'text-red-800 bg-red-50 border-red-200' };
        default:
            return { text: order.status, icon: Clock, color: 'text-gray-700 bg-gray-50 border-gray-200' };
    }
};

const productSummary = (order: Order) => {
    const [first, ...rest] = order.product_names;
    if (!first) return 'Pesanan';
    return rest.length ? `${first} dan ${rest.length} produk lainnya` : first;
};

// Logo lokal (public/logo)
const paymentLogo = (key?: string | null) => {
    const value = key?.toLowerCase() ?? '';
    if (value.includes('bca')) return '/logo/bca.png';
    if (value.includes('mandiri') || value.includes('echannel')) return '/logo/mandiri.png';
    if (value.includes('bni')) return '/logo/BNI.png';
    if (value.includes('bri')) return '/logo/BRI.png';
    if (value.includes('qris')) return '/logo/qris.png';
    return null;
};

const whatsappUrl = (order: Order) => {
    if (!props.whatsappNumber) return null;
    const text = `Halo, saya ingin bertanya tentang pesanan ${order.order_number} (${formatPrice(order.total)}).`;
    return `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(text)}`;
};
</script>

<template>
    <StoreLayout>
        <Head title="Pesanan Saya - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50/50 pb-12">
            <!-- Header -->
            <div class="bg-white border-b border-gray-100 py-3 px-4 sm:px-6">
                <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <Link
                            href="/account"
                            aria-label="Kembali ke akun saya"
                            class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center flex-shrink-0 text-gray-600 hover:bg-red-50 hover:text-red-600 transition-colors"
                        >
                            <ArrowLeft class="w-4 h-4" />
                        </Link>
                        <h1 class="text-base font-black text-gray-900">Pesanan Saya</h1>
                    </div>
                    <Link
                        href="/orders/tracking"
                        class="flex items-center gap-2 px-3 py-2 text-sm font-semibold text-gray-700 rounded-xl border border-gray-200 hover:border-red-200 hover:text-red-700 transition-colors"
                    >
                        <Search class="w-4 h-4" />
                        <span>Lacak</span>
                    </Link>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <!-- Belum ada pesanan sama sekali -->
                <div v-if="!hasAnyOrder" class="bg-white rounded-3xl border border-gray-100 p-10 sm:p-16 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 border border-gray-100">
                        <Package class="w-10 h-10 text-gray-300" />
                    </div>
                    <h2 class="text-xl font-black text-gray-900 mb-2">Belum ada pesanan</h2>
                    <p class="text-gray-500 mb-8 max-w-sm mx-auto">Mulai berbelanja dan pantau pesanan Anda di sini.</p>
                    <Link
                        href="/products"
                        class="inline-flex items-center px-8 py-3 bg-red-700 text-white rounded-xl font-bold text-sm hover:bg-red-800 transition-all"
                    >
                        Mulai Berbelanja
                    </Link>
                </div>

                <div v-else class="space-y-5">
                    <!-- Tab filter -->
                    <nav aria-label="Filter status pesanan" class="flex items-center gap-2 overflow-x-auto pb-1 -mx-4 px-4 sm:mx-0 sm:px-0">
                        <Link
                            v-for="item in tabs"
                            :key="item.key"
                            :href="tabUrl(item.key)"
                            preserve-scroll
                            :aria-current="tab === item.key ? 'page' : undefined"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-colors border"
                            :class="tab === item.key
                                ? 'bg-red-700 text-white border-red-700'
                                : 'bg-white text-gray-600 border-gray-200 hover:border-red-200 hover:text-red-700'"
                        >
                            {{ item.label }}
                            <span
                                class="text-xs rounded-full px-1.5 min-w-[1.25rem] text-center"
                                :class="tab === item.key ? 'bg-white/20' : 'bg-gray-100 text-gray-500'"
                            >{{ counts[item.key] ?? 0 }}</span>
                        </Link>
                    </nav>

                    <!-- Daftar pesanan -->
                    <div v-if="orders.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        <article
                            v-for="order in orders.data"
                            :key="order.id"
                            class="bg-white rounded-2xl border border-gray-100 overflow-hidden flex flex-col hover:border-red-100 transition-colors"
                        >
                            <div class="px-4 py-3 border-b border-gray-50 flex items-start justify-between gap-3 bg-gray-50/50">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ order.order_number }}</p>
                                    <p class="text-xs text-gray-500">{{ order.created_at_label }}</p>
                                </div>
                                <span
                                    class="inline-flex items-center gap-1 flex-shrink-0 text-xs font-semibold px-2 py-1 rounded-lg border"
                                    :class="statusInfo(order).color"
                                >
                                    <component :is="statusInfo(order).icon" class="w-3.5 h-3.5" />
                                    {{ statusInfo(order).text }}
                                </span>
                            </div>

                            <Link :href="`/orders/${order.id}`" class="p-4 flex-1 flex gap-3 group">
                                <div class="w-16 h-16 flex-shrink-0 bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
                                    <img
                                        v-if="order.first_image"
                                        :src="order.first_image"
                                        alt=""
                                        loading="lazy"
                                        class="w-full h-full object-cover"
                                        @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                    />
                                    <div v-else class="w-full h-full flex items-center justify-center">
                                        <Package class="w-6 h-6 text-gray-300" />
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h2 class="text-sm font-bold text-gray-900 line-clamp-2 group-hover:text-red-700 transition-colors">{{ productSummary(order) }}</h2>
                                    <p class="text-xs text-gray-500 mt-1">{{ order.total_quantity }} barang</p>
                                    <p class="flex items-center gap-1.5 text-xs text-gray-600 mt-1">
                                        <img v-if="paymentLogo(order.payment_logo_key)" :src="paymentLogo(order.payment_logo_key)!" alt="" class="h-3.5 w-auto object-contain" />
                                        {{ order.payment_name || order.payment_method }}
                                    </p>
                                </div>
                            </Link>

                            <div class="px-4 pb-4 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs text-gray-500">Total</p>
                                    <p class="text-base font-black text-red-700">{{ formatPrice(order.total) }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a
                                        v-if="whatsappUrl(order)"
                                        :href="whatsappUrl(order)!"
                                        target="_blank"
                                        rel="noopener"
                                        :aria-label="`Tanya pesanan ${order.order_number} via WhatsApp`"
                                        class="w-10 h-10 flex items-center justify-center bg-green-50 text-green-700 rounded-xl border border-green-100 hover:bg-green-100 transition-colors"
                                    >
                                        <MessageCircle class="w-4 h-4" />
                                    </a>
                                    <Link
                                        v-if="order.needs_payment"
                                        :href="`/orders/${order.id}`"
                                        class="inline-flex items-center gap-1.5 px-4 h-10 bg-red-700 text-white rounded-xl text-sm font-bold hover:bg-red-800 transition-colors"
                                    >
                                        <CreditCard class="w-4 h-4" />
                                        Bayar
                                    </Link>
                                    <Link
                                        v-else
                                        :href="`/orders/${order.id}`"
                                        class="inline-flex items-center gap-1 px-4 h-10 bg-gray-900 text-white rounded-xl text-sm font-bold hover:bg-gray-800 transition-colors"
                                    >
                                        Rincian
                                        <ChevronRight class="w-4 h-4" />
                                    </Link>
                                </div>
                            </div>
                        </article>
                    </div>

                    <!-- Tab kosong -->
                    <div v-else class="bg-white rounded-2xl border border-dashed border-gray-200 p-10 text-center">
                        <Clock class="w-8 h-8 text-gray-300 mx-auto mb-3" />
                        <h2 class="text-sm font-bold text-gray-900">Tidak ada pesanan</h2>
                        <p class="text-sm text-gray-500 mt-1">Belum ada pesanan dengan status "{{ currentTabLabel }}".</p>
                    </div>

                    <!-- Halaman -->
                    <nav v-if="orders.last_page > 1" aria-label="Halaman daftar pesanan" class="flex items-center justify-center gap-1 pt-2">
                        <Link
                            v-if="orders.prev_page_url"
                            :href="orders.prev_page_url"
                            aria-label="Halaman sebelumnya"
                            class="w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-600 hover:border-red-200"
                        >
                            <ChevronLeft class="w-4 h-4" />
                        </Link>
                        <template v-for="link in pageLinks" :key="link.label">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                :aria-current="link.active ? 'page' : undefined"
                                class="min-w-10 h-10 px-3 flex items-center justify-center rounded-xl border text-sm font-semibold"
                                :class="link.active ? 'bg-red-700 text-white border-red-700' : 'bg-white text-gray-700 border-gray-200 hover:border-red-200'"
                            >{{ link.label }}</Link>
                            <span v-else class="px-2 text-gray-400">…</span>
                        </template>
                        <Link
                            v-if="orders.next_page_url"
                            :href="orders.next_page_url"
                            aria-label="Halaman berikutnya"
                            class="w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-600 hover:border-red-200"
                        >
                            <ChevronRight class="w-4 h-4" />
                        </Link>
                    </nav>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
