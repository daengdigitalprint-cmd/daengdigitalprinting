<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import {
    ShoppingCart,
    Heart,
    Bell,
    Search,
    User,
    Download,
    ShoppingBag,
    LogOut,
    Package
} from 'lucide-vue-next';
import { Menu as HeadlessMenu, MenuButton as HeadlessMenuButton, MenuItems as HeadlessMenuItems, MenuItem as HeadlessMenuItem } from '@headlessui/vue';
import { useCart } from '@/composables/useCart';

const { cartCount, setAuthStatus } = useCart();

// Keranjang disorot hanya di checkout (bagian dari alur keranjang), bukan di
// halaman konfirmasi/pembayaran yang juga memakai layout ini
const isCartFlow = computed(() => String(usePage().component).startsWith('Checkout/'));

const safeCartCount = computed(() => {
    return cartCount.value || 0;
});

// Search functionality
const searchQuery = ref('');
const handleSearch = () => {
    if (searchQuery.value && searchQuery.value.trim()) {
        router.get('/products', { search: searchQuery.value.trim() });
    }
};

const handleKeyPress = (event: KeyboardEvent) => {
    if (event.key === 'Enter') {
        handleSearch();
    }
};

// Set auth status based on user prop
onMounted(() => {
    // Check if user is authenticated from Inertia props
    const user = (window as any).user;
    setAuthStatus(!!user);
});
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <!-- SEO Head tags are managed by Checkout/Index.vue page but we provide a default fallback here -->
        <Head :title="`Checkout - ${$page.props.name || 'Daeng Digital Printing'}`" />

        <!-- Desktop Header -->
        <header class="hidden lg:block bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <Link href="/" class="flex items-center p-0">
                        <img 
                            src="/logo.png" 
                            :alt="$page.props.name" 
                            class="w-16 h-16 object-contain"
                        />
                    </Link>
                    
                    <!-- Search Bar -->
                    <div class="relative flex-1 max-w-2xl mx-8">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari produk atau kategori..."
                            @keypress="handleKeyPress"
                            class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm"
                        />
                        <Search class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
                    </div>

                    <!-- Right Side Actions -->
                    <div class="flex items-center space-x-4">
                        <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                            <Bell class="w-5 h-5 text-gray-600" />
                        </button>
                        <Link
                            href="/cart"
                            class="relative p-2 hover:bg-gray-100 rounded-lg transition-colors"
                        >
                            <ShoppingCart class="w-5 h-5 text-gray-600" />
                            <span
                                v-if="safeCartCount > 0"
                                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
                            >
                                {{ safeCartCount }}
                            </span>
                        </Link>
                        
                        <!-- User Menu -->
                        <HeadlessMenu as="div" class="relative">
                            <HeadlessMenuButton class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                <User class="w-5 h-5 text-gray-600" />
                            </HeadlessMenuButton>
                            <HeadlessMenuItems class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                                <HeadlessMenuItem v-slot="{ active }">
                                    <Link href="/account" :class="[active ? 'bg-gray-100' : '', 'flex items-center px-4 py-2 text-sm text-gray-700']">
                                        <User class="w-4 h-4 mr-3" /> Akun Saya
                                    </Link>
                                </HeadlessMenuItem>
                                <HeadlessMenuItem v-slot="{ active }">
                                    <Link href="/orders" :class="[active ? 'bg-gray-100' : '', 'flex items-center px-4 py-2 text-sm text-gray-700']">
                                        <ShoppingBag class="w-4 h-4 mr-3" /> Pesanan
                                    </Link>
                                </HeadlessMenuItem>
                                <HeadlessMenuItem v-slot="{ active }">
                                    <Link href="/liked-products" :class="[active ? 'bg-gray-100' : '', 'flex items-center px-4 py-2 text-sm text-gray-700']">
                                        <Heart class="w-4 h-4 mr-3" /> Favorit
                                    </Link>
                                </HeadlessMenuItem>
                                <div class="border-t border-gray-200 my-1"></div>
                                <HeadlessMenuItem v-slot="{ active }">
                                    <Link href="/logout" method="post" as="button" class="w-full text-left" :class="[active ? 'bg-gray-100' : '', 'flex items-center px-4 py-2 text-sm text-red-600']">
                                        <LogOut class="w-4 h-4 mr-3" /> Keluar
                                    </Link>
                                </HeadlessMenuItem>
                            </HeadlessMenuItems>
                        </HeadlessMenu>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Header -->
        <div class="lg:hidden bg-white text-gray-800 shadow-sm border-b border-gray-200 sticky top-0 z-40">
            <div class="px-3 py-2 max-w-md mx-auto">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 flex-1">
                        <Link href="/" class="flex flex-shrink-0">
                            <img src="/logo.png" :alt="$page.props.name" class="w-12 h-12 object-contain" />
                        </Link>
                        
                        <!-- Mini Search Bar -->
                        <div class="relative flex-1 max-w-xs ml-1 pr-2">
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Cari..."
                                @keypress="handleKeyPress"
                                class="w-full pl-8 pr-12 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm bg-gray-50"
                            />
                            <Search class="absolute left-2.5 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <button @click="handleSearch" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-red-600 font-bold text-xs">
                                Cari
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <Link href="/cart" class="relative p-1.5 hover:bg-gray-100 rounded-full transition-colors">
                            <ShoppingCart class="w-4 h-4 text-gray-600" />
                            <span v-if="safeCartCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">
                                {{ safeCartCount }}
                            </span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1 pb-16 lg:pb-0">
            <slot />
        </main>

        <!-- Bottom Navigation (Mobile Only) -->
        <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50">
            <div class="flex items-center justify-around py-1 max-w-md mx-auto">
                <Link href="/" class="flex flex-col items-center space-y-0.5 py-1">
                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>
                    <span class="text-xs text-gray-500">Home</span>
                </Link>

                <Link href="/promo" class="flex flex-col items-center space-y-0.5 py-1">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span class="text-xs text-gray-500">Promo</span>
                </Link>

                <Link href="/liked-products" class="flex flex-col items-center space-y-0.5 py-1">
                    <Heart class="w-5 h-5 text-gray-400" />
                    <span class="text-xs text-gray-500">Favorit</span>
                </Link>

                <!-- Checkout bagian dari alur keranjang: Keranjang yang disorot -->
                <Link href="/cart" :aria-current="isCartFlow ? 'page' : undefined" class="flex flex-col items-center space-y-0.5 py-1">
                    <div class="relative">
                        <ShoppingBag class="w-5 h-5" :class="isCartFlow ? 'text-red-600' : 'text-gray-400'" />
                        <span v-if="safeCartCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-3 h-3 flex items-center justify-center">
                            {{ safeCartCount }}
                        </span>
                    </div>
                    <span class="text-xs" :class="isCartFlow ? 'text-red-600 font-medium' : 'text-gray-500'">Keranjang</span>
                </Link>

                <Link href="/account" class="flex flex-col items-center space-y-0.5 py-1">
                    <User class="w-5 h-5 text-gray-400" />
                    <span class="text-xs text-gray-500">Akun</span>
                </Link>
            </div>
        </div>
    </div>
</template>
