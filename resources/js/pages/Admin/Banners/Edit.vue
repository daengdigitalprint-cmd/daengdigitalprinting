<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ArrowLeft, Upload, X } from 'lucide-vue-next';
import { ref } from 'vue';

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
    is_active: boolean;
    sort_order: number;
}

interface Props {
    banner: Banner;
}

const props = defineProps<Props>();

const form = useForm({
    title: props.banner.title,
    description: props.banner.description || '',
    image: null as File | null,
    type: props.banner.type,
    position: props.banner.position,
    button_text: props.banner.button_text || '',
    button_url: props.banner.button_url || '',
    badge_text: props.banner.badge_text || '',
    badge_position: props.banner.badge_position,
    is_active: props.banner.is_active,
    sort_order: props.banner.sort_order,
    remove_image: false as boolean,
});

const imagePreview = ref<string | null>(props.banner.image_url || null);

const handleImageChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        form.image = file;
        form.remove_image = false; // Reset remove flag when new image is selected
        
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const removeImage = () => {
    form.image = null;
    form.remove_image = true;
    imagePreview.value = null;
};

const submit = () => {
    form.put(route('admin.banners.update', props.banner.id), {
        forceFormData: true,
        onSuccess: () => {
            // Redirect will be handled by the controller
        },
        onError: (errors) => {
            console.log('Form validation errors:', errors);
        },
        preserveScroll: true,
    });
};
</script>

<template>
    <AdminLayout>
        <Head title="Edit Banner" />

        <div class="p-6">
            <div class="flex items-center mb-6">
                <Link
                    :href="route('admin.banners.index')"
                    class="text-gray-600 hover:text-gray-900 mr-4"
                >
                    <ArrowLeft class="w-5 h-5" />
                </Link>
                <h1 class="text-2xl font-bold text-gray-900">Edit Banner</h1>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Dasar</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Judul Banner *
                                </label>
                                                                 <input
                                     v-model="form.title"
                                     type="text"
                                     class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                     :class="{ 'border-red-500': form.errors.title }"
                                 />
                                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.title }}
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tipe Banner *
                                </label>
                                <select
                                    v-model="form.type"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                >
                                    <option value="main">Banner Utama</option>
                                    <option value="small">Banner Kecil</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Deskripsi
                                </label>
                                <textarea
                                    v-model="form.description"
                                    rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                ></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Gambar Banner</h3>
                        <div class="space-y-4">
                            <div v-if="imagePreview" class="relative">
                                <img 
                                    :src="imagePreview" 
                                    alt="Preview" 
                                    class="w-full max-w-md h-48 object-cover rounded-lg"
                                />
                                <button
                                    type="button"
                                    @click="removeImage"
                                    class="absolute top-2 right-2 bg-red-600 text-white p-1 rounded-full hover:bg-red-700"
                                >
                                    <X class="w-4 h-4" />
                                </button>
                            </div>
                            
                            <div v-if="!imagePreview" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                                <Upload class="w-12 h-12 text-gray-400 mx-auto mb-4" />
                                <p class="text-sm text-gray-600 mb-2">
                                    Klik untuk memilih gambar atau drag and drop
                                </p>
                                <p class="text-xs text-gray-500">
                                    PNG, JPG, GIF hingga 2MB
                                </p>
                            </div>
                            
                            <input
                                type="file"
                                accept="image/*"
                                @change="handleImageChange"
                                class="hidden"
                                id="image-upload"
                            />
                            <label
                                for="image-upload"
                                class="cursor-pointer inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
                            >
                                <Upload class="w-4 h-4 mr-2" />
                                Pilih Gambar
                            </label>
                        </div>
                    </div>

                    <!-- Button Configuration -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Konfigurasi Tombol</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Teks Tombol
                                </label>
                                <input
                                    v-model="form.button_text"
                                    type="text"
                                    placeholder="Contoh: Order Sekarang"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    URL Tombol
                                </label>
                                <input
                                    v-model="form.button_url"
                                    type="text"
                                    placeholder="Contoh: /products"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Badge Configuration -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Konfigurasi Badge</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Teks Badge
                                </label>
                                <input
                                    v-model="form.badge_text"
                                    type="text"
                                    placeholder="Contoh: MERCHANDISE"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Posisi Badge
                                </label>
                                <select
                                    v-model="form.badge_position"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                >
                                    <option value="top-right">Atas Kanan</option>
                                    <option value="top-left">Atas Kiri</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    

                    <!-- Additional Settings -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Pengaturan Tambahan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Posisi
                                </label>
                                <select
                                    v-model="form.position"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                >
                                    <option value="left">Kiri</option>
                                    <option value="right">Kanan</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Urutan
                                </label>
                                <input
                                    v-model="form.sort_order"
                                    type="number"
                                    min="0"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                />
                            </div>

                            <div class="flex items-center">
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    id="is_active"
                                    class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500"
                                />
                                <label for="is_active" class="ml-2 text-sm text-gray-700">
                                    Banner Aktif
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-6 border-t">
                        <Link
                            :href="route('admin.banners.index')"
                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
                        >
                            Batal
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Menyimpan...' : 'Update Banner' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
