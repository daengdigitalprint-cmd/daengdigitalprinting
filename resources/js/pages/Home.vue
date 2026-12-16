<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ProductCard from '@/components/ProductCard.vue';
import { alertError } from '@/lib/sweetalert';

import { ArrowRight } from 'lucide-vue-next';
import FlashSaleSection from '@/components/FlashSaleSection.vue';

interface Product {
    id: number;
    name: string;
    slug: string;
    description: string;
    price: number;
    original_price?: number;
    image: string;
    stock: number;
    isLiked?: boolean;
    category: {
        id: number;
        name: string;
    };
}

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string;
    image: string;
}

interface FlashSaleProduct {
    id: number;
    name: string;
    slug?: string;
    originalPrice: number;
    salePrice: number;
    discount: number;
    image: string;
    stockLeft: number | null;
    lowStock: boolean;
    soldOut: boolean;
    endAt: string;
}

interface Slider {
    id: number;
    title: string;
    image?: string;
    srcset?: string | null;
    link?: string | null;
}

interface Banner {
    id: number;
    title: string;
    description?: string;
    image?: string;
    type: 'main' | 'small';
    position: 'left' | 'right';
    button_text?: string;
    button_url?: string;
    badge_text?: string;
    badge_position: 'top-right' | 'top-left';
    gradient_from: string;
    gradient_to: string;
    is_active: boolean;
    sort_order: number;
}

interface Props {
    featuredProducts: Product[];
    additionalProducts: Product[];
    popularCategories: Category[];
    flashSales?: FlashSaleProduct[];
    sliders?: Slider[];
    banners?: Banner[];
    digitalProducts?: Product[];
    storeAddress?: string | null;
}

const props = defineProps<Props>();

const page = usePage();
// Alamat situs yang sedang dipakai, untuk data terstruktur Google
const siteUrl: string = ((page.props as any).ziggy?.url as string | undefined) || (typeof window !== 'undefined' ? window.location.origin : '');
const appName = computed(() => page.props.name);

const serviceLinks = [
    { href: '/banner-wisuda-makassar', label: 'Banner Wisuda Makassar' },
    { href: '/banner-wedding-makassar', label: 'Banner Wedding Makassar' },
    { href: '/cetak-spanduk-online-makassar', label: 'Cetak Spanduk Online Makassar' },
    { href: '/cetak-brosur-murah-makassar', label: 'Cetak Brosur Murah Makassar' },
    { href: '/cetak-stiker-makassar', label: 'Cetak Stiker Makassar' },
    { href: '/cetak-kartu-nama-makassar', label: 'Cetak Kartu Nama Makassar' },
    { href: '/x-banner-makassar', label: 'X-Banner & Roll Up Makassar' },
    { href: '/banner-ulang-tahun-makassar', label: 'Banner Ulang Tahun Makassar' },
];

// Alamat jalan hanya dicantumkan bila sudah diisi (bukan sekadar "Makassar, Sulawesi Selatan").
const streetAddress = computed(() => {
    const address = (props.storeAddress || '').trim();
    return address && !/^makassar,?\s*sulawesi selatan$/i.test(address) ? address : undefined;
});
const storeTelephone = computed(() => {
    const wa = page.props.storeWhatsapp as string | null;
    return wa ? `+${wa}` : undefined;
});

const homeStructuredData = computed(() => [
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Daeng Digital Printing",
        "url": siteUrl,
        "logo": `${siteUrl}/images/logo.png`,
        "description": "Percetakan digital terpercaya di Makassar. Cetak spanduk, banner, brosur, kartu nama, dan berbagai produk cetak berkualitas.",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Makassar",
            "addressRegion": "Sulawesi Selatan",
            "addressCountry": "ID"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "customer service",
            "availableLanguage": "Indonesian"
        },
        "sameAs": []
    },
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Daeng Digital Printing",
        "url": siteUrl,
        "potentialAction": {
            "@type": "SearchAction",
            "target": {
                "@type": "EntryPoint",
                "urlTemplate": `${siteUrl}/products?search={search_term_string}`
            },
            "query-input": "required name=search_term_string"
        }
    },
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "@id": `${siteUrl}/#localbusiness`,
        "name": "Daeng Digital Printing",
        "description": "Percetakan murah di Makassar: cetak spanduk, banner wisuda, banner wedding, brosur, stiker dan media promosi.",
        "image": `${siteUrl}/images/logo.png`,
        "url": siteUrl,
        ...(storeTelephone.value ? { "telephone": storeTelephone.value } : {}),
        "areaServed": { "@type": "City", "name": "Makassar" },
        "address": {
            "@type": "PostalAddress",
            ...(streetAddress.value ? { "streetAddress": streetAddress.value } : {}),
            "addressLocality": "Makassar",
            "addressRegion": "Sulawesi Selatan",
            "addressCountry": "ID"
        },
        "priceRange": "Rp",
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
            "opens": "08:00",
            "closes": "17:00"
        }
    }
]);

// Infinite scroll state
const additionalProducts = ref<Product[]>(props.additionalProducts || []);
const isLoading = ref(false);
const hasMoreProducts = ref(true);
const currentPage = ref(1);
const productsPerPage = 10; // Jumlah produk per halaman

// Load more products function
const loadMoreProducts = async () => {
    if (isLoading.value || !hasMoreProducts.value) return;
    
    isLoading.value = true;
    
    try {
        // Fetch more products from API
        const response = await fetch(`/api/products?page=${currentPage.value + 1}&exclude_featured=true&per_page=${productsPerPage}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
    
        if (data.products && data.products.length > 0) {
            additionalProducts.value.push(...data.products);
            currentPage.value++;
            hasMoreProducts.value = data.has_more !== false && data.products.length === productsPerPage;
        } else {
            hasMoreProducts.value = false;
        }
    } catch (error) {
        console.error('Error loading more products:', error);
        hasMoreProducts.value = false;
        // Show error message to user
        setTimeout(() => {
        alertError('Gagal Memuat', 'Terjadi kesalahan saat memuat produk. Silakan coba lagi.');
        }, 100);
    } finally {
        isLoading.value = false;
    }
};

// Slider state
const currentSlide = ref(0);

// Category slider refs
const categorySliderDesktop = ref<HTMLElement | null>(null);
const categorySliderMobile = ref<HTMLElement | null>(null);

const totalSlides = computed(() => props.sliders?.length || 0);
const SLIDE_DELAY = 5000;
let slideTimer: ReturnType<typeof setTimeout> | null = null;

const goToSlide = (index: number) => {
    if (totalSlides.value === 0) return;
    currentSlide.value = (index + totalSlides.value) % totalSlides.value;
};

const stopAutoSlide = () => {
    if (slideTimer) {
        clearTimeout(slideTimer);
        slideTimer = null;
    }
};

// Satu pengatur waktu saja: berganti tiap 5 detik, dan berhenti selama
// slider disentuh. Tidak berjalan bila pengguna memilih "kurangi animasi".
const startAutoSlide = () => {
    stopAutoSlide();
    if (totalSlides.value < 2) return;
    if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) return;
    slideTimer = setTimeout(() => {
        goToSlide(currentSlide.value + 1);
        startAutoSlide();
    }, SLIDE_DELAY);
};

// Geser dengan jari (seperti slider marketplace)
let touchStartX = 0;
let touchStartY = 0;
const swipeOffset = ref(0);
const isSwiping = ref(false);
let swipeMoved = false;

const onSlideTouchStart = (e: TouchEvent) => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
    swipeOffset.value = 0;
    swipeMoved = false;
    isSwiping.value = true;
    stopAutoSlide();
};

const onSlideTouchMove = (e: TouchEvent) => {
    if (!isSwiping.value) return;
    const dx = e.touches[0].clientX - touchStartX;
    const dy = e.touches[0].clientY - touchStartY;
    // Gerakan yang lebih vertikal adalah menggulir halaman, bukan menggeser slide.
    if (!swipeMoved && Math.abs(dy) > Math.abs(dx)) {
        isSwiping.value = false;
        swipeOffset.value = 0;
        return;
    }
    if (Math.abs(dx) > 6) swipeMoved = true;
    swipeOffset.value = dx;
};

const onSlideTouchEnd = (e: TouchEvent) => {
    const width = (e.currentTarget as HTMLElement)?.offsetWidth || 1;
    if (isSwiping.value && Math.abs(swipeOffset.value) > width * 0.15) {
        goToSlide(currentSlide.value + (swipeOffset.value < 0 ? 1 : -1));
    }
    isSwiping.value = false;
    swipeOffset.value = 0;
    startAutoSlide();
};

// Ketukan setelah menggeser tidak boleh membuka tautan banner.
const onSlideClick = (e: MouseEvent) => {
    if (swipeMoved) {
        e.preventDefault();
        swipeMoved = false;
    }
};

const sliderTransform = computed(() =>
    `translateX(calc(-${currentSlide.value * 100}% + ${swipeOffset.value}px))`,
);



// Infinite scroll setup
const setupInfiniteScroll = () => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && hasMoreProducts.value && !isLoading.value) {
                    loadMoreProducts();
                }
            });
        },
        {
            rootMargin: '200px', // Load when user is 200px away from bottom
            threshold: 0.1
        }
    );

    // Observe the loading indicator
    const observeLoadingIndicator = () => {
        const loadingElements = document.querySelectorAll('.loading-indicator');
        loadingElements.forEach(element => {
            observer.observe(element);
        });
    };

    // Initial observation
    observeLoadingIndicator();

    // Set up a timer to re-observe periodically
    const reObserveTimer = setInterval(observeLoadingIndicator, 1000);

    // Cleanup function
    return () => {
        observer.disconnect();
        clearInterval(reObserveTimer);
    };
};

// Reset infinite scroll state
const resetInfiniteScroll = () => {
    additionalProducts.value = props.additionalProducts || [];
    currentPage.value = 1;
    hasMoreProducts.value = true;
    isLoading.value = false;
};

// Watch for changes in props
watch(() => props.additionalProducts, (newProducts) => {
    if (newProducts) {
        resetInfiniteScroll();
    }
}, { immediate: true });

// Lifecycle hooks
onMounted(() => {
    // Initialize with data from props
    if (props.additionalProducts && props.additionalProducts.length > 0) {
        additionalProducts.value = props.additionalProducts;
        // Check if we need to load more products initially
        if (props.additionalProducts.length < productsPerPage) {
            hasMoreProducts.value = false;
        }
    }
    
    // Setup intersection observer for infinite scroll
    setupInfiniteScroll();
    
    // Start auto-slide if there are multiple slides
    if (totalSlides.value > 1) {
        startAutoSlide();
    }

    // Setup touch scrolling for category sliders
    setupCategoryTouchScrolling();
});

onUnmounted(() => {
    // Cleanup auto-slide
    stopAutoSlide();
});

const handleDotClick = (index: number) => {
    goToSlide(index);
    startAutoSlide();
};

const handleImageError = (event: Event) => {
    const img = event.target as HTMLImageElement;
    img.style.display = 'none';
    // Show fallback content
    const parent = img.parentElement;
    if (parent) {
        parent.innerHTML = `
            <div class="w-full h-full bg-white flex items-center justify-center">
                <div class="text-center text-gray-500">
                    <div class="text-6xl mb-4">🎨</div>
                    <h3 class="text-2xl font-bold">${img.alt || 'Banner'}</h3>
                </div>
            </div>
        `;
    }
};

// Category navigation functions
const scrollCategorySlider = (direction: 'left' | 'right', isMobile: boolean = false) => {
    const slider = isMobile ? categorySliderMobile.value : categorySliderDesktop.value;
    if (!slider) return;
    
    const scrollAmount = 200; // Jumlah scroll dalam pixel
    const currentScroll = slider.scrollLeft;
    const targetScroll = direction === 'left' 
        ? currentScroll - scrollAmount 
        : currentScroll + scrollAmount;
    
    slider.scrollTo({
        left: targetScroll,
        behavior: 'smooth'
    });
};

// Setup touch scrolling for category sliders
const setupCategoryTouchScrolling = () => {
    const sliders = [categorySliderDesktop.value, categorySliderMobile.value];
    
    sliders.forEach(slider => {
        if (!slider) return;
        
        let isDown = false;
        let startX: number;
        let scrollLeft: number;

        slider.addEventListener('mousedown', (e: MouseEvent) => {
            isDown = true;
            slider.style.cursor = 'grabbing';
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.style.cursor = 'grab';
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.style.cursor = 'grab';
        });

        slider.addEventListener('mousemove', (e: MouseEvent) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });

        // Touch events for mobile
        slider.addEventListener('touchstart', (e: TouchEvent) => {
            isDown = true;
            startX = e.touches[0].pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('touchend', () => {
            isDown = false;
        });

        slider.addEventListener('touchmove', (e: TouchEvent) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.touches[0].pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });
    });
};


</script>

<template>
    <StoreLayout>
        <SEO 
            description="Percetakan murah Makassar untuk semua kebutuhan Anda! Cetak spanduk, banner, brosur, dan media promosi lainnya dengan kualitas terbaik dan harga terjangkau. Pesan sekarang, cepat & terpercaya!"
            keywords="cetak spanduk makassar, cetak banner makassar, cetak x banner makassar, banner wisuda makassar, spanduk makassar murah, digital printing makassar"
            :structuredData="homeStructuredData"
        />

        <h1 class="sr-only">Percetakan Murah Makassar - Daeng Digital Printing</h1>
        
        <!-- Desktop Layout -->
        <div class="hidden lg:block">
            <!-- Hero Banner Section - Desktop -->
            <section class="relative overflow-hidden mt-6 mx-auto max-w-7xl px-6">

                
                <div class="grid grid-cols-3 gap-4">
                    <!-- Large Banner - Main Slider -->
                    <div class="col-span-2 bg-white rounded-3xl overflow-hidden relative h-[400px]">
                        
                        <!-- Slider Container -->
                        <div 
                            class="flex transition-transform duration-500 ease-in-out h-full"
                            :style="{ transform: `translateX(-${currentSlide * 100}%)` }"
                        >
                            <div 
                                v-for="(slider, sliderIndex) in sliders" 
                                :key="slider.id"
                                class="w-full flex-shrink-0 h-full relative"
                            >

                                <div class="relative w-full h-full">
                                    <!-- Background Image -->
                                    <div class="w-full h-full relative">
                                        <component
                                            :is="slider.link ? (slider.link.startsWith('/') ? Link : 'a') : 'div'"
                                            v-if="slider.image"
                                            :href="slider.link || undefined"
                                            :tabindex="currentSlide === sliderIndex ? undefined : -1"
                                            class="block w-full h-full"
                                        >
                                        <img 
                                            :srcset="slider.srcset || undefined"
                                            sizes="(min-width: 1024px) 806px, calc(100vw - 2rem)"
                                            :src="slider.image"
                                            :loading="sliderIndex === 0 ? 'eager' : 'lazy'"
                                            :fetchpriority="sliderIndex === 0 ? 'high' : 'auto'"
                                            decoding="async" 
                                            :alt="slider.title" 
                                            class="w-full h-full object-cover"
                                            @error="handleImageError"
                                        />
                                        </component>
                                        <div v-else class="w-full h-full bg-white flex items-center justify-center">
                                            <div class="text-center text-gray-500">
                                                <div class="text-6xl mb-4">🎨</div>
                                                <h3 class="text-2xl font-bold">{{ slider.title }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Navigation Dots -->
                                    <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex items-center gap-1">
                                        <button 
                                            v-for="(slider, index) in sliders" 
                                            :key="slider.id"
                                            type="button"
                                            :aria-label="`Tampilkan promo ${index + 1} dari ${sliders?.length ?? 0}`"
                                            :aria-current="currentSlide === index ? 'true' : undefined"
                                            @click="handleDotClick(index)"
                                            class="group relative flex h-6 min-w-6 items-center justify-center px-1"
                                        >
                                            <div 
                                                v-if="currentSlide === index"
                                                class="w-8 h-2 bg-white rounded-full transition-all duration-300 ease-out"
                                            ></div>
                                            <div 
                                                v-else
                                                class="w-2 h-2 bg-white/50 rounded-full transition-all duration-300 ease-out hover:bg-white/70"
                                            ></div>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Small Banners -->
                    <div class="space-y-4">
                        <!-- Dynamic Small Banner 1 -->
                        <div 
                            v-if="sliders && sliders[1]" 
                            class="rounded-2xl relative overflow-hidden h-[192px]"
                        >
                            <!-- Background Image -->
                            <img 
                                v-if="sliders[1]?.image" 
                                :srcset="sliders[1].srcset || undefined"
                                sizes="400px"
                                :src="sliders[1].image"
                                loading="lazy"
                                decoding="async"
                                :alt="sliders[1]?.title || 'Promo'"
                                class="w-full h-full object-cover"
                                @error="handleImageError"
                            />
                        </div>
                        
                        <!-- Dynamic Small Banner 2 -->
                        <div 
                            v-if="sliders && sliders[2]" 
                            class="rounded-2xl relative overflow-hidden h-[192px]"
                        >
                            <!-- Background Image -->
                            <img 
                                v-if="sliders[2]?.image" 
                                :srcset="sliders[2].srcset || undefined"
                                sizes="400px"
                                :src="sliders[2].image"
                                loading="lazy"
                                decoding="async"
                                :alt="sliders[2]?.title || 'Promo'"
                                class="w-full h-full object-cover"
                                @error="handleImageError"
                            />
                        </div>
                        
                        <!-- Fallback banners if no slider data -->
                        <div v-if="!sliders || !sliders[1]" class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl p-6 text-white relative overflow-hidden h-[192px]">
                            <div class="absolute top-2 right-2 bg-white/20 px-2 py-1 rounded text-xs font-semibold">
                                MERCHANDISE
                            </div>
                            <h4 class="text-xl font-bold mb-3">Custom Gantungan Kunci</h4>
                            <div class="w-16 h-16 bg-white/20 rounded-lg mb-4 flex items-center justify-center">
                                <span class="text-white text-xs">Keychain</span>
                            </div>
                            <button class="bg-white text-purple-600 px-4 py-2 rounded-lg font-semibold hover:bg-purple-50 transition-colors text-sm">
                                Order Sekarang
                            </button>
                        </div>
                        
                        <div v-if="!sliders || !sliders[2]" class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-6 text-white relative overflow-hidden h-[192px]">
                            <div class="absolute top-2 left-2 bg-white/20 px-2 py-1 rounded text-xs font-semibold">
                                PRINT BOOKLET
                            </div>
                            <h4 class="text-xl font-bold mb-3">Cetak Buku / Majalah</h4>
                            <div class="w-16 h-16 bg-white/20 rounded-lg mb-4 flex items-center justify-center">
                                <span class="text-white text-xs">Book</span>
                            </div>
                            <button class="bg-white text-red-600 px-4 py-2 rounded-lg font-semibold hover:bg-red-50 transition-colors text-sm">
                                Order Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </section>



            <!-- Kategori - Desktop -->
            <section class="py-12 bg-gray-50">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-gray-900">Kategori</h2>
                    </div>
                    
                    <!-- Categories Horizontal Row - Desktop -->
                    <div class="relative">
                        <div 
                            ref="categorySliderDesktop"
                            class="flex space-x-2 sm:space-x-3 md:space-x-4 lg:space-x-4 xl:space-x-6 overflow-x-auto scrollbar-hide cursor-grab pr-4" 
                            style="scroll-behavior: smooth; -webkit-overflow-scrolling: touch;"
                        >
                            <Link 
                                v-for="category in popularCategories.slice(0, 6)" 
                                :key="category.id" 
                                :href="`/categories/${category.slug}`"
                                class="flex-shrink-0 group cursor-pointer"
                            >
                                <div class="bg-gray-100 rounded-lg pt-4 pb-6 px-2 w-32 h-20 sm:pt-5 sm:pb-7 sm:px-3 sm:w-40 sm:h-22 md:pt-6 md:pb-8 md:px-4 md:w-48 md:h-26 lg:pt-6 lg:pb-8 lg:px-4 lg:w-52 lg:h-28 xl:w-56 xl:h-30 text-center transition-shadow flex flex-col justify-center">
                                    <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-15 md:h-15 lg:w-16 lg:h-16 xl:w-18 xl:h-18 flex items-center justify-center mx-auto mb-2 sm:mb-2 md:mb-3 lg:mb-3 xl:mb-3 p-1 sm:p-1 md:p-2 lg:p-2 xl:p-2">
                                        <img loading="lazy" decoding="async" 
                                            v-if="category.image" 
                                            :src="category.image" 
                                            alt=""
                                            class="w-full h-full object-cover"
                                            @error="($event.target as HTMLImageElement).src = '/images/placeholder-category.svg'"
                                        />
                                        <div v-else class="w-8 h-8 bg-gray-400 flex items-center justify-center">
                                            <span class="text-white text-sm font-bold">{{ category.name.charAt(0) }}</span>
                                        </div>
                                    </div>
                                    <span class="text-xs sm:text-xs md:text-sm lg:text-sm xl:text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">{{ category.name }}</span>
                                </div>
                            </Link>
                        </div>
                        
                        <!-- Navigation Arrows - Fixed Position -->
                        <div class="absolute left-0 top-1/2 transform -translate-y-1/2 flex items-center">
                            <button 
                                @click="scrollCategorySlider('left', false)"
                                type="button"
                                aria-label="Geser kategori ke kiri"
                                class="w-8 h-8 sm:w-9 sm:h-9 md:w-10 md:h-10 lg:w-10 lg:h-10 xl:w-12 xl:h-12 bg-white rounded-full flex items-center justify-center transition-shadow shadow-sm hover:shadow-md"
                            >
                                <svg class="w-4 h-4 sm:w-4 sm:h-4 md:w-5 md:h-5 lg:w-5 lg:h-5 xl:w-6 xl:h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="absolute right-0 top-1/2 transform -translate-y-1/2 flex items-center">
                            <button 
                                @click="scrollCategorySlider('right', false)"
                                type="button"
                                aria-label="Geser kategori ke kanan"
                                class="w-8 h-8 sm:w-9 sm:h-9 md:w-10 md:h-10 lg:w-10 lg:h-10 xl:w-12 xl:h-12 bg-white rounded-full flex items-center justify-center transition-shadow shadow-sm hover:shadow-md"
                            >
                                <svg class="w-4 h-4 sm:w-4 sm:h-4 md:w-5 md:h-5 lg:w-5 lg:h-5 xl:w-6 xl:h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section - Desktop -->
            <section class="py-8 bg-gray-50">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="grid grid-cols-4 gap-6">
                        <!-- Shipping Feature -->
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900 mb-1">Siap kirim ke seluruh Indonesia</h3>
                                <p class="text-xs text-gray-600">Tersedia pilihan pengiriman</p>
                            </div>
                        </div>

                        <!-- Quality Feature -->
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900 mb-1">Berkualitas</h3>
                                <p class="text-xs text-gray-600">Dicetak dengan mesin berteknologi tinggi</p>
                            </div>
                        </div>

                        <!-- Fast Process Feature -->
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900 mb-1">Proses cepat</h3>
                                <p class="text-xs text-gray-600">Proses produksi 1-2 hari selesai, tergantung jumlah antrian</p>
                            </div>
                        </div>

                        <!-- Online Support Feature -->
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900 mb-1">Online Support</h3>
                                <p class="text-xs text-gray-600">Online support 24 hours a day</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Featured Products Section - Desktop -->
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-3xl font-bold text-gray-900">Featured Product</h3>
                    <Link 
                        href="/products"
                        class="text-red-600 text-lg font-medium hover:text-red-700 transition-colors flex items-center space-x-2"
                    >
                        <span>Show All</span>
                        <ArrowRight class="w-5 h-5" />
                    </Link>
                </div>
                
                <!-- Products Grid - Desktop -->
                <div class="grid grid-cols-5 gap-6">
                    <ProductCard 
                        v-for="product in featuredProducts.slice(0, 5)" 
                        :key="product.id" 
                        :product="product"
                    />
                </div>
            </div>

            <!-- Promotional Banners - Desktop -->
            <div v-if="banners && banners.length > 0" class="max-w-7xl mx-auto px-6 py-3">
                <div class="grid grid-cols-3 gap-4">
                    <!-- Large Banner -->
                    <div 
                        v-for="banner in banners.filter(b => b.type === 'main').slice(0, 1)" 
                        :key="banner.id"
                        class="col-span-2 rounded-3xl overflow-hidden relative"
                    >
                        <div v-if="banner.image" class="w-full h-88">
                            <img loading="lazy" decoding="async" 
                                :src="banner.image" 
                                :alt="banner.title"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        <div v-else class="w-full h-88 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-500 text-sm">No Image</span>
                        </div>
                    </div>
                    
                    <!-- Small Banners -->
                    <div class="space-y-4">
                        <div 
                            v-for="banner in banners.filter(b => b.type === 'small').slice(0, 2)" 
                            :key="banner.id"
                            class="rounded-2xl overflow-hidden"
                        >
                            <div v-if="banner.image" class="w-full h-40">
                                <img loading="lazy" decoding="async" 
                                    :src="banner.image" 
                                    :alt="banner.title"
                                    class="w-full h-full object-cover"
                                />
                            </div>
                            <div v-else class="w-full h-40 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500 text-xs">No Image</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Produk Pilihan Section - Desktop -->
            <div class="max-w-7xl mx-auto px-6 py-12">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-3xl font-bold text-gray-900">Produk Pilihan</h3>
                    <Link 
                        href="/products" 
                        class="text-red-600 text-lg font-medium hover:text-red-700 transition-colors flex items-center space-x-2"
                    >
                        <span>Show All</span>
                        <ArrowRight class="w-5 h-5" />
                    </Link>
                </div>
                
                <!-- Business Products Grid - Desktop -->
                <div class="grid grid-cols-5 gap-6">
                    <ProductCard 
                        v-for="product in additionalProducts.slice(0, 5)" 
                        :key="product.id" 
                        :product="product"
                    />
                </div>
            </div>

            <!-- Flash Sale Section - Desktop -->
            <FlashSaleSection :flashSales="flashSales" />

            <!-- Digital Products Section - Desktop -->
            <div v-if="digitalProducts && digitalProducts.length > 0" class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">Produk Digital</h3>
                    <Link 
                        href="/digital-products" 
                        class="text-red-600 text-lg font-medium hover:text-red-700 transition-colors flex items-center space-x-2"
                    >
                        <span>Lihat Semua</span>
                        <ArrowRight class="w-5 h-5" />
                    </Link>
                </div>
                
                <!-- Digital Products Grid - Desktop -->
                <div class="grid grid-cols-5 gap-6">
                    <div 
                        v-for="product in digitalProducts.slice(0, 5)" 
                        :key="product.id" 
                        class="flex-shrink-0"
                    >
                        <ProductCard :product="product" />
                    </div>
                </div>
            </div>

            <!-- How It Works Section - Desktop -->
            <div class="max-w-7xl mx-auto px-6 py-16">
                <div class="bg-gray-200 rounded-3xl p-12 text-gray-800">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h3 class="text-4xl font-bold mb-4">Rasakan Mudahnya Print Online</h3>
                            <p class="text-xl mb-8 text-gray-600">
                                Ingin order print dimanapun, kapanpun<br>dengan mudah & cepat hanya di {{ appName }}
                            </p>
                            <Link href="/products" class="inline-block bg-gray-800 text-white px-8 py-4 rounded-lg font-semibold hover:bg-gray-900 transition-colors text-lg">
                                Order Sekarang
                            </Link>
                        </div>
                        
                        <!-- Steps -->
                        <div class="flex space-x-8 justify-center">
                            <div class="text-center flex-1 max-w-32">
                                <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mb-3 mx-auto">
                                    <span class="text-2xl text-white">1</span>
                                </div>
                                <p class="text-sm text-gray-700 leading-tight text-center">Tentukan<br>pilihanmu</p>
                            </div>
                            <div class="text-center flex-1 max-w-32">
                                <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mb-3 mx-auto">
                                    <span class="text-2xl text-white">2</span>
                                </div>
                                <p class="text-sm text-gray-700 leading-tight text-center">Sesuaikan dengan<br>kebutuhanmu</p>
                            </div>
                            <div class="text-center flex-1 max-w-32">
                                <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mb-3 mx-auto">
                                    <span class="text-2xl text-white">3</span>
                                </div>
                                <p class="text-sm text-gray-700 leading-tight text-center">Upload<br>desain</p>
                            </div>
                            <div class="text-center flex-1 max-w-32">
                                <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mb-3 mx-auto">
                                    <span class="text-2xl text-white">4</span>
                                </div>
                                <p class="text-sm text-gray-700 leading-tight text-center">Checkout</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Products Section - Desktop -->
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">Produk Lainnya</h3>
                    <Link 
                        href="/products" 
                        class="text-red-600 text-lg font-medium hover:text-red-700 transition-colors flex items-center space-x-2"
                    >
                        <span>Lihat Semua</span>
                        <ArrowRight class="w-5 h-5" />
                    </Link>
                </div>
                
                <!-- Products Grid - Desktop -->
                <div class="grid grid-cols-5 gap-6">
                    <ProductCard 
                        v-for="product in additionalProducts" 
                        :key="product.id" 
                        :product="product"
                        class="product-card"
                    />
                </div>

                <!-- Loading Indicator - Desktop -->
                <div v-if="isLoading" class="mt-8 text-center loading-indicator">
                    <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
                    <p class="mt-4 text-gray-600 text-lg">Memuat produk...</p>
                </div>
                
                <!-- End of products message -->
                <div v-if="!hasMoreProducts && additionalProducts.length > 0" class="mt-8 text-center">
                    <p class="text-gray-500 text-lg">Semua produk telah ditampilkan</p>
                </div>
                
                <!-- Invisible trigger for infinite scroll -->
                <div v-if="hasMoreProducts && !isLoading" class="h-8 loading-indicator"></div>
            </div>



            <!-- Footer - Desktop -->
            <footer class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 mt-16">
                <div class="max-w-7xl mx-auto px-6 py-12">
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
                        <!-- Download App -->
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
                                <li><a href="#" class="text-gray-600 hover:text-gray-800 transition-colors">Produk Pilihan</a></li>
                                <li><a href="#" class="text-gray-600 hover:text-gray-800 transition-colors">Merchandise</a></li>
                            </ul>
                        </div>

                        <!-- Special Services -->
                        <div>
                            <h4 class="text-lg font-semibold mb-4">LAYANAN POPULER</h4>
                            <ul class="space-y-2">
                                <li><Link href="/cetak-spanduk-online-makassar" class="text-gray-600 hover:text-gray-800 transition-colors">Cetak Spanduk Makassar</Link></li>
                                <li><Link href="/banner-wisuda-makassar" class="text-gray-600 hover:text-gray-800 transition-colors">Banner Wisuda Makassar</Link></li>
                                <li><Link href="/cetak-brosur-murah-makassar" class="text-gray-600 hover:text-gray-800 transition-colors">Cetak Brosur Makassar</Link></li>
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
                    
                </div>
            </footer>
        </div>

        <!-- Mobile Layout -->
        <div class="lg:hidden">
        <!-- Hero Banner Slider -->
        <section
            v-if="sliders && sliders.length"
            class="relative mt-4 mx-4"
            aria-roledescription="carousel"
            aria-label="Promo"
        >
            <!-- Rasio kotak mengikuti banner (3000x1442) supaya desain tidak terpotong -->
            <div
                class="relative aspect-[25/12] overflow-hidden rounded-2xl bg-gray-100 shadow-sm touch-pan-y"
                @touchstart.passive="onSlideTouchStart"
                @touchmove.passive="onSlideTouchMove"
                @touchend="onSlideTouchEnd"
                @touchcancel="onSlideTouchEnd"
            >
                <div
                    class="flex h-full"
                    :class="isSwiping ? '' : 'transition-transform duration-500 ease-in-out'"
                    :style="{ transform: sliderTransform }"
                >
                    <div
                        v-for="(slider, sliderIndex) in sliders"
                        :key="slider.id"
                        class="w-full h-full flex-shrink-0"
                        role="group"
                        aria-roledescription="slide"
                        :aria-label="`${sliderIndex + 1} dari ${sliders.length}`"
                        :aria-hidden="currentSlide !== sliderIndex"
                    >
                    <component
                        :is="slider.link ? (slider.link.startsWith('/') ? Link : 'a') : 'div'"
                        :href="slider.link || undefined"
                        class="block w-full h-full"
                        :tabindex="currentSlide === sliderIndex ? undefined : -1"
                        draggable="false"
                        @click="onSlideClick"
                    >
                        <img
                            v-if="slider.image"
                            :srcset="slider.srcset || undefined"
                            sizes="(min-width: 1024px) 806px, calc(100vw - 2rem)"
                            :src="slider.image"
                            :loading="sliderIndex === 0 ? 'eager' : 'lazy'"
                            :fetchpriority="sliderIndex === 0 ? 'high' : 'auto'"
                            decoding="async"
                            :alt="slider.title"
                            draggable="false"
                            class="w-full h-full object-cover select-none"
                        />
                        <div v-else class="w-full h-full bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-600 text-lg">{{ slider.title }}</span>
                        </div>
                    </component>
                    </div>
                </div>

                <!-- Titik navigasi di kiri bawah, tidak menutupi isi banner -->
                <div v-if="sliders.length > 1" class="absolute bottom-1.5 left-2 flex items-center">
                    <button
                        v-for="(slider, index) in sliders"
                        :key="slider.id"
                        type="button"
                        class="flex h-6 min-w-6 items-center justify-center px-1"
                        :aria-label="`Tampilkan promo ${index + 1} dari ${sliders.length}`"
                        :aria-current="currentSlide === index ? 'true' : undefined"
                        @click="handleDotClick(index)"
                    >
                        <span
                            class="block h-1.5 rounded-full shadow-[0_0_2px_rgba(0,0,0,0.5)] transition-all duration-300"
                            :class="currentSlide === index ? 'w-4 bg-white' : 'w-1.5 bg-white/60'"
                        ></span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Popular Categories -->
            <section class="py-4 bg-gray-50">
            <div class="px-4">
                <div class="flex items-center justify-between mb-3">
                        <h2 class="text-lg font-bold text-gray-900">Kategori</h2>
                </div>
                
                    <!-- Categories Horizontal Row - Mobile -->
                    <div class="relative">
                        <div 
                            ref="categorySliderMobile"
                            class="flex space-x-2 sm:space-x-3 overflow-x-auto scrollbar-hide cursor-grab pr-4" 
                            style="scroll-behavior: smooth; -webkit-overflow-scrolling: touch;"
                        >
                            <Link 
                                v-for="category in popularCategories.slice(0, 6)" 
                                :key="category.id" 
                                :href="`/categories/${category.slug}`"
                                class="flex-shrink-0 group cursor-pointer"
                            >
                                <div class="bg-gray-100 rounded-lg pt-3 pb-5 px-2 w-28 h-18 sm:pt-4 sm:pb-6 sm:px-3 sm:w-36 sm:h-22 text-center transition-shadow flex flex-col justify-center">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center mx-auto mb-1 sm:mb-2 p-1">
                                        <img loading="lazy" decoding="async" 
                                            v-if="category.image" 
                                            :src="category.image" 
                                            alt=""
                                            class="w-full h-full object-cover"
                                            @error="($event.target as HTMLImageElement).src = '/images/placeholder-category.svg'"
                                        />
                                        <div v-else class="w-6 h-6 bg-gray-400 flex items-center justify-center">
                                            <span class="text-white text-xs font-bold">{{ category.name.charAt(0) }}</span>
                                        </div>
                                    </div>
                                    <span class="text-xs font-medium text-gray-700 group-hover:text-gray-900 transition-colors">{{ category.name }}</span>
                                </div>
                            </Link>
                        </div>
                        
                        <!-- Navigation Arrows - Fixed Position -->
                        <div class="absolute left-0 top-1/2 transform -translate-y-1/2 flex items-center">
                            <button 
                                @click="scrollCategorySlider('left', true)"
                                type="button"
                                aria-label="Kategori sebelumnya"
                                class="w-6 h-6 sm:w-8 sm:h-8 bg-white rounded-full flex items-center justify-center transition-shadow shadow-sm hover:shadow-md"
                            >
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="absolute right-0 top-1/2 transform -translate-y-1/2 flex items-center">
                            <button 
                                @click="scrollCategorySlider('right', true)"
                                type="button"
                                aria-label="Kategori berikutnya"
                                class="w-6 h-6 sm:w-8 sm:h-8 bg-white rounded-full flex items-center justify-center transition-shadow shadow-sm hover:shadow-md"
                            >
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section - Mobile -->
            <section class="py-4 bg-gray-50">
                <div class="px-4">
                    <div class="grid grid-cols-2 gap-3">
                        <!-- Shipping Feature -->
                        <div class="flex items-center space-x-2 bg-white rounded-lg p-3">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-gray-900 mb-0.5">Siap kirim ke seluruh Indonesia</h3>
                                <p class="text-xs text-gray-600">Tersedia pilihan pengiriman</p>
                            </div>
                        </div>

                        <!-- Quality Feature -->
                        <div class="flex items-center space-x-2 bg-white rounded-lg p-3">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-gray-900 mb-0.5">Berkualitas</h3>
                                <p class="text-xs text-gray-600">Dicetak dengan mesin berteknologi tinggi</p>
                            </div>
                        </div>

                        <!-- Fast Process Feature -->
                        <div class="flex items-center space-x-2 bg-white rounded-lg p-3">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-gray-900 mb-0.5">Proses cepat</h3>
                                <p class="text-xs text-gray-600">Proses produksi 1-2 hari selesai</p>
                            </div>
                        </div>

                        <!-- Online Support Feature -->
                        <div class="flex items-center space-x-2 bg-white rounded-lg p-3">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-gray-900 mb-0.5">Online Support</h3>
                                <p class="text-xs text-gray-600">Online support 24 hours a day</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Flash Sale Section: sebelum Produk Pilihan agar promo terlihat lebih awal -->
        <FlashSaleSection :flashSales="flashSales" />

        <!-- Featured Products Section -->
        <div class="px-4 py-3">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-bold text-gray-900">Produk Pilihan</h3>
                    <Link 
                        href="/products"
                    class="text-red-600 text-sm font-medium hover:text-red-700 transition-colors"
                    >
                        Lihat Semua
                    </Link>
                </div>
                
            <!-- Products Slider -->
            <div class="relative overflow-hidden">
                <div 
                    class="flex space-x-3 overflow-x-auto scrollbar-hide pb-2"
                >
                    <div 
                        v-for="product in featuredProducts" 
                        :key="product.id" 
                        class="flex-shrink-0 w-48"
                    >
                        <ProductCard :product="product" />
                    </div>
                </div>
            </div>
        </div>


        <!-- Digital Products Section -->
        <div v-if="digitalProducts && digitalProducts.length > 0" class="px-4 py-3">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-bold text-gray-900">Produk Digital</h3>
                <Link 
                    href="/digital-products" 
                    class="text-red-600 text-sm font-medium hover:text-red-700 transition-colors"
                >
                    Lihat Semua
                </Link>
            </div>
            
            <!-- Digital Products Slider -->
            <div class="relative overflow-hidden">
                <div 
                    class="flex space-x-3 overflow-x-auto scrollbar-hide pb-2"
                >
                    <div 
                        v-for="product in digitalProducts" 
                        :key="product.id" 
                        class="flex-shrink-0 w-48"
                    >
                        <ProductCard :product="product" />
                    </div>
                </div>
            </div>
        </div>



        <!-- Additional Products Section -->
        <div class="px-4 py-3">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-bold text-gray-900">Produk Lainnya</h3>
                <Link 
                    href="/products" 
                    class="text-red-600 text-sm font-medium hover:text-red-700 transition-colors"
                >
                    Lihat Semua
                </Link>
            </div>
                
            <!-- Products Grid -->
            <div class="grid grid-cols-2 gap-3">
                <ProductCard 
                    v-for="product in additionalProducts" 
                    :key="product.id" 
                    :product="product"
                    class="product-card"
                />
            </div>

            <!-- Loading Indicator -->
            <div v-if="isLoading" class="mt-4 text-center loading-indicator">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="mt-2 text-gray-600">Memuat produk...</p>
            </div>
            
            <!-- End of products message -->
            <div v-if="!hasMoreProducts && additionalProducts.length > 0" class="mt-4 text-center">
                <p class="text-gray-500 text-sm">Semua produk telah ditampilkan</p>
            </div>
            
            <!-- Invisible trigger for infinite scroll -->
            <div v-if="hasMoreProducts && !isLoading" class="h-4 loading-indicator"></div>
        </div>
        </div>

        <!-- Teks layanan untuk pengunjung dan mesin pencari (percetakan murah Makassar) -->
        <section class="container mx-auto px-4 pt-6 pb-24 lg:px-8 lg:pb-12" aria-labelledby="tentang-percetakan">
            <div class="rounded-xl border border-gray-200 bg-white p-5 md:p-8">
                <h2 id="tentang-percetakan" class="mb-3 text-xl font-bold text-gray-900 md:text-2xl">Percetakan Murah di Makassar</h2>
                <p class="mb-3 leading-relaxed text-gray-600">
                    Daeng Digital Printing adalah percetakan digital di Makassar untuk kebutuhan pribadi, acara dan usaha:
                    spanduk, banner, x-banner, brosur, stiker, kalender dan media promosi lainnya. Pesan langsung dari
                    situs ini, bayar online, lalu ambil di toko atau kirim ke alamat Anda di Makassar dan seluruh Indonesia.
                </p>
                <p class="mb-4 leading-relaxed text-gray-600">
                    Butuh banner untuk momen spesial? Kami melayani banner wisuda dengan template siap pakai dan banner
                    wedding untuk backdrop pelaminan, welcome sign dan photobooth, lengkap dengan bantuan desain.
                </p>
                <ul class="flex flex-wrap gap-2">
                    <li v-for="link in serviceLinks" :key="link.href">
                        <Link :href="link.href" class="inline-block rounded-full border border-gray-300 px-4 py-2 text-sm text-gray-700 transition-colors hover:border-red-600 hover:text-red-600">
                            {{ link.label }}
                        </Link>
                    </li>
                </ul>
            </div>
        </section>
    </StoreLayout>
</template>

<style scoped>
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* Smooth scrolling for product slider */
.overflow-x-auto {
    scroll-behavior: smooth;
}

/* Custom scrollbar for webkit browsers */
.overflow-x-auto::-webkit-scrollbar {
    height: 4px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Hide scrollbar for category slider */
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* Ensure horizontal scroll works */
.overflow-x-auto {
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
}

/* Touch-friendly scrolling for mobile */
@media (max-width: 768px) {
    .overflow-x-auto {
        scroll-snap-type: x mandatory;
    }
    
    .flex-shrink-0 {
        scroll-snap-align: start;
    }
}

/* Desktop specific styles */
@media (min-width: 1024px) {
    .product-card {
        transition: transform 0.2s ease-in-out;
    }
    
    .product-card:hover {
        transform: translateY(-4px);
    }
}
</style> 
