<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { User, Mail, Phone } from 'lucide-vue-next';

interface Props {
    isOpen: boolean;
    user: {
        name: string;
        email: string;
        phone?: string | null;
    };
}

interface Emits {
    (e: 'close'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const form = ref({
    name: props.user.name,
    email: props.user.email,
    phone: props.user.phone || '',
});

const isSubmitting = ref(false);

const handleSubmit = () => {
    isSubmitting.value = true;
    
    router.put('/profile/update', form.value, {
        onFinish: () => {
            isSubmitting.value = false;
            handleClose();
        },
        onError: () => {
            isSubmitting.value = false;
        }
    });
};

const handleClose = () => {
    form.value = {
        name: props.user.name,
        email: props.user.email,
        phone: props.user.phone || '',
    };
    emit('close');
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="handleClose">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle class="text-lg font-semibold text-gray-900">
                    Edit Profil
                </DialogTitle>
                <DialogDescription class="text-gray-600 mt-1">
                    Update informasi profil Anda
                </DialogDescription>
            </DialogHeader>
            
            <form @submit.prevent="handleSubmit" class="space-y-4">
                <!-- Name -->
                <div class="space-y-2">
                    <Label for="name" class="text-sm font-medium text-gray-700">
                        Nama Lengkap
                    </Label>
                    <div class="relative">
                        <User class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <Input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="Masukkan nama lengkap"
                            class="pl-10"
                            required
                        />
                    </div>
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <Label for="email" class="text-sm font-medium text-gray-700">
                        Email
                    </Label>
                    <div class="relative">
                        <Mail class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="Masukkan email"
                            class="pl-10"
                            required
                        />
                    </div>
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <Label for="phone" class="text-sm font-medium text-gray-700">
                        Nomor Telepon
                    </Label>
                    <div class="relative">
                        <Phone class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <Input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            placeholder="Masukkan nomor telepon"
                            class="pl-10"
                        />
                    </div>
                </div>
            </form>

            <DialogFooter class="mt-6">
                <Button
                    variant="outline"
                    @click="handleClose"
                    :disabled="isSubmitting"
                >
                    Batal
                </Button>
                <Button
                    @click="handleSubmit"
                    :disabled="isSubmitting"
                    class="bg-red-600 hover:bg-red-700"
                >
                    <span v-if="isSubmitting">Menyimpan...</span>
                    <span v-else>Simpan Perubahan</span>
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template> 
