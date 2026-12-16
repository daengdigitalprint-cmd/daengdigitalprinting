<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Latar gelap saat menu dibuka di layar kecil -->
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
            aria-hidden="true"
            @click="sidebarOpen = false"
        ></div>

        <!-- Sidebar: selalu tampil di layar besar, laci geser di HP/tablet -->
        <div
            id="admin-sidebar"
            class="fixed inset-y-0 left-0 w-64 max-w-[85vw] bg-white shadow-lg border-r border-gray-200 flex flex-col z-50 transition-transform duration-200 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <!-- Sidebar Header -->
            <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200">
                <h1 class="text-xl font-bold text-gray-900">Admin Panel</h1>
                <button
                    type="button"
                    class="lg:hidden -mr-2 p-2 rounded-lg text-gray-500 hover:bg-gray-100"
                    aria-label="Tutup menu"
                    @click="sidebarOpen = false"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>
            
            <!-- Sidebar Navigation -->
            <nav class="flex-1 px-3 py-4 overflow-y-auto">
                <div class="space-y-2">
                    <Link 
                        href="/admin" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <LayoutDashboard class="w-5 h-5 mr-3" />
                        Dashboard
                    </Link>
                    
                    <Link 
                        href="/admin/products" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/products') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <Package class="w-5 h-5 mr-3" />
                        Produk
                    </Link>
                    
                    <Link 
                        href="/admin/orders" 
                        class="flex items-center justify-between px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/orders') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <span class="flex items-center">
                            <ShoppingCart class="w-5 h-5 mr-3" />
                            Pesanan
                        </span>
                        <span 
                            v-if="activeOrderCount > 0"
                            class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-[11px] font-bold rounded-full"
                            :class="isActive('/admin/orders') ? 'bg-green-600 text-white' : 'bg-red-500 text-white animate-pulse'"
                        >
                            {{ activeOrderCount > 99 ? '99+' : activeOrderCount }}
                        </span>
                    </Link>
                    
                    <Link 
                        href="/admin/categories" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/categories') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <Folder class="w-5 h-5 mr-3" />
                        Kategori
                    </Link>
                    
                    <Link 
                        href="/admin/promos" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/promos') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <Tag class="w-5 h-5 mr-3" />
                        Kode Promo
                    </Link>
                    
                    <Link 
                        href="/admin/flash-sales" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/flash-sales') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <Zap class="w-5 h-5 mr-3" />
                        Flash Sale
                    </Link>
                    
                    <Link 
                        href="/admin/digital-products" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/digital-products') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <FileText class="w-5 h-5 mr-3" />
                        Produk Digital
                    </Link>
                    
                    <Link 
                        href="/admin/blogs" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/blogs') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <FileText class="w-5 h-5 mr-3" />
                        Blog
                    </Link>
                    
                    <Link 
                        href="/admin/sliders" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/sliders') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <Image class="w-5 h-5 mr-3" />
                        Slider
                    </Link>
                    
                    <Link 
                        href="/admin/banners" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/banners') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <Image class="w-5 h-5 mr-3" />
                        Banner
                    </Link>
                    
                    <Link 
                        href="/admin/settings" 
                        class="flex items-center px-3 py-3 text-sm font-medium rounded-lg transition-colors"
                        :class="isActive('/admin/settings') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-50'"
                    >
                        <Settings class="w-5 h-5 mr-3" />
                        Pengaturan
                    </Link>
                    
                    <!-- Sub-menu pengaturan toko (selalu terlihat) -->
                    <div class="ml-6 space-y-1">
                        <Link 
                            href="/admin/settings/shipping" 
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors"
                            :class="isActive('/admin/settings/shipping') ? 'bg-green-50 text-green-600' : 'text-gray-600 hover:bg-gray-50'"
                        >
                            <Truck class="w-4 h-4 mr-3" />
                            Pengiriman
                        </Link>
                        
                        <Link 
                            href="/admin/settings/payments" 
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors"
                            :class="isActive('/admin/settings/payments') ? 'bg-green-50 text-green-600' : 'text-gray-600 hover:bg-gray-50'"
                        >
                            <CreditCard class="w-4 h-4 mr-3" />
                            Pembayaran
                        </Link>

                        <Link 
                            href="/admin/bank-accounts" 
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors"
                            :class="isActive('/admin/bank-accounts') ? 'bg-green-50 text-green-600' : 'text-gray-600 hover:bg-gray-50'"
                        >
                            <Banknote class="w-4 h-4 mr-3" />
                            Rekening Bank
                        </Link>
                        
                        <Link 
                            href="/admin/store-couriers" 
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors"
                            :class="isActive('/admin/store-couriers') ? 'bg-green-50 text-green-600' : 'text-gray-600 hover:bg-gray-50'"
                        >
                            <Truck class="w-4 h-4 mr-3" />
                            Kurir Toko
                        </Link>
                    </div>
                </div>
            </nav>
            
            <!-- User Menu -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        {{ userInitials }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">{{ userName }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
                
                <button
                    @click="logout"
                    class="w-full mt-3 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg transition-colors text-left"
                >
                    Logout
                </button>
            </div>
        </div>

        <div class="lg:ml-64 flex flex-col min-h-screen min-w-0">
            <!-- Header -->
            <header class="sticky top-0 z-30 bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between gap-3 h-16 px-4 sm:px-6">
                    <div class="flex items-center gap-2 min-w-0">
                        <button
                            type="button"
                            class="lg:hidden -ml-2 relative p-2 rounded-lg text-gray-700 hover:bg-gray-100"
                            aria-label="Buka menu"
                            aria-controls="admin-sidebar"
                            :aria-expanded="sidebarOpen"
                            @click="sidebarOpen = true"
                        >
                            <Menu class="w-6 h-6" />
                            <span v-if="activeOrderCount > 0" class="absolute top-1 right-1 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                        </button>
                        <h2 class="text-lg font-semibold text-gray-900 truncate">{{ pageTitle }}</h2>
                    </div>

                    <div class="hidden sm:block text-sm text-gray-500 shrink-0">
                        {{ currentDate }}
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 py-4 sm:py-6 min-w-0">
                <div class="px-4 sm:px-6">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { alertConfirm } from '@/lib/sweetalert';
import {
    LayoutDashboard,
    Package,
    ShoppingCart,
    Folder,
    ChevronDown,
    Tag,
    Zap,
    Image,
    Settings,
    Truck,
    Banknote,
    CreditCard,
    FileText,
    Menu,
    X
} from 'lucide-vue-next';

defineProps<{
    pageTitle?: string;
}>();

const userMenuOpen = ref(false);
const sidebarOpen = ref(false);
const page = usePage();

// Tutup laci menu setelah pindah halaman
const removeNavigateListener = router.on('navigate', () => {
    sidebarOpen.value = false;
});

const isActive = (path: string) => {
    // Pastikan page.url ada sebelum menggunakannya
    if (!page.url) {
        return false;
    }
    
    // Untuk dashboard, cek exact match
    if (path === '/admin') {
        return page.url === '/admin';
    }
    // Untuk menu lain, cek startsWith tapi pastikan tidak match dengan menu lain
    return page.url.startsWith(path) && page.url !== '/admin';
};

const userName = computed(() => {
    // Pastikan page.props ada sebelum mengakses auth
    if (!page.props || !(page.props as any).auth) {
        return 'Admin';
    }
    return (page.props as any).auth?.user?.name || 'Admin';
});

const activeOrderCount = computed(() => {
    const counts = (page.props as any).orderCounts;
    if (!counts) return 0;
    return counts.toProcess || 0;
});

const userInitials = computed(() => {
    const name = userName.value;
    return name.split(' ').map((n: string) => n[0]).join('').toUpperCase().slice(0, 2);
});

const currentDate = computed(() => {
    return new Date().toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
});

const logout = () => {
    alertConfirm(
        'Logout?',
        'Apakah Anda yakin ingin keluar dari panel admin?',
        'Ya, Keluar'
    ).then((result) => {
        if (result.isConfirmed) {
            router.post('/admin/logout');
        }
    });
};

// Close user menu on escape key
const handleEscape = (e: KeyboardEvent) => {
    if (e.key === 'Escape') {
        userMenuOpen.value = false;
        sidebarOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('keydown', handleEscape);
});

onUnmounted(() => {
    document.removeEventListener('keydown', handleEscape);
    removeNavigateListener();
});
</script> 
