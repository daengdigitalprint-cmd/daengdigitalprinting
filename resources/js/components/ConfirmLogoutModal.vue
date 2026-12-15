<script setup lang="ts">
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';
import { LogOut, AlertCircle } from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const appName = computed(() => page.props.name);

interface Props {
    isOpen: boolean;
}

interface Emits {
    (e: 'close'): void;
    (e: 'confirm'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const handleConfirm = () => {
    emit('confirm');
    emit('close');
};

const handleClose = () => {
    emit('close');
};
</script>

<template>
    <Dialog :open="isOpen" @update:open="handleClose">
        <DialogContent class="sm:max-w-md">
            <DialogHeader>
                <DialogTitle class="text-lg font-semibold text-gray-900">
                    Keluar dari Akun
                </DialogTitle>
                <DialogDescription class="text-gray-600 mt-1">
                    Anda akan keluar dari akun {{ appName }}. Apakah Anda yakin ingin melanjutkan?
                </DialogDescription>
            </DialogHeader>

            <DialogFooter class="mt-6">
                <Button
                    variant="outline"
                    @click="handleClose"
                    class="flex-1 sm:flex-none"
                >
                    Batal
                </Button>
                <Button
                    variant="destructive"
                    @click="handleConfirm"
                    class="flex-1 sm:flex-none"
                >
                    <LogOut class="w-4 h-4 mr-2" />
                    Keluar
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template> 
