<template>
    <AdminLayout page-title="Dashboard">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 mb-8">
            <!-- Perlu diproses: sudah dibayar, belum dikirim -->
            <Link href="/admin/orders?status=to_process" class="block bg-white rounded-xl shadow-sm border p-5 lg:p-6 hover:shadow-md transition-shadow" :class="stats.toProcess > 0 ? 'border-orange-300 ring-1 ring-orange-200' : 'border-gray-200'">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Perlu Diproses</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.toProcess.toLocaleString('id-ID') }}</p>
                        <p class="text-xs mt-2" :class="stats.toProcess > 0 ? 'text-orange-700 font-semibold' : 'text-gray-400'">
                            {{ stats.toProcess > 0 ? 'Sudah dibayar, segera kirim' : 'Tidak ada yang menunggu' }}
                        </p>
                    </div>
                    <div class="p-3 rounded-xl bg-orange-50 shrink-0">
                        <Clock class="w-7 h-7 text-orange-600" />
                    </div>
                </div>
            </Link>

            <!-- Menunggu pembayaran -->
            <Link href="/admin/orders?status=awaiting_payment" class="block bg-white rounded-xl shadow-sm border border-gray-200 p-5 lg:p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Menunggu Pembayaran</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.awaitingPayment.toLocaleString('id-ID') }}</p>
                        <p class="text-xs text-gray-400 mt-2">Belum dibayar pembeli</p>
                    </div>
                    <div class="p-3 rounded-xl bg-yellow-50 shrink-0">
                        <Hourglass class="w-7 h-7 text-yellow-600" />
                    </div>
                </div>
            </Link>

            <!-- Pendapatan bulan ini -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 lg:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Pendapatan Bulan Ini</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1 truncate">{{ formatPrice(stats.currentMonthRevenue) }}</p>
                        <GrowthBadge :value="stats.revenueGrowth" />
                    </div>
                    <div class="p-3 rounded-xl bg-blue-50 shrink-0">
                        <DollarSign class="w-7 h-7 text-blue-600" />
                    </div>
                </div>
            </div>

            <!-- Pesanan dibayar bulan ini -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 lg:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500">Pesanan Dibayar Bulan Ini</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.currentMonthOrders.toLocaleString('id-ID') }}</p>
                        <GrowthBadge :value="stats.ordersGrowth" />
                    </div>
                    <div class="p-3 rounded-xl bg-green-50 shrink-0">
                        <ShoppingCart class="w-7 h-7 text-green-600" />
                    </div>
                </div>
            </div>
        </div>

        <div v-if="setupIssues.length" role="alert" class="-mt-4 mb-8 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="flex items-center gap-2 font-semibold"><AlertCircle class="w-4 h-4 shrink-0" /> Toko belum siap menerima pembayaran</p>
            <ul class="mt-2 space-y-1.5 pl-6 list-disc">
                <li v-for="issue in setupIssues" :key="issue.message">
                    {{ issue.message }}
                    <Link :href="issue.href" class="font-semibold underline hover:text-red-900">Atur</Link>
                </li>
            </ul>
        </div>

        <Link v-if="stats.lowStockProducts > 0" href="/admin/products" class="-mt-4 mb-8 flex items-center gap-2 rounded-lg border border-orange-200 bg-orange-50 px-4 py-3 text-sm text-orange-800 hover:bg-orange-100">
            <AlertCircle class="w-4 h-4 shrink-0" />
            {{ stats.lowStockProducts }} produk stoknya di bawah 10. Periksa stok produk.
        </Link>

        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Grafik Pendapatan</h3>
                    <p class="text-sm text-gray-500">Pesanan yang sudah dibayar, 12 bulan terakhir</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Total 12 Bulan</p>
                    <p class="text-xl font-bold text-gray-900">{{ formatPrice(yearlyTotal) }}</p>
                </div>
            </div>
            <div class="relative h-72 overflow-x-clip">
                <!-- Y-axis labels -->
                <div class="absolute left-0 top-0 bottom-8 w-16 flex flex-col justify-between text-xs text-gray-400">
                    <span>{{ formatCompact(maxRevenue) }}</span>
                    <span>{{ formatCompact(maxRevenue * 0.75) }}</span>
                    <span>{{ formatCompact(maxRevenue * 0.5) }}</span>
                    <span>{{ formatCompact(maxRevenue * 0.25) }}</span>
                    <span>0</span>
                </div>
                <!-- Chart area -->
                <div class="ml-16 h-full flex items-end space-x-2 pb-8 relative">
                    <!-- Grid lines -->
                    <div class="absolute inset-0 bottom-8 flex flex-col justify-between pointer-events-none">
                        <div class="border-b border-dashed border-gray-100"></div>
                        <div class="border-b border-dashed border-gray-100"></div>
                        <div class="border-b border-dashed border-gray-100"></div>
                        <div class="border-b border-dashed border-gray-100"></div>
                        <div class="border-b border-gray-200"></div>
                    </div>
                    <!-- Bars -->
                    <div
                        v-for="(item, idx) in monthlyRevenue"
                        :key="idx"
                        class="flex-1 flex flex-col items-center group relative"
                    >
                        <div class="relative w-full flex justify-center" :style="{ height: 'calc(100% - 2rem)' }">
                            <div
                                class="w-full max-w-[40px] rounded-t-lg transition-all duration-500 cursor-pointer relative"
                                :class="idx === monthlyRevenue.length - 1 ? 'bg-blue-600' : 'bg-blue-200 hover:bg-blue-400'"
                                :style="{ height: getBarHeight(item.revenue) + '%', minHeight: item.revenue > 0 ? '4px' : '0' }"
                            >
                                <!-- Tooltip -->
                                <div class="absolute -top-16 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs rounded-lg px-3 py-2 opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10 pointer-events-none">
                                    <p class="font-semibold">{{ item.month }}</p>
                                    <p>{{ formatPrice(item.revenue) }}</p>
                                    <p>{{ item.orders }} pesanan</p>
                                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1 w-2 h-2 bg-gray-900 rotate-45"></div>
                                </div>
                            </div>
                        </div>
                        <span class="text-[11px] text-gray-500 mt-2 text-center">{{ item.short }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status Distribution + Top Products -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Order Status Donut -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Status Pesanan</h3>
                <div class="flex justify-center mb-4">
                    <div class="relative w-40 h-40">
                        <svg viewBox="0 0 36 36" class="w-full h-full transform -rotate-90">
                            <circle
                                v-for="(seg, idx) in donutSegments"
                                :key="idx"
                                cx="18" cy="18" r="15.9155"
                                fill="transparent"
                                :stroke="seg.color"
                                stroke-width="3"
                                :stroke-dasharray="seg.dashArray"
                                :stroke-dashoffset="seg.dashOffset"
                                class="transition-all duration-700"
                            />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <p class="text-2xl font-bold text-gray-900">{{ stats.totalOrders }}</p>
                            <p class="text-xs text-gray-500">Total</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-3">
                    <div v-for="(item, status) in statusConfig" :key="status" class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="w-3 h-3 rounded-full mr-2" :style="{ backgroundColor: item.color }"></span>
                            <span class="text-sm text-gray-600">{{ item.label }}</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ orderStatusDistribution[status] || 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Produk Terlaris</h3>
                    <Link href="/admin/products" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</Link>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Produk</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Terjual</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Pendapatan</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="(product, idx) in topProducts" :key="product.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-sm text-gray-500">{{ idx + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-3">
                                        <img
                                            v-if="product.image"
                                            :src="product.image"
                                            :alt="product.name"
                                            class="w-10 h-10 rounded-lg object-cover"
                                            loading="lazy"
                                        />
                                        <div v-else class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                            <Package class="w-5 h-5 text-gray-400" />
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 line-clamp-1">{{ product.name }}</p>
                                            <p class="text-xs text-gray-500">{{ formatPrice(product.price) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="text-sm font-semibold text-gray-900">{{ product.total_sold }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="text-sm font-semibold text-green-600">{{ formatPrice(product.total_revenue) }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                        :class="product.stock < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'"
                                    >
                                        {{ product.stock }}
                                    </span>
                                </td>
                            </tr>
                            <tr v-if="topProducts.length === 0">
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">
                                    Belum ada data penjualan
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Orders + Top Customers -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Orders -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900">Pesanan Terbaru</h3>
                    <Link href="/admin/orders" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</Link>
                </div>
                <div class="divide-y divide-gray-100">
                    <div v-for="order in recentOrders" :key="order.id" class="px-6 py-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center justify-between">
                            <div>
                                <Link :href="`/admin/orders/${order.id}`" class="text-sm font-semibold text-gray-900 hover:text-blue-600">
                                    #{{ order.id }}
                                </Link>
                                <p class="text-xs text-gray-500 mt-0.5">{{ order.customer }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900">{{ formatPrice(order.total) }}</p>
                                <span :class="getStatusClass(order.status)" class="inline-flex px-2 py-0.5 text-[11px] font-semibold rounded-full mt-1">
                                    {{ getStatusText(order.status) }}
                                </span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">{{ formatDate(order.date) }}</p>
                    </div>
                    <div v-if="recentOrders.length === 0" class="px-6 py-8 text-center text-sm text-gray-500">
                        Belum ada pesanan
                    </div>
                </div>
            </div>

            <!-- Top Customers -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900">Pelanggan Setia</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Berdasarkan total belanja</p>
                </div>
                <div class="divide-y divide-gray-100">
                    <div v-for="(customer, idx) in topCustomers" :key="customer.id" class="px-6 py-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-center space-x-4">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm"
                                    :class="[
                                        idx === 0 ? 'bg-yellow-500' : idx === 1 ? 'bg-gray-400' : idx === 2 ? 'bg-amber-600' : 'bg-blue-500'
                                    ]"
                                >
                                    {{ getInitials(customer.name) }}
                                </div>
                                <span v-if="idx < 3" class="absolute -top-1 -right-1 w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold"
                                    :class="idx === 0 ? 'bg-yellow-100 text-yellow-700' : idx === 1 ? 'bg-gray-100 text-gray-700' : 'bg-amber-100 text-amber-700'"
                                >
                                    {{ idx + 1 }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ customer.name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ customer.email }}</p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-sm font-bold text-gray-900">{{ formatPrice(customer.total_spent) }}</p>
                                <p class="text-xs text-gray-500">{{ customer.total_orders }} pesanan</p>
                            </div>
                        </div>
                    </div>
                    <div v-if="topCustomers.length === 0" class="px-6 py-8 text-center text-sm text-gray-500">
                        Belum ada data pelanggan
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { computed, defineComponent, h, type PropType } from 'vue';
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import {
    Package,
    ShoppingCart,
    DollarSign,
    Hourglass,
    Clock,
    TrendingUp,
    TrendingDown,
    AlertCircle,
} from 'lucide-vue-next';

interface SetupIssue {
    message: string;
    href: string;
}

interface Stats {
    totalProducts: number;
    totalOrders: number;
    lowStockProducts: number;
    currentMonthRevenue: number;
    revenueGrowth: number | null;
    currentMonthOrders: number;
    ordersGrowth: number | null;
    toProcess: number;
    awaitingPayment: number;
}

// Perubahan dibanding bulan lalu; tanpa data bulan lalu tidak ada persentase
const GrowthBadge = defineComponent({
    props: { value: { type: Number as PropType<number | null>, default: null } },
    setup(p) {
        return () => p.value === null
            ? h('p', { class: 'text-xs text-gray-400 mt-2' }, 'Belum ada data bulan lalu')
            : h('div', { class: 'flex items-center mt-2' }, [
                h('span', { class: ['inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold', p.value >= 0 ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50'] }, [
                    h(p.value >= 0 ? TrendingUp : TrendingDown, { class: 'w-3 h-3 mr-1' }),
                    `${Math.abs(p.value).toLocaleString('id-ID')}%`,
                ]),
                h('span', { class: 'text-xs text-gray-400 ml-2' }, 'vs bulan lalu'),
            ]);
    },
});

interface MonthlyRevenue {
    month: string;
    short: string;
    revenue: number;
    orders: number;
}

interface Order {
    id: string;
    customer: string;
    total: number;
    status: string;
    payment_method: string;
    date: string;
}

interface TopProduct {
    id: number;
    name: string;
    image: string | null;
    total_sold: number;
    total_revenue: number;
    price: number;
    stock: number;
}

interface TopCustomer {
    id: number;
    name: string;
    email: string;
    total_orders: number;
    total_spent: number;
    joined: string;
}

interface Props {
    setupIssues?: SetupIssue[];
    stats: Stats;
    monthlyRevenue: MonthlyRevenue[];
    recentOrders: Order[];
    topProducts: TopProduct[];
    topCustomers: TopCustomer[];
    orderStatusDistribution: Record<string, number>;
}

const props = withDefaults(defineProps<Props>(), { setupIssues: () => [] });

const statusConfig: Record<string, { label: string; color: string }> = {
    pending: { label: 'Menunggu', color: '#f59e0b' },
    processing: { label: 'Diproses', color: '#3b82f6' },
    shipped: { label: 'Dikirim', color: '#8b5cf6' },
    delivered: { label: 'Diterima', color: '#14b8a6' },
    completed: { label: 'Selesai', color: '#22c55e' },
    cancelled: { label: 'Dibatalkan', color: '#ef4444' },
};

const maxRevenue = computed(() => {
    // Minimal 100rb supaya sumbu tidak berisi pecahan saat belum ada pendapatan
    const max = Math.max(...props.monthlyRevenue.map(m => m.revenue), 100000);
    return max;
});

const yearlyTotal = computed(() => {
    return props.monthlyRevenue.reduce((sum, m) => sum + m.revenue, 0);
});

const getBarHeight = (revenue: number) => {
    if (maxRevenue.value === 0) return 0;
    return Math.max((revenue / maxRevenue.value) * 100, 0);
};

const donutSegments = computed(() => {
    const total = props.stats.totalOrders || 1;
    const circumference = 100;
    let offset = 0;
    const segments: Array<{ color: string; dashArray: string; dashOffset: string }> = [];

    for (const [status, config] of Object.entries(statusConfig)) {
        const count = props.orderStatusDistribution[status] || 0;
        const percent = (count / total) * circumference;
        segments.push({
            color: config.color,
            dashArray: `${percent} ${circumference - percent}`,
            dashOffset: `-${offset}`,
        });
        offset += percent;
    }

    return segments;
});

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const formatCompact = (value: number) => {
    if (value >= 1000000000) return `${(value / 1000000000).toFixed(1)}M`;
    if (value >= 1000000) return `${(value / 1000000).toFixed(1)}Jt`;
    if (value >= 1000) return `${(value / 1000).toFixed(0)}K`;
    return Math.round(value).toString();
};

const getStatusClass = (status: string) => {
    const classes: Record<string, string> = {
        pending: 'bg-yellow-100 text-yellow-800',
        processing: 'bg-blue-100 text-blue-800',
        shipped: 'bg-purple-100 text-purple-800',
        delivered: 'bg-teal-100 text-teal-800',
        completed: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800'
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
};

const getStatusText = (status: string) => {
    const texts: Record<string, string> = {
        pending: 'Menunggu',
        processing: 'Diproses',
        delivered: 'Diterima',
        shipped: 'Dikirim',
        completed: 'Selesai',
        cancelled: 'Dibatalkan'
    };
    return texts[status] || status;
};

const getInitials = (name: string) => {
    return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
};
</script>
