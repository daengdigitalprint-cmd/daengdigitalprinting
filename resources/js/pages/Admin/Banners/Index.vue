<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Plus, Edit, Trash2, Eye } from 'lucide-vue-next';
import { alertConfirm } from '@/lib/sweetalert';

interface Banner {
    id: number;
    title: string;
    description?: string;
    image?: string;
    image_url?: string;
    type: 'main' | 'small';
    position: 'left' | 'right';
    button_text?: string;
    button_url?: string;
    badge_text?: string;
    badge_position: 'top-right' | 'top-left';
    gradient_from: string;
    gradient_to: string;
    is_active: boolean;
    sort_order: number;
    created_at: string;
    updated_at: string;
}

interface Props {
    banners: Banner[];
}

defineProps<Props>();

const getTypeLabel = (type: string) => {
    return type === 'main' ? 'Banner Utama' : 'Banner Kecil';
};

const getStatusLabel = (isActive: boolean) => {
    return isActive ? 'Aktif' : 'Nonaktif';
};

const getStatusColor = (isActive: boolean) => {
            return isActive ? 'text-red-600 bg-red-100' : 'text-gray-600 bg-gray-100';
};

const handleDelete = (bannerId: number) => {
    alertConfirm('Hapus Banner', 'Apakah Anda yakin ingin menghapus banner ini?').then((result) => {
        if (result.isConfirmed) {
            router.delete(route('admin.banners.destroy', bannerId));
        }
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Kelola Banner" />

        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Kelola Banner</h1>
                <Link
                    :href="route('admin.banners.create')"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2"
                >
                    <Plus class="w-4 h-4" />
                    <span>Tambah Banner</span>
                </Link>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Banner
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Judul
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tipe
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
                            <tr v-for="banner in banners" :key="banner.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div 
                                            v-if="banner.image_url"
                                            class="w-16 h-12 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0"
                                        >
                                            <img 
                                                :src="banner.image_url" 
                                                :alt="banner.title"
                                                class="w-full h-full object-cover"
                                            />
                                        </div>
                                        <div 
                                            v-else
                                            class="w-16 h-12 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0"
                                        >
                                            <span class="text-xs text-gray-500">No Image</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ banner.title }}</div>
                                    <div v-if="banner.description" class="text-sm text-gray-500 truncate max-w-xs">
                                        {{ banner.description }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                        :class="banner.type === 'main' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'"
                                    >
                                        {{ getTypeLabel(banner.type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                        :class="getStatusColor(banner.is_active)"
                                    >
                                        {{ getStatusLabel(banner.is_active) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ banner.sort_order }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <Link
                                            :href="route('admin.banners.show', banner.id)"
                                            class="text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded-md p-2"
                                            title="Lihat banner"
                                            aria-label="Lihat banner"
                                        >
                                            <Eye class="w-4 h-4" />
                                        </Link>
                                        <Link
                                            :href="route('admin.banners.edit', banner.id)"
                                            class="text-green-600 hover:text-green-900 hover:bg-green-50 rounded-md p-2"
                                            title="Edit banner"
                                            aria-label="Edit banner"
                                        >
                                            <Edit class="w-4 h-4" />
                                        </Link>
                                        <button
                                            @click="handleDelete(banner.id)"
                                            class="text-red-600 hover:text-red-900 hover:bg-red-50 rounded-md p-2"
                                            title="Hapus banner"
                                            aria-label="Hapus banner"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="banners.length === 0" class="text-center py-12">
                    <div class="text-gray-500">
                        <p class="text-lg font-medium">Belum ada banner</p>
                        <p class="text-sm">Mulai dengan menambahkan banner pertama Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
