<script setup lang="ts">
import { ref, watch, onBeforeUnmount } from 'vue';
import { router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Camera, Upload, RotateCcw } from 'lucide-vue-next';

interface Props {
    isOpen: boolean;
    currentPhoto?: string | null;
}

const props = defineProps<Props>();
const emit = defineEmits<{ (e: 'close'): void }>();

// Foto dari kamera HP sering 3–10 MB: perkecil di perangkat sebelum diunggah
const MAX_SIDE = 800;
const MAX_BYTES = 2 * 1024 * 1024;

const selectedFile = ref<File | null>(null);
const previewUrl = ref<string | null>(null);
const isPreparing = ref(false);
const isUploading = ref(false);
const errorMessage = ref('');
const fileInput = ref<HTMLInputElement | null>(null);

const clearPreview = () => {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
    previewUrl.value = null;
    selectedFile.value = null;
};

const reset = () => {
    clearPreview();
    errorMessage.value = '';
    if (fileInput.value) fileInput.value.value = '';
};

watch(() => props.isOpen, (open) => open && reset());
onBeforeUnmount(clearPreview);

const loadImage = (file: File) =>
    new Promise<HTMLImageElement>((resolve, reject) => {
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(url);
            resolve(img);
        };
        img.onerror = () => {
            URL.revokeObjectURL(url);
            reject(new Error('decode'));
        };
        img.src = url;
    });

const shrink = async (file: File): Promise<File> => {
    const img = await loadImage(file);
    const scale = Math.min(1, MAX_SIDE / Math.max(img.naturalWidth, img.naturalHeight));
    const needsResize = scale < 1 || file.size > MAX_BYTES || !/^image\/(jpeg|png|webp)$/.test(file.type);
    if (!needsResize) return file;

    const canvas = document.createElement('canvas');
    canvas.width = Math.round(img.naturalWidth * scale);
    canvas.height = Math.round(img.naturalHeight * scale);
    canvas.getContext('2d')!.drawImage(img, 0, 0, canvas.width, canvas.height);
    const blob = await new Promise<Blob | null>((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.85));
    if (!blob) throw new Error('encode');
    return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' });
};

const handleFileSelect = async (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];
    if (!file) return;

    errorMessage.value = '';
    clearPreview();
    isPreparing.value = true;
    try {
        const ready = await shrink(file);
        if (ready.size > MAX_BYTES) {
            errorMessage.value = 'Foto terlalu besar. Pilih foto lain (maks. 2 MB).';
            return;
        }
        selectedFile.value = ready;
        previewUrl.value = URL.createObjectURL(ready);
    } catch {
        // Mis. HEIC di browser yang tidak bisa membacanya
        errorMessage.value = 'Format foto tidak didukung. Gunakan JPG, PNG, atau WebP.';
    } finally {
        isPreparing.value = false;
    }
};

const handleUpload = () => {
    if (!selectedFile.value || isUploading.value) return;

    isUploading.value = true;
    errorMessage.value = '';

    router.post('/profile/update-photo', { avatar: selectedFile.value }, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => emit('close'),
        onError: (errors) => {
            errorMessage.value = errors.avatar || 'Foto gagal diunggah. Coba lagi.';
        },
        onFinish: () => {
            isUploading.value = false;
        },
    });
};

const handleClose = () => {
    if (isUploading.value) return;
    emit('close');
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="(open) => !open && handleClose()">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle class="text-lg font-bold text-gray-900">Ganti Foto Profil</DialogTitle>
                <DialogDescription class="text-gray-600">Foto akan diperkecil otomatis sebelum diunggah.</DialogDescription>
            </DialogHeader>

            <div class="flex flex-col items-center gap-4 py-2">
                <div class="w-32 h-32 rounded-full bg-gray-100 border border-gray-200 overflow-hidden flex items-center justify-center">
                    <img v-if="previewUrl" :src="previewUrl" alt="Pratinjau foto baru" class="w-full h-full object-cover" />
                    <img v-else-if="props.currentPhoto" :src="props.currentPhoto" alt="Foto profil saat ini" class="w-full h-full object-cover" />
                    <Camera v-else class="w-10 h-10 text-gray-400" aria-hidden="true" />
                </div>

                <input
                    ref="fileInput"
                    id="profile-photo-input"
                    type="file"
                    accept="image/jpeg,image/png,image/webp,image/gif,image/heic,image/heif"
                    class="sr-only"
                    @change="handleFileSelect"
                />
                <label
                    for="profile-photo-input"
                    class="inline-flex items-center gap-2 h-11 px-4 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 cursor-pointer focus-within:ring-2 focus-within:ring-red-500"
                    :class="{ 'opacity-50 pointer-events-none': isPreparing || isUploading }"
                >
                    <RotateCcw v-if="previewUrl" class="w-4 h-4" aria-hidden="true" />
                    <Camera v-else class="w-4 h-4" aria-hidden="true" />
                    {{ isPreparing ? 'Menyiapkan foto...' : previewUrl ? 'Pilih Foto Lain' : 'Pilih Foto' }}
                </label>
                <p class="text-sm text-gray-500 text-center">JPG, PNG, atau WebP. Foto besar akan diperkecil otomatis.</p>

                <p v-if="errorMessage" role="alert" class="w-full text-sm text-red-700 bg-red-50 border border-red-100 rounded-xl px-3 py-2">
                    {{ errorMessage }}
                </p>
            </div>

            <DialogFooter class="gap-2 sm:gap-0">
                <Button type="button" variant="outline" class="h-11" @click="handleClose" :disabled="isUploading">Batal</Button>
                <Button
                    type="button"
                    @click="handleUpload"
                    :disabled="!selectedFile || isUploading || isPreparing"
                    class="h-11 bg-red-600 hover:bg-red-700"
                >
                    <Upload v-if="!isUploading" class="w-4 h-4 mr-2" aria-hidden="true" />
                    {{ isUploading ? 'Mengunggah...' : 'Simpan Foto' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
