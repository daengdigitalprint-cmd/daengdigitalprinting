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
            title="Kebijakan Privasi"
            :description="`Baca kebijakan privasi ${appName} untuk memahami bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda saat berbelanja bersama kami.`"
            keywords="privacy policy, kebijakan privasi, data protection, perlindungan data"
        />
        
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Kebijakan Privasi</h1>
                    <p class="text-xl text-gray-600">Bagaimana kami melindungi dan menggunakan informasi pribadi Anda</p>
                    <p class="text-sm text-gray-500 mt-2">Terakhir diperbarui: {{ new Date().toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
                </div>

                <!-- Privacy Policy Content -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="prose prose-lg max-w-none">
                        
                        <!-- Introduction -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Pendahuluan</h2>
                            <p class="text-gray-700 mb-4">
                                Di {{ appName }}, kami berkomitmen untuk melindungi privasi Anda dan memastikan keamanan informasi pribadi Anda. 
                                Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, mengungkapkan, dan melindungi informasi Anda saat mengunjungi 
                                website kami dan menggunakan layanan kami.
                            </p>
                            <p class="text-gray-700">
                                Dengan menggunakan layanan kami, Anda menyetujui pengumpulan dan penggunaan informasi sesuai dengan kebijakan ini.
                            </p>
                        </section>

                        <!-- Information We Collect -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Informasi yang Kami Kumpulkan</h2>
                            
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">2.1 Informasi Pribadi</h3>
                            <p class="text-gray-700 mb-4">
                                Kami dapat mengumpulkan informasi pribadi yang Anda berikan langsung kepada kami, termasuk:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li>Nama, alamat email, dan nomor telepon</li>
                                <li>Alamat penagihan dan pengiriman</li>
                                <li>Informasi pembayaran (diproses secara aman melalui penyedia pihak ketiga)</li>
                                <li>Kredensial akun dan preferensi</li>
                                <li>Catatan komunikasi dengan layanan pelanggan kami</li>
                            </ul>

                            <h3 class="text-xl font-semibold text-gray-900 mb-3">2.2 Informasi yang Dikumpulkan Secara Otomatis</h3>
                            <p class="text-gray-700 mb-4">
                                Saat Anda mengunjungi website kami, kami secara otomatis mengumpulkan informasi tertentu:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li>Alamat IP dan jenis browser</li>
                                <li>Informasi perangkat dan sistem operasi</li>
                                <li>Halaman yang dikunjungi dan waktu yang dihabiskan di situs kami</li>
                                <li>Website rujukan dan istilah pencarian</li>
                                <li>Cookie dan teknologi pelacakan serupa</li>
                            </ul>
                        </section>

                        <!-- How We Use Information -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">3. How We Use Your Information</h2>
                            <p class="text-gray-700 mb-4">
                                We use the collected information for various purposes:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li>Process and fulfill your orders</li>
                                <li>Provide customer support and respond to inquiries</li>
                                <li>Send order confirmations and shipping updates</li>
                                <li>Improve our website and services</li>
                                <li>Personalize your shopping experience</li>
                                <li>Send promotional emails (with your consent)</li>
                                <li>Detect and prevent fraud or security breaches</li>
                                <li>Comply with legal obligations</li>
                            </ul>
                        </section>

                        <!-- Information Sharing -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Information Sharing and Disclosure</h2>
                            <p class="text-gray-700 mb-4">
                                We do not sell, trade, or rent your personal information to third parties. We may share your information in the following circumstances:
                            </p>
                            
                            <h3 class="text-xl font-semibold text-gray-900 mb-3">4.1 Service Providers</h3>
                            <p class="text-gray-700 mb-4">
                                We work with trusted third-party service providers who assist us in operating our business:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li>Payment processors for secure transaction handling</li>
                                <li>Shipping companies for order delivery</li>
                                <li>Email service providers for communications</li>
                                <li>Analytics providers to improve our services</li>
                            </ul>

                            <h3 class="text-xl font-semibold text-gray-900 mb-3">4.2 Legal Requirements</h3>
                            <p class="text-gray-700 mb-4">
                                We may disclose your information when required by law or to protect our rights, property, or safety of our users.
                            </p>
                        </section>

                        <!-- Data Security -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Data Security</h2>
                            <p class="text-gray-700 mb-4">
                                We implement appropriate technical and organizational security measures to protect your personal information:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li>SSL encryption for data transmission</li>
                                <li>Secure server infrastructure</li>
                                <li>Regular security audits and updates</li>
                                <li>Access controls and employee training</li>
                                <li>Data backup and recovery procedures</li>
                            </ul>
                            <p class="text-gray-700">
                                However, no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security.
                            </p>
                        </section>

                        <!-- Cookies and Tracking -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Cookies and Tracking Technologies</h2>
                            <p class="text-gray-700 mb-4">
                                We use cookies and similar technologies to enhance your browsing experience:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li><strong>Essential cookies:</strong> Required for basic website functionality</li>
                                <li><strong>Performance cookies:</strong> Help us analyze website usage</li>
                                <li><strong>Functionality cookies:</strong> Remember your preferences</li>
                                <li><strong>Marketing cookies:</strong> Deliver relevant advertisements</li>
                            </ul>
                            <p class="text-gray-700">
                                You can control cookie settings through your browser preferences.
                            </p>
                        </section>

                        <!-- Your Rights -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Your Rights and Choices</h2>
                            <p class="text-gray-700 mb-4">
                                You have the following rights regarding your personal information:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li><strong>Access:</strong> Request a copy of your personal data</li>
                                <li><strong>Correction:</strong> Update or correct inaccurate information</li>
                                <li><strong>Deletion:</strong> Request deletion of your personal data</li>
                                <li><strong>Portability:</strong> Receive your data in a portable format</li>
                                <li><strong>Objection:</strong> Object to certain processing activities</li>
                                <li><strong>Opt-out:</strong> Unsubscribe from marketing communications</li>
                            </ul>
                            <p class="text-gray-700">
                                To exercise these rights, please contact us using the information provided below.
                            </p>
                        </section>

                        <!-- Data Retention -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Data Retention</h2>
                            <p class="text-gray-700 mb-4">
                                We retain your personal information for as long as necessary to:
                            </p>
                            <ul class="list-disc list-inside text-gray-700 mb-4 space-y-1">
                                <li>Provide our services and fulfill transactions</li>
                                <li>Comply with legal and regulatory requirements</li>
                                <li>Resolve disputes and enforce our agreements</li>
                                <li>Improve our services and customer experience</li>
                            </ul>
                            <p class="text-gray-700">
                                When retention is no longer necessary, we will securely delete or anonymize your information.
                            </p>
                        </section>

                        <!-- Third-Party Links -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Third-Party Links</h2>
                            <p class="text-gray-700 mb-4">
                                Our website may contain links to third-party websites. We are not responsible for the privacy 
                                practices of these external sites. We encourage you to review their privacy policies before 
                                providing any personal information.
                            </p>
                        </section>

                        <!-- Children's Privacy -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">10. Children's Privacy</h2>
                            <p class="text-gray-700 mb-4">
                                Our services are not intended for children under 13 years of age. We do not knowingly collect 
                                personal information from children under 13. If we become aware that we have collected such 
                                information, we will take steps to delete it promptly.
                            </p>
                        </section>

                        <!-- Changes to Privacy Policy -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">11. Changes to This Privacy Policy</h2>
                            <p class="text-gray-700 mb-4">
                                We may update this Privacy Policy from time to time. We will notify you of any material changes 
                                by posting the new policy on our website and updating the "Last updated" date. Your continued 
                                use of our services after such changes constitutes acceptance of the updated policy.
                            </p>
                        </section>

                        <!-- Contact Information -->
                        <section class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-4">12. Contact Us</h2>
                            <p class="text-gray-700 mb-4">
                                If you have any questions about this Privacy Policy or our data practices, please contact us:
                            </p>
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="font-semibold text-gray-900">Email:</p>
                                        <p class="text-gray-700">daengdigitalprint@gmail.com</p>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Phone:</p>
                                        <p class="text-gray-700">+62 851 5920 5506</p>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">WhatsApp:</p>
                                        <p class="text-gray-700">+62 851 5920 5506</p>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Address:</p>
                                        <p class="text-gray-700">Jl. Perintis Kemerdekaan, Makassar</p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Acknowledgment -->
                        <section class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-900 mb-3">Acknowledgment</h3>
                            <p class="text-blue-800">
                                By using our website and services, you acknowledge that you have read and understood this 
                                Privacy Policy and agree to the collection, use, and disclosure of your information as 
                                described herein.
                            </p>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
