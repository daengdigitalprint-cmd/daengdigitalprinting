<template>
    <AdminLayout page-title="Detail Pesanan">
        <!-- Header -->
        <div class="mb-6 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
                <p class="text-sm text-gray-600 break-all">No. pesanan: {{ order.id }}</p>
            </div>
            <Link
                href="/admin/orders"
                class="self-start sm:self-auto inline-flex items-center gap-1 text-sm font-medium text-gray-700 bg-white border border-gray-300 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors"
            >
                ← Kembali ke daftar
            </Link>
        </div>

        <!-- Catatan pembeli: sering berisi permintaan desain/cetak -->
        <div v-if="order.notes" class="mb-6 rounded-lg border border-amber-300 bg-amber-50 p-4">
            <p class="text-sm font-semibold text-amber-900">Catatan dari pembeli</p>
            <p class="mt-1 text-sm text-amber-900 whitespace-pre-line break-words">{{ order.notes }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Info -->
                <div class="bg-white rounded-lg shadow p-4 sm:p-6">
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
                            <p v-if="order.paid_at" class="mt-1 text-xs text-gray-500">Dibayar {{ formatDate(order.paid_at) }}</p>
                            <p v-else-if="order.payment_deadline && order.payment_status === 'pending'" class="mt-1 text-xs text-gray-500">Batas bayar {{ formatDate(order.payment_deadline) }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Tanggal Pesanan</p>
                            <p class="text-sm text-gray-900">{{ formatDate(order.created_at) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-lg shadow p-4 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Item Pesanan</h3>
                    <div class="space-y-3">
                        <div v-for="item in order.items" :key="item.id" class="flex items-center gap-3 sm:gap-4 p-3 sm:p-4 border border-gray-200 rounded-lg">
                            <img :src="item.image" :alt="item.name" class="w-14 h-14 sm:w-16 sm:h-16 rounded-lg object-cover shrink-0">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-gray-900 line-clamp-2">{{ item.name }}</h4>
                                <p class="text-sm text-gray-500">{{ item.quantity }} × {{ formatPrice(item.price) }}</p>
                            </div>
                            <p class="text-sm font-semibold text-gray-900 shrink-0">{{ formatPrice(item.price * item.quantity) }}</p>
                        </div>
                    </div>

                    <!-- Rincian biaya -->
                    <dl v-if="order.summary" class="mt-4 border-t border-gray-200 pt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Subtotal produk</dt>
                            <dd class="text-gray-900">{{ formatPrice(order.summary.subtotal) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Ongkos kirim<span v-if="order.shipping_info?.shipping_method"> ({{ order.shipping_info.shipping_method }})</span></dt>
                            <dd class="text-gray-900">{{ formatPrice(order.summary.shipping) }}</dd>
                        </div>
                        <div v-if="order.summary.discount > 0" class="flex justify-between">
                            <dt class="text-gray-600">Diskon<span v-if="order.summary.voucher_code"> ({{ order.summary.voucher_code }})</span></dt>
                            <dd class="text-green-700">−{{ formatPrice(order.summary.discount) }}</dd>
                        </div>
                        <div v-if="otherCharges !== 0" class="flex justify-between">
                            <dt class="text-gray-600">Biaya lain</dt>
                            <dd class="text-gray-900">{{ formatPrice(otherCharges) }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-bold">
                            <dt class="text-gray-900">Total dibayar</dt>
                            <dd class="text-gray-900">{{ formatPrice(order.total) }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Shipping Info -->
                <div v-if="order.shipping_info" class="bg-white rounded-lg shadow p-4 sm:p-6">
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
                <div class="bg-white rounded-lg shadow p-4 sm:p-6">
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
                                <p v-if="parsedShippingAddress.notes && !order.notes" class="text-gray-500 italic">
                                    Catatan: {{ parsedShippingAddress.notes }}
                                </p>
                            </div>
                        </div>
                        <!-- Aksi cepat -->
                        <div class="flex flex-wrap gap-2 pt-1">
                            <a
                                v-if="whatsappUrl"
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700"
                            >
                                <MessageCircle class="w-4 h-4" />
                                Chat WhatsApp
                            </a>
                            <button
                                v-if="fullAddressText"
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                                @click="copyAddress"
                            >
                                <Check v-if="addressCopied" class="w-4 h-4 text-green-600" />
                                <Copy v-else class="w-4 h-4" />
                                {{ addressCopied ? 'Tersalin' : 'Salin alamat' }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Status Update -->
                <div class="bg-white rounded-lg shadow p-4 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Status</h3>
                    <form @submit.prevent="updateStatus">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Pesanan</label>
                            <select 
                                v-model="newStatus"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            >
                                <option value="pending">Menunggu</option>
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
import { Check, Copy, MessageCircle } from 'lucide-vue-next';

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
    paid_at?: string | null;
    payment_deadline?: string | null;
    notes?: string | null;
    summary?: { subtotal: number; shipping: number; discount: number; voucher_code?: string | null };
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
        pending: 'Menunggu',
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
        midtrans: 'Midtrans (otomatis)',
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

// Selisih total dengan rincian (mis. biaya layanan); 0 bila rincian cocok
const otherCharges = computed(() => {
    const s = props.order.summary;
    if (!s) return 0;
    return props.order.total - (s.subtotal + s.shipping - s.discount);
});

// Nomor WhatsApp format internasional (08xx → 628xx)
const whatsappUrl = computed(() => {
    const raw = String(parsedShippingAddress.value.phone || props.order.phone || '').replace(/\D/g, '');
    if (raw.length < 8) return null;
    const number = raw.startsWith('0') ? `62${raw.slice(1)}` : raw;
    const text = `Halo ${parsedShippingAddress.value.name || props.order.customer}, kami dari toko mengenai pesanan ${props.order.id}.`;
    return `https://wa.me/${number}?text=${encodeURIComponent(text)}`;
});

const fullAddressText = computed(() => {
    const a = parsedShippingAddress.value || {};
    if (!a.address) return '';
    return [
        a.name,
        a.phone,
        a.address,
        [a.subdistrict && `Kel. ${a.subdistrict}`, a.district && `Kec. ${a.district}`].filter(Boolean).join(', '),
        [a.city, a.province].filter(Boolean).join(', '),
        a.postal_code,
    ].filter(Boolean).join('\n');
});

const addressCopied = ref(false);
let copiedTimer: ReturnType<typeof setTimeout> | undefined;
const copyAddress = async () => {
    try {
        await navigator.clipboard.writeText(fullAddressText.value);
    } catch {
        const el = document.createElement('textarea');
        el.value = fullAddressText.value;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        el.remove();
    }
    addressCopied.value = true;
    clearTimeout(copiedTimer);
    copiedTimer = setTimeout(() => { addressCopied.value = false; }, 2000);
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
