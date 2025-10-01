<template>
    <AdminLayout>
        <Head title="Edit Kurir Toko" />
        
        <div class="px-4 py-6">
            <div class="mb-6">
                <Link
                    :href="route('admin.store-couriers.index')"
                    class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 mb-4"
                >
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Kembali ke Kurir Toko
                </Link>
                <h1 class="text-2xl font-bold text-gray-900">Edit Kurir Toko</h1>
                <p class="text-gray-600">Edit informasi kurir toko</p>
            </div>

            <div class="max-w-2xl">
                <form @submit.prevent="submitForm" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Nama Kurir -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Kurir *
                            </label>
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="Contoh: Kurir Toko, GoSend, GrabExpress"
                            />
                        </div>

                        <!-- Kode Kurir -->
                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                                Kode Kurir *
                            </label>
                            <input
                                id="code"
                                v-model="form.code"
                                type="text"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="Contoh: store_courier, gosend, grab_express"
                            />
                            <p class="mt-1 text-sm text-gray-500">Kode unik untuk identifikasi kurir (gunakan underscore untuk spasi)</p>
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Deskripsi
                            </label>
                            <textarea
                                id="description"
                                v-model="form.description"
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="Deskripsi singkat tentang kurir atau layanan"
                            ></textarea>
                        </div>

                        <!-- Harga Base -->
                        <div>
                            <label for="base_price" class="block text-sm font-medium text-gray-700 mb-2">
                                Harga Dasar (Rp) *
                            </label>
                            <input
                                id="base_price"
                                v-model="form.base_price"
                                type="number"
                                required
                                min="0"
                                step="1000"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="0"
                            />
                            <p class="mt-1 text-sm text-gray-500">Harga dasar pengiriman tanpa mempertimbangkan berat</p>
                        </div>

                        <!-- Harga per KG -->
                        <div>
                            <label for="price_per_kg" class="block text-sm font-medium text-gray-700 mb-2">
                                Harga per KG (Rp) *
                            </label>
                            <input
                                id="price_per_kg"
                                v-model="form.price_per_kg"
                                type="number"
                                required
                                min="0"
                                step="1000"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="0"
                            />
                            <p class="mt-1 text-sm text-gray-500">Harga tambahan untuk setiap kilogram berat barang</p>
                        </div>

                        <!-- Berat Minimum -->
                        <div>
                            <label for="min_weight" class="block text-sm font-medium text-gray-700 mb-2">
                                Berat Minimum (kg) *
                            </label>
                            <input
                                id="min_weight"
                                v-model="form.min_weight"
                                type="number"
                                required
                                min="0"
                                step="0.1"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="0.1"
                            />
                        </div>

                        <!-- Berat Maksimum -->
                        <div>
                            <label for="max_weight" class="block text-sm font-medium text-gray-700 mb-2">
                                Berat Maksimum (kg) *
                            </label>
                            <input
                                id="max_weight"
                                v-model="form.max_weight"
                                type="number"
                                required
                                min="0"
                                step="0.1"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="50"
                            />
                        </div>

                        <!-- Estimasi Hari -->
                        <div>
                            <label for="estimated_days" class="block text-sm font-medium text-gray-700 mb-2">
                                Estimasi Pengiriman *
                            </label>
                            <input
                                id="estimated_days"
                                v-model="form.estimated_days"
                                type="text"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="Contoh: 1-2, 2-3, 1"
                            />
                            <p class="mt-1 text-sm text-gray-500">Estimasi waktu pengiriman dalam hari kerja</p>
                        </div>

                        <!-- Logo URL -->
                        <div>
                            <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">
                                URL Logo
                            </label>
                            <input
                                id="logo"
                                v-model="form.logo"
                                type="url"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="https://example.com/logo.png"
                            />
                            <p class="mt-1 text-sm text-gray-500">URL gambar logo kurir (opsional)</p>
                        </div>

                        <!-- Urutan -->
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                                Urutan Tampilan
                            </label>
                            <input
                                id="sort_order"
                                v-model="form.sort_order"
                                type="number"
                                min="0"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="0"
                            />
                            <p class="mt-1 text-sm text-gray-500">Urutan tampilan kurir (semakin kecil semakin atas)</p>
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Catatan
                            </label>
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                placeholder="Catatan tambahan tentang kurir atau layanan"
                            ></textarea>
                        </div>

                        <!-- Status Aktif -->
                        <div class="flex items-center">
                            <input
                                id="is_active"
                                v-model="form.is_active"
                                type="checkbox"
                                class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                            />
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Aktifkan kurir ini
                            </label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                        <Link
                            :href="route('admin.store-couriers.index')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                        >
                            Batal
                        </Link>
                        <button
                            type="submit"
                            :disabled="isSubmitting"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors flex items-center space-x-2"
                        >
                            <div v-if="isSubmitting" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                            <span>{{ isSubmitting ? 'Menyimpan...' : 'Update Kurir' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ArrowLeft } from 'lucide-vue-next';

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
    notes?: string;
}

interface Props {
    courier: StoreCourier;
}

const props = defineProps<Props>();
const isSubmitting = ref(false);

const form = ref({
    name: '',
    code: '',
    description: '',
    base_price: 0,
    price_per_kg: 0,
    min_weight: 0.1,
    max_weight: 50,
    estimated_days: '2-3',
    is_active: true,
    sort_order: 0,
    logo: '',
    notes: ''
});

onMounted(() => {
    // Populate form with existing data
    form.value = { ...props.courier };
});

const submitForm = async () => {
    isSubmitting.value = true;
    
    try {
        await router.put(route('admin.store-couriers.update', props.courier.id), form.value);
    } catch (error) {
        console.error('Error updating courier:', error);
    } finally {
        isSubmitting.value = false;
    }
};
</script>
