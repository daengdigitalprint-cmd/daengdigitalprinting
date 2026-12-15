<script setup lang="ts">
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const appName = computed(() => page.props.name);
</script>

<template>
    <StoreLayout>
        <SEO 
            title="Informasi Pengiriman"
            :description="`Pelajari tentang opsi pengiriman ${appName}, waktu pengiriman, dan biaya. Pengiriman cepat dan terpercaya ke seluruh Indonesia.`"
            keywords="shipping, delivery, ongkir, pengiriman, courier, kurir"
        />
        
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Informasi Pengiriman</h1>
                    <p class="text-xl text-gray-600">Pengiriman cepat dan terpercaya ke seluruh Indonesia</p>
                </div>

                <!-- Main Content -->
                <div class="space-y-8">
                    <!-- Shipping Partners -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Mitra Pengiriman Kami</h2>
                        <p class="text-gray-700 mb-6">
                            Kami bekerja sama dengan layanan kurir terpercaya untuk memastikan paket Anda tiba dengan aman dan tepat waktu.
                        </p>
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                                <h3 class="font-bold text-red-800 mb-2">JNE</h3>
                                <p class="text-sm text-red-700">Regular, Express, Trucking</p>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg border border-red-200 text-center">
                                <h3 class="font-bold text-red-800 mb-2">J&T Express</h3>
                                <p class="text-sm text-red-700">Regular, Express</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200 text-center">
                                <h3 class="font-bold text-blue-800 mb-2">SiCepat</h3>
                                <p class="text-sm text-blue-700">Regular, Express, Halu</p>
                            </div>
                            <div class="bg-orange-50 p-4 rounded-lg border border-orange-200 text-center">
                                <h3 class="font-bold text-orange-800 mb-2">Pos Indonesia</h3>
                                <p class="text-sm text-orange-700">Regular, Express, Nextday</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200 text-center">
                                <h3 class="font-bold text-purple-800 mb-2">TIKI</h3>
                                <p class="text-sm text-purple-700">Regular, Express, ONS</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg border border-green-200 text-center">
                                <h3 class="font-bold text-green-800 mb-2">AnterAja</h3>
                                <p class="text-sm text-green-700">Regular, Same Day</p>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Times -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Estimasi Waktu Pengiriman</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tujuan
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Layanan Regular
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Layanan Express
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Jakarta & Sekitarnya
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            1-2 hari kerja
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            Hari yang sama / Hari berikutnya
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Pulau Jawa
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            2-3 hari kerja
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            1-2 hari kerja
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Sumatera
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            3-5 hari kerja
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            2-3 hari kerja
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Kalimantan
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            4-6 hari kerja
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            3-4 hari kerja
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Sulawesi
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            4-7 hari kerja
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            3-5 hari kerja
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            Indonesia Timur
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            5-10 hari kerja
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            4-7 hari kerja
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                            <p class="text-sm text-yellow-800">
                                <strong>Catatan:</strong> Waktu pengiriman dapat bervariasi selama musim sibuk, hari libur, atau karena kondisi cuaca. 
                                Kami akan segera memberitahu Anda jika ada keterlambatan.
                            </p>
                        </div>
                    </div>

                    <!-- Shipping Rates -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Biaya Pengiriman</h2>
                        <p class="text-gray-700 mb-6">
                            Biaya pengiriman dihitung secara otomatis berdasarkan lokasi Anda, berat paket, dan layanan kurir yang dipilih. 
                            Biaya ditampilkan saat checkout sebelum Anda menyelesaikan pesanan.
                        </p>
                        
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="bg-green-50 p-6 rounded-lg border border-green-200">
                                <h3 class="text-lg font-bold text-green-800 mb-3">🚚 Gratis Ongkir</h3>
                                <p class="text-green-700 mb-4">
                                    Nikmati gratis ongkir untuk pesanan di atas <strong>Rp 100.000</strong> dalam Pulau Jawa!
                                </p>
                                <ul class="text-sm text-green-700 space-y-1">
                                    <li>• Minimum pesanan: Rp 100.000</li>
                                    <li>• Berlaku untuk Pulau Jawa saja</li>
                                    <li>• Otomatis saat checkout</li>
                                </ul>
                            </div>
                            
                            <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                                <h3 class="text-lg font-bold text-blue-800 mb-3">💰 Tarif Kompetitif</h3>
                                <p class="text-blue-700 mb-4">
                                    Kami bernegosiasi untuk mendapatkan tarif pengiriman terbaik dan menghemat biaya untuk Anda.
                                </p>
                                <ul class="text-sm text-blue-700 space-y-1">
                                    <li>• Harga berdasarkan berat</li>
                                    <li>• Pilihan kurir beragam</li>
                                    <li>• Perhitungan tarif real-time</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Order Processing -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Proses Pesanan</h2>
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                                        1
                                    </div>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 mb-2">Order Confirmation</h3>
                                    <p class="text-gray-700">
                                        Orders are processed within 24 hours after payment confirmation. 
                                        You'll receive an email and WhatsApp notification when your order is confirmed.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                                        2
                                    </div>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 mb-2">Packaging</h3>
                                    <p class="text-gray-700">
                                        Items are carefully packed to ensure they arrive in perfect condition. 
                                        We use quality packaging materials and include fragile item protection when needed.
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center text-sm font-bold">
                                        3
                                    </div>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 mb-2">Shipping</h3>
                                    <p class="text-gray-700">
                                        Your package is handed over to the chosen courier service. 
                                        You'll receive a tracking number to monitor your shipment's progress.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Package Tracking</h2>
                        <p class="text-gray-700 mb-6">
                            Track your order easily through multiple channels:
                        </p>
                        <div class="grid md:grid-cols-3 gap-6">
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <div class="text-2xl mb-2">📱</div>
                                <h3 class="font-bold text-gray-900 mb-2">Your Account</h3>
                                <p class="text-sm text-gray-700">
                                    Log in to your account to see real-time order status and tracking information.
                                </p>
                            </div>
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <div class="text-2xl mb-2">📧</div>
                                <h3 class="font-bold text-gray-900 mb-2">Email Updates</h3>
                                <p class="text-sm text-gray-700">
                                    Receive automatic email notifications for each status update.
                                </p>
                            </div>
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <div class="text-2xl mb-2">💬</div>
                                <h3 class="font-bold text-gray-900 mb-2">WhatsApp</h3>
                                <p class="text-sm text-gray-700">
                                    Get instant WhatsApp notifications with tracking links.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Important Shipping Notes</h2>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="text-red-600 mt-1">📦</div>
                                <p class="text-gray-700">
                                    <strong>Package Inspection:</strong> Please inspect your package upon delivery. 
                                    Report any damage or missing items within 24 hours.
                                </p>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="text-red-600 mt-1">🏠</div>
                                <p class="text-gray-700">
                                    <strong>Address Accuracy:</strong> Ensure your shipping address is complete and accurate. 
                                    We're not responsible for packages delivered to incorrect addresses.
                                </p>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="text-red-600 mt-1">📞</div>
                                <p class="text-gray-700">
                                    <strong>Contact Information:</strong> Provide a working phone number. 
                                    Couriers may contact you before delivery.
                                </p>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="text-red-600 mt-1">🆔</div>
                                <p class="text-gray-700">
                                    <strong>ID Verification:</strong> Have your ID ready for package pickup. 
                                    Some couriers require ID verification for high-value items.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Support -->
                    <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                        <h3 class="text-lg font-bold text-blue-800 mb-3">Need Shipping Support?</h3>
                        <p class="text-blue-700 mb-4">
                            Have questions about shipping or need help with your delivery? Contact our customer service team.
                        </p>
                        <div class="grid md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <p><strong>Email:</strong> daengdigitalprint@gmail.com</p>
                                <p><strong>WhatsApp:</strong> +62 851 5920 5506</p>
                            </div>
                            <div>
                                <p><strong>Phone:</strong> +62 851 5920 5506</p>
                                <p><strong>Hours:</strong> Setiap Hari 08:00-22:00 WITA</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
