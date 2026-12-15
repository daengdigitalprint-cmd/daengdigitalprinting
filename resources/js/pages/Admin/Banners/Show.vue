<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ArrowLeft, Edit, Trash2 } from 'lucide-vue-next';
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
    banner: Banner;
}

const props = defineProps<Props>();

const getTypeLabel = (type: string) => {
    return type === 'main' ? 'Banner Utama' : 'Banner Kecil';
};

const getStatusLabel = (isActive: boolean) => {
    return isActive ? 'Aktif' : 'Nonaktif';
};

const getStatusColor = (isActive: boolean) => {
    return isActive ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100';
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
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
        <Head title="Detail Banner" />

        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <Link
                        :href="route('admin.banners.index')"
                        class="text-gray-600 hover:text-gray-900 mr-4"
                    >
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <h1 class="text-2xl font-bold text-gray-900">Detail Banner</h1>
                </div>
                
                <div class="flex items-center space-x-3">
                    <Link
                        :href="route('admin.banners.edit', banner.id)"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2"
                    >
                        <Edit class="w-4 h-4" />
                        <span>Edit</span>
                    </Link>
                    <button
                        @click="handleDelete(banner.id)"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center space-x-2"
                    >
                        <Trash2 class="w-4 h-4" />
                        <span>Hapus</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Banner Preview -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Preview Banner</h3>
                    
                    <div 
                        class="rounded-lg overflow-hidden"
                        :class="banner.type === 'main' ? 'h-64' : 'h-32'"
                    >
                        <div v-if="banner.image_url" class="w-full h-full">
                            <img 
                                :src="banner.image_url" 
                                :alt="banner.title"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500">No Image</span>
                        </div>
                    </div>
                    
                    <div class="mt-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Tipe:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                :class="banner.type === 'main' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'"
                            >
                                {{ getTypeLabel(banner.type) }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Status:</span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                :class="getStatusColor(banner.is_active)"
                            >
                                {{ getStatusLabel(banner.is_active) }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">Urutan:</span>
                            <span class="text-sm text-gray-900">{{ banner.sort_order }}</span>
                        </div>
                    </div>
                </div>

                <!-- Banner Details -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Banner</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
                            <p class="text-sm text-gray-900">{{ banner.title }}</p>
                        </div>
                        
                        <div v-if="banner.description">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <p class="text-sm text-gray-900">{{ banner.description }}</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Posisi</label>
                                <p class="text-sm text-gray-900">{{ banner.position === 'left' ? 'Kiri' : 'Kanan' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Posisi Badge</label>
                                <p class="text-sm text-gray-900">{{ banner.badge_position === 'top-right' ? 'Atas Kanan' : 'Atas Kiri' }}</p>
                            </div>
                        </div>
                        
                        <div v-if="banner.button_text">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol</label>
                            <p class="text-sm text-gray-900">{{ banner.button_text }}</p>
                        </div>
                        
                        <div v-if="banner.button_url">
                            <label class="block text-sm font-medium text-gray-700 mb-1">URL Tombol</label>
                            <p class="text-sm text-gray-900">{{ banner.button_url }}</p>
                        </div>
                        
                        <div v-if="banner.badge_text">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Teks Badge</label>
                            <p class="text-sm text-gray-900">{{ banner.badge_text }}</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gradient Dari</label>
                                <p class="text-sm text-gray-900">{{ banner.gradient_from }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gradient Ke</label>
                                <p class="text-sm text-gray-900">{{ banner.gradient_to }}</p>
                            </div>
                        </div>
                        
                        <div class="border-t pt-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Dibuat</label>
                                    <p class="text-sm text-gray-900">{{ formatDate(banner.created_at) }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Diperbarui</label>
                                    <p class="text-sm text-gray-900">{{ formatDate(banner.updated_at) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
