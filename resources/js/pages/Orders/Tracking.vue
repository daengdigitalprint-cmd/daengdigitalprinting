<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Search, Package } from 'lucide-vue-next';

const props = defineProps<{
    isGuest: boolean;
}>();

const orderNumber = ref('');
const contact = ref('');
const isLoading = ref(false);
const error = ref('');
const loginUrl = ref<string | null>(null);

const searchOrder = async () => {
    error.value = '';
    loginUrl.value = null;

    if (!orderNumber.value.trim()) {
        error.value = 'Masukkan nomor pesanan.';
        return;
    }
    if (props.isGuest && !contact.value.trim()) {
        error.value = 'Masukkan email atau nomor HP yang dipakai saat memesan.';
        return;
    }

    const value = contact.value.trim();
    const isEmail = value.includes('@');

    isLoading.value = true;
    try {
        const response = await fetch('/orders/search', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                order_number: orderNumber.value.trim(),
                email: isEmail ? value : '',
                phone: isEmail ? '' : value,
            }),
        });
        const data = await response.json().catch(() => null);

        if (data?.success && data.redirect) {
            router.visit(data.redirect);
            return;
        }
        if (response.status === 419) {
            error.value = 'Sesi halaman sudah habis. Muat ulang halaman ini lalu coba lagi.';
            return;
        }
        if (response.status === 429) {
            error.value = 'Terlalu banyak percobaan. Silakan tunggu sebentar lalu coba lagi.';
            return;
        }
        error.value = data?.message || 'Terjadi kesalahan saat mencari pesanan. Silakan coba lagi.';
        loginUrl.value = data?.login || null;
    } catch {
        error.value = 'Terjadi kesalahan saat mencari pesanan. Periksa koneksi Anda lalu coba lagi.';
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
    <StoreLayout>
        <Head title="Lacak Pesanan - Daeng Digital Printing">
            <meta name="robots" content="noindex, follow" />
        </Head>

        <div class="min-h-screen bg-gray-50/50">
            <div class="bg-white border-b border-gray-100 py-3 px-4 sm:px-6">
                <div class="max-w-xl mx-auto flex items-center gap-3">
                    <Link
                        :href="isGuest ? '/' : '/orders'"
                        :aria-label="isGuest ? 'Kembali ke beranda' : 'Kembali ke pesanan saya'"
                        class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center flex-shrink-0 text-gray-600 hover:bg-red-50 hover:text-red-600 transition-colors"
                    >
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                    <h1 class="text-base font-black text-gray-900">Lacak Pesanan</h1>
                </div>
            </div>

            <div class="max-w-xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
                <div class="bg-white rounded-2xl border border-gray-100 p-5 sm:p-8">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                            <Package class="w-6 h-6 text-red-600" />
                        </div>
                        <p class="text-sm text-gray-600">
                            Masukkan nomor pesanan beserta email atau nomor HP yang Anda pakai saat memesan.
                        </p>
                    </div>

                    <form class="space-y-4" @submit.prevent="searchOrder" novalidate>
                        <div>
                            <label for="order-number" class="block text-sm font-semibold text-gray-700 mb-1">Nomor pesanan</label>
                            <input
                                id="order-number"
                                v-model="orderNumber"
                                type="text"
                                autocomplete="off"
                                autocapitalize="characters"
                                placeholder="TKK-2026-..."
                                aria-describedby="order-number-hint"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            />
                            <p id="order-number-hint" class="text-xs text-gray-500 mt-1">
                                Ada di halaman konfirmasi pesanan, contoh: TKK-2026-ABC12345.
                            </p>
                        </div>
                        <div>
                            <label for="order-contact" class="block text-sm font-semibold text-gray-700 mb-1">
                                Email atau nomor HP<span v-if="!isGuest" class="font-normal text-gray-500"> (untuk pesanan tanpa akun)</span>
                            </label>
                            <input
                                id="order-contact"
                                v-model="contact"
                                type="text"
                                autocomplete="off"
                                autocapitalize="off"
                                spellcheck="false"
                                placeholder="nama@email.com atau 08xxxxxxxxxx"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            />
                        </div>

                        <div v-if="error" role="alert" class="p-3 rounded-xl bg-red-50 border border-red-100 text-sm text-red-700">
                            {{ error }}
                            <Link v-if="loginUrl" :href="loginUrl" class="font-semibold underline ml-1">Masuk</Link>
                        </div>

                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="w-full py-3 bg-red-700 text-white rounded-xl font-bold text-sm hover:bg-red-800 disabled:opacity-60 transition-all flex items-center justify-center gap-2"
                        >
                            <span v-if="isLoading" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            <Search v-else class="w-4 h-4" />
                            <span>{{ isLoading ? 'Mencari...' : 'Lacak Pesanan' }}</span>
                        </button>
                    </form>

                    <p v-if="isGuest" class="text-sm text-gray-500 mt-5 text-center">
                        Punya akun? <Link href="/login" class="font-semibold text-red-700 hover:underline">Masuk</Link> untuk melihat semua pesanan Anda.
                    </p>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
