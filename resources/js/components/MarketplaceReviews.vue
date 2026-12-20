<script setup lang="ts">
import { computed, ref } from 'vue';
import { Star as StarIcon } from 'lucide-vue-next';

interface MarketplaceReviews {
    source: string;
    rating: number;
    count: number;
    url?: string | null;
    items: Array<{
        id: number;
        user: string;
        rating: number;
        comment: string;
        variation?: string | null;
        date: string;
    }>;
}

const props = defineProps<{ reviews: MarketplaceReviews; initial?: number }>();

const showAll = ref(false);
const limit = computed(() => props.initial ?? 3);
const visible = computed(() => (showAll.value ? props.reviews.items : props.reviews.items.slice(0, limit.value)));
const ratingLabel = computed(() => Number(props.reviews.rating).toFixed(1).replace('.', ','));
</script>

<template>
    <section aria-labelledby="marketplace-reviews-title" class="rounded-lg border border-orange-200 bg-orange-50/40 p-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 id="marketplace-reviews-title" class="text-base font-bold text-gray-900">
                Ulasan dari {{ reviews.source }}
            </h3>
            <span class="rounded-full bg-orange-500 px-2 py-0.5 text-xs font-semibold text-white">{{ reviews.source }}</span>
        </div>

        <div class="mt-2 flex items-center gap-2">
            <div class="flex items-center" aria-hidden="true">
                <StarIcon
                    v-for="i in 5"
                    :key="i"
                    class="h-4 w-4"
                    :class="i <= Math.round(reviews.rating) ? 'fill-current text-yellow-400' : 'text-gray-300'"
                />
            </div>
            <p class="text-sm text-gray-700">
                <span class="font-semibold text-gray-900">{{ ratingLabel }}</span> dari 5
                · {{ reviews.count }} penilaian di toko {{ reviews.source }} kami
            </p>
        </div>

        <ul v-if="reviews.items.length" class="mt-4 space-y-4">
            <li v-for="review in visible" :key="review.id" class="border-b border-orange-100 pb-4 last:border-b-0 last:pb-0">
                <div class="flex items-start gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-xs font-medium text-gray-600 ring-1 ring-orange-100">
                        {{ review.user.charAt(0).toUpperCase() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span class="text-sm font-medium text-gray-900">{{ review.user }}</span>
                            <span class="sr-only">Rating {{ review.rating }} dari 5</span>
                            <div class="flex items-center" aria-hidden="true">
                                <StarIcon
                                    v-for="i in 5"
                                    :key="i"
                                    class="h-3 w-3"
                                    :class="i <= review.rating ? 'fill-current text-yellow-400' : 'text-gray-300'"
                                />
                            </div>
                        </div>
                        <p class="mt-0.5 text-xs text-gray-500">
                            {{ review.date }}<template v-if="review.variation"> · Variasi: {{ review.variation }}</template>
                        </p>
                        <p class="mt-1 whitespace-pre-line break-words text-sm text-gray-700">{{ review.comment }}</p>
                    </div>
                </div>
            </li>
        </ul>

        <div class="mt-4 flex flex-wrap gap-2">
            <button
                v-if="reviews.items.length > limit"
                type="button"
                class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                :aria-expanded="showAll"
                @click="showAll = !showAll"
            >
                {{ showAll ? 'Sembunyikan' : `Lihat ${reviews.items.length - limit} ulasan lainnya` }}
            </button>
            <a
                v-if="reviews.url"
                :href="reviews.url"
                target="_blank"
                rel="noopener noreferrer"
                class="rounded-lg px-4 py-2 text-sm font-medium text-orange-700 hover:bg-orange-100"
            >
                Lihat semua di {{ reviews.source }}
            </a>
        </div>
    </section>
</template>
