<template>
  <Head title="Edit Produk Digital - Admin" />
  
  <AdminLayout>
    <div class="p-6">
      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Edit Produk Digital</h1>
          <p class="text-gray-600">Edit informasi produk digital</p>
        </div>
        <Link
          :href="route('admin.digital-products.index')"
          class="inline-flex items-center px-4 py-2 text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 transition-colors"
        >
          Kembali
        </Link>
      </div>

      <!-- Form -->
      <div class="bg-white rounded-lg shadow p-6">
        <form @submit.prevent="submitForm">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Basic Information -->
            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Nama Produk *
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': form.errors.name }"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Deskripsi
                </label>
                <textarea
                  v-model="form.description"
                  rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': form.errors.description }"
                ></textarea>
                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Kategori *
                </label>
                <select
                  v-model.number="form.category_id"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': form.errors.category_id }"
                >
                  <option value="">Pilih Kategori</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <p v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">{{ form.errors.category_id }}</p>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Harga *
                  </label>
                  <input
                    type="text"
                    v-model="priceInput"
                    @input="onPriceInput"
                    required
                    placeholder="Rp 0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                    :class="{ 'border-red-500': form.errors.price }"
                  />
                  <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Harga Asli
                  </label>
                  <input
                    type="text"
                    v-model="originalPriceInput"
                    @input="onOriginalPriceInput"
                    placeholder="Rp 0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                    :class="{ 'border-red-500': form.errors.original_price }"
                  />
                  <p v-if="form.errors.original_price" class="mt-1 text-sm text-red-600">{{ form.errors.original_price }}</p>
                </div>
              </div>
            </div>

            <!-- Digital Product Information -->
            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  File Digital
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                  <input
                    ref="fileInput"
                    type="file"
                    @change="handleFileChange"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.mp4,.mp3,.jpg,.jpeg,.png"
                    class="hidden"
                  />
                  <div v-if="!form.digital_file && !currentFile">
                    <FileText class="mx-auto h-12 w-12 text-gray-400" />
                    <p class="mt-2 text-sm text-gray-600">Klik untuk upload file</p>
                    <p class="text-xs text-gray-500">PDF, DOC, XLS, PPT, ZIP, RAR, MP4, MP3, JPG, PNG</p>
                  </div>
                  <div v-else class="text-left">
                    <p class="text-sm font-medium text-gray-900">
                      {{ currentFile ? currentFile.name : product.digital_file_name }}
                    </p>
                    <p v-if="currentFile" class="text-xs text-gray-500">
                      {{ formatFileSize(currentFile.size) }}
                    </p>
                    <p v-else-if="product.digital_file_size" class="text-xs text-gray-500">
                      {{ product.digital_file_size }}
                    </p>
                  </div>
                  <button
                    type="button"
                    @click="handleFileButtonClick"
                    class="mt-4 inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                  >
                    {{ form.digital_file ? 'Ganti File' : 'Pilih File' }}
                  </button>
                </div>
                <p v-if="form.errors.digital_file" class="mt-1 text-sm text-red-600">{{ form.errors.digital_file }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Instruksi Download
                </label>
                <textarea
                  v-model="form.digital_instructions"
                  rows="3"
                  placeholder="Instruksi cara menggunakan file digital..."
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': form.errors.digital_instructions }"
                ></textarea>
                <p v-if="form.errors.digital_instructions" class="mt-1 text-sm text-red-600">{{ form.errors.digital_instructions }}</p>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Limit Download
                  </label>
                  <input
                    v-model.number="form.digital_download_limit"
                    type="number"
                    min="0"
                    placeholder="Tidak terbatas"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                    :class="{ 'border-red-500': form.errors.digital_download_limit }"
                  />
                  <p class="text-xs text-gray-500">Kosongkan untuk tidak terbatas</p>
                  <p v-if="form.errors.digital_download_limit" class="mt-1 text-sm text-red-600">{{ form.errors.digital_download_limit }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Berlaku Sampai
                  </label>
                  <input
                    v-model="form.digital_expires_at"
                    type="datetime-local"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                    :class="{ 'border-red-500': form.errors.digital_expires_at }"
                  />
                  <p class="text-xs text-gray-500">Kosongkan untuk tidak ada batas waktu</p>
                  <p v-if="form.errors.digital_expires_at" class="mt-1 text-sm text-red-600">{{ form.errors.digital_expires_at }}</p>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Gambar Produk
                </label>
                <input
                  type="file"
                  accept="image/*"
                  @change="handleImageChange"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  :class="{ 'border-red-500': form.errors.image }"
                />
                <p v-if="form.errors.image" class="mt-1 text-sm text-red-600">{{ form.errors.image }}</p>
              </div>

              <div class="flex items-center">
                <input
                  v-model="form.is_featured"
                  type="checkbox"
                  id="is_featured"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                  Produk Unggulan
                </label>
              </div>

              <div class="flex items-center">
                <input
                  v-model="form.is_active"
                  type="checkbox"
                  id="is_active"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <label for="is_active" class="ml-2 block text-sm text-gray-900">
                  Aktif
                </label>
              </div>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="mt-8 flex justify-end space-x-3">
            <Link
              :href="route('admin.digital-products.index')"
              class="px-4 py-2 text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 transition-colors"
            >
              Batal
            </Link>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors"
            >
              <span v-if="isSubmitting">Menyimpan...</span>
              <span v-else>Simpan Perubahan</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { FileText } from 'lucide-vue-next';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { formatPrice } from '@/lib/utils';

interface Category {
  id: number;
  name: string;
}

interface Product {
  id: number;
  name: string;
  description: string;
  price: number;
  original_price?: number;
  category_id: number;
  image?: string;
  digital_file_name?: string;
  digital_file_size?: string;
  digital_instructions?: string;
  digital_download_limit?: number;
  digital_expires_at?: string;
  is_featured: boolean;
  is_active: boolean;
}

interface Props {
  product: Product;
  categories: Category[];
}

const props = defineProps<Props>();

const isSubmitting = ref(false);
const currentFile = ref<File | null>(null);

const form = useForm({
  name: props.product.name,
  description: props.product.description,
  price: Number(props.product.price),
  original_price: props.product.original_price ? Number(props.product.original_price) : null,
  category_id: Number(props.product.category_id),
  image: null as File | null,
  digital_file: null as File | null,
  digital_instructions: props.product.digital_instructions || '',
  digital_download_limit: props.product.digital_download_limit ? Number(props.product.digital_download_limit) : '',
  digital_expires_at: props.product.digital_expires_at ? props.product.digital_expires_at.slice(0, 16) : '',
  is_featured: Boolean(props.product.is_featured),
  is_active: Boolean(props.product.is_active),
});

const priceInput = ref(form.price ? formatPrice(form.price) : '');
const originalPriceInput = ref(form.original_price ? formatPrice(form.original_price) : '');

const onPriceInput = (e: Event) => {
  const raw = (e.target as HTMLInputElement).value.replace(/[^\d]/g, '');
  const num = parseInt(raw) || 0;
  form.price = num;
  priceInput.value = num ? formatPrice(num) : '';
  console.log('Price updated:', { raw, num, formPrice: form.price });
};

const onOriginalPriceInput = (e: Event) => {
  const raw = (e.target as HTMLInputElement).value.replace(/[^\d]/g, '');
  const num = parseInt(raw) || 0;
  form.original_price = num;
  originalPriceInput.value = num ? formatPrice(num) : '';
  console.log('Original price updated:', { raw, num, formOriginalPrice: form.original_price });
};

const handleFileChange = (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    currentFile.value = target.files[0];
    form.digital_file = target.files[0];
  }
};

const handleImageChange = (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    const file = target.files[0];
    console.log('Image file selected:', {
      name: file.name,
      size: file.size,
      type: file.type,
    });
    form.image = file;
    console.log('Form image updated:', form.image);
  }
};

const handleFileButtonClick = () => {
  const fileInput = document.querySelector('input[type="file"]') as HTMLInputElement;
  if (fileInput) {
    fileInput.click();
  }
};

const formatFileSize = (bytes: number) => {
  if (bytes === 0) return '0 Bytes';
  const k = 1024;
  const sizes = ['Bytes', 'KB', 'MB', 'GB'];
  const i = Math.floor(Math.log(bytes) / Math.log(k));
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};

const submitForm = () => {
  isSubmitting.value = true;
  
  // Debug: Log form data sebelum submit
  console.log('Form data before submit:', {
    name: form.name,
    description: form.description,
    price: form.price,
    original_price: form.original_price,
    category_id: form.category_id,
    image: form.image,
    digital_file: form.digital_file,
    digital_instructions: form.digital_instructions,
    digital_download_limit: form.digital_download_limit,
    digital_expires_at: form.digital_expires_at,
    is_featured: form.is_featured,
    is_active: form.is_active,
  });
  
  // Pastikan semua field terisi sebelum submit
  if (!form.name || !form.description || !form.category_id || !form.price) {
    console.error('Required fields missing:', {
      name: !!form.name,
      description: !!form.description,
      category_id: !!form.category_id,
      price: !!form.price,
    });
    isSubmitting.value = false;
    return;
  }

  // Pastikan data types benar
  form.name = String(form.name);
  form.description = String(form.description);
  form.price = Number(form.price);
  form.category_id = Number(form.category_id);
  
  if (form.original_price) {
    form.original_price = Number(form.original_price);
  }
  
  if (form.digital_download_limit) {
    form.digital_download_limit = Number(form.digital_download_limit);
  }
  
  form.is_featured = Boolean(form.is_featured);
  form.is_active = Boolean(form.is_active);

  console.log('Form data after type conversion:', {
    name: form.name,
    description: form.description,
    price: form.price,
    category_id: form.category_id,
  });

  // Buat FormData manual untuk memastikan semua data terkirim
  const formData = new FormData();
  
  // Tambahkan _method untuk PUT request
  formData.append('_method', 'PUT');
  
  // Tambahkan semua field ke FormData
  formData.append('name', form.name);
  formData.append('description', form.description);
  formData.append('category_id', form.category_id.toString());
  formData.append('price', form.price.toString());
  
  if (form.original_price) {
    formData.append('original_price', form.original_price.toString());
  }
  
  if (form.digital_instructions) {
    formData.append('digital_instructions', form.digital_instructions);
  }
  
  if (form.digital_download_limit) {
    formData.append('digital_download_limit', form.digital_download_limit.toString());
  }
  
  if (form.digital_expires_at) {
    formData.append('digital_expires_at', form.digital_expires_at);
  }
  
  formData.append('is_featured', form.is_featured ? '1' : '0');
  formData.append('is_active', form.is_active ? '1' : '0');
  
  // Tambahkan file jika ada
  if (form.image) {
    formData.append('image', form.image);
  }
  
  if (form.digital_file) {
    formData.append('digital_file', form.digital_file);
  }

  // Debug: Log FormData contents
  console.log('FormData contents:');
  for (let [key, value] of formData.entries()) {
    console.log(key, value);
  }

  // Kirim menggunakan fetch API
  fetch(route('admin.digital-products.update', props.product.id), {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      'Accept': 'application/json',
    },
    body: formData,
  })
  .then(response => response.json())
  .then(data => {
    isSubmitting.value = false;
    if (data.success) {
      console.log('Form submitted successfully');
      window.location.href = route('admin.digital-products.index');
    } else {
      console.error('Form submission failed:', data);
    }
  })
  .catch(error => {
    isSubmitting.value = false;
    console.error('Form submission error:', error);
  });
};
</script> 
