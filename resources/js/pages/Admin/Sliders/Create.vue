<template>
  <AdminLayout page-title="Tambah Slider">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Tambah Slider</h1>
      <p class="text-sm text-gray-600">Buat slider baru untuk halaman utama</p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
      <form @submit.prevent="submitForm" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Judul -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
            <input 
              v-model="form.title"
              type="text" 
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
              placeholder="Masukkan judul slider"
            />
            <div v-if="errors.title" class="text-red-500 text-sm mt-1">{{ errors.title }}</div>
          </div>

          <!-- Urutan -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
            <input 
              v-model="form.order"
              type="number" 
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
              placeholder="0"
            />
            <div v-if="errors.order" class="text-red-500 text-sm mt-1">{{ errors.order }}</div>
          </div>

          <!-- Gambar -->
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Slider *</label>
            <input 
              @change="handleImageChange"
              type="file" 
              accept="image/*"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
              required
            />
            <p class="text-sm text-gray-500 mt-1">Rekomendasi ukuran: 1024x439px</p>
            <div v-if="errors.image" class="text-red-500 text-sm mt-1">{{ errors.image }}</div>
          </div>

          <!-- Status -->
          <div class="md:col-span-2">
            <label class="flex items-center">
              <input 
                v-model="form.is_active"
                type="checkbox" 
                class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50"
              />
              <span class="ml-2 text-sm text-gray-700">Aktif</span>
            </label>
          </div>
        </div>

        <!-- Preview -->
        <div class="border-t pt-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Preview</h3>
          <div class="h-48 rounded-lg overflow-hidden border border-gray-200">
            <div v-if="previewImage" class="w-full h-full">
              <img :src="previewImage" alt="Preview" class="w-full h-full object-cover" />
            </div>
            <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
              <div class="text-center">
                <span class="text-gray-500 text-lg">{{ form.title || 'Judul Slider' }}</span>
                <p class="text-sm text-gray-400 mt-2">Upload gambar untuk preview</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-3 pt-6 border-t">
          <Link 
            href="/admin/sliders"
            class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
          >
            Batal
          </Link>
          <button 
            type="submit"
            :disabled="isSubmitting"
            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors disabled:opacity-50"
          >
            {{ isSubmitting ? 'Menyimpan...' : 'Simpan Slider' }}
          </button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

const props = withDefaults(defineProps<{
  errors?: Record<string, string>;
}>(), {
  errors: () => ({})
});

const isSubmitting = ref(false);
const previewImage = ref<string | null>(null);

const form = reactive({
  title: '',
  order: 0,
  is_active: true,
  image: null as File | null,
});

const handleImageChange = (event: Event) => {
  const target = event.target as HTMLInputElement;
  if (target.files && target.files[0]) {
    const file = target.files[0];
    form.image = file;
    
    // Create preview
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
  formData.append('title', form.title);
  formData.append('order', form.order.toString());
  formData.append('is_active', form.is_active ? '1' : '0');
  
  if (form.image) {
    formData.append('image', form.image);
  }

  router.post('/admin/sliders', formData, {
    onFinish: () => {
      isSubmitting.value = false;
    }
  });
};
</script> 
