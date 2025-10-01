<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Camera, Upload, X } from 'lucide-vue-next';

interface Props {
    isOpen: boolean;
    currentPhoto?: string | null;
}

interface Emits {
    (e: 'close'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const selectedFile = ref<File | null>(null);
const previewUrl = ref<string | null>(null);
const isUploading = ref(false);

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        selectedFile.value = file;
        
        // Create preview
        const reader = new FileReader();
        reader.onload = (e) => {
            previewUrl.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const handleUpload = () => {
    if (!selectedFile.value) return;
    
    isUploading.value = true;
    
    const formData = new FormData();
    formData.append('avatar', selectedFile.value);
    
    router.post('/profile/update-photo', formData, {
        onFinish: () => {
            isUploading.value = false;
            handleClose();
        },
        onError: () => {
            isUploading.value = false;
        }
    });
};

const handleClose = () => {
    selectedFile.value = null;
    previewUrl.value = null;
    emit('close');
};

const removeFile = () => {
    selectedFile.value = null;
    previewUrl.value = null;
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="handleClose">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle class="text-lg font-semibold text-gray-900">
                    Update Foto Profil
                </DialogTitle>
                <DialogDescription class="text-gray-600 mt-1">
                    Pilih foto baru untuk profil Anda
                </DialogDescription>
            </DialogHeader>
            
            <div class="space-y-4">
                <!-- Current Photo -->
                <div v-if="props.currentPhoto" class="text-center">
                    <p class="text-sm text-gray-600 mb-2">Foto Saat Ini:</p>
                    <img 
                        :src="props.currentPhoto" 
                        alt="Current Profile" 
                        class="w-20 h-20 rounded-full mx-auto object-cover"
                    />
                </div>
                
                <!-- File Upload -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                    <div v-if="!previewUrl">
                        <Upload class="w-8 h-8 text-gray-400 mx-auto mb-2" />
                        <p class="text-sm text-gray-600 mb-2">Klik untuk memilih foto</p>
                        <p class="text-xs text-gray-500">JPG, PNG, atau GIF (max. 2MB)</p>
                        <input
                            type="file"
                            accept="image/*"
                            @change="handleFileSelect"
                            class="hidden"
                            id="photo-upload"
                        />
                        <label 
                            for="photo-upload"
                            class="mt-3 inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors cursor-pointer"
                        >
                            <Camera class="w-4 h-4 mr-2" />
                            Pilih Foto
                        </label>
                    </div>
                    
                    <!-- Preview -->
                    <div v-else class="space-y-3">
                        <img 
                            :src="previewUrl" 
                            alt="Preview" 
                            class="w-32 h-32 rounded-full mx-auto object-cover"
                        />
                        <div class="flex items-center justify-center space-x-2">
                            <Button
                                variant="outline"
                                size="sm"
                                @click="removeFile"
                                class="text-red-600 hover:text-red-700"
                            >
                                <X class="w-4 h-4 mr-1" />
                                Hapus
                            </Button>
                        </div>
                    </div>
                </div>
            </div>

            <DialogFooter class="mt-6">
                <Button
                    variant="outline"
                    @click="handleClose"
                    :disabled="isUploading"
                >
                    Batal
                </Button>
                <Button
                    @click="handleUpload"
                    :disabled="!selectedFile || isUploading"
                    class="bg-green-600 hover:bg-green-700"
                >
                    <Upload v-if="!isUploading" class="w-4 h-4 mr-2" />
                    <span v-if="isUploading">Mengupload...</span>
                    <span v-else>Upload Foto</span>
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template> 
