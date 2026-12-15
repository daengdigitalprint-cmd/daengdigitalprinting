<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Plus, Minus, Trash2, ShoppingBag, CreditCard, Shield } from 'lucide-vue-next';
import { useCart } from '@/composables/useCart';
import { alertError, alertConfirm } from '@/lib/sweetalert';

interface CartItem {
    id: number;
    product_id: number;
    quantity: number;
    product: {
        id: number;
        name: string;
        slug?: string;
        price: number;
        image: string;
        image_url?: string;
        stock: number;
        weight?: number;
        is_digital?: boolean;
    };
}

const props = withDefaults(defineProps<{
    cartItems?: CartItem[];
    authenticated?: boolean;
}>(), {
    cartItems: () => [],
    authenticated: false,
});

const {
    items: storeItems,
    updateQuantity,
    removeFromCart,
    formatPrice,
    hydrateCart,
} = useCart();

// Render pertama (SSR + hidrasi) memakai data dari server; setelah mount,
// state useCart (yang diisi dari data yang sama) dipakai agar perubahan
// jumlah/hapus langsung tercermin. Tidak ada lagi fetch ulang saat dibuka,
// jadi tampilan "Keranjang Kosong" tidak sempat berkedip.
const mounted = ref(false);
const cartItems = computed<CartItem[]>(() => (mounted.value ? storeItems.value as CartItem[] : props.cartItems));
const isEmpty = computed(() => cartItems.value.length === 0);
const totalItems = computed(() => cartItems.value.reduce((sum, item) => sum + item.quantity, 0));

const isUpdating = ref(false);
const isRemoving = ref(false);
const selectedItems = ref<Set<number>>(new Set(props.cartItems.map(item => item.id)));

// Item yang baru muncul otomatis tercentang; pilihan pembeli untuk item lama
// dipertahankan. Item yang sudah hilang dikeluarkan dari pilihan.
const knownIds = new Set<number>(props.cartItems.map(item => item.id));
watch(cartItems, (items) => {
    const ids = new Set(items.map(item => item.id));
    for (const id of ids) {
        if (!knownIds.has(id)) {
            knownIds.add(id);
            selectedItems.value.add(id);
        }
    }
    for (const id of [...selectedItems.value]) {
        if (!ids.has(id)) selectedItems.value.delete(id);
    }
});

const selectedCartItems = computed(() => {
    return cartItems.value.filter(item => selectedItems.value.has(item.id));
});

const selectedQuantity = computed(() => {
    return selectedCartItems.value.reduce((sum, item) => sum + item.quantity, 0);
});

const cartSubtotal = computed(() => {
    return selectedCartItems.value.reduce((total, item) => {
        return total + (item.product.price * item.quantity);
    }, 0);
});

const allSelected = computed(() => cartItems.value.length > 0 && selectedItems.value.size === cartItems.value.length);

const maxQuantity = (item: CartItem) => (item.product.is_digital ? 999 : item.product.stock);

const productUrl = (item: CartItem) => (item.product.slug ? `/products/${item.product.slug}` : null);

const updateQuantityHandler = async (item: CartItem, newQuantity: number) => {
    if (newQuantity < 1 || newQuantity > maxQuantity(item)) return;

    isUpdating.value = true;
    try {
        const result = await updateQuantity(item.id, newQuantity);
        if (result && !result.success) {
            alertError('Gagal Update', result.message || 'Gagal mengubah jumlah produk');
        }
    } catch (error) {
        console.error('Error updating quantity:', error);
        alertError('Gagal Update', 'Terjadi kesalahan saat mengubah jumlah produk');
    } finally {
        isUpdating.value = false;
    }
};

const removeItemHandler = async (itemId: number) => {
    try {
        const result = await removeFromCart(itemId);
        if (result && result.success) {
            selectedItems.value.delete(itemId);
            return true;
        }
        if (result) {
            alertError('Gagal Hapus', result.message || 'Gagal menghapus produk dari keranjang');
        }
    } catch (error) {
        console.error('Error removing item:', error);
        alertError('Gagal Hapus', 'Terjadi kesalahan saat menghapus produk');
    }
    return false;
};

// Hapus beberapa item sekaligus: minta konfirmasi dulu, lalu hapus satu per satu
// (bukan paralel) agar tidak ada permintaan yang saling mendahului.
const removeSelectedHandler = async () => {
    const targets = [...selectedCartItems.value];
    if (targets.length === 0 || isRemoving.value) return;

    const confirmed = await alertConfirm(
        'Hapus dari keranjang?',
        `${targets.length} produk yang dipilih akan dihapus dari keranjang.`,
        'Ya, Hapus'
    );
    if (!confirmed.isConfirmed) return;

    isRemoving.value = true;
    try {
        for (const item of targets) {
            const ok = await removeItemHandler(item.id);
            if (!ok) break;
        }
    } finally {
        isRemoving.value = false;
    }
};

const toggleSelectAll = () => {
    if (allSelected.value) {
        selectedItems.value.clear();
    } else {
        cartItems.value.forEach(item => selectedItems.value.add(item.id));
    }
};

const toggleSelectItem = (itemId: number) => {
    if (selectedItems.value.has(itemId)) {
        selectedItems.value.delete(itemId);
    } else {
        selectedItems.value.add(itemId);
    }
};

const proceedToCheckout = () => {
    if (selectedCartItems.value.length === 0) return;

    try {
        localStorage.setItem('checkoutItems', JSON.stringify(selectedCartItems.value));
        localStorage.setItem('checkout_items', JSON.stringify(selectedCartItems.value)); // Backup key
    } catch (error) {
        console.error('Error saving cart data to localStorage:', error);
    }

    router.visit('/checkout');
};

const continueShopping = () => {
    router.visit('/products');
};

onMounted(() => {
    hydrateCart(props.cartItems as any, props.authenticated);
    mounted.value = true;
});
</script>

<template>
    <StoreLayout>
        <Head title="Keranjang Belanja - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <!-- Desktop Layout -->
        <div class="hidden lg:block min-h-screen bg-gray-50">
            <!-- Desktop Header -->
            <div class="bg-white border-b border-gray-200 py-6">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <Link
                                href="/products"
                                class="inline-flex items-center text-sm font-black text-gray-500 hover:text-red-600 transition-colors group"
                            >
                                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-2 group-hover:bg-red-50 transition-colors border border-gray-100">
                                    <ArrowLeft class="w-4 h-4" />
                                </div>
                                Produk
                            </Link>
                            <div class="w-px h-6 bg-gray-200"></div>
                            <div>
                                <!-- Satu <h1> per halaman: judul HP sudah memakai h1 -->
                                <p role="heading" aria-level="1" class="text-2xl font-black text-gray-900 uppercase tracking-tight">Keranjang Belanja</p>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-0.5">Pilih produk yang ingin dibeli</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <ShoppingBag class="w-6 h-6 text-red-600" />
                            <span class="text-lg font-semibold text-gray-900">{{ totalItems }} item</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Content -->
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div v-if="isEmpty" class="bg-white rounded-3xl border border-gray-100 py-16 text-center">
                    <div class="w-32 h-32 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 border border-gray-100">
                        <ShoppingBag class="w-16 h-16 text-gray-300" />
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-3 uppercase tracking-tight">Keranjang Belanja Kosong</h3>
                    <p class="text-gray-500 mb-8 text-lg font-medium">Belum ada produk di keranjang belanja Anda</p>
                    <Link
                        href="/products"
                        class="bg-red-600 text-white px-10 py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-red-700 transition-all active:scale-95 inline-flex items-center text-sm border border-red-500"
                    >
                        Mulai Belanja
                    </Link>
                </div>

                <div v-else class="flex gap-8">
                    <!-- Desktop Main Content -->
                    <div class="flex-1">
                        <!-- Cart Items Table -->
                        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <input
                                            type="checkbox"
                                            :checked="allSelected"
                                            @change="toggleSelectAll"
                                            class="w-5 h-5 text-red-600 rounded-lg focus:ring-red-500 border-gray-200 cursor-pointer"
                                        />
                                        <h2 class="text-sm font-black text-gray-900 uppercase tracking-widest">
                                            Pilih Semua ({{ cartItems.length }})
                                        </h2>
                                    </div>
                                    <button
                                        v-if="selectedCartItems.length > 0"
                                        @click="removeSelectedHandler"
                                        :disabled="isRemoving"
                                        class="text-red-600 hover:text-red-700 text-[10px] font-black uppercase tracking-widest flex items-center space-x-1 border border-red-100 bg-red-50 px-3 py-1.5 rounded-xl transition-all active:scale-95"
                                    >
                                        <Trash2 class="w-3 h-3" />
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </div>

                            <div class="divide-y divide-gray-200">
                                <div
                                    v-for="item in cartItems"
                                    :key="item.id"
                                    class="p-6"
                                >
                                    <div class="flex items-center space-x-4">
                                        <!-- Checkbox -->
                                        <input
                                            type="checkbox"
                                            :checked="selectedItems.has(item.id)"
                                            @change="toggleSelectItem(item.id)"
                                            class="w-6 h-6 text-red-600 rounded-xl focus:ring-red-500 border-gray-200 cursor-pointer transition-all active:scale-90"
                                        />

                                        <Link :href="productUrl(item) ?? '/products'" class="block w-24 h-24 flex-shrink-0 bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 group hover:border-red-100 transition-colors">
                                            <img
                                                :src="item.product.image_url || item.product.image"
                                                :alt="item.product.name"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                                @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                            />
                                        </Link>

                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-tight mb-1">
                                                <Link :href="productUrl(item) ?? '/products'" class="hover:text-red-600 transition-colors">{{ item.product.name }}</Link>
                                            </h3>
                                            <div class="flex items-center space-x-3 mb-2">
                                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Stok: {{ item.product.stock }}</span>
                                            </div>
                                            <p class="text-lg font-black text-red-600">
                                                {{ formatPrice(item.product.price) }}
                                            </p>
                                        </div>

                                        <div class="flex items-center space-x-1 bg-gray-50 p-1 rounded-2xl border border-gray-100">
                                            <button
                                                @click="updateQuantityHandler(item, item.quantity - 1)"
                                                :disabled="isUpdating || item.quantity <= 1"
                                                class="w-8 h-8 flex items-center justify-center bg-white rounded-xl hover:bg-gray-100 transition-all border border-gray-100 disabled:opacity-30 active:scale-90"
                                            >
                                                <Minus class="w-4 h-4" />
                                            </button>
                                            <span class="w-10 text-center text-sm font-black text-gray-900">
                                                {{ item.quantity }}
                                            </span>
                                            <button
                                                @click="updateQuantityHandler(item, item.quantity + 1)"
                                                :disabled="isUpdating || item.quantity >= maxQuantity(item)"
                                                class="w-8 h-8 flex items-center justify-center bg-white rounded-xl hover:bg-gray-100 transition-all border border-gray-100 disabled:opacity-30 active:scale-90"
                                            >
                                                <Plus class="w-4 h-4" />
                                            </button>
                                        </div>

                                        <!-- Subtotal -->
                                        <div class="text-right">
                                            <p class="text-lg font-semibold text-red-600">
                                                {{ formatPrice(item.product.price * item.quantity) }}
                                            </p>
                                        </div>

                                        <!-- Remove Button -->
                                        <button
                                            @click="removeItemHandler(item.id)"
                                            class="text-red-500 hover:text-red-700 transition-colors p-2"
                                            aria-label="Hapus dari keranjang"
                                        >
                                            <Trash2 class="w-5 h-5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Desktop Sidebar Summary -->
                    <div class="w-96 flex-shrink-0">
                        <div class="bg-white rounded-3xl border border-gray-100 p-6 sticky top-24">
                            <h2 class="text-xl font-semibold text-gray-900 mb-6">Ringkasan Pesanan</h2>

                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal ({{ selectedQuantity }} barang)</span>
                                    <span class="font-medium">{{ formatPrice(cartSubtotal) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Ongkos Kirim</span>
                                    <span class="text-sm text-gray-500">Dihitung saat checkout</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex justify-between">
                                        <span class="text-lg font-semibold">Total <span class="text-xs font-normal text-gray-500">(belum termasuk ongkir)</span></span>
                                        <span class="text-xl font-bold text-red-600">{{ formatPrice(cartSubtotal) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Info -->
                            <div class="bg-blue-50 rounded-lg p-4 mb-6">
                                <div class="flex items-center space-x-2 mb-2">
                                    <Shield class="w-5 h-5 text-blue-600" />
                                    <span class="font-medium text-gray-900">Pembayaran Aman</span>
                                </div>
                                <p class="text-sm text-gray-600">Transaksi dilindungi dengan enkripsi SSL</p>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-3">
                                <button
                                    @click="proceedToCheckout"
                                    :disabled="selectedCartItems.length === 0"
                                    class="w-full bg-red-600 text-white py-4 px-4 rounded-2xl font-black uppercase tracking-widest hover:bg-red-700 disabled:bg-gray-200 disabled:text-gray-400 transition-all active:scale-95 flex items-center justify-center space-x-2 text-sm border border-red-500"
                                >
                                    <CreditCard class="w-5 h-5" />
                                    <span>Checkout Sekarang</span>
                                </button>

                                <button
                                    @click="continueShopping"
                                    class="w-full text-center text-gray-600 hover:text-gray-800 transition-colors text-sm"
                                >
                                    Lanjutkan Belanja
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Layout (Existing) -->
        <div class="lg:hidden">
            <div class="min-h-screen bg-gray-50">
                <!-- Top Promotional Banner -->
                <div class="bg-red-700 px-4 py-3">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h1 class="text-white font-bold text-lg">Keranjang Belanja</h1>
                            <p class="text-white text-sm opacity-90">Pilih produk yang ingin dibeli</p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                            <ShoppingBag class="w-6 h-6 text-white" />
                        </div>
                    </div>
                </div>

                <div class="px-3 py-4">
                    <!-- Header -->
                    <div class="mb-4">
                        <Link
                            href="/products"
                            class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-2"
                        >
                            <ArrowLeft class="w-4 h-4 mr-2" />
                            Kembali ke Produk
                        </Link>
                    </div>

                    <div v-if="isEmpty" class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <ShoppingBag class="w-8 h-8 text-gray-400" />
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 mb-2">Keranjang Belanja Kosong</h3>
                        <p class="text-gray-600 mb-4 text-sm">Belum ada produk di keranjang belanja Anda</p>
                        <Link
                            href="/products"
                            class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition-colors inline-flex items-center text-sm"
                        >
                            Mulai Belanja
                        </Link>
                    </div>

                    <div v-else class="space-y-3">
                        <!-- Cart Items -->
                        <div class="bg-white rounded-3xl border border-gray-100">
                            <div class="px-3 py-2 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <input
                                            type="checkbox"
                                            :checked="allSelected"
                                            @change="toggleSelectAll"
                                            class="w-4 h-4 text-red-600 rounded-lg focus:ring-red-500 border-gray-200"
                                        />
                                        <h2 class="text-[10px] font-black text-gray-900 uppercase tracking-widest">
                                            Pilih Semua ({{ cartItems.length }})
                                        </h2>
                                    </div>
                                    <button
                                        v-if="selectedCartItems.length > 0"
                                        @click="removeSelectedHandler"
                                        :disabled="isRemoving"
                                        class="text-red-600 hover:text-red-700 text-[10px] font-black uppercase tracking-widest px-3 py-2 -my-2 -mr-2 disabled:opacity-50"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div class="divide-y divide-gray-200">
                                <div
                                    v-for="item in cartItems"
                                    :key="item.id"
                                    class="p-3"
                                >
                                    <div class="flex items-start space-x-3">
                                        <!-- Checkbox -->
                                        <input
                                            type="checkbox"
                                            :checked="selectedItems.has(item.id)"
                                            @change="toggleSelectItem(item.id)"
                                            class="w-5 h-5 text-red-600 rounded-xl focus:ring-red-500 border-gray-200 mt-0.5"
                                        />

                                        <!-- Product Image -->
                                        <Link :href="productUrl(item) ?? '/products'" class="flex-shrink-0">
                                        <img
                                            :src="item.product.image_url || item.product.image"
                                            :alt="item.product.name"
                                            class="w-14 h-14 object-cover rounded-lg"
                                            @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                        />
                                        </Link>

                                        <!-- Product Info -->
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-sm font-medium text-gray-900 leading-tight line-clamp-2 mb-1">
                                                <Link :href="productUrl(item) ?? '/products'">{{ item.product.name }}</Link>
                                            </h3>
                                            <p class="text-sm text-red-600 font-semibold mb-1">
                                                {{ formatPrice(item.product.price) }}
                                            </p>
                                            <p class="text-xs text-gray-500 mb-2">
                                                Stok: {{ item.product.stock }}
                                            </p>
                                            
                                            <!-- Quantity Controls -->
                                            <div class="flex items-center justify-between">
                                                <div class="flex items-center space-x-2">
                                                    <button
                                                        @click="updateQuantityHandler(item, item.quantity - 1)"
                                                        :disabled="isUpdating || item.quantity <= 1"
                                                        class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                    >
                                                        <Minus class="w-4 h-4" />
                                                    </button>
                                                    <span class="w-8 text-center text-sm font-medium">
                                                        {{ item.quantity }}
                                                    </span>
                                                    <button
                                                        @click="updateQuantityHandler(item, item.quantity + 1)"
                                                        :disabled="isUpdating || item.quantity >= maxQuantity(item)"
                                                        class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                    >
                                                        <Plus class="w-4 h-4" />
                                                    </button>
                                                </div>
                                                
                                                <!-- Subtotal -->
                                                <div class="text-right">
                                                    <p class="text-sm font-semibold text-red-600">
                                                        {{ formatPrice(item.product.price * item.quantity) }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Remove Button -->
                                        <button
                                            @click="removeItemHandler(item.id)"
                                            class="text-red-500 hover:text-red-700 transition-colors p-3 -m-2 flex-shrink-0"
                                            aria-label="Hapus dari keranjang"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="bg-white rounded-3xl border border-gray-100 p-3">
                            <h2 class="text-sm font-semibold text-gray-900 mb-3">Ringkasan Pesanan</h2>

                            <div class="space-y-2 mb-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 text-xs">Subtotal ({{ selectedQuantity }} barang)</span>
                                    <span class="font-medium text-xs">{{ formatPrice(cartSubtotal) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 text-xs">Ongkos Kirim</span>
                                    <span class="text-gray-500 text-xs">Dihitung saat checkout</span>
                                </div>
                                <div class="border-t border-gray-200 pt-2">
                                    <div class="flex justify-between">
                                        <span class="font-semibold text-sm">Total <span class="text-[10px] font-normal text-gray-500">(belum termasuk ongkir)</span></span>
                                        <span class="font-bold text-red-600 text-sm">{{ formatPrice(cartSubtotal) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Info -->
                            <div class="bg-blue-50 rounded-lg p-2 mb-3">
                                <div class="flex items-center space-x-2 mb-1">
                                    <Shield class="w-3 h-3 text-blue-600" />
                                    <span class="font-medium text-gray-900 text-xs">Pembayaran Aman</span>
                                </div>
                                <p class="text-xs text-gray-600">Transaksi dilindungi dengan enkripsi SSL</p>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-2">
                                <button
                                    @click="proceedToCheckout"
                                    :disabled="selectedCartItems.length === 0"
                                    class="w-full bg-red-600 text-white py-3 px-3 rounded-2xl font-black uppercase tracking-widest hover:bg-red-700 disabled:bg-gray-200 disabled:text-gray-400 transition-all active:scale-95 flex items-center justify-center space-x-2 text-xs border border-red-500"
                                >
                                    <CreditCard class="w-4 h-4" />
                                    <span>Checkout ({{ selectedCartItems.length }})</span>
                                </button>

                                <button
                                    @click="continueShopping"
                                    class="w-full text-center text-gray-600 hover:text-gray-800 transition-colors text-xs"
                                >
                                    Lanjutkan Belanja
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>

<style scoped>
</style> 
