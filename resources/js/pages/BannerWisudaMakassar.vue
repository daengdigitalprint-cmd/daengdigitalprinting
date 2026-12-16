<template>
  <StoreLayout>
    <SEO 
      title="Banner Wisuda Makassar Murah & Unik - Template Terbaik"
      description="Banner wisuda Makassar murah dengan desain unik dan berkualitas tinggi. Pilih dari berbagai template menarik untuk wisuda Anda. Harga terjangkau, kualitas premium."
      keywords="banner wisuda makassar, banner wisuda makassar murah, banner makassar unik, banner wisuda, template banner wisuda, jasa banner makassar"
      :structured-data="structuredData"
    />

    <div class="min-h-screen bg-white">
      <div class="container mx-auto px-4 py-8">
        <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
          <a href="/" class="hover:text-red-600">Beranda</a>
          <span class="mx-2">/</span>
          <span class="text-gray-700">Banner Wisuda Makassar</span>
        </nav>

        <div class="text-center mb-12">
          <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
            Banner Wisuda Makassar
          </h1>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Cetak banner wisuda di Makassar untuk foto bersama keluarga dan teman: pilih template tema Netflix,
            Spotify, Upin Ipin dan lainnya, atau minta desain custom dengan nama dan foto wisudawan. Sudah termasuk
            stand banner, cetak dan desain.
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
                <span class="text-blue-600 font-medium">Stant Banner</span>
                <span class="mx-2 text-gray-600">+</span>
                <span class="text-purple-600 font-medium">Cetak Banner</span>
                <span class="mx-2 text-gray-600">+</span>
                <span class="text-orange-600 font-medium">Desain</span>
              </p>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8 mb-12">
          <div v-for="template in templates" :key="template.id" 
               class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="relative">
              <img :src="template.image" :alt="`${template.name} - Banner Wisuda Makassar`" 
                   class="w-full aspect-square object-cover cursor-pointer hover:opacity-90 transition-opacity duration-200"
                   @click="zoomImage(template.image, template.name)">
              <div v-if="template.category" class="absolute top-2 right-2 bg-red-600 text-white px-2 py-1 md:px-3 md:py-1 rounded-full text-xs md:text-sm font-semibold">
                {{ template.category }}
              </div>
            </div>
            
            <div class="p-4 md:p-6">
              <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2">{{ template.name }}</h3>
              <p class="text-sm md:text-base text-gray-600 mb-4">{{ template.description }}</p>
              
              <div class="flex items-center justify-between mb-4">
                <div class="text-lg md:text-2xl font-bold text-green-600">
                  {{ formatPrice(template.price) }}
                </div>
              </div>
              
              
              <button @click="orderTemplate(template)" 
                      class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-1.5 md:py-3 px-3 md:px-6 rounded-lg transition-colors duration-200 flex items-center justify-center text-xs md:text-base">
                <svg class="w-4 h-4 md:w-5 md:h-5 mr-1 md:mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                </svg>
                Pesan Sekarang
              </button>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">
            Mengapa Memilih Banner Wisuda Makassar Kami?
          </h2>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
              <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-900 mb-2">Kualitas Premium</h3>
              <p class="text-gray-600">Menggunakan bahan berkualitas tinggi dan teknologi printing terbaik untuk hasil yang tahan lama.</p>
            </div>
            
            <div class="text-center">
              <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-900 mb-2">Harga Terjangkau</h3>
              <p class="text-gray-600">Menawarkan harga yang kompetitif tanpa mengorbankan kualitas untuk semua kalangan.</p>
            </div>
            
            <div class="text-center">
              <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-900 mb-2">Pengerjaan Cepat</h3>
              <p class="text-gray-600">Sehari jadi, kualitas oke banget! Hasilnya pasti bikin puas dan cocok buat momen spesial lo.</p>
            </div>
          </div>
        </div>

        <section class="mb-12">
          <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Ukuran Banner Wisuda yang Tersedia</h2>
          <p class="text-gray-600 mb-4">
            Ukuran yang paling sering dipesan untuk wisuda di Makassar adalah 60 x 160 cm (berdiri dengan stand banner,
            pas untuk foto setinggi badan) dan 100 x 60 cm (mendatar, cocok untuk dipegang atau dipasang di meja).
            Ukuran lain bisa dibuat sesuai kebutuhan, misalnya untuk photobooth wisuda sekolah atau kampus.
          </p>
          <ul class="list-disc list-inside space-y-1 text-gray-700">
            <li>Isi desain: nama lengkap dan gelar, jurusan, kampus atau sekolah, tanggal wisuda dan foto.</li>
            <li>Template bisa diganti warna dan ditambah ucapan dari keluarga atau teman.</li>
            <li>Bahan flexi dengan warna tajam, ringan dan mudah dibawa ke gedung wisuda.</li>
          </ul>
        </section>

        <section class="mb-12">
          <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Cara Pesan Banner Wisuda di Makassar</h2>
          <ol class="list-decimal list-inside space-y-2 text-gray-700">
            <li>Pilih template di atas atau produk banner wisuda di bawah, lalu klik pesan.</li>
            <li>Kirim nama, gelar, kampus, tanggal wisuda dan foto lewat WhatsApp.</li>
            <li>Periksa contoh desain dari kami dan minta revisi bila perlu.</li>
            <li>Setelah desain disetujui, banner dicetak dan bisa diambil di toko atau dikirim ke alamat Anda.</li>
          </ol>
        </section>

        <LandingExtras
          :products="props.products"
          products-title="Produk Banner Wisuda"
          :faqs="faqs"
          faq-title="Pertanyaan Seputar Banner Wisuda Makassar"
          current="/banner-wisuda-makassar"
        />

        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl p-8 text-white text-center">
          <h2 class="text-3xl font-bold mb-4">Siap Memesan Banner Wisuda Makassar?</h2>
          <p class="text-xl mb-6">Hubungi kami sekarang untuk konsultasi gratis dan dapatkan penawaran terbaik!</p>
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

    </div>
  </StoreLayout>
</template>

<script setup lang="ts">
import { usePage } from '@inertiajs/vue3'
import StoreLayout from '@/layouts/StoreLayout.vue'
import SEO from '@/components/SEO.vue'
import LandingExtras, { type LandingFaq, type LandingProduct } from '@/components/landing/LandingExtras.vue'
import { landingSchema } from '@/lib/landingSchema'
import { computed } from 'vue'

const props = defineProps<{
  products: LandingProduct[]
}>()

const page = usePage()
const appName = computed(() => page.props.name)

const templates = [
  {
    id: 1,
    name: 'Tema Netflix 01',
    description: 'Desain banner dengan tema Netflix yang menarik',
    image: '/images/banner-wisuda/template-1.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 2,
    name: 'Tema Netflix 02',
    description: 'Desain banner dengan tema Netflix yang elegan',
    image: '/images/banner-wisuda/template-2.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 3,
    name: 'Tema Spotify 01',
    description: 'Desain banner dengan tema Spotify yang modern',
    image: '/images/banner-wisuda/template-3.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 4,
    name: 'Tema Spotify 02',
    description: 'Desain banner dengan tema Spotify yang kreatif',
    image: '/images/banner-wisuda/template-4.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 5,
    name: 'Tema Upin Ipin 01',
    description: 'Desain banner dengan tema Upin Ipin yang lucu',
    image: '/images/banner-wisuda/template-5.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 6,
    name: 'Tema Upin Ipin 02',
    description: 'Desain banner dengan tema Upin Ipin yang ceria',
    image: '/images/banner-wisuda/template-6.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 7,
    name: 'Tema Avanger',
    description: 'Desain banner dengan tema Avengers yang heroik',
    image: '/images/banner-wisuda/template-7.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 8,
    name: 'Tema CWK',
    description: 'Desain banner dengan tema CWK yang menarik',
    image: '/images/banner-wisuda/template-8.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 9,
    name: 'Tema KTP',
    description: 'Desain banner dengan tema KTP yang formal',
    image: '/images/banner-wisuda/template-9.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 10,
    name: 'Tema Tolak Angin',
    description: 'Desain banner dengan tema Tolak Angin yang segar',
    image: '/images/banner-wisuda/template-10.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 11,
    name: 'Tema Game',
    description: 'Desain banner dengan tema gaming yang keren',
    image: '/images/banner-wisuda/template-11.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 12,
    name: 'Tema Instagram',
    description: 'Desain banner dengan tema Instagram yang trendy',
    image: '/images/banner-wisuda/template-12.jpg',
    price: 80000,
    size: '100x60 cm',
    category: 'Free Desain',
  },
  {
    id: 13,
    name: 'Desain Custom',
    description: 'Desain sesuai keinginan Anda dengan konsultasi langsung',
    image: '/images/banner-wisuda/template-13.jpg',
    price: 0,
    size: 'Custom',
    category: '',
  }
]

const faqs: LandingFaq[] = [
  {
    q: 'Berapa harga banner wisuda di Makassar?',
    a: 'Template banner wisuda di halaman ini mulai Rp80.000 dan sudah termasuk desain, cetak dan stand banner. Untuk desain custom atau ukuran lain, harga dikonfirmasi lewat WhatsApp.',
  },
  {
    q: 'Berapa lama banner wisuda selesai dicetak?',
    a: 'Umumnya 1 hari kerja setelah desain disetujui. Saat musim wisuda pesanan ramai, jadi sebaiknya pesan 2 sampai 3 hari sebelum hari wisuda.',
  },
  {
    q: 'Data apa saja yang perlu dikirim untuk desain banner wisuda?',
    a: 'Nama lengkap beserta gelar, jurusan, nama kampus atau sekolah, tanggal wisuda, foto wisudawan dan ucapan tambahan jika ada. Kirimkan semuanya lewat WhatsApp.',
  },
  {
    q: 'Apakah bisa memesan desain banner wisuda sendiri?',
    a: 'Bisa. Pilih Desain Custom dan ceritakan konsep yang Anda inginkan, atau kirim file desain sendiri yang siap cetak.',
  },
  {
    q: 'Apakah banner wisuda bisa diantar ke kampus atau rumah?',
    a: 'Banner bisa diambil di toko atau dikirim ke alamat Anda di Makassar dan sekitarnya. Ongkos kirim dikonfirmasi saat pemesanan.',
  },
]

const structuredData = computed(() =>
  landingSchema({
    url: ((page.props as any).ziggy?.location as string) || '',
    name: 'Banner Wisuda Makassar',
    description: 'Cetak banner wisuda di Makassar dengan template unik atau desain custom, sudah termasuk desain, cetak dan stand banner.',
    faqs,
    image: '/images/banner-wisuda/template-1.jpg',
  }),
)

const whatsappNumber = computed(() => (page.props.storeWhatsapp as string | null) || '6285159205506')

const formatPrice = (price: number) => {
  if (price === 0) {
    return 'Konsultasi'
  }
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(price)
}

const orderTemplate = (template: any) => {
  const message = `Halo! Saya tertarik dengan template banner wisuda "${template.name}" dengan harga ${formatPrice(template.price)}. Apakah bisa konsultasi lebih lanjut?`
  const whatsappUrl = `https://wa.me/${whatsappNumber.value}?text=${encodeURIComponent(message)}`
  window.open(whatsappUrl, '_blank')
}

const contactWhatsApp = () => {
  const message = 'Halo! Saya ingin konsultasi tentang banner wisuda Makassar. Apakah bisa bantu saya?'
  const whatsappUrl = `https://wa.me/${whatsappNumber.value}?text=${encodeURIComponent(message)}`
  window.open(whatsappUrl, '_blank')
}

const zoomImage = (imageSrc: string, imageName: string) => {
  const modal = document.createElement('div')
  modal.className = 'fixed inset-0 bg-black/0 flex items-center justify-center z-50 px-1 py-4 md:px-2 md:py-4 transition-all duration-300 ease-out'
  modal.innerHTML = `
    <div class="relative transform scale-75 opacity-0 transition-all duration-300 ease-out">
      <img src="${imageSrc}" alt="${imageName}" class="max-w-[98vw] max-h-[90vh] md:max-w-[98vw] md:max-h-[95vh] object-contain rounded-lg">
      <button class="absolute top-2 right-2 bg-white/20 hover:bg-white/30 text-white rounded-full p-2 transition-all duration-200 transform hover:scale-110">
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
