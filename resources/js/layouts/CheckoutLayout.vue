<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ShoppingCart,
    Heart,
    Search,
    User,
    ShoppingBag,
    LogOut,
    ArrowLeft,
    Lock,
} from 'lucide-vue-next';
import { Menu as HeadlessMenu, MenuButton as HeadlessMenuButton, MenuItems as HeadlessMenuItems, MenuItem as HeadlessMenuItem } from '@headlessui/vue';
import { useCart } from '@/composables/useCart';

// Alur checkout di HP dibuat fokus (seperti halaman keranjang): header putih
// "← Judul" tanpa kolom cari dan tanpa menu bawah, agar pembeli tidak
// teralihkan dan tombol "Buat Pesanan" selalu terlihat.
const props = withDefaults(defineProps<{
    title?: string;
    backHref?: string;
    backLabel?: string;
    // Bila diisi, tombol kembali menjalankan fungsi ini (mis. membersihkan pilihan checkout)
    onBack?: () => void;
}>(), {
    title: 'Checkout',
    backHref: '/cart',
    backLabel: 'Kembali',
});

const handleBack = (event: MouseEvent) => {
    if (props.onBack) {
        event.preventDefault();
        props.onBack();
    }
};

const { cartCount, setAuthStatus } = useCart();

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

        <!-- Header HP: sama dengan header halaman keranjang -->
        <div class="lg:hidden sticky top-0 z-40 bg-white border-b border-gray-200">
            <div class="max-w-6xl mx-auto px-4 h-14 flex items-center gap-3">
                <Link
                    :href="backHref"
                    :aria-label="backLabel"
                    class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-100"
                    @click="handleBack"
                >
                    <ArrowLeft class="w-5 h-5" aria-hidden="true" />
                </Link>
                <h1 class="flex-1 min-w-0 truncate text-lg font-bold text-gray-900">{{ title }}</h1>
                <span class="inline-flex items-center gap-1 text-xs font-medium text-green-700">
                    <Lock class="w-3.5 h-3.5" aria-hidden="true" /> Pembayaran aman
                </span>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-1">
            <slot />
        </main>

    </div>
</template>
