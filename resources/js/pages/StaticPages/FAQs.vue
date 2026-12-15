<script setup lang="ts">
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const appName = computed(() => page.props.name);

const openFaq = ref<number | null>(null);

const toggleFaq = (index: number) => {
    openFaq.value = openFaq.value === index ? null : index;
};

const faqs = [
    {
        question: computed(() => `Bagaimana cara berbelanja di ${appName.value}?`),
        answer: computed(() => `Untuk berbelanja di ${appName.value}, Anda dapat browsing produk, menambahkan ke keranjang, dan melakukan checkout. Anda juga bisa berbelanja melalui WhatsApp atau Shopee jika tersedia.`)
    },
    {
        question: "Apa saja metode pembayaran yang tersedia?",
        answer: "Kami menerima berbagai metode pembayaran termasuk transfer bank, e-wallet (OVO, GoPay, DANA), kartu kredit/debit, dan pembayaran COD (Cash on Delivery) untuk area tertentu."
    },
    {
        question: "Berapa lama waktu pengiriman?",
        answer: "Waktu pengiriman bervariasi tergantung lokasi tujuan dan kurir yang dipilih. Untuk area Jakarta dan sekitarnya biasanya 1-2 hari kerja, sedangkan untuk luar Jawa 2-5 hari kerja."
    },
    {
        question: "Apakah bisa melakukan retur atau pengembalian produk?",
        answer: "Ya, kami menerima retur produk dalam waktu 7 hari setelah barang diterima dengan syarat produk masih dalam kondisi baik dan kemasan asli. Silakan hubungi customer service untuk proses retur."
    },
    {
        question: "Bagaimana cara melacak pesanan saya?",
        answer: computed(() => `Setelah pesanan dikirim, Anda akan menerima nomor resi melalui email atau WhatsApp. Anda bisa melacak pesanan melalui website kurir atau di halaman 'Pesanan Saya' di akun ${appName.value}.`)
    },
    {
        question: "Apakah ada biaya pengiriman gratis?",
        answer: "Ya, kami memberikan gratis ongkir untuk pembelian dengan minimum tertentu dan area yang sudah ditentukan. Informasi detail tersedia di halaman checkout atau promo yang sedang berlangsung."
    },
    {
        question: "Bagaimana jika produk yang diterima rusak atau salah?",
        answer: "Jika produk rusak atau salah, segera hubungi customer service kami dalam 24 jam setelah barang diterima dengan menyertakan foto bukti. Kami akan segera memproses penggantian atau refund."
    },
    {
        question: computed(() => `Apakah ${appName.value} menjual produk original?`),
        answer: computed(() => `Ya, semua produk yang dijual di ${appName.value} adalah original dan bergaransi resmi. Kami hanya bekerjasama dengan supplier dan distributor resmi untuk menjamin kualitas produk.`)
    },
    {
        question: "Bagaimana cara menghubungi customer service?",
        answer: computed(() => `Anda dapat menghubungi customer service kami melalui WhatsApp di +62 851 5920 5506, email di daengdigitalprint@gmail.com, atau melalui live chat di website. Kami siap membantu setiap hari pukul 08:00-22:00 WITA.`)
    },
    {
        question: "Apakah bisa pesan dalam jumlah banyak (grosir)?",
        answer: "Ya, kami melayani pembelian dalam jumlah banyak dengan harga khusus. Silakan hubungi tim sales kami melalui WhatsApp atau email untuk mendapatkan penawaran harga grosir."
    },
    {
        question: "Bagaimana cara bergabung menjadi reseller?",
        answer: computed(() => `Untuk menjadi reseller ${appName.value}, Anda bisa mendaftar melalui program reseller kami. Hubungi tim kami di daengdigitalprint@gmail.com untuk informasi lebih lanjut tentang syarat dan keuntungan menjadi reseller.`)
    },
    {
        question: "Apakah ada program loyalitas atau poin reward?",
        answer: "Ya, kami memiliki program poin reward untuk member. Setiap pembelian akan mendapat poin yang bisa ditukar dengan voucher diskon. Daftar sebagai member untuk menikmati berbagai keuntungan eksklusif."
    }
];
</script>

<template>
    <StoreLayout>
        <SEO 
            title="Pertanyaan yang Sering Diajukan (FAQ)"
            :description="`Temukan jawaban untuk pertanyaan umum tentang berbelanja di ${appName}, termasuk metode pembayaran, pengiriman, pengembalian, dan layanan pelanggan.`"
            keywords="FAQ, pertanyaan umum, customer service, bantuan belanja online"
        />
        
        <div class="min-h-screen bg-gray-50 py-8">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Pertanyaan yang Sering Diajukan</h1>
                    <p class="text-xl text-gray-600">Temukan jawaban untuk pertanyaan umum tentang berbelanja di {{ appName }}</p>
                </div>

                <!-- FAQ Content -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="p-6">
                        <div class="space-y-4">
                            <div 
                                v-for="(faq, index) in faqs" 
                                :key="index"
                                class="border-b border-gray-200 last:border-b-0"
                            >
                                <button
                                    @click="toggleFaq(index)"
                                    class="w-full text-left py-4 flex items-center justify-between hover:bg-gray-50 transition-colors duration-200 rounded-lg px-4"
                                >
                                    <h3 class="text-lg font-semibold text-gray-900 pr-4">
                                        {{ faq.question }}
                                    </h3>
                                    <div class="flex-shrink-0">
                                        <svg 
                                            class="w-5 h-5 text-gray-500 transform transition-transform duration-200"
                                            :class="{ 'rotate-180': openFaq === index }"
                                            fill="none" 
                                            stroke="currentColor" 
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </button>
                                
                                <Transition
                                    enter-active-class="transition-all duration-300 ease-out"
                                    enter-from-class="opacity-0 max-h-0"
                                    enter-to-class="opacity-100 max-h-96"
                                    leave-active-class="transition-all duration-300 ease-in"
                                    leave-from-class="opacity-100 max-h-96"
                                    leave-to-class="opacity-0 max-h-0"
                                >
                                    <div v-show="openFaq === index" class="overflow-hidden">
                                        <div class="px-4 pb-6">
                                            <p class="text-gray-700 leading-relaxed">
                                                {{ faq.answer }}
                                            </p>
                                        </div>
                                    </div>
                                </Transition>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Support Section -->
                <div class="mt-12 bg-gradient-to-r from-green-500 to-blue-600 rounded-lg shadow-lg text-white p-8 text-center">
                    <h2 class="text-2xl font-bold mb-4">Masih Ada Pertanyaan?</h2>
                    <p class="text-lg mb-6 opacity-90">
                        Tim customer service kami siap membantu Anda 24/7
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a 
                            href="https://wa.me/6285159205506" 
                            target="_blank"
                            class="bg-white text-green-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors inline-flex items-center justify-center"
                        >
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            WhatsApp Support
                        </a>
                        <a 
                            href="mailto:daengdigitalprint@gmail.com"
                            class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors inline-flex items-center justify-center"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Email Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>

<style scoped>
.max-h-96 {
    max-height: 24rem;
}
</style>
