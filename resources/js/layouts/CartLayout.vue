<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ShoppingCart,
    User,
    Menu,
    X,
    Heart,
    Package,
    Bell,
    MessageCircle,
    Search
} from 'lucide-vue-next';
import { Menu as HeadlessMenu, MenuButton, MenuItems, MenuItem } from '@headlessui/vue';
import { useCart } from '@/composables/useCart';

const { cartCount, setAuthStatus } = useCart();
const isMobileMenuOpen = ref(false);
const page = usePage();

// Function to check if current route is active
const isActive = (path: string) => {
    // For cart, check if URL starts with /cart (includes /cart, /cart/anything)
    if (path === '/cart') {
        return page.url.startsWith('/cart');
    }
    // For other paths, check exact match
    return page.url === path;
};

// Set auth status based on user prop
onMounted(() => {
    // Check if user is authenticated from Inertia props
    const user = (window as any).user;
    setAuthStatus(!!user);
});
</script>

<template>
    <div class="min-h-screen bg-gray-50 max-w-md mx-auto">
        <Head title="Keranjang Belanja - Daeng Digital Printing">
            <meta name="description" content="Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk murah Makassar, banner murah, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!" />
            <meta name="keywords" content="keranjang belanja, cart, checkout, belanja online" />
            <meta property="og:title" content="Keranjang Belanja - Daeng Digital Printing" />
            <meta property="og:description" content="Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk murah Makassar, banner murah, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!" />
            <meta property="og:type" content="website" />
        </Head>

        <!-- Top Bar -->
        <div class="bg-white text-gray-800 shadow-sm border-b border-gray-200">
            <div class="px-3 py-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 flex-1">
                        <div class="w-7 h-7 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                            <Package class="w-4 h-4 text-red-600" />
                        </div>
                        <span class="text-base font-bold flex-shrink-0">Daeng Digital Printing</span>
                        
                        <!-- Search Bar -->
                        <div class="relative flex-1 max-w-xs ml-1 pr-2">
                            <input
                                type="text"
                                placeholder="Cari produk..."
                                class="w-full pl-8 pr-16 py-1.5 border border-white/20 rounded-lg focus:ring-2 focus:ring-white/50 focus:border-transparent text-sm bg-white/10 text-white placeholder-white/70"
                            />
                            <Search class="absolute left-2.5 top-1/2 transform -translate-y-1/2 w-4 h-4 text-white/70" />
                            <button
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-white/20 text-white px-2 py-0.5 rounded text-xs hover:bg-white/30 transition-colors"
                            >
                                Cari
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <button class="p-1.5 hover:bg-gray-100 rounded-full transition-colors">
                            <Bell class="w-4 h-4 text-gray-600" />
                        </button>
                        <Link
                            href="/cart"
                            class="relative p-1.5 hover:bg-gray-100 rounded-full transition-colors -ml-2"
                        >
                            <ShoppingCart class="w-4 h-4 text-gray-600" />
                            <span
                                v-if="cartCount > 0"
                                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center"
                            >
                                {{ cartCount }}
                            </span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>



        <!-- Main Content -->
        <main class="pb-16">
            <slot />
        </main>

        <!-- Bottom Navigation -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 max-w-md mx-auto">
            <div class="flex items-center justify-around py-1">
                <Link href="/" class="flex flex-col items-center space-y-0.5 py-1">
                    <div :class="isActive('/') ? 'w-5 h-5 bg-red-600 rounded-full flex items-center justify-center' : 'w-5 h-5'">
                        <svg :class="isActive('/') ? 'w-3 h-3 text-white' : 'w-5 h-5 text-gray-400'" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                        </svg>
                    </div>
                    <span :class="isActive('/') ? 'text-xs text-red-600 font-medium' : 'text-xs text-gray-500'">Home</span>
                </Link>

                <Link href="/promo" class="flex flex-col items-center space-y-0.5 py-1">
                    <svg :class="isActive('/promo') ? 'w-5 h-5 text-red-600' : 'w-5 h-5 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span :class="isActive('/promo') ? 'text-xs text-red-600 font-medium' : 'text-xs text-gray-500'">Promo</span>
                </Link>

                <Link href="/liked-products" class="flex flex-col items-center space-y-0.5 py-1">
                    <svg :class="isActive('/liked-products') ? 'w-5 h-5 text-red-600' : 'w-5 h-5 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    <span :class="isActive('/liked-products') ? 'text-xs text-red-600 font-medium' : 'text-xs text-gray-500'">Favorit</span>
                </Link>

                <Link href="/cart" class="flex flex-col items-center space-y-0.5 py-1">
                    <div class="relative">
                        <svg :class="isActive('/cart') ? 'w-5 h-5 text-red-600' : 'w-5 h-5 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span
                            v-if="cartCount > 0"
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-3 h-3 flex items-center justify-center"
                        >
                            {{ cartCount }}
                        </span>
                    </div>
                    <span :class="isActive('/cart') ? 'text-xs text-red-600 font-medium' : 'text-xs text-gray-500'">Transaksi</span>
                </Link>
                <Link href="/account" class="flex flex-col items-center space-y-0.5 py-1">
                    <svg :class="isActive('/account') ? 'w-5 h-5 text-red-600' : 'w-5 h-5 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span :class="isActive('/account') ? 'text-xs text-red-600 font-medium' : 'text-xs text-gray-500'">Akun</span>
                </Link>
            </div>
        </div>
    </div>
</template> 
