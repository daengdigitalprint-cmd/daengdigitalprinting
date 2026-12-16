<template>
    <Head title="404 - Halaman Tidak Ditemukan | Daeng Digital Printing">
        <meta name="description" content="Halaman yang Anda cari tidak ditemukan. Kembali ke halaman utama Daeng Digital Printing untuk melanjutkan belanja." />
        <meta name="robots" content="noindex, nofollow" />
    </Head>
    
    <StoreLayout>
        <!-- Desktop Layout -->
        <div class="hidden lg:block">
            <!-- 404 Content -->
            <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center px-4 py-20">
                <div class="max-w-2xl mx-auto text-center">
                    <!-- 404 Icon/Illustration -->
                    <div class="mb-8">
                        <div class="w-32 h-32 mx-auto bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <h1 class="text-6xl font-bold text-gray-900 mb-4">404</h1>
                    <h2 class="text-3xl font-semibold text-gray-800 mb-4">Halaman Tidak Ditemukan</h2>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Maaf, halaman yang Anda cari tidak dapat ditemukan. 
                        Mungkin halaman tersebut telah dipindahkan, dihapus, atau URL yang Anda masukkan salah.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                        <Link 
                            href="/"
                            class="inline-flex items-center justify-center px-8 py-4 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Kembali ke Beranda
                        </Link>
                        
                        <Link 
                            href="/products"
                            class="inline-flex items-center justify-center px-8 py-4 bg-white text-gray-700 font-semibold rounded-lg border-2 border-gray-300 hover:border-gray-400 hover:bg-gray-50 transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Lihat Produk
                        </Link>
                    </div>

                    <!-- Footer Note -->
                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-500">
                            Jika Anda yakin ini adalah kesalahan, silakan 
                            <Link href="/contact" class="text-red-600 hover:text-red-700 underline">hubungi kami</Link>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer - Desktop -->
            <footer class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800">
                <div class="max-w-7xl mx-auto px-6 py-12">
                    <div class="grid grid-cols-4 gap-8">
                        <!-- Download App -->
                        <div>
                            <img 
                                src="/logo.png" 
                                alt="Daeng Digital Printing" 
                                class="w-16 h-16 object-contain mb-3"
                            />
                            <p class="text-sm text-gray-600 leading-tight">
                                Solusi digital printing<br>terpercaya untuk kebutuhan<br>cetak Anda
                            </p>
                        </div>
                        
                        <!-- My Account -->
                        <div>
                            <h4 class="text-lg font-semibold mb-4">My Account</h4>
                            <ul class="space-y-2">
                                <li><Link href="/account" class="text-gray-600 hover:text-gray-800 transition-colors">Detail Akun</Link></li>
                                <li><Link href="/orders" class="text-gray-600 hover:text-gray-800 transition-colors">Pesanan saya</Link></li>
                            </ul>
                        </div>
                        
                        <!-- Product Categories -->
                        <div>
                            <h4 class="text-lg font-semibold mb-4">PRODUCT CATEGORIES</h4>
                            <ul class="space-y-2">
                                <li><a href="#" class="text-gray-600 hover:text-gray-800 transition-colors">Print on Paper</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-gray-800 transition-colors">Kalender</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-gray-800 transition-colors">Large Sticker</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-gray-800 transition-colors">Perlengkapan Bisnis</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-gray-800 transition-colors">Merchandise</a></li>
                            </ul>
                        </div>
                        
                        <!-- Help -->
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Help</h4>
                            <ul class="space-y-2">
                                <li><Link href="/about-us" class="text-gray-600 hover:text-gray-800 transition-colors">About Us</Link></li>
                                <li><Link href="/how-to-order" class="text-gray-600 hover:text-gray-800 transition-colors">How to Order</Link></li>
                                <li><Link href="/shipping-info" class="text-gray-600 hover:text-gray-800 transition-colors">Shipping</Link></li>
                                <li><Link href="/faqs" class="text-gray-600 hover:text-gray-800 transition-colors">FAQs</Link></li>
                                <li><Link href="/privacy-policy" class="text-gray-600 hover:text-gray-800 transition-colors">Kebijakan Privasi</Link></li>
                                <li><Link href="/syarat-ketentuan" class="text-gray-600 hover:text-gray-800 transition-colors">Syarat &amp; Ketentuan</Link></li>
                                <li><Link href="/kebijakan-refund" class="text-gray-600 hover:text-gray-800 transition-colors">Kebijakan Refund</Link></li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-300 mt-8 pt-8">
                        <div class="flex items-center justify-between">
                            <div>
                                <h5 class="font-semibold mb-2">Find Us</h5>
                                <p class="text-gray-600 text-sm">Jalan Jenderal Sudirman No. 123, Jakarta</p>
                                <p class="text-gray-600 text-sm">Phone: +62 21 1234 5678</p>
                            </div>
                            <div class="flex space-x-4">
                                <a href="#" class="w-10 h-10 bg-gray-800/20 rounded-full flex items-center justify-center hover:bg-gray-800/30 transition-colors">
                                    <span class="text-sm font-bold text-white">f</span>
                                </a>
                                <a href="#" class="w-10 h-10 bg-gray-800/20 rounded-full flex items-center justify-center hover:bg-gray-800/30 transition-colors">
                                    <span class="text-sm font-bold text-white">📷</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Mobile Layout -->
        <div class="lg:hidden">
            <!-- 404 Content -->
            <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center px-4 py-20">
                <div class="max-w-2xl mx-auto text-center">
                    <!-- 404 Icon/Illustration -->
                    <div class="mb-6">
                        <div class="w-24 h-24 mx-auto bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <h1 class="text-4xl font-bold text-gray-900 mb-3">404</h1>
                    <h2 class="text-xl font-semibold text-gray-800 mb-3">Halaman Tidak Ditemukan</h2>
                    <p class="text-base text-gray-600 mb-6 leading-relaxed">
                        Maaf, halaman yang Anda cari tidak dapat ditemukan. 
                        Mungkin halaman tersebut telah dipindahkan, dihapus, atau URL yang Anda masukkan salah.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-3 justify-center mb-8">
                        <Link 
                            href="/"
                            class="inline-flex items-center justify-center px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Kembali ke Beranda
                        </Link>
                        
                        <Link 
                            href="/products"
                            class="inline-flex items-center justify-center px-6 py-3 bg-white text-gray-700 font-semibold rounded-lg border-2 border-gray-300 hover:border-gray-400 hover:bg-gray-50 transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            Lihat Produk
                        </Link>
                    </div>

                    <!-- Footer Note -->
                    <div class="mt-6 text-center">
                        <p class="text-xs text-gray-500">
                            Jika Anda yakin ini adalah kesalahan, silakan 
                            <Link href="/contact" class="text-red-600 hover:text-red-700 underline">hubungi kami</Link>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';

// Error handling for 404 page
onMounted(() => {
    try {
        // Ensure page is properly loaded
        console.log('404 page mounted successfully');
    } catch (error) {
        console.error('Error mounting 404 page:', error);
    }
});
</script>

<style scoped>
/* Custom animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.min-h-screen > div {
    animation: fadeInUp 0.6s ease-out;
}

/* Hover effects for interactive elements */
.group:hover .group-hover\:bg-blue-200 {
    background-color: rgb(191 219 254);
}

.group:hover .group-hover\:bg-green-200 {
    background-color: rgb(187 247 208);
}

.group:hover .group-hover\:bg-purple-200 {
    background-color: rgb(233 213 255);
}

.group:hover .group-hover\:bg-orange-200 {
    background-color: rgb(254 215 170);
}

/* Smooth transitions */
* {
    transition: all 0.2s ease-in-out;
}

/* Custom focus styles */
input:focus {
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .text-6xl {
        font-size: 4rem;
    }
    
    .text-3xl {
        font-size: 1.875rem;
    }
    
    .w-32 {
        width: 8rem;
    }
    
    .h-32 {
        height: 8rem;
    }
    
    .w-20 {
        width: 5rem;
    }
    
    .h-20 {
        height: 5rem;
    }
}
</style>
