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
            title="Tentang Kami"
            :description="`Pelajari lebih lanjut tentang ${appName} - mitra terpercaya Anda untuk produk percetakan berkualitas dan layanan terbaik.`"
            keywords="tentang kami, percetakan makassar, profil perusahaan, about us"
        />
        
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Tentang {{ appName }}</h1>
                    <p class="text-xl text-gray-600">Solusi Percetakan Modern untuk Bisnis Anda</p>
                </div>

                <!-- Main Content -->
                <div class="bg-white rounded-lg p-8 mb-8">
                    <div class="prose prose-lg max-w-none">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Cerita Kami</h2>
                        <p class="text-gray-700 mb-6">
                            {{ appName }} merupakan perusahaan percetakan modern yang berkomitmen menghadirkan solusi cetak berkualitas tinggi dengan layanan yang cepat dan profesional. Berangkat dari semangat inovasi, kami terus berkembang dan telah dipercaya oleh ribuan pelanggan melalui keberadaan kami di Kota Makassar. Dengan pengalaman serta dedikasi yang tinggi, kami siap menjadi mitra tepercaya untuk mewujudkan setiap kebutuhan percetakan Anda.
                        </p>

                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Misi Kami</h2>
                        <p class="text-gray-700 mb-6">
                            Kami berusaha merevolusi pengalaman berbelanja online dengan menawarkan:
                        </p>
                        <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                            <li class="hover:text-red-600 transition-colors cursor-default">Produk yang dikurasi dengan cermat dari supplier terpercaya</li>
                            <li class="hover:text-red-600 transition-colors cursor-default">Harga kompetitif dengan promosi dan diskon reguler</li>
                            <li class="hover:text-red-600 transition-colors cursor-default">Pengiriman cepat dan terpercaya ke seluruh Indonesia</li>
                            <li class="hover:text-red-600 transition-colors cursor-default">Layanan dan dukungan pelanggan yang sangat baik</li>
                            <li class="hover:text-red-600 transition-colors cursor-default">Opsi pembayaran yang aman untuk ketenangan pikiran Anda</li>
                        </ul>

                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Mengapa Memilih {{ appName }}?</h2>
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="bg-gray-50 p-6 rounded-lg hover:bg-red-50 transition-all duration-300 cursor-pointer group">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center mr-3 group-hover:bg-red-200 transition-colors">
                                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-red-600 transition-colors">Jaminan Kualitas</h3>
                                </div>
                                <p class="text-gray-700">
                                    Setiap produk dalam katalog kami melalui pemeriksaan kualitas yang ketat untuk memastikan 
                                    Anda hanya menerima yang terbaik.
                                </p>
                            </div>
                            <div class="bg-gray-50 p-6 rounded-lg hover:bg-blue-50 transition-all duration-300 cursor-pointer group">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-colors">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">Pengiriman Cepat</h3>
                                </div>
                                <p class="text-gray-700">
                                    Kami bermitra dengan layanan kurir terpercaya untuk memastikan pesanan Anda sampai 
                                    dengan cepat dan aman.
                                </p>
                            </div>
                            <div class="bg-gray-50 p-6 rounded-lg hover:bg-green-50 transition-all duration-300 cursor-pointer group">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3 group-hover:bg-green-200 transition-colors">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-green-600 transition-colors">Harga Kompetitif</h3>
                                </div>
                                <p class="text-gray-700">
                                    Kami bekerja langsung dengan produsen dan supplier untuk menawarkan Anda 
                                    harga yang paling kompetitif.
                                </p>
                            </div>
                            <div class="bg-gray-50 p-6 rounded-lg hover:bg-purple-50 transition-all duration-300 cursor-pointer group">
                                <div class="flex items-center mb-3">
                                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3 group-hover:bg-purple-200 transition-colors">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-purple-600 transition-colors">Belanja Aman</h3>
                                </div>
                                <p class="text-gray-700">
                                    Privasi dan keamanan Anda adalah prioritas utama kami. Berbelanja dengan percaya diri 
                                    menggunakan platform aman kami.
                                </p>
                            </div>
                        </div>

                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Hubungi Kami</h2>
                        <p class="text-gray-700 mb-4">
                            Ada pertanyaan atau butuh bantuan? Kami siap membantu!
                        </p>
                        <div class="bg-gray-50 p-6 rounded-lg transition-all duration-300">
                            <div class="grid md:grid-cols-2 gap-4">
                                <div class="hover:text-red-600 transition-colors">
                                    <p class="font-semibold text-gray-900">Email:</p>
                                    <p class="text-gray-700">daengdigitalprint@gmail.com</p>
                                </div>
                                <div class="hover:text-blue-600 transition-colors">
                                    <p class="font-semibold text-gray-900">Telepon:</p>
                                    <p class="text-gray-700">+62 851 5920 5506</p>
                                </div>
                                <div class="hover:text-green-600 transition-colors">
                                    <p class="font-semibold text-gray-900">WhatsApp:</p>
                                    <p class="text-gray-700">+62 851 5920 5506</p>
                                </div>
                                <div class="hover:text-purple-600 transition-colors">
                                    <p class="font-semibold text-gray-900">Jam Operasional:</p>
                                    <p class="text-gray-700">Senin-Minggu: 09:00-18:00 WITA</p>
                                </div>
                            </div>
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
