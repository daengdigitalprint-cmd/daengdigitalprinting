<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { ImagePlus, Trash2, Upload } from 'lucide-vue-next';

/**
 * Upload ikon kurir: pratinjau, ganti dan hapus. Mengisi `file` (gambar baru)
 * dan `remove` (hapus ikon lama); `current` adalah ikon yang tersimpan.
 */
const props = defineProps<{
    current?: string | null;
    name?: string;
    error?: string;
}>();

const file = defineModel<File | null>('file', { default: null });
const remove = defineModel<boolean>('remove', { default: false });

const MAX_BYTES = 1024 * 1024;
const ACCEPT = ['image/png', 'image/jpeg', 'image/webp'];

const input = ref<HTMLInputElement | null>(null);
const localError = ref('');
const objectUrl = ref('');

watch(file, (value) => {
    if (objectUrl.value) URL.revokeObjectURL(objectUrl.value);
    objectUrl.value = value ? URL.createObjectURL(value) : '';
});
onBeforeUnmount(() => objectUrl.value && URL.revokeObjectURL(objectUrl.value));

const preview = computed(() => objectUrl.value || (!remove.value && props.current) || '');

const pick = (event: Event) => {
    const chosen = (event.target as HTMLInputElement).files?.[0];
    (event.target as HTMLInputElement).value = '';
    if (!chosen) return;
    localError.value = '';
    if (!ACCEPT.includes(chosen.type)) {
        localError.value = 'Ikon harus berformat PNG, JPG atau WEBP.';
        return;
    }
    if (chosen.size > MAX_BYTES) {
        localError.value = `Ukuran ikon ${(chosen.size / 1024 / 1024).toFixed(1)} MB, maksimal 1 MB.`;
        return;
    }
    file.value = chosen;
    remove.value = false;
};

const clear = () => {
    file.value = null;
    remove.value = !!props.current;
    localError.value = '';
};
</script>

<template>
    <div>
        <span class="mb-2 block text-sm font-medium text-gray-700">Ikon Kurir</span>
        <div class="flex items-center gap-4">
            <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-dashed border-gray-300 bg-gray-50">
                <img v-if="preview" :src="preview" :alt="`Ikon ${name || 'kurir'}`" class="h-full w-full object-contain p-1" />
                <ImagePlus v-else class="h-8 w-8 text-gray-400" aria-hidden="true" />
            </div>
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium text-gray-800 hover:bg-gray-50"
                    @click="input?.click()"
                >
                    <Upload class="h-4 w-4" aria-hidden="true" />
                    {{ preview ? 'Ganti Ikon' : 'Upload Ikon' }}
                </button>
                <button
                    v-if="preview"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                    @click="clear"
                >
                    <Trash2 class="h-4 w-4" aria-hidden="true" />
                    Hapus
                </button>
                <input ref="input" type="file" accept="image/png,image/jpeg,image/webp" class="hidden" aria-label="Pilih file ikon kurir" @change="pick" />
            </div>
        </div>
        <p class="mt-2 text-sm text-gray-500">PNG, JPG atau WEBP, maksimal 1 MB. Sebaiknya persegi (misal 200 x 200 px) dengan latar transparan.</p>
        <p v-if="file" class="mt-1 text-sm text-green-700">Ikon baru dipilih: {{ file.name }} (tersimpan saat formulir disimpan)</p>
        <p v-else-if="remove" class="mt-1 text-sm text-amber-700">Ikon akan dihapus saat formulir disimpan.</p>
        <p v-if="localError || error" class="mt-1 text-sm text-red-600">{{ localError || error }}</p>
    </div>
</template>
