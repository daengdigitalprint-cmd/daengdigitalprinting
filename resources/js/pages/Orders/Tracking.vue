<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { nextTick, onMounted, ref } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Search, Package, ChevronRight, HelpCircle } from 'lucide-vue-next';

interface RecentOrder {
    id: number;
    order_number: string;
    status: string;
    is_paid: boolean;
    total: number;
    items_count: number;
    created_at_label: string | null;
}

const props = withDefaults(defineProps<{
    isGuest: boolean;
    recentOrders?: RecentOrder[];
    prefillOrderNumber?: string;
}>(), {
    recentOrders: () => [],
    prefillOrderNumber: '',
});

const orderNumber = ref(props.prefillOrderNumber);
const contact = ref('');
const isLoading = ref(false);
const error = ref('');
// Kolom yang perlu dibetulkan, untuk aria-invalid dan fokus
const errorField = ref<'order' | 'contact' | null>(null);
const loginUrl = ref<string | null>(null);
const orderInput = ref<HTMLInputElement | null>(null);
const contactInput = ref<HTMLInputElement | null>(null);

// Dari tautan ?order=...: langsung ke kolom berikutnya
onMounted(() => {
    if (props.prefillOrderNumber) contactInput.value?.focus();
});

// Ketik/tempel "#tkk 2026 abc" → "TKK-2026-ABC"
const onOrderInput = (event: Event) => {
    const el = event.target as HTMLInputElement;
    const pos = el.selectionStart;
    orderNumber.value = el.value.toUpperCase();
    nextTick(() => { if (pos !== null) el.setSelectionRange(pos, pos); });
};
const normalizedOrderNumber = () => orderNumber.value.trim().replace(/^#+/, '').trim().replace(/[\s_-]+/g, '-').toUpperCase();

const showError = (message: string, field: 'order' | 'contact' | null) => {
    error.value = message;
    errorField.value = field;
    nextTick(() => {
        if (field === 'order') orderInput.value?.focus();
        if (field === 'contact') contactInput.value?.focus();
    });
};

const formatPrice = (price: number) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(price);

const statusLabel = (order: RecentOrder) => {
    if (order.status === 'cancelled') return { text: 'Dibatalkan', color: 'bg-red-100 text-red-700' };
    if (order.status === 'shipped') return { text: 'Dikirim', color: 'bg-purple-100 text-purple-700' };
    if (['delivered', 'completed'].includes(order.status)) return { text: 'Selesai', color: 'bg-green-100 text-green-700' };
    if (order.is_paid) return { text: 'Diproses', color: 'bg-blue-100 text-blue-700' };
    return { text: 'Menunggu Pembayaran', color: 'bg-yellow-100 text-yellow-800' };
};

const searchOrder = async () => {
    error.value = '';
    errorField.value = null;
    loginUrl.value = null;

    const number = normalizedOrderNumber();
    if (!number) {
        showError('Masukkan nomor pesanan.', 'order');
        return;
    }
    orderNumber.value = number;
    if (props.isGuest && !contact.value.trim()) {
        showError('Masukkan email atau nomor HP yang dipakai saat memesan.', 'contact');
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
                order_number: number,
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
            showError('Sesi halaman sudah habis. Muat ulang halaman ini lalu coba lagi.', null);
            return;
        }
        if (response.status === 429) {
            showError('Terlalu banyak percobaan. Silakan tunggu sebentar lalu coba lagi.', null);
            return;
        }
        // Tidak ditemukan: bisa nomor atau kontaknya yang salah, sorot nomor
        const field = response.status === 404 ? 'order' : (data?.message?.includes('email') ? 'contact' : null);
        showError(data?.message || 'Terjadi kesalahan saat mencari pesanan. Silakan coba lagi.', field);
        loginUrl.value = data?.login || null;
    } catch {
        showError('Terjadi kesalahan saat mencari pesanan. Periksa koneksi Anda lalu coba lagi.', null);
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
                        <ArrowLeft class="w-4 h-4" aria-hidden="true" />
                    </Link>
                    <h1 class="text-base font-black text-gray-900">Lacak Pesanan</h1>
                </div>
            </div>

            <div class="max-w-xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
                <!-- Pesanan tamu di perangkat ini -->
                <section v-if="recentOrders.length" aria-labelledby="recent-orders-title" class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                    <h2 id="recent-orders-title" class="px-5 sm:px-6 py-4 border-b border-gray-50 text-sm font-bold text-gray-900">Pesanan Anda di perangkat ini</h2>
                    <ul class="divide-y divide-gray-50">
                        <li v-for="order in recentOrders" :key="order.id">
                            <Link :href="`/orders/${order.id}`" class="flex items-center gap-3 px-5 sm:px-6 py-4 hover:bg-gray-50">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ order.order_number }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ order.created_at_label }} · {{ order.items_count }} barang · {{ formatPrice(order.total) }}</p>
                                    <span class="inline-block mt-1.5 px-2 py-0.5 rounded-full text-xs font-semibold" :class="statusLabel(order).color">{{ statusLabel(order).text }}</span>
                                </div>
                                <ChevronRight class="w-5 h-5 text-gray-400 flex-shrink-0" aria-hidden="true" />
                            </Link>
                        </li>
                    </ul>
                </section>

                <div class="bg-white rounded-2xl border border-gray-100 p-5 sm:p-8">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                            <Package class="w-6 h-6 text-red-600" aria-hidden="true" />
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
                                ref="orderInput"
                                :value="orderNumber"
                                @input="onOrderInput"
                                type="text"
                                autocomplete="off"
                                autocapitalize="characters"
                                spellcheck="false"
                                maxlength="40"
                                placeholder="TKK-2026-..."
                                :aria-invalid="errorField === 'order' ? 'true' : undefined"
                                :aria-describedby="errorField === 'order' ? 'order-number-hint tracking-error' : 'order-number-hint'"
                                class="w-full px-4 py-3 border rounded-xl text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                :class="errorField === 'order' ? 'border-red-400 bg-red-50/40' : 'border-gray-200'"
                            />
                            <p id="order-number-hint" class="text-xs text-gray-500 mt-1">
                                Ada di halaman konfirmasi pesanan, contoh: TKK-2026-AB12CD34.
                            </p>
                        </div>
                        <div>
                            <label for="order-contact" class="block text-sm font-semibold text-gray-700 mb-1">
                                Email atau nomor HP<span v-if="!isGuest" class="font-normal text-gray-500"> (untuk pesanan tanpa akun)</span>
                            </label>
                            <input
                                id="order-contact"
                                ref="contactInput"
                                v-model="contact"
                                type="text"
                                autocomplete="email"
                                maxlength="100"
                                :aria-invalid="errorField === 'contact' ? 'true' : undefined"
                                :aria-describedby="errorField === 'contact' ? 'tracking-error' : undefined"
                                autocapitalize="off"
                                spellcheck="false"
                                placeholder="nama@email.com atau 08xxxxxxxxxx"
                                class="w-full px-4 py-3 border rounded-xl text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                :class="errorField === 'contact' ? 'border-red-400 bg-red-50/40' : 'border-gray-200'"
                            />
                        </div>

                        <div v-if="error" id="tracking-error" role="alert" class="p-3 rounded-xl bg-red-50 border border-red-100 text-sm text-red-700">
                            {{ error }}
                            <Link v-if="loginUrl" :href="loginUrl" class="font-semibold underline ml-1">Masuk</Link>
                        </div>

                        <button
                            type="submit"
                            :disabled="isLoading"
                            class="w-full py-3 bg-red-700 text-white rounded-xl font-bold text-sm hover:bg-red-800 disabled:opacity-60 transition-all flex items-center justify-center gap-2"
                        >
                            <span v-if="isLoading" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            <Search v-else class="w-4 h-4" aria-hidden="true" />
                            <span>{{ isLoading ? 'Mencari...' : 'Lacak Pesanan' }}</span>
                        </button>
                    </form>

                    <p v-if="isGuest" class="text-sm text-gray-500 mt-5 text-center">
                        Punya akun? <Link href="/login" class="font-semibold text-red-700 hover:underline">Masuk</Link> untuk melihat semua pesanan Anda.
                    </p>
                    <p class="text-sm text-gray-500 mt-3 text-center flex items-center justify-center gap-1.5">
                        <HelpCircle class="w-4 h-4" aria-hidden="true" />
                        Lupa nomor pesanan? <Link href="/help" class="font-semibold text-red-700 hover:underline">Hubungi kami</Link>
                    </p>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
