<template>
  <AdminLayout page-title="Tambah Kategori">
    <div class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Tambah Kategori Baru</h2>
        
        <form @submit.prevent="submitForm" enctype="multipart/form-data">
          <!-- Nama Kategori -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Nama Kategori
            </label>
            <input 
              v-model="form.name"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
              placeholder="Masukkan nama kategori"
              required
            />
          </div>

          <!-- Deskripsi -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Deskripsi
            </label>
            <textarea 
              v-model="form.description"
              rows="8"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
              placeholder="Masukkan deskripsi kategori"
              required
            ></textarea>
            <p class="mt-1 text-xs text-gray-500">
              Paragraf pertama tampil di bawah judul kategori. Paragraf berikutnya (pisahkan dengan satu baris kosong)
              tampil di bagian "Tentang" di bawah daftar produk: isi dengan jenis, bahan, ukuran dan kegunaan agar mudah ditemukan di Google.
            </p>
          </div>

          <!-- Upload Gambar -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Gambar Kategori
            </label>
            <div class="flex items-center space-x-4">
              <div class="flex-1">
                <input 
                  ref="fileInput"
                  type="file"
                  accept="image/*"
                  @change="handleFileChange"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                />
                <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG. Maksimal 2MB</p>
              </div>
              <div v-if="previewImage" class="w-24 h-24">
                <img 
                  :src="previewImage" 
                  alt="Preview" 
                  class="w-full h-full object-cover rounded-lg"
                />
              </div>
            </div>
          </div>

          <!-- Status -->
          <div class="mb-6">
            <label class="flex items-center">
              <input 
                v-model="form.is_active"
                type="checkbox"
                class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50"
              />
              <span class="ml-2 text-sm text-gray-700">Aktifkan Kategori</span>
            </label>
          </div>

          <!-- Tombol Submit -->
          <div class="flex justify-end space-x-3">
            <Link
              href="/admin/categories"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
            >
              Batal
            </Link>
            <button
              type="submit"
              class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
              :disabled="isSubmitting"
            >
              {{ isSubmitting ? 'Menyimpan...' : 'Simpan Kategori' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

const form = ref({
  name: '',
  description: '',
  is_active: true,
});

const isSubmitting = ref(false);
const previewImage = ref('');
const fileInput = ref<HTMLInputElement>();

const handleFileChange = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0];
  
  if (file) {
    // Preview image
    const reader = new FileReader();
    reader.onload = (e) => {
      previewImage.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);
  }
};

const submitForm = () => {
  isSubmitting.value = true;
  
  const formData = new FormData();
  formData.append('name', form.value.name);
  formData.append('description', form.value.description);
  formData.append('is_active', form.value.is_active ? '1' : '0');
  
  const file = fileInput.value?.files?.[0];
  if (file) {
    formData.append('image', file);
  }
  
  router.post('/admin/categories', formData, {
    onSuccess: () => {
      isSubmitting.value = false;
    },
    onError: () => {
      isSubmitting.value = false;
    },
  });
};
</script> 
