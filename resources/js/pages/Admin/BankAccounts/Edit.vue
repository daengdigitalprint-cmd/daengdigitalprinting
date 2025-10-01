<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { 
    ArrowLeft, 
    Save, 
    Banknote 
} from 'lucide-vue-next';

interface BankAccount {
    id: number;
    bank_name: string;
    account_number: string;
    account_name: string;
    logo?: string;
    is_active: boolean;
    sort_order: number;
}

interface Props {
    bankAccount: BankAccount;
}

const props = defineProps<Props>();

const form = useForm({
    bank_name: props.bankAccount.bank_name,
    account_number: props.bankAccount.account_number,
    account_name: props.bankAccount.account_name,
    logo: props.bankAccount.logo || '',
    is_active: props.bankAccount.is_active,
    sort_order: props.bankAccount.sort_order
});

const submit = () => {
    form.put(`/admin/bank-accounts/${props.bankAccount.id}`);
};
</script>

<template>
    <AdminLayout>
        <Head title="Edit Rekening Bank - Admin" />

        <div class="p-6">
            <!-- Header -->
            <div class="mb-6">
                <Link
                    href="/admin/bank-accounts"
                    class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4"
                >
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Kembali ke Daftar Rekening
                </Link>
                <h1 class="text-2xl font-bold text-gray-900">Edit Rekening Bank</h1>
                <p class="text-gray-600">Edit informasi rekening bank untuk pembayaran transfer</p>
            </div>

            <div class="max-w-2xl">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Banknote class="w-5 h-5 text-blue-600" />
                            <span>Edit Informasi Rekening Bank</span>
                        </CardTitle>
                        <CardDescription>
                            Update informasi rekening bank yang akan digunakan untuk pembayaran transfer
                        </CardDescription>
                    </CardHeader>
                    
                    <CardContent>
                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <Label for="bank_name">Nama Bank *</Label>
                                    <Input
                                        id="bank_name"
                                        v-model="form.bank_name"
                                        placeholder="Contoh: Bank BCA"
                                        :class="{ 'border-red-500': form.errors.bank_name }"
                                    />
                                    <p v-if="form.errors.bank_name" class="text-sm text-red-600">
                                        {{ form.errors.bank_name }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="account_number">Nomor Rekening *</Label>
                                    <Input
                                        id="account_number"
                                        v-model="form.account_number"
                                        placeholder="Contoh: 1234567890"
                                        :class="{ 'border-red-500': form.errors.account_number }"
                                    />
                                    <p v-if="form.errors.account_number" class="text-sm text-red-600">
                                        {{ form.errors.account_number }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <Label for="account_name">Atas Nama *</Label>
                                <Input
                                    id="account_name"
                                    v-model="form.account_name"
                                    placeholder="Contoh: PT. Daeng Digital Printing Indonesia"
                                    :class="{ 'border-red-500': form.errors.account_name }"
                                />
                                <p v-if="form.errors.account_name" class="text-sm text-red-600">
                                    {{ form.errors.account_name }}
                                </p>
                            </div>

                            <div class="space-y-2">
                                <Label for="logo">Logo Bank (Opsional)</Label>
                                <Input
                                    id="logo"
                                    v-model="form.logo"
                                    placeholder="URL logo bank atau path gambar"
                                />
                                <p class="text-xs text-gray-500">
                                    URL atau path ke logo bank. Kosongkan jika tidak ada logo.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <Label for="sort_order">Urutan</Label>
                                    <Input
                                        id="sort_order"
                                        v-model.number="form.sort_order"
                                        type="number"
                                        min="0"
                                        placeholder="0"
                                    />
                                    <p class="text-xs text-gray-500">
                                        Urutan tampilan rekening bank (0 = pertama)
                                    </p>
                                </div>

                                <div class="flex items-center space-x-2 pt-6">
                                    <Checkbox
                                        id="is_active"
                                        v-model:checked="form.is_active"
                                    />
                                    <Label for="is_active">Aktif</Label>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                                <Link
                                    href="/admin/bank-accounts"
                                    class="text-gray-600 hover:text-gray-900"
                                >
                                    Batal
                                </Link>
                                
                                <Button
                                    type="submit"
                                    :disabled="form.processing"
                                    class="bg-green-600 hover:bg-green-700"
                                >
                                    <Save v-if="!form.processing" class="w-4 h-4 mr-2" />
                                    <span v-if="form.processing">Menyimpan...</span>
                                    <span v-else>Update Rekening</span>
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AdminLayout>
</template> 
