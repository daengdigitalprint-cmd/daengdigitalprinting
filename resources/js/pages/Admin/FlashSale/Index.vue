<template>
  <AdminLayout page-title="Flash Sale">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Flash Sale</h1>
        <p class="text-sm text-gray-600">Kelola produk flash sale</p>
      </div>
      <Link
        href="/admin/flash-sales/create"
        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center"
      >
        <span class="mr-2">+</span> Tambah Flash Sale
      </Link>
    </div>
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Diskon</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="fs in flashSales" :key="fs.id" :class="fs.phase === 'ended' ? 'bg-gray-50 opacity-70' : ''">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <img :src="fs.product.image" :alt="fs.product.name" class="w-10 h-10 rounded-lg object-cover">
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ fs.product.name }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ formatPrice(parseFloat(fs.discount_price) || 0) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ formatDate(fs.start_at) }} - {{ formatDate(fs.end_at) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="PHASE[fs.phase]?.class || 'bg-gray-100 text-gray-800'" class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                  {{ PHASE[fs.phase]?.label || (fs.is_active ? 'Aktif' : 'Tidak Aktif') }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end space-x-2">
                  <Link :href="`/admin/flash-sales/${fs.id}/edit`" class="text-green-600 hover:text-green-900">Edit</Link>
                  <button @click="deleteFlashSale(fs.id)" class="text-red-600 hover:text-red-900">Hapus</button>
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

defineProps<{ flashSales: any[] }>();

const PHASE: Record<string, { label: string; class: string }> = {
  running: { label: 'Sedang berjalan', class: 'bg-green-100 text-green-800' },
  upcoming: { label: 'Akan datang', class: 'bg-blue-100 text-blue-800' },
  off: { label: 'Nonaktif', class: 'bg-gray-100 text-gray-800' },
  ended: { label: 'Berakhir', class: 'bg-gray-200 text-gray-600' },
};

const formatDate = (date: string) => {
  return new Date(date).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short', timeZone: 'Asia/Makassar' }) + ' WITA';
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const deleteFlashSale = (id: number) => {
  alertConfirm('Hapus Flash Sale', 'Apakah Anda yakin ingin menghapus flash sale ini?').then((result) => {
    if (result.isConfirmed) {
      router.delete(`/admin/flash-sales/${id}`);
    }
  });
};
</script>
