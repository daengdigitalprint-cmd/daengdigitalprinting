<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { 
    Plus, 
    Edit, 
    Trash2, 
    Banknote, 
    Eye,
    CheckCircle,
    XCircle
} from 'lucide-vue-next';

interface BankAccount {
    id: number;
    bank_name: string;
    account_number: string;
    account_name: string;
    logo?: string;
    is_active: boolean;
    sort_order: number;
    created_at: string;
    updated_at: string;
}

interface Props {
    bankAccounts: BankAccount[];
}

const props = defineProps<Props>();
const page = usePage();

const deleteBankAccount = (id: number) => {
    if (confirm('Apakah Anda yakin ingin menghapus rekening bank ini?')) {
        router.delete(`/admin/bank-accounts/${id}`);
    }
};
</script>

<template>
    <AdminLayout>
        <Head title="Rekening Bank - Admin" />

        <div class="p-6">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Rekening Bank</h1>
                    <p class="text-gray-600">Kelola rekening bank untuk pembayaran transfer</p>
                </div>
                <Link
                    href="/admin/bank-accounts/create"
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors"
                >
                    <Plus class="w-4 h-4 mr-2" />
                    Tambah Rekening
                </Link>
            </div>

            <!-- Success Message -->
            <div v-if="(page.props as any).flash?.success" class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                {{ (page.props as any).flash.success }}
            </div>

            <!-- Bank Accounts List -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                <Card
                    v-for="account in bankAccounts"
                    :key="account.id"
                    class="hover:shadow-md transition-shadow"
                >
                    <CardHeader class="pb-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <Banknote class="w-4 h-4 text-blue-600" />
                                </div>
                                <div>
                                    <CardTitle class="text-sm">{{ account.bank_name }}</CardTitle>
                                    <CardDescription class="text-xs">{{ account.account_name }}</CardDescription>
                                </div>
                            </div>
                            <div class="flex items-center space-x-1">
                                <div
                                    :class="[
                                        'w-5 h-5 rounded-full flex items-center justify-center',
                                        account.is_active 
                                            ? 'bg-red-100 text-red-600' 
                                            : 'bg-gray-100 text-gray-600'
                                    ]"
                                >
                                    <CheckCircle v-if="account.is_active" class="w-3 h-3" />
                                    <XCircle v-else class="w-3 h-3" />
                                </div>
                            </div>
                        </div>
                    </CardHeader>
                    
                    <CardContent class="pt-0">
                        <div class="space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-600">No. Rekening:</span>
                                <span class="font-mono text-xs font-medium">{{ account.account_number }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-600">Status:</span>
                                <span 
                                    :class="[
                                        'text-xs font-medium px-1.5 py-0.5 rounded-full',
                                        account.is_active 
                                            ? 'bg-red-100 text-red-700' 
                                            : 'bg-gray-100 text-gray-700'
                                    ]"
                                >
                                    {{ account.is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-600">Urutan:</span>
                                <span class="text-xs font-medium">{{ account.sort_order }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-3 pt-2 border-t border-gray-200">
                            <div class="flex items-center space-x-1">
                                <Link
                                    :href="`/admin/bank-accounts/${account.id}/edit`"
                                    class="inline-flex items-center px-2 py-1 text-xs text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-md transition-colors"
                                >
                                    <Edit class="w-3 h-3 mr-1" />
                                    Edit
                                </Link>
                            </div>
                            
                            <Button
                                @click="deleteBankAccount(account.id)"
                                variant="ghost"
                                size="sm"
                                class="text-red-600 hover:text-red-700 hover:bg-red-50 p-1 h-6"
                            >
                                <Trash2 class="w-3 h-3" />
                            </Button>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Empty State -->
            <div v-if="bankAccounts.length === 0" class="text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <Banknote class="w-12 h-12 text-gray-400" />
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada rekening bank</h3>
                <p class="text-gray-600 mb-6">Tambahkan rekening bank untuk memungkinkan pembayaran transfer</p>
                <Link
                    href="/admin/bank-accounts/create"
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors"
                >
                    <Plus class="w-4 h-4 mr-2" />
                    Tambah Rekening Pertama
                </Link>
            </div>
        </div>
    </AdminLayout>
</template> 
