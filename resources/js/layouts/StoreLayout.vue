<script setup lang="ts">
import { ref, onMounted, computed, onUnmounted, nextTick } from 'vue';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import {
    ShoppingCart,
    Heart,
    Truck,
    Search,
    User,
    Download,
    ShoppingBag,
    LogOut,
    MessageCircle,
    X,
    Headphones
} from 'lucide-vue-next';
import { Menu as HeadlessMenu, MenuButton as HeadlessMenuButton, MenuItems as HeadlessMenuItems, MenuItem as HeadlessMenuItem } from '@headlessui/vue';
import { useCart } from '@/composables/useCart';

const { totalItems: cartCount, loadCart } = useCart();
const page = usePage();

// Ensure cartCount is always a number
const safeCartCount = computed(() => {
    return cartCount.value || 0;
});

// WhatsApp Chat Toggle State
const showWhatsAppChat = ref(false);
// Dari pengaturan toko (config store.contact.whatsapp); null = tombol disembunyikan
const whatsappNumber = computed(() => ((page.props as any).storeWhatsapp as string | null) || null);

const toggleWhatsAppChat = () => {
    try {
        showWhatsAppChat.value = !showWhatsAppChat.value;
    } catch (error) {
        console.warn('Error toggling WhatsApp chat:', error);
        // Fallback: ensure chat is closed if error occurs
        showWhatsAppChat.value = false;
    }
};

const openWhatsApp = () => {
    try {
        const message = encodeURIComponent('Halo! Saya tertarik dengan produk di toko Anda. Bisa bantu saya?');
        if (!whatsappNumber.value) return;
        const whatsappUrl = `https://wa.me/${whatsappNumber.value}?text=${message}`;
        
        // Check if window.open is available
        if (typeof window !== 'undefined' && window.open) {
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
        } else {
            // Fallback: redirect in same window
            window.location.href = whatsappUrl;
        }
        
        showWhatsAppChat.value = false;
    } catch (error) {
        console.warn('Error opening WhatsApp:', error);
        // Fallback: try to redirect directly
        try {
            if (whatsappNumber.value) window.location.href = `https://wa.me/${whatsappNumber.value}`;
        } catch (fallbackError) {
            console.error('Fallback WhatsApp redirect failed:', fallbackError);
        }
    }
};

// Function to check if current route is active
const isActive = (path: string) => {
    try {
        // Ensure page and page.url exist
        if (!page || !page.url) {
            return false;
        }
        
        // For cart, check if URL starts with /cart (includes /cart, /cart/anything)
        if (path === '/cart') {
            return page.url.startsWith('/cart');
        }
        // For other paths, check exact match
        return page.url === path;
    } catch (error) {
        console.warn('Error checking route active state:', error);
        return false;
    }
};



// Search functionality
const searchQuery = ref('');

const handleSearch = () => {
    try {
        if (searchQuery.value && searchQuery.value.trim()) {
            // Check if router is available
            if (router && typeof router.get === 'function') {
                router.get('/products', { search: searchQuery.value.trim() });
            } else {
                // Fallback: redirect manually
                window.location.href = `/products?search=${encodeURIComponent(searchQuery.value.trim())}`;
            }
        }
    } catch (error) {
        console.warn('Error handling search:', error);
        // Fallback: try manual redirect
        try {
            if (searchQuery.value && searchQuery.value.trim()) {
                window.location.href = `/products?search=${encodeURIComponent(searchQuery.value.trim())}`;
            }
        } catch (fallbackError) {
            console.error('Fallback search redirect failed:', fallbackError);
        }
    }
};

const handleKeyPress = (event: KeyboardEvent) => {
    try {
        if (event && event.key === 'Enter') {
            handleSearch();
        }
    } catch (error) {
        console.warn('Error handling key press:', error);
        // Fallback: try to handle search anyway
        try {
            if (event && event.key === 'Enter') {
                handleSearch();
            }
        } catch (fallbackError) {
            console.error('Fallback key press handling failed:', fallbackError);
        }
    }
};

// Error boundary for component
const hasError = ref(false);
const errorMessage = ref('');

// Global error handler
const handleGlobalError = (error: any) => {
    console.error('StoreLayout: Global error caught:', error);
    
    // Check if error is related to DOM manipulation
    if (error && error.message && (
        error.message.includes('Cannot read properties of null') ||
        error.message.includes('ce') ||
        error.message.includes('nextSibling')
    )) {
        console.warn('StoreLayout: DOM manipulation error detected, attempting recovery...');
        // Don't show error to user for DOM-related issues
        return;
    }
    
    hasError.value = true;
    errorMessage.value = error?.message || 'An error occurred';
};

onMounted(() => {
    // Add global error handlers with safety checks
    try {
        if (typeof window !== 'undefined') {
            window.addEventListener('error', handleGlobalError);
            window.addEventListener('unhandledrejection', (event) => handleGlobalError(event.reason));
        }
    } catch (error) {
        console.warn('StoreLayout: Error adding global error handlers:', error);
    }
    
    // Wait for next tick to ensure DOM is fully ready
    nextTick(() => {
        // Ensure DOM is ready before accessing document properties
        const checkAndLoadCart = () => {
            try {
                // Check if document and cookie are available
                if (typeof document === 'undefined' || !document.cookie) {
                    console.warn('StoreLayout: Document or cookie not available');
                    return;
                }
                
                // Halaman keranjang sudah membawa datanya sendiri (hydrateCart);
                // tidak perlu memuat ulang /cart
                if (page.component === 'Cart/Index') {
                    return;
                }

                // Check if user is authenticated before loading cart
                const hasAuthCookie = document.cookie.includes('laravel_session') || document.cookie.includes('XSRF-TOKEN');
                
                if (!hasAuthCookie) {
                    // User not authenticated, don't load cart
                    return;
                }
                
                            // Load cart with additional error handling
            if (typeof loadCart === 'function') {
                loadCart().catch(error => {
                    console.error('StoreLayout: Error loading cart:', error);
                    // Don't break the application if cart fails to load
                });
            } else {
                console.warn('StoreLayout: loadCart function not available');
            }
            } catch (error) {
                console.warn('StoreLayout: Error checking auth cookie:', error);
            }
        };
        
        // Try to load cart with retry mechanism
        let retryCount = 0;
        const maxRetries = 3;
        
        const attemptLoadCart = () => {
            try {
                checkAndLoadCart();
            } catch (error) {
                retryCount++;
                if (retryCount < maxRetries) {
                    console.warn(`StoreLayout: Retry ${retryCount} loading cart...`);
                    setTimeout(attemptLoadCart, 200 * retryCount);
                } else {
                    console.error('StoreLayout: Failed to load cart after retries:', error);
                }
            }
        };
        
        attemptLoadCart();
    });
});

onUnmounted(() => {
    try {
        if (typeof window !== 'undefined') {
            window.removeEventListener('error', handleGlobalError);
            window.removeEventListener('unhandledrejection', (event) => handleGlobalError(event.reason));
        }
    } catch (error) {
        console.warn('StoreLayout: Error removing global error handlers:', error);
    }
});
</script>

<template>
    <!-- Error Boundary Display -->
    <div v-if="hasError" class="fixed top-0 left-0 right-0 bg-red-500 text-white p-4 z-50 text-center">
        <div class="max-w-4xl mx-auto">
            <strong>Error:</strong> {{ errorMessage }}
            <button @click="hasError = false" class="ml-4 bg-red-600 px-3 py-1 rounded text-sm hover:bg-red-700">
                Dismiss
            </button>
        </div>
    </div>
    
    <!-- DOM Error Recovery Notice -->
    <div v-if="false" class="fixed top-16 left-0 right-0 bg-yellow-500 text-black p-2 z-40 text-center text-sm">
        <span>Sedang memulihkan tampilan...</span>
    </div>
    
    <!--
        Satu layout untuk HP & desktop: hanya header/navigasi yang berbeda per
        ukuran layar, isi halaman (<slot>) dirender SEKALI. Sebelumnya slot
        dirender dua kali (pembungkus desktop + pembungkus HP), sehingga setiap
        halaman muncul ganda di HTML: H1/konten duplikat, DOM dua kali lebih
        besar, dan komponen halaman ter-mount dua kali.
    -->
    <div class="min-h-screen bg-gray-50">
        <!-- SEO Head tags are managed by individual pages, not the layout -->

                 <!-- Desktop Header -->
         <header class="hidden lg:block bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
             <div class="max-w-7xl mx-auto px-6">
                 <div class="flex items-center justify-between h-16">
                     <!-- Logo -->
                     <Link href="/" class="flex items-center p-0">
                                                   <img 
                              src="/logo.png" 
                              :alt="$page.props.name" 
                              class="w-20 h-20 object-contain"
                              @error="(event) => { 
                                  try { 
                                      const target = event.target as HTMLImageElement; 
                                      if (target) target.style.display = 'none'; 
                                  } catch (error) {
                                      console.warn('StoreLayout: Error handling image error:', error);
                                  }
                              }"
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
                             href="/orders/tracking"
                             aria-label="Lacak pesanan"
                             title="Lacak pesanan"
                             class="p-2 hover:bg-gray-100 rounded-lg transition-colors"
                         >
                             <Truck class="w-5 h-5 text-gray-600" />
                         </Link>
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
                                                                   <HeadlessMenuItem v-slot="slotProps">
                                      <Link
                                          href="/account"
                                          :class="[
                                              (slotProps && slotProps.active) ? 'bg-gray-100' : '',
                                              'flex items-center px-4 py-2 text-sm text-gray-700'
                                          ]"
                                      >
                                         <User class="w-4 h-4 mr-3" />
                                         Akun Saya
                                     </Link>
                                 </HeadlessMenuItem>
                                                                   <HeadlessMenuItem v-slot="slotProps">
                                      <Link
                                          href="/orders"
                                          :class="[
                                              (slotProps && slotProps.active) ? 'bg-gray-100' : '',
                                              'flex items-center px-4 py-2 text-sm text-gray-700'
                                          ]"
                                      >
                                         <ShoppingBag class="w-4 h-4 mr-3" />
                                         Pesanan
                                     </Link>
                                 </HeadlessMenuItem>
                                 <HeadlessMenuItem v-slot="slotProps">
                                     <Link
                                         href="/orders/tracking"
                                         :class="[
                                             (slotProps && slotProps.active) ? 'bg-gray-100' : '',
                                             'flex items-center px-4 py-2 text-sm text-gray-700'
                                         ]"
                                     >
                                         <Truck class="w-4 h-4 mr-3" />
                                         Lacak Pesanan
                                     </Link>
                                 </HeadlessMenuItem>
                                 <HeadlessMenuItem v-slot="slotProps">
                                     <Link
                                         href="/help"
                                         :class="[
                                             (slotProps && slotProps.active) ? 'bg-gray-100' : '',
                                             'flex items-center px-4 py-2 text-sm text-gray-700'
                                         ]"
                                     >
                                         <Headphones class="w-4 h-4 mr-3" />
                                         Bantuan
                                     </Link>
                                 </HeadlessMenuItem>
                                                                   <HeadlessMenuItem v-slot="slotProps">
                                      <Link
                                          href="/liked-products"
                                          :class="[
                                              (slotProps && slotProps.active) ? 'bg-gray-100' : '',
                                              'flex items-center px-4 py-2 text-sm text-gray-700'
                                          ]"
                                      >
                                         <Heart class="w-4 h-4 mr-3" />
                                         Favorit
                                     </Link>
                                 </HeadlessMenuItem>
                                                                   <HeadlessMenuItem v-slot="slotProps">
                                      <Link
                                          href="/digital-products"
                                          :class="[
                                              (slotProps && slotProps.active) ? 'bg-gray-100' : '',
                                              'flex items-center px-4 py-2 text-sm text-gray-700'
                                          ]"
                                      >
                                         <Download class="w-4 h-4 mr-3" />
                                         Produk Digital
                                     </Link>
                                 </HeadlessMenuItem>
                                 <div class="border-t border-gray-200 my-1"></div>
                                                                   <HeadlessMenuItem v-slot="slotProps">
                                      <Link
                                          href="/logout"
                                          method="post"
                                          :class="[
                                              (slotProps && slotProps.active) ? 'bg-gray-100' : '',
                                              'flex items-center px-4 py-2 text-sm text-red-600'
                                          ]"
                                      >
                                         <LogOut class="w-4 h-4 mr-3" />
                                         Keluar
                                     </Link>
                                 </HeadlessMenuItem>
                             </HeadlessMenuItems>
                         </HeadlessMenu>
                     </div>
                 </div>
             </div>
         </header>

    <!-- Mobile Top Bar -->
    <div class="lg:hidden max-w-md mx-auto">
        <!-- Top Bar -->
         <div class="bg-white text-gray-800 shadow-sm border-b border-gray-200">
            <div class="px-3 py-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 flex-1">
                                                                                                   <img 
                              src="/logo.png" 
                              :alt="$page.props.name" 
                              class="w-16 h-16 object-contain flex-shrink-0"
                              @error="(event) => { 
                                  try { 
                                      const target = event.target as HTMLImageElement; 
                                      if (target) target.style.display = 'none'; 
                                  } catch (error) {
                                      console.warn('StoreLayout: Error handling mobile image error:', error);
                                  }
                              }"
                          />
                        
                        <!-- Search Bar -->
                        <div class="relative flex-1 max-w-xs ml-1 pr-2">
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Cari produk..."
                                @keypress="handleKeyPress"
                                class="w-full pl-8 pr-16 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-sm bg-gray-50 text-gray-800 placeholder-gray-500"
                            />
                            <Search class="absolute left-2.5 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <button
                                @click="handleSearch"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 bg-red-600 text-white px-2 py-0.5 rounded text-xs hover:bg-red-700 transition-colors"
                            >
                                Cari
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <Link
                            href="/orders/tracking"
                            aria-label="Lacak pesanan"
                            class="p-1.5 hover:bg-gray-100 rounded-full transition-colors"
                        >
                            <Truck class="w-4 h-4 text-gray-600" />
                        </Link>
                        <Link
                            href="/cart"
                                                         class="relative p-1.5 hover:bg-gray-100 rounded-full transition-colors -ml-2"
                        >
                            <ShoppingCart class="w-4 h-4 text-gray-600" />
                                                    <span
                            v-if="safeCartCount > 0"
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center"
                        >
                            {{ safeCartCount }}
                        </span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

    </div>

        <!-- Main Content (sekali untuk semua ukuran layar) -->
        <main class="min-h-screen pb-16 max-w-md mx-auto lg:pb-0 lg:max-w-none">
            <slot />
        </main>

        <!-- Bottom Navigation (HP) -->
        <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 max-w-md mx-auto">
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
                                            <Heart :class="isActive('/liked-products') ? 'w-5 h-5 text-red-600' : 'w-5 h-5 text-gray-400'" />
                                            <span :class="isActive('/liked-products') ? 'text-xs text-red-600 font-medium' : 'text-xs text-gray-500'">Favorit</span>
                </Link>

                <Link href="/cart" class="flex flex-col items-center space-y-0.5 py-1">
                    <div class="relative">
                        <svg :class="isActive('/cart') ? 'w-5 h-5 text-red-600' : 'w-5 h-5 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span
                            v-if="safeCartCount > 0"
                            class="absolute -top-1.5 -right-2 bg-red-600 text-white text-[11px] leading-none font-bold rounded-full min-w-[16px] h-4 px-1 flex items-center justify-center"
                        >
                            {{ safeCartCount > 99 ? '99+' : safeCartCount }}
                        </span>
                    </div>
                                            <span :class="isActive('/cart') ? 'text-xs text-red-600 font-medium' : 'text-xs text-gray-500'">Keranjang</span>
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
    
    <!-- Floating WhatsApp Chat Button -->
    <!-- Di keranjang (HP) tombol dinaikkan agar tidak menutupi bilah checkout -->
    <div v-if="whatsappNumber" :class="['fixed right-4 z-50', page.component === 'Cart/Index' ? 'bottom-36 lg:bottom-12' : 'bottom-12']">
        <!-- Chat Toggle Button -->
        <div class="relative">
            <!-- Chat Popup -->
            <div 
                v-if="showWhatsAppChat"
                class="absolute bottom-16 right-0 w-80 bg-white rounded-2xl border border-gray-200 overflow-hidden animate-in slide-in-from-bottom-5 fade-in duration-300"
            >
                <!-- Chat Header -->
                <div class="bg-green-500 text-white p-4 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-sm">{{ $page.props.name }}</h3>
                            <p class="text-xs opacity-90">Biasanya membalas dalam beberapa menit</p>
                        </div>
                    </div>
                    <button 
                        type="button"
                        @click="toggleWhatsAppChat"
                        aria-label="Tutup chat"
                        class="text-white hover:bg-green-600 rounded-full p-1 transition-colors"
                    >
                        <X class="w-4 h-4" />
                    </button>
                </div>
                
                <!-- Chat Content -->
                <div class="p-4 space-y-3">
                    <div class="bg-gray-100 rounded-xl p-3">
                        <p class="text-sm text-gray-800">Halo! Ada yang bisa kami bantu? 👋</p>
                        <p class="text-xs text-gray-500 mt-1">Silakan tanya apa saja tentang produk kami!</p>
                    </div>
                    
                    <button 
                        @click="openWhatsApp"
                        class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-3 px-4 rounded-xl transition-colors flex items-center justify-center space-x-2"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                        </svg>
                        <span>Mulai Chat</span>
                    </button>
                </div>
            </div>
            
            <!-- Main WhatsApp Button -->
            <button 
                type="button"
                @click="toggleWhatsAppChat"
                :aria-label="showWhatsAppChat ? 'Tutup chat WhatsApp' : 'Chat dengan toko via WhatsApp'"
                :aria-expanded="showWhatsAppChat"
                class="w-12 h-12 bg-green-500 hover:bg-green-600 text-white rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110 shadow-lg hover:shadow-xl"
                :class="showWhatsAppChat ? 'rotate-45' : ''"
            >
                <MessageCircle v-if="!showWhatsAppChat" class="w-6 h-6" />
                <X v-else class="w-6 h-6" />
            </button>
        </div>
    </div>
</template> 
