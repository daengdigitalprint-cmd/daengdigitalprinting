<template>
  <StoreLayout>
    <Head>
      <title>Cetak Brosur Murah Makassar Berkualitas - Daeng Digital Printing</title>
      <meta name="description" content="Jasa cetak brosur murah Makassar dengan harga terjangkau dan kualitas premium. Pengerjaan cepat, desain custom, dan hasil tahan lama. Hubungi sekarang!">
      <meta name="keywords" content="cetak brosur makassar, cetak brosur murah makassar, jasa cetak brosur makassar, cetak brosur digital makassar, harga cetak brosur makassar, tempat cetak brosur makassar, cetak brosur berkualitas makassar, cetak brosur cepat makassar, cetak brosur custom makassar">
      <meta property="og:title" content="Cetak Brosur Murah Makassar Berkualitas - Daeng Digital Printing">
      <meta property="og:description" content="Jasa cetak brosur murah Makassar dengan harga terjangkau dan kualitas premium. Pengerjaan cepat, desain custom, dan hasil tahan lama.">
      <meta property="og:type" content="website">
      <meta property="og:url" content="https://daengdigitalprinting.com/cetak-brosur-murah-makassar">
    </Head>

    <div class="min-h-screen bg-white">
      <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="text-center mb-12">
          <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
            Cetak Brosur Murah Makassar
          </h1>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Jasa cetak brosur murah Makassar dengan harga terjangkau dan kualitas premium. Pengerjaan cepat, desain custom, dan hasil tahan lama untuk kebutuhan promosi bisnis Anda.
          </p>
        </div>

        <!-- Keterangan Harga -->
        <div class="text-center mb-8">
          <div class="inline-block relative">
            <div class="absolute inset-0 bg-gradient-to-r from-green-400 to-blue-500 rounded-full blur-lg opacity-30 animate-pulse"></div>
            <div class="relative bg-white border-2 border-gray-200 rounded-full px-8 py-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105 hover:border-green-300">
              <p class="text-lg font-semibold text-gray-800">
                <span class="text-green-600 font-bold">Harga sudah termasuk</span>
                <span class="mx-2 text-gray-600">•</span>
                <span class="text-blue-600 font-medium">Kertas Premium</span>
                <span class="mx-2 text-gray-600">+</span>
                <span class="text-purple-600 font-medium">Cetak Berkualitas</span>
                <span class="mx-2 text-gray-600">+</span>
                <span class="text-orange-600 font-medium">Desain Gratis</span>
              </p>
            </div>
          </div>
        </div>

        <!-- Galeri Desain Brosur -->
        <div class="columns-1 md:columns-2 lg:columns-3 xl:columns-4 gap-6 mb-12">
          <div v-for="brosur in jenisBrosur" :key="brosur.id" 
               class="break-inside-avoid mb-6 group">
            <div class="relative overflow-hidden rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 group-hover:scale-105">
              <img :src="brosur.image" :alt="brosur.alt" 
                   class="w-full h-auto object-cover cursor-pointer hover:opacity-90 transition-opacity duration-200"
                   @click="zoomImage(brosur.image, brosur.alt)">
              
              <!-- Badge kategori -->
              <div v-if="brosur.category" class="absolute top-3 right-3 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-semibold opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                {{ brosur.category }}
              </div>
            </div>
          </div>
        </div>

        <!-- Mengapa Memilih Kami -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">
            Mengapa Memilih Jasa Cetak Brosur Kami?
          </h2>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
              <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-900 mb-2">Kualitas Premium</h3>
              <p class="text-gray-600">Menggunakan kertas berkualitas tinggi dan teknologi printing terbaik untuk hasil yang tajam dan tahan lama.</p>
            </div>
            
            <div class="text-center">
              <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-900 mb-2">Harga Terjangkau</h3>
              <p class="text-gray-600">Menawarkan harga cetak brosur Makassar yang kompetitif tanpa mengorbankan kualitas untuk semua kalangan.</p>
            </div>
            
            <div class="text-center">
              <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-900 mb-2">Pengerjaan Cepat</h3>
              <p class="text-gray-600">1 hari kerja untuk semua ukuran! Kualitas oke banget dan cocok untuk kebutuhan promosi bisnis Anda.</p>
            </div>
          </div>
        </div>

        <!-- FAQ Section -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">
            FAQ - Pertanyaan Umum Cetak Brosur Makassar
          </h2>
          
          <div class="space-y-4">
            <div v-for="faq in faqList" :key="faq.id" class="border border-gray-200 rounded-lg">
              <button @click="toggleFaq(faq.id)" 
                      class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors">
                <span class="font-semibold text-gray-900">{{ faq.question }}</span>
                <svg class="w-5 h-5 text-gray-500 transform transition-transform" 
                     :class="{ 'rotate-180': faq.isOpen }" 
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>
              <div v-if="faq.isOpen" class="px-6 pb-4 text-gray-600">
                {{ faq.answer }}
              </div>
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl p-8 text-white text-center">
          <h2 class="text-3xl font-bold mb-4">Siap Memesan Cetak Brosur Murah Makassar?</h2>
          <p class="text-xl mb-6">Hubungi kami sekarang untuk konsultasi gratis dan dapatkan penawaran terbaik untuk kebutuhan brosur bisnis Anda!</p>
          <button @click="contactWhatsApp" 
                  class="bg-green-600 hover:bg-green-700 active:bg-green-800 text-white font-bold py-2 px-4 md:py-4 md:px-8 rounded-lg text-sm md:text-lg transition-all duration-200 inline-flex items-center transform hover:scale-105 active:scale-95 shadow-lg hover:shadow-xl">
            <svg class="w-4 h-4 md:w-6 md:h-6 mr-2 md:mr-3" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
            </svg>
            <span class="hidden sm:inline">Chat WhatsApp Sekarang</span>
            <span class="sm:hidden">Chat WA</span>
          </button>
        </div>
      </div>

      <!-- Footer -->
      <footer class="hidden lg:block bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 mt-16">
        <div class="max-w-7xl mx-auto px-6 py-12">
          <div class="grid grid-cols-4 gap-8">
            <div>
              <img src="/logo.png" alt="Daeng Digital Printing" class="w-16 h-16 object-contain mb-3">
              <p class="text-sm text-gray-600 leading-tight">
                Solusi digital printing<br>
                terpercaya untuk kebutuhan<br>
                cetak Anda
              </p>
            </div>
            <div>
              <h4 class="text-lg font-semibold mb-4">My Account</h4>
              <ul class="space-y-2">
                <li><a href="/account" class="text-gray-600 hover:text-gray-800 transition-colors">Detail Akun</a></li>
                <li><a href="/orders" class="text-gray-600 hover:text-gray-800 transition-colors">Pesanan saya</a></li>
              </ul>
            </div>
            <div>
              <h4 class="text-lg font-semibold mb-4">PRODUCT CATEGORIES</h4>
              <ul class="space-y-2">
                <li><a href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Print on Paper</a></li>
                <li><a href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Kalender</a></li>
                <li><a href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Large Sticker</a></li>
                <li><a href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Produk Pilihan</a></li>
                <li><a href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Merchandise</a></li>
              </ul>
            </div>
            <div>
              <h4 class="text-lg font-semibold mb-4">Help</h4>
              <ul class="space-y-2">
                <li><a class="text-gray-600 hover:text-gray-800 transition-colors" href="/about-us">About Us</a></li>
                <li><a class="text-gray-600 hover:text-gray-800 transition-colors" href="/how-to-order">How to Order</a></li>
                <li><a class="text-gray-600 hover:text-gray-800 transition-colors" href="/shipping-info">Shipping</a></li>
                <li><a class="text-gray-600 hover:text-gray-800 transition-colors" href="/faqs">FAQs</a></li>
                <li><a class="text-gray-600 hover:text-gray-800 transition-colors" href="/privacy-policy">Privacy Policy</a></li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </StoreLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import StoreLayout from '@/layouts/StoreLayout.vue'
import { ref } from 'vue'

const jenisBrosur = [
  {
    id: 1,
    name: 'Brosur Murah Makassar',
    image: '/images/brosur/brosur-murah-makassar.jpg',
    alt: 'brosur murah makassar',
    price: 300,
    size: 'A5',
    category: '',
  },
  {
    id: 2,
    name: 'Cetak Brosur Express Makassar',
    image: '/images/brosur/cetak-berosur-express-makassar.jpg',
    alt: 'cetak brosur express makassar',
    price: 500,
    size: 'A4',
    category: '',
  },
  {
    id: 3,
    name: 'Cetak Brosur Cepat Makassar',
    image: '/images/brosur/cetak-brosur-cepat-makassar.jpg',
    alt: 'cetak brosur cepat makassar',
    price: 500,
    size: 'A4',
    category: '',
  },
  {
    id: 4,
    name: 'Cetak Brosur Murah Makassar',
    image: '/images/brosur/cetak-brosur-murah-makassar.jpg',
    alt: 'cetak brosur murah makassar',
    price: 300,
    size: 'A5',
    category: '',
  },
  {
    id: 5,
    name: 'Cetak Brosur Terbaik Makassar',
    image: '/images/brosur/cetak-brosur-terbaik-makassar.jpg',
    alt: 'cetak brosur terbaik makassar',
    price: 600,
    size: 'A4',
    category: '',
  },
  {
    id: 6,
    name: 'Jasa Cetak Brosur Terbaik Makassar',
    image: '/images/brosur/jasa-cetak-brosur-terbaik-makassar.jpg',
    alt: 'jasa cetak brosur terbaik makassar',
    price: 600,
    size: 'A4',
    category: '',
  }
]

const faqList = ref([
  {
    id: 1,
    question: 'Berapa lama waktu pengerjaan cetak brosur ?',
    answer: 'Waktu pengerjaan cetak brosur online adalah 1-2 hari kerja untuk semua ukuran. Kami juga menyediakan layanan express untuk kebutuhan mendesak.',
    isOpen: false
  },
  {
    id: 2,
    question: 'Apa saja jenis kertas yang digunakan untuk cetak brosur?',
    answer: 'Kami menggunakan berbagai jenis kertas berkualitas tinggi seperti Art Paper 150gsm, Art Carton 210gsm, dan Matte Paper sesuai kebutuhan desain Anda.',
    isOpen: false
  },
  {
    id: 3,
    question: 'Apakah desain brosur sudah termasuk dalam harga?',
    answer: 'Ya, desain brosur sudah termasuk dalam harga yang kami tawarkan. Tim desainer kami akan membantu membuat desain yang menarik sesuai kebutuhan Anda.',
    isOpen: false
  },
  {
    id: 4,
    question: 'Bagaimana cara memesan cetak brosur online?',
    answer: 'Anda bisa memesan melalui WhatsApp dengan mengirimkan detail ukuran, desain, dan kebutuhan Anda. Tim kami akan memberikan penawaran harga yang kompetitif.',
    isOpen: false
  },
  {
    id: 5,
    question: 'Apakah ada garansi untuk hasil cetak brosur?',
    answer: 'Kami memberikan garansi kualitas untuk hasil cetak brosur. Jika ada masalah dengan hasil cetak, kami akan mengganti dengan yang baru tanpa biaya tambahan.',
    isOpen: false
  }
])

const contactWhatsApp = () => {
  const message = 'Halo! Saya ingin konsultasi tentang cetak brosur murah Makassar. Apakah bisa bantu saya?'
  const whatsappUrl = `https://wa.me/6285159205506?text=${encodeURIComponent(message)}`
  window.open(whatsappUrl, '_blank')
}

const toggleFaq = (id: number) => {
  const faq = faqList.value.find(f => f.id === id)
  if (faq) {
    faq.isOpen = !faq.isOpen
  }
}

const zoomImage = (imageSrc: string, imageName: string) => {
  const modal = document.createElement('div')
  modal.className = 'fixed inset-0 bg-black bg-opacity-0 flex items-center justify-center z-50 px-1 py-4 md:px-2 md:py-4 transition-all duration-300 ease-out'
  modal.innerHTML = `
    <div class="relative transform scale-75 opacity-0 transition-all duration-300 ease-out">
      <img src="${imageSrc}" alt="${imageName}" class="max-w-[98vw] max-h-[90vh] md:max-w-[98vw] md:max-h-[95vh] object-contain rounded-lg">
      <button class="absolute top-2 right-2 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-full p-2 transition-all duration-200 transform hover:scale-110">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
  `
  
  const closeModal = () => {
    const modalContent = modal.querySelector('div')
    if (modalContent) {
      modalContent.style.transform = 'scale(75%)'
      modalContent.style.opacity = '0'
    }
    modal.style.backgroundColor = 'rgba(0, 0, 0, 0)'
    
    setTimeout(() => {
      if (document.body.contains(modal)) {
        document.body.removeChild(modal)
      }
    }, 300)
  }
  
  modal.addEventListener('click', (e) => {
    if (e.target === modal || (e.target as Element)?.closest('button')) {
      closeModal()
    }
  })
  
  document.body.appendChild(modal)
  
  // Trigger animation after DOM update
  setTimeout(() => {
    modal.style.backgroundColor = 'rgba(0, 0, 0, 0.75)'
    const modalContent = modal.querySelector('div')
    if (modalContent) {
      modalContent.style.transform = 'scale(100%)'
      modalContent.style.opacity = '1'
    }
  }, 10)
}
</script>
