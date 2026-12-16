<template>
    <AdminLayout page-title="Manajemen Kode Promo">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Kode Promo</h1>
                <p class="text-sm text-gray-600">Kelola semua kode promo dan diskon</p>
            </div>
            <Link 
                href="/admin/promos/create"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center"
            >
                <Plus class="w-4 h-4 mr-2" />
                Tambah Kode Promo
            </Link>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Kode</label>
                    <input 
                        v-model="searchQuery"
                        type="text" 
                        placeholder="Kode promo..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                    <select 
                        v-model="selectedType"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">Semua Tipe</option>
                        <option value="percentage">Persentase</option>
                        <option value="fixed">Nominal</option>
                        <option value="shipping">Ongkir</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select 
                        v-model="selectedStatus"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                    >
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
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

        <!-- Promos Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kode
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tipe
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nilai
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Penggunaan
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Periode
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="promo in filteredPromos" :key="promo.id">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ promo.code }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ promo.name }}</div>
                                <div class="text-sm text-gray-500">{{ promo.description }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="getTypeClass(promo.type)" class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                                    {{ getTypeText(promo.type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <span v-if="promo.type === 'percentage'">{{ promo.value }}%</span>
                                    <span v-else-if="promo.type === 'fixed'">{{ formatPrice(promo.value) }}</span>
                                    <span v-else>Gratis</span>
                                </div>
                                <div v-if="promo.max_discount" class="text-xs text-gray-500">
                                    Max: {{ formatPrice(promo.max_discount) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ promo.used_count }} / {{ promo.usage_limit }}</div>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                    <div 
                                        class="bg-green-600 h-2 rounded-full" 
                                        :style="{ width: (promo.used_count / promo.usage_limit * 100) + '%' }"
                                    ></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span :class="getStatusClass(promo.status)" class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                                    {{ getStatusText(promo.status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ formatDate(promo.start_date) }}</div>
                                <div>{{ formatDate(promo.end_date) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <Link 
                                        :href="`/admin/promos/${promo.id}/edit`"
                                        class="text-green-600 hover:text-green-900 hover:bg-green-50 rounded-md p-2"
                                        title="Edit promo"
                                        aria-label="Edit promo"
                                    >
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <button 
                                        @click="deletePromo(promo.id)"
                                        class="text-red-600 hover:text-red-900 hover:bg-red-50 rounded-md p-2"
                                        title="Hapus promo"
                                        aria-label="Hapus promo"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Plus, Edit, Trash2 } from 'lucide-vue-next';
import { alertConfirm, alertSuccess, alertError } from '@/lib/sweetalert';

interface Promo {
    id: number;
    code: string;
    name: string;
    description: string;
    type: string;
    value: number;
    min_purchase: number;
    max_discount: number;
    usage_limit: number;
    used_count: number;
    status: string;
    start_date: string;
    end_date: string;
    created_at: string;
}

interface Props {
    promos: Promo[];
}

const props = defineProps<Props>();

const searchQuery = ref('');
const selectedType = ref('');
const selectedStatus = ref('');
const selectedDate = ref('');

const filteredPromos = computed(() => {
    return props.promos.filter(promo => {
        const matchesSearch = 
            promo.code.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            promo.name.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesType = !selectedType.value || promo.type === selectedType.value;
        const matchesStatus = !selectedStatus.value || promo.status === selectedStatus.value;
        const matchesDate = !selectedDate.value || 
            promo.start_date.startsWith(selectedDate.value) || 
            promo.end_date.startsWith(selectedDate.value);
        
        return matchesSearch && matchesType && matchesStatus && matchesDate;
    });
});

const getTypeClass = (type: string) => {
    const classes = {
        percentage: 'bg-blue-100 text-blue-800',
        fixed: 'bg-purple-100 text-purple-800',
        shipping: 'bg-green-100 text-green-800'
    };
    return classes[type as keyof typeof classes] || 'bg-gray-100 text-gray-800';
};

const getTypeText = (type: string) => {
    const texts = {
        percentage: 'Persentase',
        fixed: 'Nominal',
        shipping: 'Ongkir'
    };
    return texts[type as keyof typeof texts] || type;
};

const getStatusClass = (status: string) => {
    return status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
};

const getStatusText = (status: string) => {
    return status === 'active' ? 'Aktif' : 'Tidak Aktif';
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('id-ID');
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const deletePromo = (id: number) => {
    alertConfirm('Hapus Kode Promo', 'Apakah Anda yakin ingin menghapus kode promo ini?').then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/promos/${id}`, {
                onSuccess: () => alertSuccess('Berhasil', 'Kode promo berhasil dihapus'),
                onError: () => alertError('Error', 'Gagal menghapus kode promo')
            });
        }
    });
};
</script> 
