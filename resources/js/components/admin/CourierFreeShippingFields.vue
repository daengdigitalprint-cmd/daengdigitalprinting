<script setup lang="ts">
import { computed } from 'vue';
import { Truck } from 'lucide-vue-next';

/**
 * Pengaturan gratis ongkir kurir toko: aktif/tidak, minimal belanja (0 =
 * tanpa minimal) dan area kota (kosong = semua kota).
 */
const enabled = defineModel<boolean>('enabled', { default: false });
const minOrder = defineModel<number | string>('minOrder', { default: 0 });
const city = defineModel<string>('city', { default: '' });

defineProps<{ errors?: Record<string, string> }>();

const summary = computed(() => {
    const min = Number(minOrder.value) || 0;
    const parts = [min > 0 ? `belanja minimal Rp ${min.toLocaleString('id-ID')}` : 'tanpa minimal belanja'];
    parts.push(city.value?.trim() ? `khusus alamat di ${city.value.trim()}` : 'untuk semua kota');
    return `Pembeli tidak membayar ongkir kurir ini untuk ${parts.join(', ')}. Produk yang memenuhi syarat diberi label "Gratis Ongkir".`;
});
</script>

<template>
    <div class="rounded-lg border p-4" :class="enabled ? 'border-green-300 bg-green-50' : 'border-gray-200'">
        <label class="flex cursor-pointer items-start gap-3">
            <input v-model="enabled" type="checkbox" class="mt-1 h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500" />
            <span>
                <span class="flex items-center gap-2 font-medium text-gray-900">
                    <Truck class="h-4 w-4 text-green-600" aria-hidden="true" />
                    Gratis Ongkir
                </span>
                <span class="block text-sm text-gray-600">Ongkir kurir ini menjadi Rp 0 bila syarat di bawah terpenuhi.</span>
            </span>
        </label>

        <div v-if="enabled" class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <label for="free_shipping_min_order" class="mb-1 block text-sm font-medium text-gray-700">Minimal Belanja (Rp)</label>
                <input
                    id="free_shipping_min_order"
                    v-model="minOrder"
                    type="number"
                    min="0"
                    step="1000"
                    inputmode="numeric"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-transparent focus:ring-2 focus:ring-green-500"
                    placeholder="0"
                />
                <p class="mt-1 text-xs text-gray-500">Isi 0 bila tanpa minimal belanja.</p>
                <p v-if="errors?.free_shipping_min_order" class="mt-1 text-sm text-red-600">{{ errors.free_shipping_min_order }}</p>
            </div>
            <div>
                <label for="free_shipping_city" class="mb-1 block text-sm font-medium text-gray-700">Khusus Kota (opsional)</label>
                <input
                    id="free_shipping_city"
                    v-model="city"
                    type="text"
                    maxlength="100"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-transparent focus:ring-2 focus:ring-green-500"
                    placeholder="Contoh: Makassar"
                />
                <p class="mt-1 text-xs text-gray-500">Kosongkan bila berlaku untuk semua kota.</p>
                <p v-if="errors?.free_shipping_city" class="mt-1 text-sm text-red-600">{{ errors.free_shipping_city }}</p>
            </div>
            <p class="text-sm text-green-800 sm:col-span-2">{{ summary }}</p>
        </div>
    </div>
</template>
