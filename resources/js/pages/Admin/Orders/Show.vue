<template>
    <AdminLayout page-title="Detail Pesanan">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
                <p class="text-sm text-gray-600">Order ID: {{ order.id }}</p>
            </div>
            <Link 
                href="/admin/orders"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors"
            >
                Kembali ke Daftar
            </Link>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pesanan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status</p>
                            <span :class="getStatusClass(order.status)" class="inline-flex px-2 py-1 text-xs font-medium rounded-full mt-1">
                                {{ getStatusText(order.status) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total</p>
                            <p class="text-lg font-bold text-gray-900">{{ formatPrice(order.total) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Metode Pembayaran</p>
                            <p class="text-sm text-gray-900">{{ getPaymentMethodText(order.payment_method) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Status Pembayaran</p>
                            <span :class="getPaymentStatusClass(order.payment_status)" class="inline-flex px-2 py-1 text-xs font-medium rounded-full mt-1">
                                {{ getPaymentStatusText(order.payment_status) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Tanggal Pesanan</p>
                            <p class="text-sm text-gray-900">{{ formatDate(order.created_at) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                    <div class="space-y-4">
                        <div v-for="item in order.items" :key="item.id" class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                            <img :src="item.image" :alt="item.name" class="w-16 h-16 rounded-lg object-cover">
                            <div class="flex-1">
                                <h4 class="text-sm font-medium text-gray-900">{{ item.name }}</h4>
                                <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">{{ formatPrice(item.price) }}</p>
                                <p class="text-sm text-gray-500">Total: {{ formatPrice(item.price * item.quantity) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Info -->
                <div v-if="order.shipping_info" class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengiriman</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Nomor Resi</p>
                            <p class="text-sm text-gray-900">{{ order.shipping_info.tracking_number || 'Belum diisi' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Metode Pengiriman</p>
                            <p class="text-sm text-gray-900">{{ order.shipping_info.shipping_method || '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Info & Actions -->
            <div class="space-y-6">
                <!-- Customer Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Nama</p>
                            <p class="text-sm text-gray-900">{{ parsedShippingAddress.name || order.customer }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Email</p>
                            <p class="text-sm text-gray-900">{{ parsedShippingAddress.email || order.email || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Telepon</p>
                            <p class="text-sm text-gray-900">{{ parsedShippingAddress.phone || order.phone || '-' }}</p>
                        </div>
                        <div v-if="parsedShippingAddress.address || order.shipping_address">
                            <p class="text-sm font-medium text-gray-500">Alamat Lengkap</p>
                            <div class="text-sm text-gray-900 space-y-1">
                                <p v-if="parsedShippingAddress.address">{{ parsedShippingAddress.address }}</p>
                                <p v-else-if="typeof order.shipping_address === 'string'">{{ order.shipping_address }}</p>
                                <p v-else-if="order.shipping_address?.address">{{ order.shipping_address.address }}</p>
                                <p v-if="parsedShippingAddress.subdistrict || parsedShippingAddress.district">
                                    {{ [parsedShippingAddress.subdistrict && `Kel. ${parsedShippingAddress.subdistrict}`, parsedShippingAddress.district && `Kec. ${parsedShippingAddress.district}`].filter(Boolean).join(', ') }}
                                </p>
                                <p v-if="parsedShippingAddress.province || parsedShippingAddress.city">
                                    {{ [parsedShippingAddress.city, parsedShippingAddress.province].filter(Boolean).join(', ') }}
                                </p>
                                <p v-if="parsedShippingAddress.postal_code">
                                    Kode Pos: {{ parsedShippingAddress.postal_code }}
                                </p>
                                <p v-if="parsedShippingAddress.notes" class="text-gray-500 italic">
                                    Catatan: {{ parsedShippingAddress.notes }}
                                </p>
                            </div>
                        </div>
                        <!-- Debug info -->
                        <div v-if="false" class="mt-4 p-2 bg-gray-100 rounded text-xs">
                            <p><strong>Debug:</strong></p>
                            <p>Shipping Address: {{ JSON.stringify(order.shipping_address) }}</p>
                            <p>Parsed: {{ JSON.stringify(parsedShippingAddress) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status Update -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h3>
                    <form @submit.prevent="updateStatus">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Pesanan</label>
                            <select 
                                v-model="newStatus"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            >
                                <option value="pending">Pending</option>
                                <option value="processing">Diproses</option>
                                <option value="shipped">Dikirim</option>
                                <option value="delivered">Diterima</option>
                                <option value="completed">Selesai</option>
                                <option value="cancelled">Dibatalkan</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="admin-tracking-number" class="block text-sm font-medium text-gray-700 mb-2">Nomor Resi</label>
                            <input
                                id="admin-tracking-number"
                                v-model="trackingNumber"
                                type="text"
                                maxlength="64"
                                autocomplete="off"
                                placeholder="Mis. JP1234567890"
                                :aria-invalid="!!trackingError"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md uppercase focus:outline-none focus:ring-2 focus:ring-green-500"
                            />
                            <p v-if="trackingError" class="mt-1 text-sm text-red-600" role="alert">{{ trackingError }}</p>
                            <p v-else class="mt-1 text-sm text-gray-500">Isi saat status Dikirim. Pembeli melihatnya di detail pesanan.</p>
                        </div>
                        <button 
                            type="submit"
                            class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition-colors"
                        >
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { alertConfirm, alertSuccess } from '@/lib/sweetalert';

interface OrderItem {
    id: number;
    name: string;
    quantity: number;
    price: number;
    image: string;
}

interface ShippingInfo {
    tracking_number: string | null;
    shipping_method: string | null;
    address?: string;
}

interface Order {
    id: string;
    customer: string;
    email: string;
    phone: string;
    address?: string;
    total: number;
    status: string;
    payment_method: string;
    payment_status: string;
    created_at: string;
    items: OrderItem[];
    shipping_info?: ShippingInfo;
    shipping_address?: any;
}

interface Props {
    order: Order;
}

const props = defineProps<Props>();

const newStatus = ref(props.order.status);
const trackingNumber = ref(props.order.shipping_info?.tracking_number ?? '');
const trackingError = ref('');

// Parse shipping address from JSON
const parsedShippingAddress = computed(() => {
    try {
        // If shipping_address is already an object, use it directly
        if (props.order.shipping_address && typeof props.order.shipping_address === 'object') {
            return props.order.shipping_address;
        }
        
        // If shipping_address is a JSON string, parse it
        if (props.order.shipping_address && typeof props.order.shipping_address === 'string') {
            return JSON.parse(props.order.shipping_address);
        }
        
        // Fallback to shipping_info.address (old structure)
        if (props.order.shipping_info?.address) {
            return JSON.parse(props.order.shipping_info.address);
        }
        
        return {
            name: '',
            email: '',
            phone: '',
            address: '',
            province: '',
            city: '',
            postal_code: '',
            notes: ''
        };
    } catch (e) {
        console.error('Failed to parse shipping address:', e);
        return {
            name: '',
            email: '',
            phone: '',
            address: '',
            province: '',
            city: '',
            postal_code: '',
            notes: ''
        };
    }
});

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
    const texts = {
        pending: 'Pending',
        processing: 'Diproses',
        shipped: 'Dikirim',
        delivered: 'Diterima',
        completed: 'Selesai',
        cancelled: 'Dibatalkan'
    };
    return texts[status as keyof typeof texts] || status;
};

const getPaymentStatusClass = (status: string) => {
    const classes = {
        paid: 'bg-green-100 text-green-800',
        pending: 'bg-yellow-100 text-yellow-800',
        failed: 'bg-red-100 text-red-800',
        cancelled: 'bg-gray-100 text-gray-800'
    };
    return classes[status as keyof typeof classes] || 'bg-gray-100 text-gray-800';
};

const getPaymentStatusText = (status: string) => {
    const texts = {
        paid: 'Lunas',
        pending: 'Menunggu Pembayaran',
        failed: 'Gagal',
        cancelled: 'Dibatalkan'
    };
    return texts[status as keyof typeof texts] || status;
};

const getPaymentMethodText = (method: string) => {
    const methods = {
        bank_transfer: 'Transfer Bank',
        e_wallet: 'E-Wallet',
        cod: 'Bayar di Tempat (COD)',
        credit_card: 'Kartu Kredit/Debit'
    };
    return methods[method as keyof typeof methods] || method;
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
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

const updateStatus = () => {
    alertConfirm(
        'Update Status?',
        `Apakah Anda yakin ingin mengubah status pesanan ini menjadi ${getStatusText(newStatus.value)}?`,
        'Ya, Update'
    ).then((result) => {
        if (result.isConfirmed) {
            trackingError.value = '';
            router.patch(`/admin/orders/${props.order.id}/status`, {
                status: newStatus.value,
                tracking_number: trackingNumber.value.trim() || null,
            }, {
                onError: (errors: Record<string, string>) => {
                    trackingError.value = errors.tracking_number || '';
                },
                onSuccess: () => {
                    alertSuccess('Berhasil!', 'Status pesanan berhasil diperbarui.');
                }
            });
        }
    });
};
</script> 
