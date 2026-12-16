<template>
    <AdminLayout page-title="Manajemen Pesanan">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Pesanan</h1>
            <p class="text-sm text-gray-600">Kelola semua pesanan pelanggan</p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-4 sm:p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pesanan</label>
                    <input 
                        v-model="searchQuery"

                        type="search"
                        placeholder="No. pesanan, nama, atau email..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select 
                        v-model="selectedStatus"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="to_process">Perlu diproses (sudah dibayar)</option>
                        <option value="awaiting_payment">Menunggu pembayaran</option>
                        <option v-for="(label, value) in STATUS_TEXT" :key="value" :value="value">{{ label }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                    <select 
                        v-model="selectedPayment"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">Semua Metode</option>
                        <option v-for="(label, value) in PAYMENT_TEXT" :key="value" :value="value">{{ label }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input 
                        v-model="selectedDate"
                        type="date" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <p v-if="props.orders.data.length === 0" class="px-6 py-10 text-center text-sm text-gray-500">
                {{ hasFilters ? 'Tidak ada pesanan yang cocok dengan filter.' : 'Belum ada pesanan.' }}
                <button v-if="hasFilters" type="button" class="ml-1 font-medium text-green-600 hover:underline" @click="resetFilters">Hapus filter</button>
            </p>

            <!-- HP: daftar kartu -->
            <ul v-else class="md:hidden divide-y divide-gray-200">
                <li v-for="order in props.orders.data" :key="order.id">
                    <Link :href="`/admin/orders/${order.id}`" class="block px-4 py-4 hover:bg-gray-50 active:bg-gray-100">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ order.customer }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ order.id }} · {{ order.items.length }} item</p>
                            </div>
                            <p class="text-sm font-semibold text-gray-900 shrink-0">{{ formatPrice(order.total) }}</p>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-3">
                            <span :class="getStatusClass(order.status)" class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full">
                                {{ getStatusText(order.status) }}
                            </span>
                            <span class="text-xs text-gray-500">{{ formatDate(order.created_at) }}</span>
                        </div>
                    </Link>
                </li>
            </ul>

            <!-- Layar lebar: tabel tanpa perlu digeser -->
            <div v-if="props.orders.data.length > 0" class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesanan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="hidden xl:table-cell px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                            <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="order in props.orders.data" :key="order.id" class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900 whitespace-nowrap">{{ order.id }}</div>
                                <div class="text-xs text-gray-500 whitespace-nowrap">{{ formatDate(order.created_at) }} · {{ order.items.length }} item</div>
                            </td>
                            <td class="px-4 py-3 max-w-[14rem]">
                                <div class="text-sm font-medium text-gray-900 truncate">{{ order.customer }}</div>
                                <div class="text-xs text-gray-500 truncate">{{ order.phone !== '-' ? order.phone : order.email }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                {{ formatPrice(order.total) }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span :class="getStatusClass(order.status)" class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                                    {{ getStatusText(order.status) }}
                                </span>
                            </td>
                            <td class="hidden xl:table-cell px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                {{ PAYMENT_TEXT[order.payment_method] || order.payment_method }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                <Link :href="`/admin/orders/${order.id}`" class="inline-flex items-center rounded-md border border-green-600 px-3 py-1.5 text-green-700 hover:bg-green-50">
                                    Detail
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Navigasi halaman -->
            <div v-if="props.orders.last_page > 1 || props.orders.total > 0" class="flex flex-col sm:flex-row items-center justify-between gap-3 px-6 py-4 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    Menampilkan {{ props.orders.from ?? 0 }}–{{ props.orders.to ?? 0 }} dari {{ props.orders.total }} pesanan
                </p>
                <nav v-if="props.orders.last_page > 1" class="flex flex-wrap gap-1" aria-label="Halaman pesanan">
                    <template v-for="(link, index) in props.orders.links" :key="index">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            :class="['min-w-9 h-9 px-3 inline-flex items-center justify-center rounded-md border text-sm', link.active ? 'bg-green-600 border-green-600 text-white' : 'border-gray-300 text-gray-700 hover:bg-gray-50']"
                            :aria-current="link.active ? 'page' : undefined"
                        ><span v-html="pageLabel(link.label)"></span></Link>
                        <span v-else class="min-w-9 h-9 px-3 inline-flex items-center justify-center rounded-md border border-gray-200 text-sm text-gray-300" v-html="pageLabel(link.label)"></span>
                    </template>
                </nav>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed, watch, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

interface OrderItem {
    name: string;
    quantity: number;
    price: number;
}

interface Order {
    id: string;
    customer: string;
    email: string;
    phone: string;
    total: number;
    status: string;
    payment_method: string;
    created_at: string;
    items: OrderItem[];
}

interface PageLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Paginated<T> {
    data: T[];
    links: PageLink[];
    from: number | null;
    to: number | null;
    total: number;
    last_page: number;
}

interface Props {
    orders: Paginated<Order>;
    filters?: { search?: string; status?: string; payment?: string; date?: string };
}

const props = defineProps<Props>();

const STATUS_TEXT: Record<string, string> = {
    pending: 'Menunggu',
    processing: 'Diproses',
    shipped: 'Dikirim',
    delivered: 'Diterima',
    completed: 'Selesai',
    cancelled: 'Dibatalkan',
};
const PAYMENT_TEXT: Record<string, string> = {
    midtrans: 'Midtrans (otomatis)',
    bank_transfer: 'Transfer bank',
    cod: 'Bayar di tempat',
};

// Filter dijalankan di server (sebelumnya hanya menyaring 15 pesanan di halaman ini)
const searchQuery = ref(props.filters?.search ?? '');
const selectedStatus = ref(props.filters?.status ?? '');
const selectedPayment = ref(props.filters?.payment ?? '');
const selectedDate = ref(props.filters?.date ?? '');

const hasFilters = computed(() => !!(searchQuery.value || selectedStatus.value || selectedPayment.value || selectedDate.value));

const applyFilters = () => {
    const params: Record<string, string> = {};
    if (searchQuery.value.trim()) params.search = searchQuery.value.trim();
    if (selectedStatus.value) params.status = selectedStatus.value;
    if (selectedPayment.value) params.payment = selectedPayment.value;
    if (selectedDate.value) params.date = selectedDate.value;
    router.get('/admin/orders', params, { preserveState: true, preserveScroll: true, replace: true });
};

let searchTimer: ReturnType<typeof setTimeout> | undefined;
watch(searchQuery, () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(applyFilters, 400);
});
watch([selectedStatus, selectedPayment, selectedDate], applyFilters);
onUnmounted(() => clearTimeout(searchTimer));

const resetFilters = () => {
    searchQuery.value = '';
    selectedStatus.value = '';
    selectedPayment.value = '';
    selectedDate.value = '';
};

// Label paginasi Laravel: "&laquo; Previous" / "Next &raquo;"
const pageLabel = (label: string) => label
    .replace('&laquo; Previous', '&laquo; Sebelumnya')
    .replace('Next &raquo;', 'Berikutnya &raquo;')
    .replace('pagination.previous', '&laquo; Sebelumnya')
    .replace('pagination.next', 'Berikutnya &raquo;');

const getStatusClass = (status: string) => {
    const classes = {
        pending: 'bg-yellow-100 text-yellow-800',
        processing: 'bg-blue-100 text-blue-800',
        shipped: 'bg-purple-100 text-purple-800',
        delivered: 'bg-teal-100 text-teal-800',
        completed: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800'
    };
    return classes[status as keyof typeof classes] || 'bg-gray-100 text-gray-800';
};

const getStatusText = (status: string) => {
    return STATUS_TEXT[status] || status;
};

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
</script> 
