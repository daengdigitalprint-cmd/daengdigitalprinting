<template>
    <AdminLayout>
        <Head title="Kurir Toko" />
        
        <div class="px-4 py-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Kurir Toko</h1>
                    <p class="text-gray-600">Kelola kurir internal toko dan layanan pengiriman</p>
                </div>
                <Link
                    :href="'/admin/store-couriers/create'"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2"
                >
                    <Plus class="w-4 h-4" />
                    <span>Tambah Kurir</span>
                </Link>
            </div>


            <!-- Kurir List -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Kurir
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Kode
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Harga
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Berat
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Estimasi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Urutan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="courier in couriers" :key="courier.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div v-if="courier.logo" class="flex-shrink-0 h-10 w-10">
                                            <img :src="courier.logo" :alt="courier.name" class="h-10 w-10 rounded-lg border border-gray-100 bg-white object-contain p-0.5">
                                        </div>
                                        <div v-else class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center">
                                            <Truck class="w-5 h-5 text-gray-500" />
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ courier.name }}</div>
                                            <div class="text-sm text-gray-500">{{ courier.description }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ courier.code }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <div>Base: {{ formatPrice(courier.base_price) }}</div>
                                        <div class="text-gray-500">+{{ formatPrice(courier.price_per_kg) }}/kg</div>
                                        <div class="mt-1 text-xs text-gray-600">Area: {{ courier.service_area || 'Semua kota' }}</div>
                                        <div v-if="courier.free_shipping" class="mt-1 inline-block rounded bg-green-100 px-1.5 py-0.5 text-xs font-semibold text-green-700">
                                            Gratis Ongkir<template v-if="courier.free_shipping_min_order"> min. {{ formatPrice(courier.free_shipping_min_order) }}</template><template v-if="courier.free_shipping_city"> · {{ courier.free_shipping_city }}</template>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ courier.min_weight }} - {{ courier.max_weight }} kg
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">{{ courier.estimated_days }} hari</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="courier.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                    >
                                        {{ courier.is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">{{ courier.sort_order }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <Link
                                            :href="`/admin/store-couriers/${courier.id}/edit`"
                                            class="text-indigo-600 hover:text-indigo-900"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            @click="toggleStatus(courier)"
                                            :class="courier.is_active ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900'"
                                            class="hover:underline"
                                        >
                                            {{ courier.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                        <button
                                            @click="deleteCourier(courier)"
                                            class="text-red-600 hover:text-red-900 hover:underline"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="couriers.length === 0" class="text-center py-12">
                    <Truck class="mx-auto h-12 w-12 text-gray-400" />
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada kurir toko</h3>
                    <p class="mt-1 text-sm text-gray-500">Mulai dengan menambahkan kurir toko pertama.</p>
                    <div class="mt-6">
                        <Link
                            :href="'/admin/store-couriers/create'"
                            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700"
                        >
                            <Plus class="w-4 h-4 mr-2" />
                            Tambah Kurir
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Plus, Truck } from 'lucide-vue-next';
import { alertConfirm, alertSuccess, alertError, toast } from '@/lib/sweetalert';

interface StoreCourier {
    id: number;
    name: string;
    code: string;
    description: string;
    base_price: number;
    price_per_kg: number;
    min_weight: number;
    max_weight: number;
    estimated_days: string;
    is_active: boolean;
    sort_order: number;
    logo?: string;
    free_shipping?: boolean;
    free_shipping_min_order?: number;
    free_shipping_city?: string | null;
    service_area?: string | null;
    notes?: string;
}

interface Props {
    couriers: StoreCourier[];
}

defineProps<Props>();

const page = usePage();
const flashSuccess = computed(() => (page.props.flash as any)?.success);

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(price);
};

const toggleStatus = async (courier: StoreCourier) => {
    try {
        await router.patch(`/admin/store-couriers/${courier.id}/toggle-status`);
        toast.fire({
            icon: 'success',
            title: 'Status kurir berhasil diubah'
        });
    } catch {
        alertError('Error', 'Gagal mengubah status kurir');
    }
};

const deleteCourier = async (courier: StoreCourier) => {
    alertConfirm('Hapus Kurir', `Apakah Anda yakin ingin menghapus kurir "${courier.name}"?`).then(async (result) => {
        if (result.isConfirmed) {
            try {
                await router.delete(`/admin/store-couriers/${courier.id}`);
                alertSuccess('Berhasil', 'Kurir berhasil dihapus');
            } catch {
                alertError('Error', 'Gagal menghapus kurir');
            }
        }
    });
};
</script>
