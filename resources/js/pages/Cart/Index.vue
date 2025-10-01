<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Plus, Minus, Trash2, ShoppingBag, CreditCard, Shield } from 'lucide-vue-next';
import { useCart } from '@/composables/useCart';

const {
    items: cartItems,
    totalItems,
    isEmpty,
    updateQuantity,
    removeFromCart,
    formatPrice,
    initializeCart
} = useCart();

const isUpdating = ref(false);
const selectedItems = ref<Set<number>>(new Set());

// Computed properties
const selectedCartItems = computed(() => {
    return cartItems.value.filter(item => selectedItems.value.has(item.id));
});

const cartSubtotal = computed(() => {
    return selectedCartItems.value.reduce((total, item) => {
        return total + (item.product.price * item.quantity);
    }, 0);
});

const shippingCost = computed(() => {
    return selectedCartItems.value.length > 0 ? 0 : 0; // Free shipping
});

const total = computed(() => {
    return cartSubtotal.value + shippingCost.value;
});

// Methods
const updateQuantityHandler = async (itemId: number, newQuantity: number) => {
    if (newQuantity < 1 || newQuantity > 99) return;
    
    isUpdating.value = true;
    try {
        const result = await updateQuantity(itemId, newQuantity);
        if (result && !result.success) {
            console.error('Error updating quantity:', result.message);
        }
    } catch (error) {
        console.error('Error updating quantity:', error);
    } finally {
        isUpdating.value = false;
    }
};

const removeItemHandler = async (itemId: number) => {
    try {
        const result = await removeFromCart(itemId);
        if (result && result.success) {
            selectedItems.value.delete(itemId);
        } else if (result) {
            console.error('Error removing item:', result.message);
        }
    } catch (error) {
        console.error('Error removing item:', error);
    }
};

const toggleSelectAll = () => {
    if (selectedItems.value.size === cartItems.value.length) {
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
    
    const selectedIds = Array.from(selectedItems.value);
    const selectedCartData = cartItems.value.filter(item => selectedIds.includes(item.id));
    
    // Save selected cart data to localStorage
    try {
        localStorage.setItem('checkoutItems', JSON.stringify(selectedCartData));
        localStorage.setItem('checkout_items', JSON.stringify(selectedCartData)); // Backup key
    } catch (error) {
        console.error('Error saving cart data to localStorage:', error);
        // Continue anyway, checkout might still work
    }
    
    // Redirect to checkout
    router.visit('/checkout');
};

const continueShopping = () => {
    router.visit('/products');
};

// Load cart data on mount
onMounted(async () => {
    await initializeCart();
});
</script>

<template>
    <StoreLayout>
        <Head title="Keranjang Belanja - Daeng Digital Printing" />

        <!-- Desktop Layout -->
        <div class="hidden lg:block min-h-screen bg-gray-50">
            <!-- Desktop Header -->
            <div class="bg-white border-b border-gray-200 py-6">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <Link
                                href="/products"
                                class="inline-flex items-center text-gray-600 hover:text-gray-900"
                            >
                                <ArrowLeft class="w-5 h-5 mr-2" />
                                Kembali ke Produk
                            </Link>
                            <div class="w-px h-6 bg-gray-300"></div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
                                <p class="text-gray-600 mt-1">Pilih produk yang ingin dibeli</p>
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
                <div v-if="isEmpty" class="text-center py-16">
                    <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <ShoppingBag class="w-16 h-16 text-gray-400" />
                    </div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-3">Keranjang Belanja Kosong</h3>
                    <p class="text-gray-600 mb-8 text-lg">Belum ada produk di keranjang belanja Anda</p>
                    <Link
                        href="/products"
                        class="bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors inline-flex items-center text-lg"
                    >
                        Mulai Belanja
                    </Link>
                </div>

                <div v-else class="flex gap-8">
                    <!-- Desktop Main Content -->
                    <div class="flex-1">
                        <!-- Cart Items Table -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <input
                                            type="checkbox"
                                            :checked="selectedItems.size === cartItems.length"
                                            @change="toggleSelectAll"
                                            class="w-5 h-5 text-green-600 rounded focus:ring-green-500"
                                        />
                                        <h2 class="text-lg font-semibold text-gray-900">
                                            Pilih Semua ({{ cartItems.length }})
                                        </h2>
                                    </div>
                                    <button
                                        v-if="selectedCartItems.length > 0"
                                        @click="() => selectedCartItems.forEach(item => removeItemHandler(item.id))"
                                        class="text-red-500 hover:text-red-700 text-sm font-medium flex items-center space-x-1"
                                    >
                                        <Trash2 class="w-4 h-4" />
                                        <span>Hapus Terpilih</span>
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
                                            class="w-5 h-5 text-red-600 rounded focus:ring-red-500"
                                        />

                                        <!-- Product Image -->
                                        <img
                                            :src="item.product.image"
                                            :alt="item.product.name"
                                            class="w-20 h-20 object-cover rounded-lg flex-shrink-0"
                                        />

                                        <!-- Product Info -->
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-lg font-medium text-gray-900 leading-tight mb-2">
                                                {{ item.product.name }}
                                            </h3>
                                            <p class="text-sm text-gray-500 mb-2">
                                                Stok: {{ item.product.stock }}
                                            </p>
                                            <p class="text-lg text-red-600 font-semibold">
                                                {{ formatPrice(item.product.price) }}
                                            </p>
                                        </div>

                                        <!-- Quantity Controls -->
                                        <div class="flex items-center space-x-3">
                                            <button
                                                @click="updateQuantityHandler(item.id, item.quantity - 1)"
                                                :disabled="isUpdating || item.quantity <= 1"
                                                class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                            >
                                                <Minus class="w-4 h-4" />
                                            </button>
                                            <span class="w-12 text-center text-lg font-medium">
                                                {{ item.quantity }}
                                            </span>
                                            <button
                                                @click="updateQuantityHandler(item.id, item.quantity + 1)"
                                                :disabled="isUpdating || item.quantity >= item.product.stock"
                                                class="w-8 h-8 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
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
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-24">
                            <h2 class="text-xl font-semibold text-gray-900 mb-6">Ringkasan Pesanan</h2>

                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal ({{ selectedCartItems.length }} item)</span>
                                    <span class="font-medium">{{ formatPrice(cartSubtotal) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Ongkos Kirim</span>
                                    <span class="font-medium text-red-600">Gratis</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex justify-between">
                                        <span class="text-lg font-semibold">Total</span>
                                        <span class="text-xl font-bold text-red-600">{{ formatPrice(total) }}</span>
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
                                    class="w-full bg-red-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-red-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors flex items-center justify-center space-x-2 text-lg"
                                >
                                    <CreditCard class="w-5 h-5" />
                                    <span>Lanjutkan ke Pembayaran</span>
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
                        <div class="relative">
                            <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center">
                                <span class="text-red-500 font-bold text-lg">🛒</span>
                            </div>
                            <!-- Confetti elements -->
                            <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-400 rounded-full"></div>
                            <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-blue-400 rounded-full"></div>
                            <div class="absolute top-0 left-0 w-2 h-2 bg-pink-400 rounded-full"></div>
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
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                            <div class="px-3 py-2 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <input
                                            type="checkbox"
                                            :checked="selectedItems.size === cartItems.length"
                                            @change="toggleSelectAll"
                                            class="w-4 h-4 text-red-600 rounded focus:ring-red-500"
                                        />
                                        <h2 class="text-sm font-semibold text-gray-900">
                                            Pilih Semua ({{ cartItems.length }})
                                        </h2>
                                    </div>
                                    <button
                                        v-if="selectedCartItems.length > 0"
                                        @click="() => selectedCartItems.forEach(item => removeItemHandler(item.id))"
                                        class="text-red-500 hover:text-red-700 text-xs font-medium"
                                    >
                                        Hapus Terpilih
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
                                            class="w-4 h-4 text-red-600 rounded focus:ring-red-500 mt-1"
                                        />

                                        <!-- Product Image -->
                                        <img
                                            :src="item.product.image"
                                            :alt="item.product.name"
                                            class="w-14 h-14 object-cover rounded-lg flex-shrink-0"
                                        />

                                        <!-- Product Info -->
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-sm font-medium text-gray-900 leading-tight line-clamp-2 mb-1">
                                                {{ item.product.name }}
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
                                                        @click="updateQuantityHandler(item.id, item.quantity - 1)"
                                                        :disabled="isUpdating || item.quantity <= 1"
                                                        class="w-6 h-6 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                    >
                                                        <Minus class="w-3 h-3" />
                                                    </button>
                                                    <span class="w-6 text-center text-sm font-medium">
                                                        {{ item.quantity }}
                                                    </span>
                                                    <button
                                                        @click="updateQuantityHandler(item.id, item.quantity + 1)"
                                                        :disabled="isUpdating || item.quantity >= item.product.stock"
                                                        class="w-6 h-6 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                                    >
                                                        <Plus class="w-3 h-3" />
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
                                            class="text-red-500 hover:text-red-700 transition-colors p-1 flex-shrink-0"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
                            <h2 class="text-sm font-semibold text-gray-900 mb-3">Ringkasan Pesanan</h2>

                            <div class="space-y-2 mb-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 text-xs">Subtotal ({{ selectedCartItems.length }} item)</span>
                                    <span class="font-medium text-xs">{{ formatPrice(cartSubtotal) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 text-xs">Ongkos Kirim</span>
                                    <span class="font-medium text-red-600 text-xs">Gratis</span>
                                </div>
                                <div class="border-t border-gray-200 pt-2">
                                    <div class="flex justify-between">
                                        <span class="font-semibold text-sm">Total</span>
                                        <span class="font-bold text-red-600 text-sm">{{ formatPrice(total) }}</span>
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
                                    class="w-full bg-red-600 text-white py-2 px-3 rounded-lg font-semibold hover:bg-red-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors flex items-center justify-center space-x-2 text-sm"
                                >
                                    <CreditCard class="w-4 h-4" />
                                    <span>Lanjutkan ke Pembayaran</span>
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
