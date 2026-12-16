<template>
    <AdminLayout page-title="Statistik Unduhan">
        <Head :title="`Statistik Unduhan - ${product.name}`" />

        <div class="mb-6 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-gray-900">Statistik Unduhan</h1>
                <p class="text-sm text-gray-600 break-words">{{ product.name }}</p>
            </div>
            <Link
                :href="route('admin.digital-products.index')"
                class="self-start sm:self-auto inline-flex items-center text-sm font-medium text-gray-700 bg-white border border-gray-300 px-4 py-2 rounded-lg hover:bg-gray-50"
            >
                ← Kembali ke Produk Digital
            </Link>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Total unduhan</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.total_downloads.toLocaleString('id-ID') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Pembeli dengan akses</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.unique_users.toLocaleString('id-ID') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <p class="text-sm text-gray-500">Mengunduh 7 hari terakhir</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.recent_downloads.toLocaleString('id-ID') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-5 mb-6 text-sm text-gray-700 space-y-1">
            <p><span class="text-gray-500">File:</span> {{ product.digital_file_name || 'Belum ada file' }}</p>
            <p><span class="text-gray-500">Batas unduh per pembeli:</span> {{ product.digital_download_limit ? `${product.digital_download_limit} kali` : 'Tanpa batas' }}</p>
            <p><span class="text-gray-500">Berlaku sampai:</span> {{ product.digital_expires_at ? formatDate(product.digital_expires_at) : 'Tanpa batas waktu' }}</p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <p v-if="downloads.length === 0" class="px-6 py-10 text-center text-sm text-gray-500">
                Belum ada pembeli yang mendapat akses unduhan produk ini.
            </p>
            <div v-else class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembeli</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Diunduh</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Terakhir</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Akses</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="d in downloads" :key="d.id">
                            <td class="px-4 py-3 max-w-[16rem]">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ d.user.name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ d.user.email }}</p>
                            </td>
                            <td class="px-4 py-3 text-right text-sm text-gray-900 whitespace-nowrap">{{ d.download_count }}×</td>
                            <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">{{ d.last_downloaded_at ? formatDate(d.last_downloaded_at) : 'Belum pernah' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span
                                    class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full"
                                    :class="d.is_valid ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'"
                                >
                                    {{ d.is_valid ? 'Masih bisa unduh' : 'Habis / kedaluwarsa' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

interface Download {
    id: number;
    user: { id: number | null; name: string; email: string };
    download_count: number;
    last_downloaded_at: string | null;
    is_valid: boolean;
    created_at: string;
}

defineProps<{
    product: {
        id: number;
        name: string;
        digital_file_name: string | null;
        digital_download_limit: number | null;
        digital_expires_at: string | null;
    };
    downloads: Download[];
    stats: { total_downloads: number; unique_users: number; recent_downloads: number };
}>();

const formatDate = (value: string) =>
    new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
</script>
