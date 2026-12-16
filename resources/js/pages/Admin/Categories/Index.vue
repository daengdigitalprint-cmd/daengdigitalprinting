<template>
    <AdminLayout page-title="Manajemen Kategori">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Kategori</h1>
                <p class="text-sm text-gray-600">Kelola kategori produk</p>
            </div>
            <Link 
                href="/admin/categories/create"
                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center"
            >
                <Plus class="w-4 h-4 mr-2" />
                Tambah Kategori
            </Link>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            <div v-for="category in categories" :key="category.id" class="bg-white rounded-lg shadow-sm overflow-hidden border">
                <div class="relative">
                    <div v-if="category.image" class="w-full h-32">
                        <img 
                            :src="category.image" 
                            :alt="category.name" 
                            class="w-full h-full object-cover"
                            @error="($event.target as HTMLImageElement).src = '/images/placeholder-category.svg'"
                        >
                    </div>
                    <div v-else class="w-full h-32 bg-gray-100 flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-8 h-8 mx-auto text-gray-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-xs text-gray-500">No Image</p>
                        </div>
                    </div>
                    <div class="absolute top-1 right-1">
                        <span :class="getStatusClass(category.status)" class="inline-flex px-1.5 py-0.5 text-xs font-medium rounded-full">
                            {{ getStatusText(category.status) }}
                        </span>
                    </div>
                </div>
                <div class="p-3">
                    <h3 class="text-sm font-semibold text-gray-900 mb-1 truncate">{{ category.name }}</h3>
                    <p class="text-xs text-gray-600 mb-2 line-clamp-2">{{ category.description }}</p>
                    <div class="flex items-center justify-between">
                        <div class="text-xs text-gray-500">
                            {{ category.product_count }} produk
                        </div>
                        <div class="flex items-center space-x-1">
                            <Link 
                                :href="`/admin/categories/${category.id}/edit`"
                                class="text-green-600 hover:text-green-900 hover:bg-green-50 rounded-md p-2"
                                title="Edit kategori"
                                :aria-label="`Edit kategori ${category.name}`"
                            >
                                <Edit class="w-4 h-4" />
                            </Link>
                            <button 
                                @click="deleteCategory(category.id)"
                                class="text-red-600 hover:text-red-900 hover:bg-red-50 rounded-md p-2"
                                title="Hapus kategori"
                                :aria-label="`Hapus kategori ${category.name}`"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Plus, Edit, Trash2 } from 'lucide-vue-next';
import { alertConfirm } from '@/lib/sweetalert';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string;
    product_count: number;
    status: string;
    image: string | null;
    created_at: string;
}

interface Props {
    categories: Category[];
}

const props = defineProps<Props>();

const getStatusClass = (status: string) => {
    return status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800';
};

const getStatusText = (status: string) => {
    return status === 'active' ? 'Aktif' : 'Tidak Aktif';
};

const deleteCategory = (id: number) => {
    alertConfirm('Hapus Kategori', 'Apakah Anda yakin ingin menghapus kategori ini?').then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/categories/${id}`);
        }
    });
};
</script> 
