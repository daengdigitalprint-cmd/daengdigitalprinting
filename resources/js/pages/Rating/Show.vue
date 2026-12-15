<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Star, Send } from 'lucide-vue-next';
import { getCSRFTokenInfo } from '@/lib/domUtils';

interface OrderItem {
    id: number;
    product_name: string;
    product_image: string;
    quantity: number;
}

interface Order {
    id: number;
    order_number: string;
    total: number;
    created_at_label: string | null;
    delivered_at_label: string | null;
    items: OrderItem[];
}

const props = withDefaults(defineProps<{
    order: Order;
    commentMaxLength?: number;
}>(), {
    commentMaxLength: 1000,
});

const rating = ref(0);
const hoverRating = ref(0);
const comment = ref('');
const isAnonymous = ref(false);
const isSubmitting = ref(false);
const error = ref('');
const errorField = ref<'rating' | 'comment' | null>(null);
const starButtons = ref<HTMLButtonElement[]>([]);

const ratingLabels = ['Sangat kecewa', 'Kecewa', 'Cukup', 'Puas', 'Sangat puas'];
const shownRating = computed(() => hoverRating.value || rating.value);
const ratingText = computed(() => (shownRating.value ? ratingLabels[shownRating.value - 1] : 'Ketuk bintang untuk menilai'));

const totalQuantity = computed(() => props.order.items.reduce((sum, item) => sum + item.quantity, 0));
// Ringkasan barang: maks. 4 gambar, sisanya "+N"
const previewItems = computed(() => props.order.items.slice(0, 4));
const moreItems = computed(() => Math.max(0, props.order.items.length - previewItems.value.length));
const itemsSummary = computed(() => {
    const names = props.order.items.map((item) => item.product_name);
    if (names.length <= 2) return names.join(' dan ');
    return `${names.slice(0, 2).join(', ')} dan ${names.length - 2} lainnya`;
});

const commentLength = computed(() => comment.value.length);

const formatPrice = (price: number) =>
    new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(price);

const setRating = (value: number) => {
    rating.value = value;
    if (errorField.value === 'rating') {
        error.value = '';
        errorField.value = null;
    }
};

// Bintang sebagai satu grup radio: panah kiri/kanan memindah pilihan
const onStarKeydown = (event: KeyboardEvent, star: number) => {
    let next = star;
    if (event.key === 'ArrowRight' || event.key === 'ArrowUp') next = Math.min(5, star + 1);
    else if (event.key === 'ArrowLeft' || event.key === 'ArrowDown') next = Math.max(1, star - 1);
    else if (event.key === 'Home') next = 1;
    else if (event.key === 'End') next = 5;
    else return;
    event.preventDefault();
    setRating(next);
    starButtons.value[next - 1]?.focus();
};

const showError = (message: string, field: 'rating' | 'comment' | null) => {
    error.value = message;
    errorField.value = field;
    nextTick(() => {
        if (field === 'rating') starButtons.value[Math.max(0, rating.value - 1)]?.focus();
        if (field === 'comment') document.getElementById('rating-comment')?.focus();
    });
};

const submitRating = async (isRetry = false) => {
    if (isSubmitting.value && !isRetry) return;
    error.value = '';
    errorField.value = null;

    if (rating.value === 0) {
        showError('Pilih jumlah bintang terlebih dahulu.', 'rating');
        return;
    }

    isSubmitting.value = true;
    try {
        const csrfInfo = await getCSRFTokenInfo();
        const response = await fetch(`/rating/${props.order.id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                [csrfInfo.header]: csrfInfo.value,
            },
            body: JSON.stringify({
                rating: rating.value,
                comment: comment.value.trim(),
                is_anonymous: isAnonymous.value,
            }),
            credentials: 'same-origin',
        });

        // Token CSRF kedaluwarsa: ambil ulang lalu kirim sekali lagi
        if (response.status === 419 && !isRetry) {
            await fetch('/cart/count', { credentials: 'same-origin' });
            return await submitRating(true);
        }

        const data = await response.json().catch(() => null);

        // Berhasil, atau ternyata sudah dinilai: penilaian tampil di detail pesanan
        if (data?.redirect && (data.success || response.status === 409)) {
            router.visit(data.redirect);
            return;
        }
        if (response.status === 422 && data?.errors) {
            const field = data.errors.comment ? 'comment' : 'rating';
            showError(data.errors[field]?.[0] || data.message, field);
            return;
        }
        if (response.status === 429) {
            showError('Terlalu banyak percobaan. Silakan tunggu sebentar lalu coba lagi.', null);
            return;
        }
        showError(data?.message || 'Terjadi kesalahan saat menyimpan penilaian. Silakan coba lagi.', null);
    } catch {
        showError('Gagal mengirim penilaian. Periksa koneksi Anda lalu coba lagi.', null);
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<template>
    <StoreLayout>
        <Head :title="`Beri Penilaian ${order.order_number} - Daeng Digital Printing`">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50/50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-100 py-3 px-4 sm:px-6">
                <div class="max-w-xl mx-auto flex items-center gap-3">
                    <Link
                        :href="`/orders/${order.id}`"
                        aria-label="Kembali ke detail pesanan"
                        class="w-9 h-9 rounded-full bg-gray-50 flex items-center justify-center flex-shrink-0 text-gray-600 hover:bg-red-50 hover:text-red-600 transition-colors"
                    >
                        <ArrowLeft class="w-4 h-4" aria-hidden="true" />
                    </Link>
                    <div class="min-w-0">
                        <h1 class="text-base font-black text-gray-900">Beri Penilaian</h1>
                        <p class="text-xs font-semibold text-gray-500 truncate">{{ order.order_number }}</p>
                    </div>
                </div>
            </div>

            <div class="max-w-xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-5">
                <!-- Ringkasan pesanan (ringkas supaya formulir langsung terlihat) -->
                <section aria-label="Pesanan yang dinilai" class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-5">
                    <div class="flex items-center gap-2">
                        <div class="flex -space-x-3 flex-shrink-0">
                            <img
                                v-for="item in previewItems"
                                :key="item.id"
                                :src="item.product_image"
                                alt=""
                                class="w-12 h-12 rounded-xl object-cover border-2 border-white bg-gray-50"
                                @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                            />
                            <span
                                v-if="moreItems"
                                class="w-12 h-12 rounded-xl border-2 border-white bg-gray-100 text-sm font-bold text-gray-600 flex items-center justify-center"
                            >+{{ moreItems }}</span>
                        </div>
                        <div class="min-w-0 ml-2">
                            <p class="text-sm font-semibold text-gray-900 line-clamp-2">{{ itemsSummary }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ totalQuantity }} barang · {{ formatPrice(order.total) }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ order.delivered_at_label ? `Diterima ${order.delivered_at_label}` : `Dipesan ${order.created_at_label}` }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Formulir penilaian -->
                <form class="bg-white rounded-2xl border border-gray-100 p-5 sm:p-6 space-y-6" novalidate @submit.prevent="submitRating()">
                    <fieldset>
                        <legend class="text-base font-bold text-gray-900">Bagaimana pesanan Anda?</legend>
                        <p class="text-sm text-gray-500 mt-1">Penilaian Anda membantu pembeli lain dan membantu kami menjadi lebih baik.</p>

                        <div
                            role="radiogroup"
                            aria-label="Jumlah bintang"
                            :aria-describedby="errorField === 'rating' ? 'rating-text rating-error' : 'rating-text'"
                            class="flex items-center gap-1 mt-4"
                            @mouseleave="hoverRating = 0"
                        >
                            <button
                                v-for="star in 5"
                                :key="star"
                                ref="starButtons"
                                type="button"
                                role="radio"
                                :aria-checked="rating === star"
                                :aria-label="`${star} bintang, ${ratingLabels[star - 1]}`"
                                :tabindex="rating === star || (rating === 0 && star === 1) ? 0 : -1"
                                class="p-1 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500"
                                @click="setRating(star)"
                                @mouseenter="hoverRating = star"
                                @keydown="onStarKeydown($event, star)"
                            >
                                <Star
                                    class="w-10 h-10 transition-colors"
                                    :class="star <= shownRating ? 'text-yellow-400 fill-current' : 'text-gray-300'"
                                    aria-hidden="true"
                                />
                            </button>
                        </div>
                        <p id="rating-text" class="text-sm font-semibold mt-2" :class="shownRating ? 'text-gray-900' : 'text-gray-500'" aria-live="polite">
                            {{ ratingText }}
                        </p>
                    </fieldset>

                    <div>
                        <label for="rating-comment" class="block text-sm font-semibold text-gray-700 mb-1">
                            Ceritakan pengalaman Anda <span class="font-normal text-gray-500">(opsional)</span>
                        </label>
                        <textarea
                            id="rating-comment"
                            v-model="comment"
                            rows="4"
                            :maxlength="commentMaxLength"
                            :aria-invalid="errorField === 'comment' ? 'true' : undefined"
                            :aria-describedby="errorField === 'comment' ? 'rating-comment-count rating-error' : 'rating-comment-count'"
                            class="w-full px-4 py-3 border rounded-xl text-base focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            :class="errorField === 'comment' ? 'border-red-400 bg-red-50/40' : 'border-gray-200'"
                            placeholder="Misalnya kualitas cetak, kecepatan, atau pelayanan"
                        ></textarea>
                        <p id="rating-comment-count" class="text-xs text-gray-500 mt-1 text-right">
                            {{ commentLength }}/{{ commentMaxLength }} karakter
                        </p>
                    </div>

                    <label class="flex items-start gap-3 cursor-pointer">
                        <input
                            v-model="isAnonymous"
                            type="checkbox"
                            class="mt-0.5 w-5 h-5 rounded border-gray-300 text-red-600 focus:ring-red-500"
                        />
                        <span class="text-sm text-gray-700">
                            Sembunyikan nama saya
                            <span class="block text-gray-500">Ulasan tampil sebagai "Anonim". Tanpa ini, nama Anda tampil disingkat.</span>
                        </span>
                    </label>

                    <div v-if="error" id="rating-error" role="alert" class="p-3 rounded-xl bg-red-50 border border-red-100 text-sm text-red-700">
                        {{ error }}
                    </div>

                    <button
                        type="submit"
                        :disabled="isSubmitting"
                        class="w-full h-12 bg-red-700 text-white rounded-xl font-bold text-sm hover:bg-red-800 disabled:opacity-60 transition-colors flex items-center justify-center gap-2"
                    >
                        <span v-if="isSubmitting" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
                        <Send v-else class="w-4 h-4" aria-hidden="true" />
                        <span>{{ isSubmitting ? 'Mengirim...' : 'Kirim Penilaian' }}</span>
                    </button>
                </form>
            </div>
        </div>
    </StoreLayout>
</template>
