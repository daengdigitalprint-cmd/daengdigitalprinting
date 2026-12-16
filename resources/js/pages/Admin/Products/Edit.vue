<template>
    <AdminLayout page-title="Edit Produk">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Edit Produk</h1>
                <p class="text-sm text-gray-600">Edit informasi produk</p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submitForm" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Nama Produk -->
                    <div class="lg:col-span-2">
                        <label for="product-name" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk *</label>
                        <input :aria-invalid="!!errors.name" id="product-name" 
                            v-model="form.name"
                            type="text" 
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Masukkan nama produk"
                        >
                        <p v-if="errors.name" class="mt-1 text-sm text-red-600" role="alert">{{ errors.name }}</p>
                    </div>

                    <!-- Deskripsi -->
                    <div class="lg:col-span-2">
                        <label for="product-description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                        <textarea :aria-invalid="!!errors.description" id="product-description" 
                            v-model="form.description"
                            rows="4"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="Masukkan deskripsi produk"
                        ></textarea>
                        <p v-if="errors.description" class="mt-1 text-sm text-red-600" role="alert">{{ errors.description }}</p>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="product-category-id" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <select :aria-invalid="!!errors.category_id" id="product-category-id" 
                            v-model="form.category_id"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            <option value="">Pilih Kategori</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">
                                {{ category.name }}
                            </option>
                        </select>
                        <p v-if="errors.category_id" class="mt-1 text-sm text-red-600" role="alert">{{ errors.category_id }}</p>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="product-status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select id="product-status" 
                            v-model="form.status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                        >
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                        </select>
                    </div>

                    <!-- Produk Pilihan -->
                    <div>
                        <label for="product-is-featured" class="block text-sm font-medium text-gray-700 mb-2">Produk Pilihan</label>
                        <div class="flex items-center space-x-3">
                            <label class="flex items-center">
                                <input id="product-is-featured" 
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
                        <label for="product-price" class="block text-sm font-medium text-gray-700 mb-2">Harga *</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input :aria-invalid="!!errors.price" id="product-price" 
                                :value="formatRupiah(form.price)"
                                @input="e => { const target = e.target as HTMLInputElement; form.price = parseRupiah(target.value) }"
                                type="text"
                                inputmode="numeric" 
                                required
                                min="0"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="0"
                            >
                        </div>
                        <p v-if="errors.price" class="mt-1 text-sm text-red-600" role="alert">{{ errors.price }}</p>
                    </div>

                    <!-- Harga Asli -->
                    <div>
                        <label for="product-original-price" class="block text-sm font-medium text-gray-700 mb-2">Harga Asli</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                            <input :aria-invalid="!!errors.original_price" id="product-original-price" 
                                :value="formatRupiah(form.original_price)"
                                @input="e => { const target = e.target as HTMLInputElement; form.original_price = parseRupiah(target.value) }"
                                type="text"
                                inputmode="numeric" 
                                min="0"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="0"
                            >
                        </div>
                        <p v-if="errors.original_price" class="mt-1 text-sm text-red-600" role="alert">{{ errors.original_price }}</p>
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="product-stock" class="block text-sm font-medium text-gray-700 mb-2">Stok {{ form.made_to_order ? '' : '*' }}</label>
                        <label class="flex items-start gap-2 mb-2 cursor-pointer">
                            <input
                                v-model="form.made_to_order"
                                type="checkbox"
                                class="mt-0.5 rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50"
                            >
                            <span class="text-sm text-gray-700">
                                Cetak sesuai pesanan (tanpa batas stok)
                                <span class="block text-xs text-gray-500">Pembeli bisa pesan berapa pun (maks. 9.999 per pesanan) dan stok tidak berkurang.</span>
                            </span>
                        </label>
                        <input v-if="!form.made_to_order" :aria-invalid="!!errors.stock" id="product-stock" 
                            v-model="form.stock"
                            type="number" 
                            required
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="0"
                        >
                        <p v-if="errors.stock" class="mt-1 text-sm text-red-600" role="alert">{{ errors.stock }}</p>
                    </div>

                    <!-- Berat -->
                    <div>
                        <label for="product-weight" class="block text-sm font-medium text-gray-700 mb-2">Berat (gram)</label>
                        <input :aria-invalid="!!errors.weight" id="product-weight" 
                            v-model="form.weight"
                            type="number" 
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="0"
                        >
                        <p v-if="errors.weight" class="mt-1 text-sm text-red-600" role="alert">{{ errors.weight }}</p>
                    </div>

                    <!-- Link Shopee -->
                    <div>
                        <label for="product-shopee-link" class="block text-sm font-medium text-gray-700 mb-2">Link Shopee</label>
                        <input :aria-invalid="!!errors.shopee_link" id="product-shopee-link" 
                            v-model="form.shopee_link"
                            type="url" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="https://shopee.co.id/..."
                        >
                        <p v-if="errors.shopee_link" class="mt-1 text-sm text-red-600" role="alert">{{ errors.shopee_link }}</p>
                        <p class="text-xs text-gray-500 mt-1">Opsional: Link produk di Shopee untuk referensi pembeli</p>
                    </div>

                    <!-- Specifications Fields -->
                    <div v-if="selectedCategoryTemplates.specifications.length > 0" class="mt-8 pt-6 border-t border-gray-200 lg:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Spesifikasi Produk</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div 
                                v-for="template in selectedCategoryTemplates.specifications" 
                                :key="template.id"
                                class="space-y-2"
                            >
                                <label class="block text-sm font-medium text-gray-700">
                                    {{ template.field_label }}
                                    <span v-if="template.is_required" class="text-red-500">*</span>
                                </label>
                                <input 
                                    v-model="form.specifications[template.field_key]"
                                    type="text"
                                    :required="template.is_required"
                                    :placeholder="template.field_placeholder || ''"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Gambar Produk -->
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk</label>
                        <div class="space-y-4">
                            <!-- Existing Images -->
                            <div v-if="existingImages.length > 0" class="mb-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini:</h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <div 
                                        v-for="(image, index) in existingImages"
                                        :key="image.index"
                                        class="relative group"
                                    >
                                        <img 
                                            :src="image.url"  
                                            :alt="`Existing ${index + 1}`"
                                            class="w-full h-32 object-cover rounded-lg"
                                        >
                                        <span v-if="index === 0" class="absolute bottom-1.5 left-1.5 rounded bg-black/60 px-1.5 py-0.5 text-[11px] font-medium text-white">Utama</span>
                                        <button
                                            type="button"
                                            class="absolute top-1.5 right-1.5 bg-red-500/90 text-white rounded-full p-2 shadow hover:bg-red-600"
                                            :aria-label="`Hapus gambar ${index + 1}`"
                                            @click="removeExistingImage(index)"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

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
                                            <span>Upload gambar baru</span>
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
                                        <p class="pl-1 hidden sm:block">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">JPG, PNG, GIF, atau WebP. Foto besar dari HP diperkecil otomatis.</p>
                                    <p v-if="isPreparingImages" class="text-xs text-green-700">Menyiapkan gambar…</p>
                                    <p v-if="errors.images" class="text-sm text-red-600" role="alert">{{ errors.images }}</p>
                                </div>
                            </div>

                            <!-- New Image Previews -->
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
                                        class="absolute top-1.5 right-1.5 bg-red-500/90 text-white rounded-full p-2 shadow hover:bg-red-600"
                                        :aria-label="`Hapus gambar baru ${index + 1}`"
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
                <div class="sticky bottom-0 z-10 -mx-4 sm:-mx-6 px-4 sm:px-6 py-3 mt-8 bg-white border-t border-gray-200 flex items-center justify-end gap-3 lg:static lg:mx-0 lg:px-0 lg:pt-6 lg:pb-0">
                    <Link 
                        href="/admin/products"
                        class="inline-flex items-center h-11 px-4 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
                    >
                        Batal
                    </Link>
                    <button 
                        type="submit"
                        :disabled="isSubmitting || isPreparingImages"
                        class="inline-flex items-center h-11 px-5 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors disabled:opacity-50"
                    >
                        <span v-if="isSubmitting">Menyimpan...</span>
                        <span v-else>Update Produk</span>
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Upload } from 'lucide-vue-next';
import { alertSuccess, alertError } from '@/lib/sweetalert';
import { prepareImage } from '@/lib/compressImage';

interface Category {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    description: string;
    price: number;
    original_price: number;
    stock: number;
    made_to_order?: boolean;
    category_id: number;
    image: string;
    images: string[];
    is_featured?: boolean;
    is_active?: boolean | number;
    product_details?: {
        [key: string]: string;
    };
    specifications?: {
        [key: string]: string;
    };
    weight?: number;
    shopee_link?: string;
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
    product: Product;
    categories: Category[];
    fieldTemplates: {
        [key: number]: FieldTemplate[];
    };
}

const props = defineProps<Props>();

const isSubmitting = ref(false);
const imagePreviews = ref<string[]>([]);
// Gambar lama yang dipertahankan; index = urutan aslinya di server
const existingImages = ref<Array<{ url: string; index: number }>>([]);
const fileInput = ref<HTMLInputElement>();

const form = reactive({
    name: props.product.name,
    description: props.product.description,
    category_id: props.product.category_id.toString(),
    status: props.product.is_active === false || props.product.is_active === 0 ? 'inactive' : 'active',
    is_featured: props.product.is_featured || false,
    price: Number(props.product.price || 0).toString(),
    original_price: Number(props.product.original_price || 0).toString(),
    stock: props.product.stock.toString(),
    made_to_order: !!props.product.made_to_order,
    weight: props.product.weight ? props.product.weight.toString() : '',
    shopee_link: props.product.shopee_link || '',
    specifications: (() => {
        const val = typeof props.product.specifications === 'string'
            ? JSON.parse(props.product.specifications || '{}')
            : (props.product.specifications || {});
        // Pastikan selalu object, bukan array
        return Array.isArray(val) ? {} : val;
    })(),
    images: [] as File[],
} as {
    name: string;
    description: string;
    category_id: string;
    status: string;
    is_featured: boolean;
    price: string;
    original_price: string;
    stock: string;
    made_to_order: boolean;
    weight: string;
    shopee_link: string;
    specifications: Record<string, string>;
    images: File[];
});

// Computed properties for dynamic fields
const selectedCategoryTemplates = computed(() => {
    if (!form.category_id) return { specifications: [] };
    
    const categoryId = parseInt(form.category_id);
    const templates = props.fieldTemplates[categoryId] || [];
    
    const result = {
        specifications: templates.filter(t => t.field_type === 'specifications'),
    };
    
    return result;
});

onMounted(() => {
    // Set existing images
    existingImages.value = (props.product.images || []).map((url: string, index: number) => ({ url, index }));
});

const isPreparingImages = ref(false);
const handleImageUpload = async (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = Array.from(target.files || []);
    target.value = ''; // supaya file yang sama bisa dipilih lagi
    if (!files.length) return;

    isPreparingImages.value = true;
    const problems: string[] = [];
    try {
        for (const original of files) {
            const { file, error } = await prepareImage(original);
            if (error) {
                problems.push(error);
                continue;
            }
            form.images.push(file);
            imagePreviews.value.push(URL.createObjectURL(file));
        }
    } finally {
        isPreparingImages.value = false;
    }
    if (problems.length) {
        alertError('Sebagian gambar tidak dipakai', problems.join(' '));
    }
};

const removeExistingImage = (position: number) => {
    existingImages.value.splice(position, 1);
};

const removeImage = (index: number) => {
    form.images.splice(index, 1);
    const [url] = imagePreviews.value.splice(index, 1);
    if (url?.startsWith('blob:')) URL.revokeObjectURL(url);
};

const formatRupiah = (value: string) => {
    const numberString = value.replace(/[^\d]/g, '');
    return numberString.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

const parseRupiah = (value: string) => {
    return value.replace(/\./g, '');
};

// Pesan error per isian (images.0 → images)
const errors = ref<Record<string, string>>({});
const normalizeErrors = (raw: Record<string, string>) => {
    const out: Record<string, string> = {};
    for (const [key, message] of Object.entries(raw || {})) {
        const field = key.startsWith('images') ? 'images' : key;
        out[field] ??= message;
    }
    return out;
};
const ERROR_FIELD_IDS: Array<[string, string]> = [
    ['name', 'product-name'], ['description', 'product-description'], ['category_id', 'product-category-id'],
    ['price', 'product-price'], ['original_price', 'product-original-price'], ['stock', 'product-stock'],
    ['weight', 'product-weight'], ['shopee_link', 'product-shopee-link'], ['images', 'file-upload'],
];

const submitForm = () => {
    if (isPreparingImages.value) return;
    if (existingImages.value.length === 0 && form.images.length === 0) {
        errors.value = { images: 'Produk perlu minimal satu gambar.' };
        document.getElementById('file-upload')?.scrollIntoView({ block: 'center' });
        return;
    }
    isSubmitting.value = true;
    errors.value = {};
    
    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('name', form.name);
    formData.append('description', form.description);
    formData.append('category_id', form.category_id);
    formData.append('status', form.status);
    formData.append('price', parseRupiah(form.price));
    formData.append('original_price', parseRupiah(form.original_price));
    formData.append('made_to_order', form.made_to_order ? '1' : '0');
    if (!form.made_to_order) formData.append('stock', form.stock);
    formData.append('weight', form.weight);
    formData.append('shopee_link', form.shopee_link);
    
    // Append checkbox is_featured (selalu kirim, baik true maupun false)
    formData.append('is_featured', form.is_featured ? '1' : '0');
    
    // Append specifications sebagai JSON string
    formData.append('specifications', JSON.stringify(form.specifications));
    
    // Gambar lama yang dipertahankan + gambar baru (ditambahkan, tidak mengganti)
    formData.append('images_state', '1');
    existingImages.value.forEach((image) => formData.append('keep_images[]', String(image.index)));

    // Append multiple images
    form.images.forEach((image, index) => {
        formData.append(`images[${index}]`, image);
    });

    router.post(`/admin/products/${props.product.id}`, formData, {
        onSuccess: () => {
            isSubmitting.value = false;
            alertSuccess('Berhasil', 'Produk berhasil diperbarui!').then(() => {
                window.location.href = '/admin/products';
            });
        },
        onError: (serverErrors: Record<string, string>) => {
            isSubmitting.value = false;
            errors.value = normalizeErrors(serverErrors);
            const messages = Object.values(errors.value);
            alertError('Periksa isian', messages.length ? messages.slice(0, 4).join(' ') : 'Terjadi kesalahan saat menyimpan data.');
            const first = ERROR_FIELD_IDS.find(([key]) => errors.value[key]);
            if (first) document.getElementById(first[1])?.scrollIntoView({ block: 'center' });
        }
    });
};
</script> 
