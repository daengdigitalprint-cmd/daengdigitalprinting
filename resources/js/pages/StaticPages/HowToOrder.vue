<script setup lang="ts">
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const appName = computed(() => page.props.name);
</script>

<template>
    <StoreLayout>
        <SEO 
            title="Cara Memesan"
            :description="`Pelajari cara memesan di ${appName} dengan mudah dan aman. Panduan langkah demi langkah untuk berbelanja online.`"
            keywords="cara order, cara belanja, panduan belanja online, how to order"
        />
        
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Cara Memesan</h1>
                    <p class="text-xl text-gray-600">Langkah mudah untuk berbelanja di {{ appName }}</p>
                </div>

                <!-- Main Content -->
                <div class="bg-white rounded-lg p-8 mb-8">
                    <div class="space-y-8">
                        <!-- Step 1 -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                                    1
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Jelajahi Produk</h3>
                                <p class="text-gray-700 mb-4">
                                    Jelajahi berbagai macam produk kami dengan menelusuri kategori atau menggunakan fungsi pencarian. 
                                    Anda dapat memfilter produk berdasarkan harga, rating, dan kriteria lainnya untuk menemukan yang Anda butuhkan.
                                </p>

                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                                    2
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Tambah ke Keranjang</h3>
                                <p class="text-gray-700 mb-4">
                                    Klik pada produk untuk melihat detailnya, pilih jumlah yang diinginkan, dan klik "Tambah ke Keranjang". 
                                    Anda dapat melanjutkan berbelanja dan menambahkan lebih banyak item ke keranjang.
                                </p>

                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                                    3
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Tinjau Keranjang Anda</h3>
                                <p class="text-gray-700 mb-4">
                                    Buka keranjang untuk meninjau semua item yang dipilih. Anda dapat mengatur jumlah, menghapus item, 
                                    atau menerapkan kode promo jika ada.
                                </p>

                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                                    4
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Checkout & Isi Detail</h3>
                                <p class="text-gray-700 mb-4">
                                    Lanjutkan ke checkout dan isi alamat pengiriman serta informasi kontak Anda. 
                                    Pastikan semua detail benar untuk memastikan pengiriman yang lancar.
                                </p>

                            </div>
                        </div>

                        <!-- Step 5 -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                                    5
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Pilih Metode Pengiriman</h3>
                                <p class="text-gray-700 mb-4">
                                    Pilih metode pengiriman dan layanan kurir yang diinginkan. Kami bekerja dengan berbagai 
                                    mitra kurir terpercaya untuk memastikan paket Anda tiba dengan aman dan tepat waktu.
                                </p>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <svg class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <strong>Kurir Tersedia:</strong> JNE, J&T Express, SiCepat, Pos Indonesia, dan lainnya!
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 6 -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                                    6
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Pembayaran</h3>
                                <p class="text-gray-700 mb-4">
                                    Pilih metode pembayaran dan selesaikan pembayaran. Kami menerima berbagai opsi pembayaran 
                                    termasuk transfer bank, e-wallet, dan kartu kredit.
                                </p>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <svg class="w-4 h-4 text-green-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                        <strong>Pembayaran Aman:</strong> Semua transaksi dilindungi dengan enkripsi SSL!
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Step 7 -->
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center font-bold text-lg">
                                    7
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Konfirmasi Pesanan</h3>
                                <p class="text-gray-700 mb-4">
                                    Setelah pembayaran berhasil, Anda akan menerima konfirmasi pesanan melalui email dan WhatsApp. 
                                    Pesanan Anda akan diproses dan dikirim dalam 1-2 hari kerja.
                                </p>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <svg class="w-4 h-4 text-blue-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                        <strong>Tetap Update:</strong> Lacak status pesanan Anda secara real-time melalui akun Anda!
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alternative Ordering Methods -->
                    <div class="mt-12 border-t pt-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Metode Pemesanan Alternatif</h2>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                                <h3 class="text-lg font-bold text-green-800 mb-3 flex items-center">
                                    <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                    </svg>
                                    Pesan via WhatsApp
                                </h3>
                                <p class="text-green-700 mb-4">
                                    Lebih suka memesan via WhatsApp? Cukup klik tombol WhatsApp di halaman produk mana pun 
                                    dan kirimkan pesan dengan detail pesanan Anda.
                                </p>
                                <p class="text-sm font-semibold text-green-800">WhatsApp: +62 851 5920 5506</p>
                            </div>
                            <div class="bg-orange-50 p-6 rounded-lg border border-orange-200">
                                <h3 class="text-lg font-bold text-orange-800 mb-3 flex items-center">
                                    <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                    Toko Shopee
                                </h3>
                                <p class="text-orange-700 mb-4">
                                    Anda juga dapat menemukan kami di Shopee! Klik tombol Shopee di halaman produk untuk 
                                    mengunjungi toko resmi Shopee kami.
                                </p>
                                <p class="text-sm font-semibold text-orange-800">Kunjungi toko Shopee kami untuk penawaran eksklusif!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Need Help -->
                    <div class="mt-8 bg-blue-50 p-6 rounded-lg border border-blue-200">
                        <h3 class="text-lg font-bold text-blue-800 mb-3 flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Butuh Bantuan?
                        </h3>
                        <p class="text-blue-700 mb-4">
                            Jika Anda memiliki pertanyaan atau mengalami kesulitan saat memesan, jangan ragu untuk menghubungi 
                            tim customer service kami. Kami siap membantu Anda 24/7.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a 
                                href="https://wa.me/6281234567890" 
                                target="_blank"
                                class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors inline-flex items-center justify-center"
                            >
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                Chat WhatsApp
                            </a>
                            <a 
                                href="mailto:daengdigitalprint@gmail.com"
                                class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors inline-flex items-center justify-center"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Email Support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Section -->
        <footer class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 mt-16">
            <div class="max-w-7xl mx-auto px-6 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Company Info -->
                    <div>
                        <img 
                            src="/logo.png" 
                            :alt="appName" 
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
                    <div class="flex flex-col md:flex-row items-center justify-between">
                        <div class="mb-4 md:mb-0">
                            <h5 class="font-semibold mb-2">Find Us</h5>
                            <p class="text-gray-600 text-sm">Jl. Perintis Kemerdekaan, Makassar</p>
                            <p class="text-gray-600 text-sm">Phone: +62 851 5920 5506</p>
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
    </StoreLayout>
</template>
