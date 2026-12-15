<template>
  <AdminLayout page-title="Slider">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Slider</h1>
        <p class="text-sm text-gray-600">Kelola slider untuk halaman utama</p>
      </div>
      <Link
        href="/admin/sliders/create"
        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center"
      >
        <span class="mr-2">+</span> Tambah Slider
      </Link>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preview</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Urutan</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="slider in sliders" :key="slider.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div 
                    class="w-16 h-12 rounded-lg flex items-center justify-center text-white font-medium text-sm bg-gray-200"
                  >
                    <div v-if="slider.image" class="w-full h-full rounded-lg bg-cover bg-center" :style="{ backgroundImage: `url(${slider.image})` }"></div>
                    <span v-else class="text-gray-600">{{ slider.title.charAt(0) }}</span>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div>
                  <div class="text-sm font-medium text-gray-900">{{ slider.title }}</div>
                  <div class="text-sm text-gray-500">Slider {{ slider.order }}</div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ slider.order }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="slider.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'" class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                  {{ slider.is_active ? 'Aktif' : 'Tidak Aktif' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end space-x-2">
                  <Link :href="`/admin/sliders/${slider.id}/edit`" class="text-green-600 hover:text-green-900">Edit</Link>
                  <button @click="deleteSlider(slider.id)" class="text-red-600 hover:text-red-900">Hapus</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { alertConfirm } from '@/lib/sweetalert';

defineProps<{ sliders: any[] }>();

const deleteSlider = (id: number) => {
  alertConfirm('Hapus Slider', 'Yakin ingin menghapus slider ini?').then((result) => {
    if (result.isConfirmed) {
      router.delete(`/admin/sliders/${id}`);
    }
  });
};
</script>
