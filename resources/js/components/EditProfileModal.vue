<script setup lang="ts">
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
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

const props = defineProps<Props>();
const emit = defineEmits<{ (e: 'close'): void }>();

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    phone: props.user.phone || '',
});

// Isi ulang dari data terbaru setiap kali modal dibuka
watch(
    () => props.isOpen,
    (open) => {
        if (!open) return;
        form.defaults({ name: props.user.name, email: props.user.email, phone: props.user.phone || '' });
        form.reset();
        form.clearErrors();
    },
);

const handleSubmit = () => {
    if (form.processing) return;
    form.put('/profile/update', {
        preserveScroll: true,
        // Tutup hanya bila tersimpan; bila ditolak, pesan error tampil di bawah isian
        onSuccess: () => emit('close'),
    });
};

const handleClose = () => {
    if (form.processing) return;
    emit('close');
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="(open) => !open && handleClose()">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle class="text-lg font-bold text-gray-900">Ubah Profil</DialogTitle>
                <DialogDescription class="text-gray-600">Perbarui nama, email, dan nomor HP Anda.</DialogDescription>
            </DialogHeader>

            <form id="edit-profile-form" @submit.prevent="handleSubmit" class="space-y-4" novalidate>
                <div class="space-y-1.5">
                    <Label for="profile-name" class="text-sm font-medium text-gray-700">Nama Lengkap</Label>
                    <div class="relative">
                        <User class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" aria-hidden="true" />
                        <Input
                            id="profile-name"
                            v-model="form.name"
                            type="text"
                            autocomplete="name"
                            placeholder="Nama lengkap"
                            class="pl-10 h-11 text-base sm:text-sm"
                            :aria-invalid="!!form.errors.name"
                            aria-describedby="profile-name-error"
                            required
                        />
                    </div>
                    <p v-if="form.errors.name" id="profile-name-error" class="text-sm text-red-600">{{ form.errors.name }}</p>
                </div>

                <div class="space-y-1.5">
                    <Label for="profile-email" class="text-sm font-medium text-gray-700">Email</Label>
                    <div class="relative">
                        <Mail class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" aria-hidden="true" />
                        <Input
                            id="profile-email"
                            v-model="form.email"
                            type="email"
                            autocomplete="email"
                            inputmode="email"
                            placeholder="nama@email.com"
                            class="pl-10 h-11 text-base sm:text-sm"
                            :aria-invalid="!!form.errors.email"
                            aria-describedby="profile-email-error profile-email-hint"
                            required
                        />
                    </div>
                    <p v-if="form.errors.email" id="profile-email-error" class="text-sm text-red-600">{{ form.errors.email }}</p>
                    <p
                        v-else-if="form.email.trim().toLowerCase() !== props.user.email.toLowerCase()"
                        id="profile-email-hint"
                        class="text-sm text-amber-700"
                    >
                        Setelah email diganti, Anda perlu memverifikasi email baru.
                    </p>
                </div>

                <div class="space-y-1.5">
                    <Label for="profile-phone" class="text-sm font-medium text-gray-700">
                        Nomor HP <span class="font-normal text-gray-500">(opsional)</span>
                    </Label>
                    <div class="relative">
                        <Phone class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" aria-hidden="true" />
                        <Input
                            id="profile-phone"
                            v-model="form.phone"
                            type="tel"
                            inputmode="tel"
                            autocomplete="tel"
                            placeholder="08xxxxxxxxxx"
                            class="pl-10 h-11 text-base sm:text-sm"
                            :aria-invalid="!!form.errors.phone"
                            aria-describedby="profile-phone-error"
                        />
                    </div>
                    <p v-if="form.errors.phone" id="profile-phone-error" class="text-sm text-red-600">{{ form.errors.phone }}</p>
                </div>
            </form>

            <DialogFooter class="gap-2 sm:gap-0">
                <Button type="button" variant="outline" class="h-11" @click="handleClose" :disabled="form.processing">Batal</Button>
                <Button
                    type="submit"
                    form="edit-profile-form"
                    :disabled="form.processing || !form.isDirty"
                    class="h-11 bg-red-600 hover:bg-red-700"
                >
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
