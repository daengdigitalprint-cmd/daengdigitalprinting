<template>
  <Head title="Tambah Produk Digital - Admin" />
  
  <AdminLayout>
    <div class="p-6">
      <!-- Header -->
      <div class="mb-6">
        <div class="flex items-center space-x-4">
          <Link
            :href="route('admin.digital-products.index')"
            class="text-gray-600 hover:text-gray-900"
          >
            <ArrowLeft class="w-5 h-5" />
          </Link>
          <div>
            <h1 class="text-2xl font-bold text-gray-900">Tambah Produk Digital</h1>
            <p class="text-gray-600">Buat produk digital baru</p>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="max-w-4xl mx-auto">
        <form @submit.prevent="submitForm" class="space-y-6">
          <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informasi Produk</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Nama Produk *
                </label>
                <input
                  v-model="form.name"
                  type="text"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Masukkan nama produk"
                />
                <div v-if="errors.name" class="mt-1 text-sm text-red-600">
                  {{ errors.name }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Kategori *
                </label>
                <select
                  v-model="form.category_id"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                >
                  <option value="">Pilih Kategori</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <div v-if="errors.category_id" class="mt-1 text-sm text-red-600">
                  {{ errors.category_id }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Harga *
                </label>
                <input
                  v-model="form.price"
                  type="number"
                  min="0"
                  step="0.01"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  placeholder="0"
                />
                <div v-if="errors.price" class="mt-1 text-sm text-red-600">
                  {{ errors.price }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Harga Asli
                </label>
                <input
                  v-model="form.original_price"
                  type="number"
                  min="0"
                  step="0.01"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  placeholder="0"
                />
                <div v-if="errors.original_price" class="mt-1 text-sm text-red-600">
                  {{ errors.original_price }}
                </div>
              </div>
            </div>

            <div class="mt-6">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Deskripsi *
              </label>
              <textarea
                v-model="form.description"
                rows="4"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                placeholder="Deskripsi produk"
              ></textarea>
              <div v-if="errors.description" class="mt-1 text-sm text-red-600">
                {{ errors.description }}
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">File Digital</h2>
            
            <div class="space-y-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  File Digital *
                </label>
                <input
                  @change="handleFileChange"
                  type="file"
                  accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.mp4,.mp3,.jpg,.jpeg,.png,.gif"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                />
                <p class="mt-1 text-sm text-gray-500">
                  Maksimal 10MB. Format yang didukung: PDF, DOC, XLS, PPT, ZIP, RAR, MP4, MP3, JPG, PNG, GIF
                </p>
                <div v-if="errors.digital_file" class="mt-1 text-sm text-red-600">
                  {{ errors.digital_file }}
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Petunjuk Penggunaan
                </label>
                <textarea
                  v-model="form.digital_instructions"
                  rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Petunjuk penggunaan produk digital"
                ></textarea>
                <div v-if="errors.digital_instructions" class="mt-1 text-sm text-red-600">
                  {{ errors.digital_instructions }}
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Batas Download
                  </label>
                  <input
                    v-model="form.digital_download_limit"
                    type="number"
                    min="1"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Tidak terbatas"
                  />
                  <p class="mt-1 text-sm text-gray-500">
                    Kosongkan untuk tidak terbatas
                  </p>
                  <div v-if="errors.digital_download_limit" class="mt-1 text-sm text-red-600">
                    {{ errors.digital_download_limit }}
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Berlaku Sampai
                  </label>
                  <input
                    v-model="form.digital_expires_at"
                    type="datetime-local"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                  />
                  <p class="mt-1 text-sm text-gray-500">
                    Kosongkan untuk tidak ada batas waktu
                  </p>
                  <div v-if="errors.digital_expires_at" class="mt-1 text-sm text-red-600">
                    {{ errors.digital_expires_at }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Gambar Produk</h2>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Gambar Produk
              </label>
              <input
                @change="handleImagesChange"
                type="file"
                multiple
                accept="image/*"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
              />
              <p class="mt-1 text-sm text-gray-500">
                Pilih satu atau lebih gambar produk
              </p>
              <div v-if="errors.images" class="mt-1 text-sm text-red-600">
                {{ errors.images }}
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan</h2>
            
            <div class="flex items-center">
              <input
                v-model="form.is_featured"
                type="checkbox"
                id="is_featured"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label for="is_featured" class="ml-2 block text-sm text-gray-900">
                Tampilkan sebagai produk unggulan
              </label>
            </div>
          </div>

          <!-- Submit Button -->
          <div class="flex justify-end space-x-4">
            <Link
              :href="route('admin.digital-products.index')"
              class="px-4 py-2 text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 transition-colors"
            >
              Batal
            </Link>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors disabled:opacity-50"
            >
              <span v-if="isSubmitting">Menyimpan...</span>
              <span v-else>Simpan Produk</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import AdminLayout from '@/layouts/AdminLayout.vue';

interface Category {
  id: number;
  name: string;
}

interface Props {
  categories: Category[];
  errors: Record<string, string>;
}

const props = defineProps<Props>();

const isSubmitting = ref(false);

const form = ref({
  name: '',
  description: '',
  category_id: '',
  price: '',
  original_price: '',
  digital_instructions: '',
  digital_download_limit: '',
  digital_expires_at: '',
  is_featured: false,
});

const handleFileChange = (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files) {
    // File will be handled by form submission
  }
};

const handleImagesChange = (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files) {
    // Files will be handled by form submission
  }
};

const submitForm = () => {
  isSubmitting.value = true;
  
  const formData = new FormData();
  formData.append('name', form.value.name);
  formData.append('description', form.value.description);
  formData.append('category_id', form.value.category_id);
  formData.append('price', form.value.price);
  formData.append('original_price', form.value.original_price);
  formData.append('digital_instructions', form.value.digital_instructions);
  formData.append('digital_download_limit', form.value.digital_download_limit);
  formData.append('digital_expires_at', form.value.digital_expires_at);
  formData.append('is_featured', form.value.is_featured ? '1' : '0');

  // Add file inputs
  const fileInput = document.querySelector('input[type="file"]') as HTMLInputElement;
  if (fileInput && fileInput.files) {
    formData.append('digital_file', fileInput.files[0]);
  }

  const imagesInput = document.querySelector('input[multiple]') as HTMLInputElement;
  if (imagesInput && imagesInput.files) {
    for (let i = 0; i < imagesInput.files.length; i++) {
      formData.append('images[]', imagesInput.files[i]);
    }
  }

  router.post(route('admin.digital-products.store'), formData, {
    onSuccess: () => {
      isSubmitting.value = false;
    },
    onError: () => {
      isSubmitting.value = false;
    },
  });
};
</script> 
