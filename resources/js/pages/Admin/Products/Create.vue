<template>
    <AdminLayout page-title="Tambah Produk">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Tambah Produk Baru</h1>
                <p class="text-sm text-gray-600">Isi informasi produk yang akan ditambahkan</p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submitForm" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Nama Produk -->
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk *</label>
                        <input 
                            v-model="form.name"
                            type="text" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Masukkan nama produk"
                        >
                    </div>

                    <!-- Deskripsi -->
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                        <textarea 
                            v-model="form.description"
                            rows="4"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Masukkan deskripsi produk"
                        ></textarea>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <select 
                            v-model="form.category_id"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            <option value="">Pilih Kategori</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">
                                {{ category.name }}
                            </option>
                        </select>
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

                    <!-- Produk Pilihan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Produk Pilihan</label>
                        <div class="flex items-center space-x-3">
                            <label class="flex items-center">
                                <input 
                                    v-model="form.is_featured"
                                    type="checkbox" 
                                    class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50"
                                >
                                <span class="ml-2 text-sm text-gray-700">Tampilkan di section Produk Pilihan</span>
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Produk pilihan akan ditampilkan di halaman utama</p>
                    </div>

                    <!-- Harga -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input 
                                :value="formatRupiah(form.price)"
                                @input="e => { const target = e.target as HTMLInputElement; form.price = parseRupiah(target.value) }"
                                type="text" 
                                required
                                min="0"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="0"
                            >
                        </div>
                    </div>

                    <!-- Harga Asli -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga Asli</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input 
                                :value="formatRupiah(form.original_price)"
                                @input="e => { const target = e.target as HTMLInputElement; form.original_price = parseRupiah(target.value) }"
                                type="text" 
                                min="0"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="0"
                            >
                        </div>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok *</label>
                        <input 
                            v-model="form.stock"
                            type="number" 
                            required
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="0"
                        >
                    </div>

                    <!-- Berat -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Berat (gram)</label>
                        <input 
                            v-model="form.weight"
                            type="number" 
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="0"
                        >
                    </div>

                    <!-- Link Shopee -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link Shopee</label>
                        <input 
                            v-model="form.shopee_link"
                            type="url" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="https://shopee.co.id/..."
                        >
                        <p class="text-xs text-gray-500 mt-1">Opsional: Link produk di Shopee untuk referensi pembeli</p>
                    </div>

                    <!-- Detail Produk -->
                    <div v-if="selectedCategoryTemplates.product_details.length > 0" class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Detail Produk</label>
                        <div class="space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div 
                                    v-for="template in selectedCategoryTemplates.product_details" 
                                    :key="template.id"
                                >
                                    <label class="block text-xs text-gray-600 mb-1">
                                        {{ template.field_label }}
                                    </label>
                                    <input 
                                        v-model="form.product_details[template.field_key]"
                                        type="text" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                        :placeholder="template.field_placeholder || ''"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Spesifikasi -->
                    <div v-if="selectedCategoryTemplates.specifications.length > 0" class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Spesifikasi</label>
                        <div class="space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div 
                                    v-for="template in selectedCategoryTemplates.specifications" 
                                    :key="template.id"
                                >
                                    <label class="block text-xs text-gray-600 mb-1">
                                        {{ template.field_label }}
                                    </label>
                                    <input 
                                        v-model="form.specifications[template.field_key]"
                                        type="text" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                        :placeholder="template.field_placeholder || ''"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gambar Produk -->
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk *</label>
                        <div class="space-y-4">
                            <!-- Upload Area -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                                <input 
                                    ref="fileInput"
                                    type="file" 
                                    multiple
                                    accept="image/*"
                                    @change="handleImageUpload"
                                    class="hidden"
                                >
                                <div class="space-y-2">
                                    <Upload class="mx-auto h-12 w-12 text-gray-400" />
                                    <div class="text-sm text-gray-600">
                                        <label 
                                            for="file-upload" 
                                            class="relative cursor-pointer bg-white rounded-md font-medium text-green-600 hover:text-green-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-green-500"
                                        >
                                            <span>Upload gambar</span>
                                            <input 
                                                id="file-upload" 
                                                name="file-upload" 
                                                type="file" 
                                                multiple
                                                accept="image/*"
                                                @change="handleImageUpload"
                                                class="sr-only"
                                            >
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB</p>
                                </div>
                            </div>

                            <!-- Image Previews -->
                            <div v-if="imagePreviews.length > 0" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div 
                                    v-for="(preview, index) in imagePreviews" 
                                    :key="index"
                                    class="relative group"
                                >
                                    <img 
                                        :src="preview" 
                                        :alt="`Preview ${index + 1}`"
                                        class="w-full h-32 object-cover rounded-lg"
                                    >
                                    <button 
                                        @click="removeImage(index)"
                                        type="button"
                                        class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <Link 
                        href="/admin/products"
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
                        <span v-else>Simpan Produk</span>
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Upload } from 'lucide-vue-next';
import Swal from 'sweetalert2';

interface Category {
    id: number;
    name: string;
}

interface FieldTemplate {
    id: number;
    category_id: number;
    field_type: string;
    field_key: string;
    field_label: string;
    field_placeholder: string | null;
    is_required: boolean;
    sort_order: number;
}

interface Props {
    categories: Category[];
    fieldTemplates: {
        [key: number]: FieldTemplate[];
    };
}

const props = defineProps<Props>();

const isSubmitting = ref(false);
const imagePreviews = ref<string[]>([]);
const fileInput = ref<HTMLInputElement>();

const form = reactive({
    name: '',
    description: '',
    category_id: '',
    status: 'active',
    is_featured: false,
    price: '',
    original_price: '',
    stock: '',
    weight: '',
    shopee_link: '',
    product_details: {} as Record<string, string>,
    specifications: {} as Record<string, string>,
    images: [] as File[],
});

// Computed properties for dynamic fields
const selectedCategoryTemplates = computed(() => {
    if (!form.category_id) return { product_details: [], specifications: [] };
    
    const categoryId = parseInt(form.category_id);
    const templates = props.fieldTemplates[categoryId] || [];
    
    return {
        product_details: templates.filter(t => t.field_type === 'product_details'),
        specifications: templates.filter(t => t.field_type === 'specifications'),
    };
});

const handleImageUpload = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;
    
    if (files) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (file && file.type.startsWith('image/')) {
                form.images.push(file);
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreviews.value.push(e.target?.result as string);
                };
                reader.readAsDataURL(file);
            }
        }
    }
};

const removeImage = (index: number) => {
    form.images.splice(index, 1);
    imagePreviews.value.splice(index, 1);
};

const formatRupiah = (value: string) => {
    const numberString = value.replace(/[^\d]/g, '');
    return numberString.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

const parseRupiah = (value: string) => {
    return value.replace(/\./g, '');
};

const submitForm = () => {
    isSubmitting.value = true;
    
    const formData = new FormData();
    formData.append('name', form.name);
    formData.append('description', form.description);
    formData.append('category_id', form.category_id);
    formData.append('status', form.status);
    formData.append('price', parseRupiah(form.price));
    formData.append('original_price', parseRupiah(form.original_price));
    formData.append('stock', form.stock);
    formData.append('weight', form.weight);
    formData.append('shopee_link', form.shopee_link);
    
    // Append product_details dan specifications sebagai JSON string
    formData.append('product_details', JSON.stringify(form.product_details));
    formData.append('specifications', JSON.stringify(form.specifications));
    
    // Append multiple images
    form.images.forEach((image, index) => {
        formData.append(`images[${index}]`, image);
    });

    router.post('/admin/products', formData, {
        onSuccess: () => {
            isSubmitting.value = false;
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Produk berhasil ditambahkan!',
                timer: 1800,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '/admin/products';
            });
        },
        onError: () => {
            isSubmitting.value = false;
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan saat menyimpan data',
            });
        }
    });
};
</script> 
