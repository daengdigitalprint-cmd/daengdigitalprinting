<script setup lang="ts">
import { ref, computed } from 'vue';
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue';
import { X, Plus, Minus, Trash2, ShoppingCart } from 'lucide-vue-next';

interface CartItem {
    id: number;
    quantity: number;
    product: {
        id: number;
        name: string;
        price: number;
        image: string;
    };
}

interface Props {
    isOpen: boolean;
    cartItems: CartItem[];
    total: number;
}

const props = defineProps<Props>();
const emit = defineEmits<{
    close: [];
    updateQuantity: [itemId: number, quantity: number];
    removeItem: [itemId: number];
}>();

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);
};

const updateQuantity = (itemId: number, newQuantity: number) => {
    if (newQuantity < 1) return;
    emit('updateQuantity', itemId, newQuantity);
};

const removeItem = (itemId: number) => {
    emit('removeItem', itemId);
};

const closeCart = () => {
    emit('close');
};
</script>

<template>
    <TransitionRoot as="template" :show="isOpen">
        <Dialog as="div" class="relative z-50" @close="closeCart">
            <TransitionChild
                as="template"
                enter="ease-in-out duration-300"
                enter-from="opacity-0"
                enter-to="opacity-100"
                leave="ease-in-out duration-300"
                leave-from="opacity-100"
                leave-to="opacity-0"
            >
                <div class="fixed inset-0 bg-black bg-opacity-25 transition-opacity" />
            </TransitionChild>

            <div class="fixed inset-0 overflow-hidden">
                <div class="absolute inset-0 overflow-hidden">
                    <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                        <TransitionChild
                            as="template"
                            enter="transform transition ease-in-out duration-300"
                            enter-from="translate-x-full"
                            enter-to="translate-x-0"
                            leave="transform transition ease-in-out duration-300"
                            leave-from="translate-x-0"
                            leave-to="translate-x-full"
                        >
                            <DialogPanel class="pointer-events-auto w-screen max-w-sm">
                                <div class="flex h-full flex-col bg-white shadow-xl">
                                    <!-- Header -->
                                    <div class="flex items-center justify-between px-4 py-4 border-b border-gray-200">
                                        <DialogTitle class="text-lg font-semibold text-gray-900">
                                            Keranjang Belanja
                                        </DialogTitle>
                                        <button
                                            @click="closeCart"
                                            class="text-gray-400 hover:text-gray-600 transition-colors"
                                        >
                                            <X class="w-6 h-6" />
                                        </button>
                                    </div>

                                    <!-- Cart Items -->
                                    <div class="flex-1 overflow-y-auto px-4 py-4">
                                        <div v-if="cartItems.length === 0" class="text-center py-12">
                                            <ShoppingCart class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                                Keranjang Kosong
                                            </h3>
                                            <p class="text-gray-600">
                                                Belum ada produk di keranjang belanja Anda
                                            </p>
                                        </div>

                                        <div v-else class="space-y-4">
                                            <div
                                                v-for="item in cartItems"
                                                :key="item.id"
                                                class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg"
                                            >
                                                <!-- Product Image -->
                                                <img
                                                    :src="item.product.image"
                                                    :alt="item.product.name"
                                                    class="w-12 h-12 object-cover rounded-lg"
                                                />

                                                <!-- Product Info -->
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                                        {{ item.product.name }}
                                                    </h4>
                                                    <p class="text-sm text-red-600 font-semibold">
                                                        {{ formatPrice(item.product.price) }}
                                                    </p>
                                                </div>

                                                <!-- Quantity Controls -->
                                                <div class="flex items-center space-x-2">
                                                    <button
                                                        @click="updateQuantity(item.id, item.quantity - 1)"
                                                        class="w-6 h-6 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 transition-colors"
                                                    >
                                                        <Minus class="w-3 h-3" />
                                                    </button>
                                                    <span class="w-6 text-center text-sm font-medium">
                                                        {{ item.quantity }}
                                                    </span>
                                                    <button
                                                        @click="updateQuantity(item.id, item.quantity + 1)"
                                                        class="w-6 h-6 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 transition-colors"
                                                    >
                                                        <Plus class="w-3 h-3" />
                                                    </button>
                                                </div>

                                                <!-- Remove Button -->
                                                <button
                                                    @click="removeItem(item.id)"
                                                    class="text-red-500 hover:text-red-700 transition-colors"
                                                >
                                                    <Trash2 class="w-4 h-4" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div v-if="cartItems.length > 0" class="border-t border-gray-200 px-4 py-4">
                                        <!-- Total -->
                                        <div class="flex items-center justify-between mb-4">
                                            <span class="text-lg font-semibold text-gray-900">Total:</span>
                                            <span class="text-xl font-bold text-red-600">
                                                {{ formatPrice(total) }}
                                            </span>
                                        </div>

                                        <!-- Checkout Button -->
                                        <button
                                            class="w-full bg-red-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-red-700 transition-colors"
                                        >
                                            Lanjutkan ke Pembayaran
                                        </button>

                                        <!-- Continue Shopping -->
                                        <button
                                            @click="closeCart"
                                            class="w-full mt-3 text-gray-600 hover:text-gray-800 transition-colors"
                                        >
                                            Lanjutkan Belanja
                                        </button>
                                    </div>
                                </div>
                            </DialogPanel>
                        </TransitionChild>
                    </div>
                </div>
            </div>
        </Dialog>
    </TransitionRoot>
</template> 
