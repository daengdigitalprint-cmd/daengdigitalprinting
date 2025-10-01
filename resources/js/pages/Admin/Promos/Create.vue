<template>
    <AdminLayout page-title="Tambah Kode Promo">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Tambah Kode Promo Baru</h1>
                <p class="text-sm text-gray-600">Buat kode promo untuk menarik pelanggan</p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submitForm" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Kode Promo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kode Promo *</label>
                        <input 
                            v-model="form.code"
                            type="text" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Contoh: FLASH50"
                        >
                        <p class="text-xs text-gray-500 mt-1">Kode harus unik dan mudah diingat</p>
                    </div>

                    <!-- Nama Promo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Promo *</label>
                        <input 
                            v-model="form.name"
                            type="text" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Contoh: Flash Sale 50%"
                        >
                    </div>

                    <!-- Deskripsi -->
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                        <textarea 
                            v-model="form.description"
                            rows="3"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Jelaskan detail promo ini"
                        ></textarea>
                    </div>

                    <!-- Tipe Promo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Promo *</label>
                        <select 
                            v-model="form.type"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            <option value="">Pilih Tipe</option>
                            <option value="percentage">Persentase (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                            <option value="shipping">Gratis Ongkir</option>
                        </select>
                    </div>

                    <!-- Nilai Promo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nilai Promo *
                            <span v-if="form.type === 'percentage'">(%)</span>
                            <span v-else-if="form.type === 'fixed'">(Rp)</span>
                        </label>
                        <div class="relative">
                            <span v-if="form.type === 'percentage'" class="absolute left-3 top-2 text-gray-500">%</span>
                            <span v-else-if="form.type === 'fixed'" class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input 
                                v-model="form.value"
                                type="number" 
                                required
                                min="0"
                                :max="form.type === 'percentage' ? 100 : undefined"
                                :class="[
                                    'w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500',
                                    form.type === 'percentage' ? 'pl-8' : form.type === 'fixed' ? 'pl-12' : ''
                                ]"
                                :placeholder="form.type === 'percentage' ? '50' : form.type === 'fixed' ? '10000' : '0'"
                                :disabled="form.type === 'shipping'"
                            >
                        </div>
                    </div>

                    <!-- Minimum Pembelian -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Pembelian (Rp) *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input 
                                v-model="form.min_purchase"
                                type="number" 
                                required
                                min="0"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="100000"
                            >
                        </div>
                    </div>

                    <!-- Maksimum Diskon -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Maksimum Diskon (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input 
                                v-model="form.max_discount"
                                type="number" 
                                min="0"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="500000"
                            >
                        </div>
                    </div>

                    <!-- Batas Penggunaan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Batas Penggunaan *</label>
                        <input 
                            v-model="form.usage_limit"
                            type="number" 
                            required
                            min="1"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="100"
                        >
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select 
                            v-model="form.status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                        </select>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai *</label>
                        <input 
                            v-model="form.start_date"
                            type="date" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>

                    <!-- Tanggal Berakhir -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Berakhir *</label>
                        <input 
                            v-model="form.end_date"
                            type="date" 
                            required
                            :min="form.start_date"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <Link 
                        href="/admin/promos"
                        class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                    >
                        Batal
                    </Link>
                    <button 
                        type="submit"
                        :disabled="isSubmitting"
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors disabled:opacity-50"
                    >
                        <span v-if="isSubmitting">Menyimpan...</span>
                        <span v-else>Simpan Kode Promo</span>
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

const isSubmitting = ref(false);

const form = reactive({
    code: '',
    name: '',
    description: '',
    type: '',
    value: '',
    min_purchase: '',
    max_discount: '',
    usage_limit: '',
    status: 'active',
    start_date: '',
    end_date: '',
});

const submitForm = () => {
    isSubmitting.value = true;
    
    const formData = new FormData();
    formData.append('code', form.code);
    formData.append('name', form.name);
    formData.append('description', form.description);
    formData.append('type', form.type);
    formData.append('value', form.value);
    formData.append('min_purchase', form.min_purchase);
    formData.append('max_discount', form.max_discount);
    formData.append('usage_limit', form.usage_limit);
    formData.append('status', form.status);
    formData.append('start_date', form.start_date);
    formData.append('end_date', form.end_date);

    router.post('/admin/promos', formData, {
        onSuccess: () => {
            isSubmitting.value = false;
        },
        onError: () => {
            isSubmitting.value = false;
        }
    });
};
</script> 
