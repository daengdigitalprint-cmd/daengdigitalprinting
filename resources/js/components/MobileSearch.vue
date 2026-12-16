<script setup lang="ts">
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { Search, Clock, ArrowUpLeft, Tag } from 'lucide-vue-next';

interface Suggestion {
    name: string;
    url: string;
    price?: number;
    image?: string | null;
}

const props = defineProps<{ initialQuery?: string }>();
const emit = defineEmits<{ (e: 'open-change', open: boolean): void }>();

const HISTORY_KEY = 'search-history';
const HISTORY_MAX = 8;

const query = ref(props.initialQuery || '');
const isOpen = ref(false);
const input = ref<HTMLInputElement | null>(null);
const history = ref<string[]>([]);
const popular = ref<Suggestion[]>([]);
const categories = ref<Suggestion[]>([]);
const products = ref<Suggestion[]>([]);
const isLoading = ref(false);

watch(
    () => props.initialQuery,
    (value) => {
        if (!isOpen.value) query.value = value || '';
    },
);

watch(isOpen, (open) => {
    emit('open-change', open);
    if (typeof document !== 'undefined') document.body.style.overflow = open ? 'hidden' : '';
});

const readHistory = () => {
    try {
        const saved = JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');
        history.value = Array.isArray(saved) ? saved.filter((s) => typeof s === 'string').slice(0, HISTORY_MAX) : [];
    } catch {
        history.value = [];
    }
};

const saveHistory = (term: string) => {
    const next = [term, ...history.value.filter((h) => h.toLowerCase() !== term.toLowerCase())].slice(0, HISTORY_MAX);
    history.value = next;
    try {
        localStorage.setItem(HISTORY_KEY, JSON.stringify(next));
    } catch {
        // Penyimpanan penuh atau mode privat: riwayat tidak disimpan
    }
};

const clearHistory = () => {
    history.value = [];
    try {
        localStorage.removeItem(HISTORY_KEY);
    } catch {
        /* abaikan */
    }
};

let controller: AbortController | null = null;
const fetchSuggestions = async (term: string) => {
    controller?.abort();
    controller = new AbortController();
    isLoading.value = true;
    try {
        const response = await fetch(`/api/search/suggest?q=${encodeURIComponent(term)}`, {
            headers: { Accept: 'application/json' },
            signal: controller.signal,
        });
        if (!response.ok) throw new Error(String(response.status));
        const data = await response.json();
        if (data.popular) popular.value = data.popular;
        categories.value = data.categories || [];
        products.value = data.products || [];
    } catch (error) {
        if ((error as Error).name === 'AbortError') return;
        categories.value = [];
        products.value = [];
    } finally {
        isLoading.value = false;
    }
};

const trimmed = computed(() => query.value.trim());
const hasTerm = computed(() => trimmed.value.length >= 2);

let debounce: ReturnType<typeof setTimeout> | undefined;
watch(trimmed, (term) => {
    clearTimeout(debounce);
    if (!isOpen.value) return;
    if (term.length < 2) {
        controller?.abort();
        categories.value = [];
        products.value = [];
        isLoading.value = false;
        return;
    }
    debounce = setTimeout(() => fetchSuggestions(term), 250);
});

const open = () => {
    if (isOpen.value) return;
    isOpen.value = true;
    readHistory();
    if (!popular.value.length) fetchSuggestions('');
    if (hasTerm.value) fetchSuggestions(trimmed.value);
};

const close = () => {
    isOpen.value = false;
    controller?.abort();
    input.value?.blur();
};

const submit = (term = trimmed.value) => {
    if (!term) return;
    saveHistory(term);
    query.value = term;
    close();
    router.get('/products', { search: term });
};

const visit = (url: string) => {
    if (trimmed.value) saveHistory(trimmed.value);
    close();
    router.visit(url);
};

const formatPrice = (price?: number) => `Rp ${Math.round(price || 0).toLocaleString('id-ID')}`;

// Contoh kata kunci bergilir di kolom cari (dari kategori populer)
const placeholderIndex = ref(0);
const placeholder = computed(() => {
    const names = popular.value.length
        ? popular.value.map((c) => c.name.toLowerCase())
        : ['spanduk', 'stiker', 'brosur', 'banner', 'kartu nama', 'x-banner'];
    return names.length ? `Cari ${names[placeholderIndex.value % names.length]}...` : 'Cari spanduk, stiker, brosur...';
});
let rotateTimer: ReturnType<typeof setInterval> | undefined;

const onKeydown = (event: KeyboardEvent) => {
    if (event.key === 'Escape' && isOpen.value) close();
};

onMounted(() => {
    document.addEventListener('keydown', onKeydown);
    // Kategori populer diambil saat kolom pencarian dibuka (lihat open()),
    // bukan saat halaman dimuat, supaya tidak menambah request di awal.
    const reduceMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    if (!reduceMotion) {
        rotateTimer = setInterval(() => {
            if (!isOpen.value && !query.value) placeholderIndex.value++;
        }, 3000);
    }
});

// Tutup panel saat pindah halaman (mis. tombol kembali)
const removeNavigateListener = router.on('navigate', () => {
    if (isOpen.value) close();
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKeydown);
    clearInterval(rotateTimer);
    clearTimeout(debounce);
    controller?.abort();
    removeNavigateListener();
    if (typeof document !== 'undefined') document.body.style.overflow = '';
});
</script>

<template>
    <div class="flex items-center gap-2 flex-1 min-w-0">
        <form role="search" class="relative flex-1 min-w-0" action="/products" method="get" @submit.prevent="submit()">
            <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" aria-hidden="true" />
            <input
                ref="input"
                v-model="query"
                type="search"
                name="search"
                enterkeyhint="search"
                autocomplete="off"
                role="combobox"
                aria-label="Cari produk"
                aria-autocomplete="list"
                aria-haspopup="dialog"
                aria-controls="mobile-search-panel"
                :aria-expanded="isOpen"
                :placeholder="placeholder"
                @focus="open"
                class="w-full h-10 pl-9 pr-3 rounded-full border-0 bg-white text-base text-gray-800 placeholder-gray-500 shadow-sm focus:outline-none focus:ring-2 focus:ring-white/70"
            />
        </form>
        <button
            v-if="isOpen"
            type="button"
            @click="close"
            class="flex-shrink-0 h-10 px-1 text-sm font-semibold text-white"
        >
            Batal
        </button>
    </div>

    <!-- Panel saran: menutupi isi halaman di bawah header -->
    <Teleport to="body">
        <div
            v-if="isOpen"
            id="mobile-search-panel"
            role="dialog"
            aria-label="Saran pencarian"
            class="lg:hidden fixed inset-x-0 bottom-0 top-14 z-[55] max-w-md mx-auto bg-white overflow-y-auto overscroll-contain sm:border-x sm:border-gray-200"
        >
            <!-- Mengetik: saran kategori dan produk -->
            <div v-if="hasTerm" class="pb-6">
                <button
                    type="button"
                    @click="submit()"
                    class="w-full flex items-center gap-3 px-4 min-h-[52px] text-left hover:bg-gray-50 border-b border-gray-100"
                >
                    <Search class="w-4 h-4 text-gray-500 flex-shrink-0" aria-hidden="true" />
                    <span class="text-sm text-gray-800 min-w-0 truncate">Cari "<strong>{{ trimmed }}</strong>"</span>
                </button>

                <p v-if="isLoading && !products.length && !categories.length" class="px-4 py-4 text-sm text-gray-500" role="status">Mencari...</p>

                <template v-if="categories.length">
                    <h2 class="px-4 pt-4 pb-1 text-sm font-bold text-gray-500">Kategori</h2>
                    <button
                        v-for="category in categories"
                        :key="category.url"
                        type="button"
                        @click="visit(category.url)"
                        class="w-full flex items-center gap-3 px-4 min-h-[48px] text-left hover:bg-gray-50"
                    >
                        <Tag class="w-4 h-4 text-red-600 flex-shrink-0" aria-hidden="true" />
                        <span class="text-sm text-gray-800">{{ category.name }}</span>
                    </button>
                </template>

                <template v-if="products.length">
                    <h2 class="px-4 pt-4 pb-1 text-sm font-bold text-gray-500">Produk</h2>
                    <button
                        v-for="product in products"
                        :key="product.url"
                        type="button"
                        @click="visit(product.url)"
                        class="w-full flex items-center gap-3 px-4 py-2 text-left hover:bg-gray-50"
                    >
                        <span class="w-12 h-12 flex-shrink-0 rounded-lg bg-gray-100 overflow-hidden">
                            <img v-if="product.image" :src="product.image" alt="" loading="lazy" class="w-full h-full object-cover" />
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm text-gray-900 line-clamp-2">{{ product.name }}</span>
                            <span class="block text-sm font-bold text-red-600">{{ formatPrice(product.price) }}</span>
                        </span>
                    </button>
                </template>

                <p v-if="!isLoading && !products.length && !categories.length" class="px-4 py-4 text-sm text-gray-600">
                    Belum ada saran untuk kata ini. Tekan cari untuk melihat semua hasil.
                </p>
            </div>

            <!-- Kolom kosong: riwayat dan kategori populer -->
            <div v-else class="pb-6">
                <section v-if="history.length" aria-labelledby="search-history-title">
                    <div class="flex items-center justify-between px-4 pt-4 pb-1">
                        <h2 id="search-history-title" class="text-sm font-bold text-gray-500">Pencarian terakhir</h2>
                        <button type="button" @click="clearHistory" class="text-sm font-semibold text-red-700 min-h-[40px] px-1">Hapus</button>
                    </div>
                    <button
                        v-for="term in history"
                        :key="term"
                        type="button"
                        @click="submit(term)"
                        class="w-full flex items-center gap-3 px-4 min-h-[48px] text-left hover:bg-gray-50"
                    >
                        <Clock class="w-4 h-4 text-gray-400 flex-shrink-0" aria-hidden="true" />
                        <span class="flex-1 min-w-0 truncate text-sm text-gray-800">{{ term }}</span>
                        <ArrowUpLeft class="w-4 h-4 text-gray-400 flex-shrink-0" aria-hidden="true" />
                    </button>
                </section>

                <section v-if="popular.length" aria-labelledby="search-popular-title" class="px-4 pt-4">
                    <h2 id="search-popular-title" class="text-sm font-bold text-gray-500 mb-2">Kategori populer</h2>
                    <div class="flex flex-wrap gap-2">
                        <Link
                            v-for="category in popular"
                            :key="category.url"
                            :href="category.url"
                            @click="close"
                            class="inline-flex items-center h-10 px-4 rounded-full border border-gray-200 text-sm text-gray-800 hover:border-red-300 hover:text-red-700"
                        >
                            {{ category.name }}
                        </Link>
                    </div>
                </section>

                <p v-if="!history.length && !popular.length" class="px-4 py-6 text-sm text-gray-500">Ketik nama produk yang Anda cari.</p>
            </div>
        </div>
    </Teleport>
</template>
