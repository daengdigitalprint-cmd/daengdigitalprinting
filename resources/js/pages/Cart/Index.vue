<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Plus, Minus, Trash2, ShoppingBag, AlertTriangle, ShieldCheck, Download } from 'lucide-vue-next';
import { useCart, type CartItem } from '@/composables/useCart';
import { alertError, alertConfirm } from '@/lib/sweetalert';

const props = withDefaults(defineProps<{
    cartItems?: CartItem[];
    authenticated?: boolean;
}>(), {
    cartItems: () => [],
    authenticated: false,
});

const { items: storeItems, updateQuantity, removeFromCart, formatPrice, hydrateCart } = useCart();

// Render pertama (SSR + hidrasi) memakai data dari server; setelah mount,
// state useCart (yang diisi dari data yang sama) dipakai agar perubahan
// jumlah/hapus langsung tercermin.
const mounted = ref(false);
const cartItems = computed<CartItem[]>(() => (mounted.value ? storeItems.value : props.cartItems));
const isEmpty = computed(() => cartItems.value.length === 0);

const isAvailable = (item: CartItem) => (item.status ?? 'available') === 'available';
const availableItems = computed(() => cartItems.value.filter(isAvailable));
const unavailableCount = computed(() => cartItems.value.length - availableItems.value.length);

// Item yang sedang diubah/dihapus (hanya item itu yang dikunci)
const busyIds = ref<Set<number>>(new Set());
const isBusy = (id: number) => busyIds.value.has(id);
const setBusy = (id: number, busy: boolean) => {
    const next = new Set(busyIds.value);
    if (busy) next.add(id); else next.delete(id);
    busyIds.value = next;
};
const isRemovingMany = ref(false);

// Pilihan: hanya item yang bisa dibeli. Item baru otomatis tercentang,
// pilihan pembeli untuk item lama dipertahankan.
const selectedItems = ref<Set<number>>(new Set(props.cartItems.filter(isAvailable).map(item => item.id)));
const knownIds = new Set<number>(props.cartItems.map(item => item.id));
watch(cartItems, (items) => {
    const next = new Set(selectedItems.value);
    for (const item of items) {
        if (!knownIds.has(item.id)) {
            knownIds.add(item.id);
            if (isAvailable(item)) next.add(item.id);
        }
    }
    const buyable = new Set(items.filter(isAvailable).map(item => item.id));
    for (const id of [...next]) {
        if (!buyable.has(id)) next.delete(id);
    }
    selectedItems.value = next;
});

const selectedCartItems = computed(() => availableItems.value.filter(item => selectedItems.value.has(item.id)));
const selectedQuantity = computed(() => selectedCartItems.value.reduce((sum, item) => sum + item.quantity, 0));
const cartSubtotal = computed(() => selectedCartItems.value.reduce((total, item) => total + item.product.price * item.quantity, 0));
const totalItems = computed(() => cartItems.value.reduce((sum, item) => sum + item.quantity, 0));
const allSelected = computed(() => availableItems.value.length > 0 && selectedCartItems.value.length === availableItems.value.length);

const page = usePage();
const storeName = computed(() => ((page.props as any).name as string) || 'Toko');

// Produk digital cukup dibeli 1
const maxQuantity = (item: CartItem) => item.max_quantity ?? (item.product.is_digital ? 1 : (item.product.stock ?? 0));
const productUrl = (item: CartItem) => {
    if (!item.product.slug) return '/products';
    return item.product.is_digital ? `/digital-products/${item.product.slug}` : `/products/${item.product.slug}`;
};
const hasDiscount = (item: CartItem) => !!item.product.original_price && item.product.original_price > item.product.price;

const statusText = (item: CartItem) => {
    switch (item.status) {
        case 'inactive': return 'Produk tidak tersedia';
        case 'out_of_stock': return 'Stok habis';
        case 'exceeds_stock': return item.product.is_digital ? 'Produk digital cukup dibeli 1' : `Stok tersisa ${maxQuantity(item)}`;
        default: return null;
    }
};

const updateQuantityHandler = async (item: CartItem, newQuantity: number) => {
    if (newQuantity < 1 || newQuantity > maxQuantity(item) || isBusy(item.id)) return;

    setBusy(item.id, true);
    try {
        const result = await updateQuantity(item.id, newQuantity);
        if (result && !result.success) {
            alertError('Gagal Mengubah Jumlah', result.message || 'Gagal mengubah jumlah produk');
        }
    } catch (error) {
        console.error('Error updating quantity:', error);
        alertError('Gagal Mengubah Jumlah', 'Terjadi kesalahan saat mengubah jumlah produk');
    } finally {
        setBusy(item.id, false);
    }
};

// Hapus satu produk: konfirmasi dulu agar tidak terhapus karena salah ketuk
const confirmRemoveItem = async (item: CartItem) => {
    if (isBusy(item.id)) return;
    const confirmed = await alertConfirm('Hapus produk?', `${item.product.name} akan dihapus dari keranjang.`, 'Ya, Hapus');
    if (confirmed.isConfirmed) await removeItem(item.id);
};

const removeItem = async (itemId: number) => {
    setBusy(itemId, true);
    try {
        const result = await removeFromCart(itemId);
        if (result?.success) return true;
        if (result) alertError('Gagal Menghapus', result.message || 'Gagal menghapus produk dari keranjang');
    } catch (error) {
        console.error('Error removing item:', error);
        alertError('Gagal Menghapus', 'Terjadi kesalahan saat menghapus produk');
    } finally {
        setBusy(itemId, false);
    }
    return false;
};

// Hapus beberapa item sekaligus: konfirmasi dulu, lalu hapus satu per satu.
const removeMany = async (targets: CartItem[], title: string) => {
    if (targets.length === 0 || isRemovingMany.value) return;

    const confirmed = await alertConfirm(title, `${targets.length} produk akan dihapus dari keranjang.`, 'Ya, Hapus');
    if (!confirmed.isConfirmed) return;

    isRemovingMany.value = true;
    try {
        for (const item of targets) {
            if (!(await removeItem(item.id))) break;
        }
    } finally {
        isRemovingMany.value = false;
    }
};

const removeSelected = () => removeMany([...selectedCartItems.value], 'Hapus produk terpilih?');
const removeUnavailable = () => removeMany(cartItems.value.filter(item => !isAvailable(item)), 'Hapus produk yang tidak tersedia?');

const toggleSelectAll = () => {
    selectedItems.value = allSelected.value ? new Set() : new Set(availableItems.value.map(item => item.id));
};

const toggleSelectItem = (item: CartItem) => {
    if (!isAvailable(item)) return;
    const next = new Set(selectedItems.value);
    if (next.has(item.id)) next.delete(item.id); else next.add(item.id);
    selectedItems.value = next;
};

const proceedToCheckout = () => {
    if (selectedCartItems.value.length === 0) return;

    try {
        localStorage.setItem('checkoutItems', JSON.stringify(selectedCartItems.value));
        localStorage.setItem('checkout_items', JSON.stringify(selectedCartItems.value));
    } catch {
        // Penyimpanan browser diblokir/penuh: pilihan tetap dikirim lewat alamat di bawah
    }

    // ID item dikirim ke server, jadi checkout tidak bergantung pada localStorage
    router.visit('/checkout', { data: { items: selectedCartItems.value.map(item => item.id) } });
};

onMounted(() => {
    hydrateCart(props.cartItems, props.authenticated);
    mounted.value = true;
});
</script>

<template>
    <StoreLayout>
        <Head :title="`Keranjang Belanja - ${storeName}`">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50" :class="isEmpty ? 'pb-8' : 'pb-40 lg:pb-12'">
            <!-- Judul -->
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-6xl mx-auto px-4 lg:px-6 py-3 lg:py-5 flex items-center gap-3">
                    <Link
                        href="/products"
                        aria-label="Kembali ke Produk"
                        class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-100"
                    >
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <h1 class="text-lg lg:text-2xl font-bold text-gray-900 flex-1">Keranjang Belanja</h1>
                    <span v-if="!isEmpty" class="text-sm text-gray-600">{{ totalItems }} barang</span>
                </div>
            </div>

            <div class="max-w-6xl mx-auto px-3 lg:px-6 py-4 lg:py-6">
                <!-- Kosong -->
                <div v-if="isEmpty" class="bg-white rounded-2xl border border-gray-200 py-12 px-4 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <ShoppingBag class="w-10 h-10 text-gray-400" aria-hidden="true" />
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 mb-1">Keranjang belanja kosong</h2>
                    <p class="text-sm text-gray-600 mb-5">Belum ada produk di keranjang Anda.</p>
                    <Link href="/products" class="inline-flex items-center h-11 px-6 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700">
                        Mulai Belanja
                    </Link>
                </div>

                <div v-else class="lg:flex lg:items-start lg:gap-6">
                    <div class="flex-1 min-w-0 space-y-3">
                        <!-- Peringatan item tidak tersedia -->
                        <div v-if="unavailableCount > 0" class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-3">
                            <AlertTriangle class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" aria-hidden="true" />
                            <div class="flex-1 text-sm text-amber-900">
                                <p>{{ unavailableCount }} produk tidak bisa dibeli saat ini dan tidak ikut checkout.</p>
                                <button
                                    type="button"
                                    class="mt-1 font-semibold underline underline-offset-2 disabled:opacity-50"
                                    :disabled="isRemovingMany"
                                    @click="removeUnavailable"
                                >
                                    Hapus yang tidak tersedia
                                </button>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                            <!-- Pilih semua -->
                            <div class="flex items-center justify-between px-4 py-2 border-b border-gray-100">
                                <label class="flex items-center gap-3 min-h-11 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        :checked="allSelected"
                                        :disabled="availableItems.length === 0"
                                        class="w-5 h-5 text-red-600 rounded border-gray-300 focus:ring-red-500"
                                        @change="toggleSelectAll"
                                    />
                                    <span class="text-sm font-semibold text-gray-900">Pilih Semua ({{ availableItems.length }})</span>
                                </label>
                                <button
                                    v-if="selectedCartItems.length > 0"
                                    type="button"
                                    :disabled="isRemovingMany"
                                    class="flex items-center gap-1 h-9 px-3 -mr-2 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 disabled:opacity-50"
                                    @click="removeSelected"
                                >
                                    <Trash2 class="w-4 h-4" aria-hidden="true" /> Hapus ({{ selectedCartItems.length }})
                                </button>
                            </div>

                            <ul class="divide-y divide-gray-100">
                                <li v-for="item in cartItems" :key="item.id" class="p-4" :class="{ 'bg-gray-50/60': !isAvailable(item) }">
                                    <div class="flex items-start gap-3">
                                        <input
                                            type="checkbox"
                                            :checked="selectedItems.has(item.id)"
                                            :disabled="!isAvailable(item)"
                                            :aria-label="`Pilih ${item.product.name}`"
                                            class="w-5 h-5 mt-7 lg:mt-9 flex-shrink-0 text-red-600 rounded border-gray-300 focus:ring-red-500 disabled:opacity-40"
                                            @change="toggleSelectItem(item)"
                                        />

                                        <Link :href="productUrl(item)" class="flex-shrink-0" tabindex="-1" aria-hidden="true">
                                            <img
                                                :src="item.product.image_url || item.product.image"
                                                alt=""
                                                class="w-20 h-20 lg:w-24 lg:h-24 object-cover rounded-xl border border-gray-100 bg-gray-50"
                                                :class="{ 'opacity-50 grayscale': !isAvailable(item) }"
                                                @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                            />
                                        </Link>

                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start gap-2">
                                                <h3 class="flex-1 text-sm lg:text-base font-semibold text-gray-900 leading-snug line-clamp-2">
                                                    <Link :href="productUrl(item)" class="hover:text-red-600">{{ item.product.name }}</Link>
                                                </h3>
                                                <button
                                                    type="button"
                                                    :aria-label="`Hapus ${item.product.name} dari keranjang`"
                                                    :disabled="isBusy(item.id)"
                                                    class="w-10 h-10 -mt-2 -mr-2 flex items-center justify-center rounded-full text-gray-400 hover:text-red-600 hover:bg-red-50 disabled:opacity-50"
                                                    @click="confirmRemoveItem(item)"
                                                >
                                                    <Trash2 class="w-5 h-5" />
                                                </button>
                                            </div>

                                            <div class="flex flex-wrap items-baseline gap-x-2">
                                                <span class="text-sm lg:text-base font-bold" :class="isAvailable(item) ? 'text-red-600' : 'text-gray-500'">{{ formatPrice(item.product.price) }}</span>
                                                <span v-if="hasDiscount(item)" class="text-xs text-gray-400 line-through">{{ formatPrice(item.product.original_price!) }}</span>
                                            </div>

                                            <!-- Keterangan stok / status -->
                                            <p v-if="statusText(item)" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-amber-700">
                                                <AlertTriangle class="w-3.5 h-3.5" aria-hidden="true" /> {{ statusText(item) }}
                                            </p>
                                            <p v-else-if="item.product.is_digital" class="mt-1 inline-flex items-center gap-1 text-xs text-gray-500">
                                                <Download class="w-3.5 h-3.5" aria-hidden="true" /> Produk digital
                                            </p>
                                            <p v-else-if="(item.product.stock ?? 0) <= 10" class="mt-1 text-xs text-gray-500">
                                                Sisa stok {{ item.product.stock }}
                                            </p>

                                            <!-- Jumlah -->
                                            <div v-if="item.status === 'exceeds_stock'" class="mt-2">
                                                <button
                                                    type="button"
                                                    :disabled="isBusy(item.id)"
                                                    class="h-9 px-3 rounded-lg border border-amber-300 bg-white text-sm font-semibold text-amber-800 hover:bg-amber-50 disabled:opacity-50"
                                                    @click="updateQuantityHandler(item, maxQuantity(item))"
                                                >
                                                    Ubah jumlah jadi {{ maxQuantity(item) }}
                                                </button>
                                            </div>
                                            <div v-else-if="isAvailable(item) && item.product.is_digital" class="mt-2 flex items-center justify-between gap-2">
                                                <span class="text-sm text-gray-600">1 file</span>
                                                <span class="text-sm lg:text-base font-bold text-gray-900">{{ formatPrice(item.product.price) }}</span>
                                            </div>
                                            <div v-else-if="isAvailable(item)" class="mt-2 flex items-center justify-between gap-2">
                                                <div class="flex items-center rounded-lg border border-gray-300" role="group" :aria-label="`Jumlah ${item.product.name}`">
                                                    <button
                                                        type="button"
                                                        aria-label="Kurangi jumlah"
                                                        :disabled="isBusy(item.id) || item.quantity <= 1"
                                                        class="w-10 h-10 flex items-center justify-center text-gray-700 hover:bg-gray-100 rounded-l-lg disabled:opacity-40 disabled:cursor-not-allowed"
                                                        @click="updateQuantityHandler(item, item.quantity - 1)"
                                                    >
                                                        <Minus class="w-4 h-4" />
                                                    </button>
                                                    <span class="w-10 text-center text-sm font-semibold text-gray-900" aria-live="polite">{{ item.quantity }}</span>
                                                    <button
                                                        type="button"
                                                        aria-label="Tambah jumlah"
                                                        :disabled="isBusy(item.id) || item.quantity >= maxQuantity(item)"
                                                        class="w-10 h-10 flex items-center justify-center text-gray-700 hover:bg-gray-100 rounded-r-lg disabled:opacity-40 disabled:cursor-not-allowed"
                                                        @click="updateQuantityHandler(item, item.quantity + 1)"
                                                    >
                                                        <Plus class="w-4 h-4" />
                                                    </button>
                                                </div>
                                                <span class="text-sm lg:text-base font-bold text-gray-900">{{ formatPrice(item.product.price * item.quantity) }}</span>
                                            </div>
                                            <p v-else class="mt-2 text-xs text-gray-500">Tidak ikut checkout. Hapus dari keranjang atau tunggu produk tersedia lagi.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Ringkasan (desktop) -->
                    <aside class="hidden lg:block w-80 flex-shrink-0 sticky top-24">
                        <div class="bg-white rounded-2xl border border-gray-200 p-5">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanja</h2>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal ({{ selectedQuantity }} barang)</span>
                                    <span class="font-semibold text-gray-900">{{ formatPrice(cartSubtotal) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Ongkos kirim</span>
                                    <span class="text-gray-600">Dihitung saat checkout</span>
                                </div>
                            </div>
                            <div class="flex justify-between items-baseline border-t border-gray-100 mt-4 pt-4">
                                <span class="font-semibold text-gray-900">Total</span>
                                <span class="text-xl font-bold text-red-600">{{ formatPrice(cartSubtotal) }}</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Belum termasuk ongkos kirim.</p>

                            <button
                                type="button"
                                :disabled="selectedCartItems.length === 0"
                                class="mt-4 w-full h-12 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 disabled:bg-gray-200 disabled:text-gray-500 disabled:cursor-not-allowed"
                                @click="proceedToCheckout"
                            >
                                Checkout ({{ selectedQuantity }})
                            </button>
                            <Link href="/products" class="mt-3 block text-center text-sm text-gray-600 hover:text-gray-900">Lanjutkan Belanja</Link>

                            <p class="mt-4 flex items-center gap-2 text-xs text-gray-500">
                                <ShieldCheck class="w-4 h-4 text-green-600" aria-hidden="true" /> Transaksi aman dan terenkripsi
                            </p>
                        </div>
                    </aside>
                </div>
            </div>

            <!-- Bilah checkout (HP), menempel di atas menu bawah -->
            <div
                v-if="!isEmpty"
                class="lg:hidden fixed inset-x-0 bottom-[calc(3.5rem+env(safe-area-inset-bottom))] z-40 max-w-md mx-auto bg-white border-t border-gray-200 px-4 py-3 shadow-[0_-4px_12px_rgba(0,0,0,0.06)]"
            >
                <div class="flex items-center gap-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-gray-600">Total ({{ selectedQuantity }} barang) · belum termasuk ongkir</p>
                        <p class="text-lg font-bold text-red-600">{{ formatPrice(cartSubtotal) }}</p>
                    </div>
                    <button
                        type="button"
                        :disabled="selectedCartItems.length === 0"
                        class="h-12 px-6 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 disabled:bg-gray-200 disabled:text-gray-500 disabled:cursor-not-allowed"
                        @click="proceedToCheckout"
                    >
                        Checkout
                    </button>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
