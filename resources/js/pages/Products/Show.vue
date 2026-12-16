<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import SEO from '@/components/SEO.vue';
import {
    Star,
    ShoppingCart,
    Minus,
    Plus,
    MapPin,
    Heart,
    Star as StarIcon
} from 'lucide-vue-next';
import { useLike } from '@/composables/useLike';
import { useCart } from '@/composables/useCart';
import { showSuccessMessage, showErrorMessage } from '@/lib/authHelpers';

interface Product {
    id: number;
    name: string;
    slug?: string;
    description: string;
    price: number;
    original_price?: number | null;
    discount?: number;
    flash_sale_ends_at?: string | null;
    made_to_order?: boolean;
    image: string;
    images: string[];
    rating: number;
    reviewCount: number;
    stock: number;
    category: string;
    category_slug?: string | null;
    brand: string;
    weight: string;
    shopee_link?: string;
    seller: {
        name: string;
        location: string;
    };
    productDetails: {
        [key: string]: string;
    };
    specifications: {
        [key: string]: string;
    };
    reviews: Array<{
        id: number;
        user: string;
        rating: number;
        comment: string;
        date: string;
        date_iso?: string;
        images?: string[];
    }>;
}

interface Props {
    product: Product;
    relatedProducts?: Product[];
    isLiked?: boolean;
    whatsappNumber?: string | null;
}

const props = defineProps<Props>();

const isOutOfStock = computed(() => props.product.stock <= 0);
const reviewSummary = computed(() =>
    props.product.reviewCount > 0
        ? `${averageRating.value.toFixed(1).replace('.', ',')} (${props.product.reviewCount} ulasan)`
        : 'Belum ada ulasan'
);
// Bintang dibulatkan ke 0,5 terdekat: 'full' | 'half' | 'empty'
const starState = (i: number) => {
    const r = Math.round(averageRating.value * 2) / 2;
    return i <= r ? 'full' : i - 0.5 === r ? 'half' : 'empty';
};

const { addToCart } = useCart();
const quantity = ref(1);
const isWishlisted = ref(props.isLiked ?? false);
const isLiking = ref(false);
const { toggleLike } = useLike();
const showAllReviews = ref(false);
const activeImageIndex = ref(0);

// Get all images including main image
const allImages = computed(() => {
    const images: string[] = [];
    
    // Add main image if it exists
    if (props.product.image) {
        images.push(props.product.image);
    }
    
    // Add additional images if they exist
    if (props.product.images && props.product.images.length > 0) {
        // Filter out duplicates by comparing URLs
        props.product.images.forEach(image => {
            if (!images.includes(image)) {
                images.push(image);
            }
        });
    }
    
    return images;
});

const setActiveImage = (index: number) => {
    activeImageIndex.value = index;
};

// Swipe functionality for main image
const startX = ref(0);
const currentX = ref(0);
const isDragging = ref(false);

const handleTouchStart = (e: TouchEvent) => {
    startX.value = e.touches[0].clientX;
    isDragging.value = true;
};

const handleTouchMove = (e: TouchEvent) => {
    if (!isDragging.value) return;
    currentX.value = e.touches[0].clientX;
};

const handleTouchEnd = () => {
    if (!isDragging.value) return;
    
    const diff = startX.value - currentX.value;
    const threshold = 50; // Minimum swipe distance
    
    if (Math.abs(diff) > threshold) {
        if (diff > 0 && activeImageIndex.value < allImages.value.length - 1) {
            // Swipe left - next image
            activeImageIndex.value++;
        } else if (diff < 0 && activeImageIndex.value > 0) {
            // Swipe right - previous image
            activeImageIndex.value--;
        }
    }
    
    isDragging.value = false;
};



const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const discountPercentage = computed(() => {
    if (props.product.original_price && props.product.price < props.product.original_price) {
        return Math.round(((props.product.original_price - props.product.price) / props.product.original_price) * 100);
    }
    return 0;
});

const incrementQuantity = () => {
    if (quantity.value < props.product.stock) {
        quantity.value++;
    }
};

// Jumlah bisa diketik langsung (pesanan cetak sering puluhan/ratusan)
const setQuantity = (raw: string | number) => {
    const n = Math.floor(Number(raw));
    const max = Math.max(1, props.product.stock);
    quantity.value = Number.isFinite(n) ? Math.min(max, Math.max(1, n)) : 1;
};
const onQuantityInput = (e: Event) => {
    const el = e.target as HTMLInputElement;
    if (el.value === '') return; // biarkan kosong sementara saat mengetik
    setQuantity(el.value);
    el.value = String(quantity.value);
};
const onQuantityBlur = (e: Event) => {
    const el = e.target as HTMLInputElement;
    setQuantity(el.value || 1);
    el.value = String(quantity.value);
};

// Label stok: angka besar tidak berarti bagi pembeli produk cetak
const stockLabel = computed(() => {
    if (props.product.made_to_order) return 'Siap cetak sesuai pesanan';
    if (isOutOfStock.value) return 'Stok habis';
    if (props.product.stock <= 20) return `Sisa ${props.product.stock}`;
    return 'Tersedia';
});

const flashSaleEndsLabel = computed(() =>
    props.product.flash_sale_ends_at
        ? new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Makassar' }).format(new Date(props.product.flash_sale_ends_at)) + ' WITA'
        : null,
);

// Bar beli di bawah layar HP muncul saat tombol beli utama tidak terlihat
const mobileActions = ref<HTMLElement | null>(null);
const showStickyBuy = ref(false);
let actionsObserver: IntersectionObserver | undefined;
onMounted(() => {
    if (!mobileActions.value || typeof IntersectionObserver === 'undefined') return;
    actionsObserver = new IntersectionObserver(([entry]) => {
        showStickyBuy.value = !entry.isIntersecting;
    }, { rootMargin: '0px 0px -64px 0px' });
    actionsObserver.observe(mobileActions.value);
});
onBeforeUnmount(() => actionsObserver?.disconnect());

// Deskripsi di HP: tampilkan beberapa baris dulu
const descriptionExpanded = ref(false);
const descriptionIsLong = computed(() => (props.product.description || '').length > 220);

const decrementQuantity = () => {
    if (quantity.value > 1) {
        quantity.value--;
    }
};

// Umpan balik singkat di tombol, pengganti popup "Berhasil!" yang memotong
// alur belanja. Badge keranjang di header juga ikut bertambah.
const justAdded = ref(false);
let justAddedTimer: ReturnType<typeof setTimeout> | undefined;

const addToCartHandler = async () => {
    if (isOutOfStock.value) return;
    try {
        const result = await addToCart(props.product.id, quantity.value);

        if (result.success) {
            justAdded.value = true;
            clearTimeout(justAddedTimer);
            justAddedTimer = setTimeout(() => { justAdded.value = false; }, 2000);
        } else {
            showErrorMessage('Gagal', result.message || 'Gagal menambahkan produk ke keranjang');
        }
    } catch {
        showErrorMessage('Error', 'Terjadi kesalahan saat menambahkan produk ke keranjang');
    }
};

const buyNow = async () => {
    if (isOutOfStock.value) return;
    try {
        const result = await addToCart(props.product.id, quantity.value);
        
        if (result.success) {
            // Langsung ke keranjang, tanpa popup dan jeda 2 detik
            router.visit('/cart');
        } else {
            showErrorMessage('Gagal', result.message || 'Gagal menambahkan produk ke keranjang');
        }
    } catch {
        showErrorMessage('Error', 'Terjadi kesalahan saat menambahkan produk ke keranjang');
    }
};

// Hanya dipanggil bila nomor toko sudah diisi (tombol disembunyikan bila belum)
const checkoutViaWhatsApp = () => {
    if (!props.whatsappNumber) return;
    {
        const message = `Halo! Saya ingin membeli produk ini:

*${props.product.name}*
Harga: ${formatPrice(props.product.price)}
Jumlah: ${quantity.value}
Total: ${formatPrice(props.product.price * quantity.value)}

Link produk: ${window.location.href}

Mohon informasi lebih lanjut untuk proses pembayaran. Terima kasih!`;

        const whatsappUrl = `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(message)}`;
        window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
    }
};

const openShopeeLink = () => {
    if (props.product.shopee_link) {
        window.open(props.product.shopee_link, '_blank', 'noopener,noreferrer');
    }
};

// Simpan ke favorit akun (bukan hanya tampilan lokal)
const toggleWishlist = async () => {
    if (isLiking.value) return;
    isLiking.value = true;
    const result = await toggleLike(props.product.id);
    if (result.success) {
        isWishlisted.value = !isWishlisted.value;
    }
    isLiking.value = false;
};

const shareProduct = async () => {
    try {
        if (navigator.share) {
            await navigator.share({
                title: props.product.name,
                text: `Lihat produk ini: ${props.product.name}`,
                url: window.location.href
            });
        } else {
            await navigator.clipboard.writeText(window.location.href);
            showSuccessMessage('Berhasil', 'Link produk berhasil disalin!');
        }
    } catch (error: any) {
        // Pengguna menutup menu bagikan: tidak ada yang disalin, jangan beri pesan
        if (error?.name === 'AbortError') return;
        try {
            const textArea = document.createElement('textarea');
            textArea.value = window.location.href;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            showSuccessMessage('Berhasil', 'Link produk berhasil disalin!');
        } catch (fallbackError) {
            console.error('Fallback copy also failed:', fallbackError);
            showErrorMessage('Error', 'Gagal menyalin link produk');
        }
    }
};

// Kembali ke halaman sebelumnya di toko ini; bila dibuka langsung, ke daftar produk
const goBack = () => {
    let sameOrigin = false;
    try {
        sameOrigin = !!document.referrer && new URL(document.referrer).origin === window.location.origin;
    } catch {
        sameOrigin = false;
    }
    if (sameOrigin && window.history.length > 1) {
        window.history.back();
    } else {
        router.visit('/products');
    }
};

// Tombol "Tambah" di produk terkait: umpan balik singkat per produk
const addedRelatedId = ref<number | null>(null);
const addingRelatedId = ref<number | null>(null);
let addedRelatedTimer: ReturnType<typeof setTimeout> | undefined;
const addRelatedToCart = async (productId: number) => {
    if (addingRelatedId.value) return;
    addingRelatedId.value = productId;
    try {
        const result = await addToCart(productId, 1);
        if (result.success) {
            addedRelatedId.value = productId;
            clearTimeout(addedRelatedTimer);
            addedRelatedTimer = setTimeout(() => { addedRelatedId.value = null; }, 2000);
        } else {
            showErrorMessage('Gagal', result.message || 'Gagal menambahkan produk ke keranjang');
        }
    } catch {
        showErrorMessage('Error', 'Terjadi kesalahan saat menambahkan produk ke keranjang');
    } finally {
        addingRelatedId.value = null;
    }
};

const displayedReviews = computed(() => {
    return showAllReviews.value 
        ? props.product.reviews 
        : props.product.reviews.slice(0, 3);
});

const averageRating = computed(() => {
    return props.product.rating || 0;
});

// JSON-LD Schema Markup for SEO
const page = usePage();
const siteOrigin = computed(() => {
    try {
        return new URL((page.props as any).ziggy?.location).origin;
    } catch {
        return 'https://daengdigitalprinting.com';
    }
});
const productUrl = computed(() => `${siteOrigin.value}/products/${props.product.slug}`);
const plainDescription = computed(() =>
    (props.product.description || '').replace(/<[^>]*>/g, ' ').replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').trim(),
);

const jsonLd = computed(() => {
    // allImages sudah tanpa duplikat (gambar utama juga ada di daftar images)
    const images = allImages.value;
    const schema: any = {
        '@context': 'https://schema.org',
        '@type': 'Product',
        'name': props.product.name,
        'description': plainDescription.value.substring(0, 500),
        'image': images,
        'sku': `DDP-${props.product.id}`,
        'brand': {
            '@type': 'Brand',
            'name': props.product.brand || 'Daeng Digital Printing'
        },
        'offers': {
            '@type': 'Offer',
            'url': productUrl.value,
            'priceCurrency': 'IDR',
            'price': props.product.price,
            'itemCondition': 'https://schema.org/NewCondition',
            'availability': props.product.stock > 0
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
            'seller': {
                '@type': 'Organization',
                'name': 'Daeng Digital Printing'
            }
        }
    };

    if (averageRating.value > 0 && props.product.reviewCount > 0) {
        schema.aggregateRating = {
            '@type': 'AggregateRating',
            'ratingValue': averageRating.value.toFixed(1),
            'reviewCount': props.product.reviewCount,
            'bestRating': '5',
            'worstRating': '1'
        };
    }

    if (props.product.reviews && props.product.reviews.length > 0) {
        schema.review = props.product.reviews.slice(0, 5).map((r: any) => ({
            '@type': 'Review',
            'author': { '@type': 'Person', 'name': r.user },
            'reviewRating': {
                '@type': 'Rating',
                'ratingValue': r.rating,
                'bestRating': '5'
            },
            'reviewBody': r.comment,
            // Format ISO 8601 (YYYY-MM-DD) sesuai syarat schema.org
            'datePublished': r.date_iso || undefined
        }));
    }

    const breadcrumb: any[] = [
        { '@type': 'ListItem', 'position': 1, 'name': 'Beranda', 'item': `${siteOrigin.value}/` },
        { '@type': 'ListItem', 'position': 2, 'name': 'Produk', 'item': `${siteOrigin.value}/products` },
    ];
    if (props.product.category_slug) {
        breadcrumb.push({
            '@type': 'ListItem',
            'position': 3,
            'name': props.product.category,
            'item': `${siteOrigin.value}/categories/${props.product.category_slug}`
        });
    }
    breadcrumb.push({
        '@type': 'ListItem',
        'position': breadcrumb.length + 1,
        'name': props.product.name,
        'item': productUrl.value
    });

    return [schema, {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        'itemListElement': breadcrumb
    }];
});
</script>

<template>
    <StoreLayout>
        <SEO 
            :title="product.name"
            :description="plainDescription"
            :image="product.image"
            :url="productUrl"
            type="product"
            :price="product.price"
            :structuredData="jsonLd"
        />

        <!-- Mobile Layout -->
        <div class="lg:hidden bg-white">
            <!-- Header -->
            <div class="sticky top-0 z-40 bg-white border-b border-gray-200">
                <div class="flex items-center justify-between px-3 py-2">
                    <button
                        type="button"
                        @click="goBack"
                        aria-label="Kembali"
                        class="w-10 h-10 bg-white rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-gray-600">
                            <path d="m12 19-7-7 7-7"></path>
                            <path d="M19 12H5"></path>
                        </svg>
                    </button>
                    <div class="flex items-center space-x-2">
                        <button
                            @click="toggleWishlist"
                            :disabled="isLiking"
                            :aria-label="isWishlisted ? 'Hapus dari favorit' : 'Tambahkan ke favorit'"
                            :aria-pressed="isWishlisted"
                            class="w-10 h-10 bg-white rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5" :class="isWishlisted ? 'text-red-500 fill-current' : 'text-gray-600'">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="shareProduct"
                            aria-label="Bagikan produk"
                            class="w-10 h-10 bg-white rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 text-gray-600">
                                <circle cx="18" cy="5" r="3"></circle>
                                <circle cx="6" cy="12" r="3"></circle>
                                <circle cx="18" cy="19" r="3"></circle>
                                <line x1="8.59" x2="15.42" y1="13.51" y2="17.49"></line>
                                <line x1="15.41" x2="8.59" y1="6.51" y2="10.49"></line>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Images -->
            <div class="relative">
                <!-- Main Image -->
                <div class="aspect-square">
                    <img fetchpriority="high" decoding="async"
                        :src="allImages[activeImageIndex]"
                        :alt="product.name"
                        class="w-full h-full object-cover"
                        @touchstart="handleTouchStart"
                        @touchmove="handleTouchMove"
                        @touchend="handleTouchEnd"
                    />
                </div>
                
                <!-- Thumbnail Images -->
                <div v-if="allImages.length > 1" class="px-3 py-2 bg-white border-t border-gray-200">
                    <div class="flex space-x-2 overflow-x-auto no-scrollbar" role="group" aria-label="Pilih gambar">
                        <button
                            v-for="(image, index) in allImages"
                            :key="index"
                            type="button"
                            @click="setActiveImage(index)"
                            :aria-label="`Gambar ${index + 1} dari ${allImages.length}`"
                            :aria-pressed="index === activeImageIndex"
                            class="flex-shrink-0 w-16 h-16 border-2 rounded-lg overflow-hidden transition-all duration-200"
                            :class="index === activeImageIndex ? 'border-red-600' : 'border-gray-200'"
                        >
                            <img loading="lazy" decoding="async"
                                :src="image"
                                alt=""
                                class="w-full h-full object-cover"
                            />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="px-3 py-4 space-y-4">
                <!-- Price and Discount -->
                <div class="flex items-center space-x-2">
                    <span class="text-2xl font-bold text-red-600">
                        {{ formatPrice(product.price) }}
                    </span>
                    <span v-if="discountPercentage > 0" class="text-lg text-gray-400 line-through">
                        {{ formatPrice(product.original_price!) }}
                    </span>
                    <span v-if="discountPercentage > 0" class="bg-red-600 text-white text-xs px-2 py-1 rounded-full font-bold">
                        -{{ discountPercentage }}%
                    </span>
                </div>

                <!-- Flash sale yang sedang berjalan -->
                <p v-if="flashSaleEndsLabel" class="inline-flex items-center gap-1.5 rounded-md bg-gradient-to-r from-red-600 to-orange-500 px-2.5 py-1 text-xs font-semibold text-white">
                    ⚡ Harga Flash Sale, berlaku s/d {{ flashSaleEndsLabel }}
                </p>

                <!-- Product Name -->
                <h1 class="text-lg font-bold text-gray-900">{{ product.name }}</h1>

                <!-- Rating -->
                <div class="flex items-center space-x-2">
                    <div v-if="product.reviewCount > 0" class="flex items-center space-x-0.5" aria-hidden="true">
                        <span v-for="i in 5" :key="i" class="relative w-4 h-4">
                            <StarIcon class="absolute inset-0 w-4 h-4 text-gray-300" />
                            <span v-if="starState(i) !== 'empty'" class="absolute inset-0 overflow-hidden" :class="starState(i) === 'half' ? 'w-1/2' : 'w-full'">
                                <StarIcon class="w-4 h-4 text-yellow-400 fill-current" />
                            </span>
                        </span>
                    </div>
                    <span class="text-sm text-gray-600">{{ reviewSummary }}</span>
                </div>

                <!-- Stock Status -->
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Stok:</span>
                    <span class="text-sm font-medium" :class="(product.made_to_order || product.stock > 20) ? 'text-green-600' : 'text-red-600'">
                        {{ stockLabel }}
                    </span>
                </div>

                <!-- Quantity Selector -->
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-900">Jumlah:</span>
                    <div class="flex items-center space-x-2">
                        <button
                            type="button"
                            @click="decrementQuantity"
                            :disabled="quantity <= 1 || isOutOfStock"
                            aria-label="Kurangi jumlah"
                            class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <Minus class="w-4 h-4" />
                        </button>
                        <input
                            type="number"
                            inputmode="numeric"
                            min="1"
                            :max="Math.max(1, product.stock)"
                            :value="quantity"
                            :disabled="isOutOfStock"
                            aria-label="Jumlah"
                            class="w-16 text-center font-medium border border-gray-300 rounded h-10 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none focus:outline-none focus:ring-2 focus:ring-red-500"
                            @input="onQuantityInput"
                            @blur="onQuantityBlur"
                        />
                        <button
                            type="button"
                            @click="incrementQuantity"
                            :disabled="quantity >= product.stock"
                            aria-label="Tambah jumlah"
                            class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <Plus class="w-4 h-4" />
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <!-- Main Action Buttons Row -->
                    <div ref="mobileActions" class="grid grid-cols-2 gap-3">
                        <button
                            type="button"
                            @click="addToCartHandler"
                            :disabled="isOutOfStock"
                            class="border-2 border-red-600 text-red-700 bg-white py-3 px-4 rounded-lg font-semibold hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center space-x-2"
                        >
                            <ShoppingCart class="w-5 h-5" />
                            <span>{{ justAdded ? '✓ Ditambahkan' : 'Tambah' }}</span>
                        </button>
                        <button
                            type="button"
                            @click="buyNow"
                            :disabled="isOutOfStock"
                            class="bg-red-700 text-white py-3 px-4 rounded-lg font-semibold hover:bg-red-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                        >
                            {{ isOutOfStock ? 'Stok Habis' : 'Beli Sekarang' }}
                        </button>
                    </div>
                    
                    <!-- Social Media Buttons Section -->
                    <div v-if="whatsappNumber || product.shopee_link" class="space-y-2">
                        <p class="text-sm text-gray-600 font-medium">Atau beli melalui:</p>
                        <div class="flex justify-start space-x-4">
                        <!-- Circular WhatsApp Button -->
                        <button
                            v-if="whatsappNumber"
                            type="button"
                            aria-label="Beli via WhatsApp"
                            @click="checkoutViaWhatsApp"
                            class="w-12 h-12 bg-green-500 text-white rounded-full font-semibold hover:bg-green-600 transition-colors flex items-center justify-center"
                            title="Beli via WhatsApp"
                        >
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                        </button>
                        <!-- Circular Shopee Button -->
                        <button
                            v-if="product.shopee_link"
                            type="button"
                            aria-label="Lihat di Shopee"
                            @click="openShopeeLink"
                            class="w-12 h-12 bg-orange-500 text-white rounded-full font-semibold hover:bg-orange-600 transition-colors flex items-center justify-center p-2"
                            title="Lihat di Shopee"
                        >
                            <img loading="lazy" decoding="async" 
                                src="/shopee.png" 
                                alt="" 
                                class="w-8 h-8 object-contain"
                            />
                        </button>
                        </div>
                    </div>
                </div>

                <!-- Seller Info -->
                <div class="bg-gray-50 rounded-lg p-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <span class="text-green-600 font-bold text-sm">{{ product.seller.name.charAt(0) }}</span>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-900">{{ product.seller.name }}</h3>
                            <div class="flex items-center space-x-2 text-xs text-gray-600">
                                <MapPin class="w-3 h-3 text-gray-400" />
                                <span>{{ product.seller.location }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="border-t border-gray-200">
                <div class="px-3 py-4">
                    <h2 class="text-lg font-bold text-gray-900 mb-2">Detail Produk</h2>
                    <div class="bg-gray-50 rounded-xl p-4 text-sm">
                        <div
                            id="product-description-mobile"
                            class="text-gray-700 whitespace-pre-line"
                            :class="descriptionIsLong && !descriptionExpanded ? 'line-clamp-5' : ''"
                        >{{ product.description }}</div>
                        <button
                            v-if="descriptionIsLong"
                            type="button"
                            class="mt-2 text-sm font-semibold text-red-600"
                            :aria-expanded="descriptionExpanded"
                            aria-controls="product-description-mobile"
                            @click="descriptionExpanded = !descriptionExpanded"
                        >{{ descriptionExpanded ? 'Tutup' : 'Selengkapnya' }}</button>
                    </div>
                </div>
            </div>



            <!-- Reviews -->
            <div class="border-t border-gray-200">
                <div class="px-3 py-4">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-900">Ulasan ({{ product.reviewCount }})</h2>
                    </div>
                    
                    <!-- No Reviews Message -->
                    <div v-if="product.reviews.length === 0" class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <StarIcon class="w-8 h-8 text-gray-400" />
                        </div>
                        <p class="text-gray-500 text-sm">Belum ada ulasan untuk produk ini</p>
                        <p class="text-gray-400 text-xs mt-1">Jadilah yang pertama memberikan ulasan!</p>
                    </div>
                    
                    <!-- Reviews List -->
                    <div v-else class="space-y-4">
                        <div
                            v-for="review in displayedReviews"
                            :key="review.id"
                            class="border-b border-gray-100 pb-4 last:border-b-0"
                        >
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                    <span class="text-gray-600 text-xs font-medium">{{ review.user.charAt(0) }}</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <span class="font-medium text-sm">{{ review.user }}</span>
                                        <div class="flex items-center space-x-1">
                                            <StarIcon
                                                v-for="i in 5"
                                                :key="i"
                                                class="w-3 h-3"
                                                :class="i <= review.rating ? 'text-yellow-400 fill-current' : 'text-gray-300'"
                                            />
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-700 mb-2">{{ review.comment }}</p>
                                    <span class="text-xs text-gray-500">{{ review.date }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Show More/Less Button -->
                        <div v-if="product.reviews.length > 3" class="pt-2">
                            <button
                                @click="showAllReviews = !showAllReviews"
                                class="w-full text-center py-3 px-4 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors"
                            >
                                {{ showAllReviews ? 'Sembunyikan Ulasan' : `Lihat ${product.reviews.length - 3} Ulasan Lainnya` }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <div class="border-t border-gray-200">
                <div class="px-3 py-4">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-900">Produk Lainnya</h2>
                        <Link
                            href="/products"
                            class="text-red-600 text-sm font-medium hover:text-red-700 transition-colors"
                        >
                            Lihat Semua
                        </Link>
                    </div>
                    <div class="overflow-x-auto -mx-2">
                        <div class="flex space-x-4 px-2 pb-2 snap-x snap-mandatory">
                            <div
                                v-for="relatedProduct in relatedProducts"
                                :key="relatedProduct.id"
                                class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-shadow flex-shrink-0 w-48 snap-start"
                            >
                                <Link :href="`/products/${relatedProduct.slug || relatedProduct.id}`" class="block">
                                    <div class="relative aspect-square">
                                        <img
                                            :src="relatedProduct.image"
                                            :alt="relatedProduct.name"
                                            class="w-full h-full object-cover"
                                            loading="lazy"
                                        />
                                        <div v-if="relatedProduct.discount" class="absolute top-2 left-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded font-bold">
                                            -{{ relatedProduct.discount }}%
                                        </div>
                                    </div>
                                </Link>
                                <div class="p-2">
                                    <Link :href="`/products/${relatedProduct.slug || relatedProduct.id}`" class="block">
                                        <h3 class="font-medium text-gray-900 text-xs mb-1 line-clamp-2 hover:text-red-600 transition-colors">
                                            {{ relatedProduct.name }}
                                        </h3>
                                    </Link>
                                    <div class="flex items-center space-x-1 mb-2">
                                        <span v-if="relatedProduct.original_price && relatedProduct.original_price > relatedProduct.price" class="text-gray-400 line-through text-xs">
                                            {{ formatPrice(relatedProduct.original_price) }}
                                        </span>
                                        <span class="text-red-600 font-bold text-xs">
                                            {{ formatPrice(relatedProduct.price) }}
                                        </span>
                                    </div>
                                                                         <button
                                    type="button"
                                    :disabled="relatedProduct.stock <= 0 || addingRelatedId === relatedProduct.id"
                                    :aria-label="`Tambah ${relatedProduct.name} ke keranjang`"
                                    class="w-full bg-red-600 text-white py-2 px-2 rounded text-sm font-medium hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                    @click="addRelatedToCart(relatedProduct.id)"
                                >
                                    {{ relatedProduct.stock <= 0 ? 'Stok habis' : addedRelatedId === relatedProduct.id ? '✓ Ditambahkan' : 'Tambah' }}
                                </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Desktop Layout -->
        <!-- Bar beli menempel di atas menu bawah HP -->
        <Transition
            enter-active-class="transition duration-200"
            enter-from-class="translate-y-full opacity-0"
            leave-active-class="transition duration-150"
            leave-to-class="translate-y-full opacity-0"
        >
            <div
                v-if="showStickyBuy"
                class="lg:hidden fixed inset-x-0 z-40 max-w-md mx-auto bottom-[calc(3.5rem+env(safe-area-inset-bottom))] bg-white border-t border-gray-200 px-3 py-2 flex items-center gap-2 shadow-[0_-4px_12px_rgba(0,0,0,0.06)]"
            >
                <div class="min-w-0 flex-1">
                    <p class="text-base font-bold text-red-600 leading-tight">{{ formatPrice(product.price) }}</p>
                    <p class="text-xs text-gray-500">Jumlah: {{ quantity }}</p>
                </div>
                <button
                    type="button"
                    :disabled="isOutOfStock"
                    aria-label="Tambah ke keranjang"
                    class="h-11 px-3 rounded-lg border-2 border-red-600 text-red-700 font-semibold disabled:opacity-50 flex items-center gap-1"
                    @click="addToCartHandler"
                >
                    <ShoppingCart class="w-5 h-5" aria-hidden="true" />
                    <span class="text-sm">{{ justAdded ? '✓' : 'Tambah' }}</span>
                </button>
                <button
                    type="button"
                    :disabled="isOutOfStock"
                    class="h-11 px-4 rounded-lg bg-red-700 text-white font-semibold text-sm disabled:opacity-50"
                    @click="buyNow"
                >{{ isOutOfStock ? 'Stok Habis' : 'Beli Sekarang' }}</button>
            </div>
        </Transition>

        <div class="hidden lg:block bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <!-- Breadcrumb -->
                <div class="mb-8">
                    <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-sm text-gray-600">
                        <Link href="/" class="hover:text-red-600 transition-colors">Beranda</Link>
                        <span aria-hidden="true">/</span>
                        <Link href="/products" class="hover:text-red-600 transition-colors">Produk</Link>
                        <template v-if="product.category_slug">
                            <span aria-hidden="true">/</span>
                            <Link :href="`/categories/${product.category_slug}`" class="hover:text-red-600 transition-colors">{{ product.category }}</Link>
                        </template>
                        <span aria-hidden="true">/</span>
                        <span class="text-gray-900 truncate" aria-current="page">{{ product.name }}</span>
                    </nav>
                </div>

                <!-- Product Details -->
                <div class="grid grid-cols-2 gap-12">
                    <!-- Product Images -->
                    <div class="space-y-4">
                        <!-- Main Image -->
                        <div class="aspect-square bg-white rounded-xl overflow-hidden">
                            <img fetchpriority="high" decoding="async"
                                :src="allImages[activeImageIndex]"
                                :alt="product.name"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        
                        <!-- Thumbnail Images -->
                        <div v-if="allImages.length > 1" class="grid grid-cols-4 gap-4">
                            <button
                                v-for="(image, index) in allImages"
                                :key="index"
                                type="button"
                                @click="setActiveImage(index)"
                                :aria-label="`Gambar ${index + 1} dari ${allImages.length}`"
                                :aria-pressed="activeImageIndex === index"
                                class="aspect-square bg-white rounded-lg overflow-hidden border-2 transition-all"
                                :class="activeImageIndex === index ? 'border-red-500' : 'border-gray-200 hover:border-gray-300'"
                            >
                                <img loading="lazy" decoding="async"
                                    :src="image"
                                    alt=""
                                    class="w-full h-full object-cover"
                                />
                            </button>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="space-y-6">
                        <!-- Product Title & Rating -->
                        <div>
                            <!-- Satu <h1> per halaman ada di layout HP; di desktop judul memakai role heading agar pembaca layar tetap mengenalinya. -->
                            <div class="flex items-start justify-between gap-4 mb-2">
                                <p role="heading" aria-level="1" class="text-3xl font-bold text-gray-900">{{ product.name }}</p>
                                <button
                                    type="button"
                                    @click="toggleWishlist"
                                    :disabled="isLiking"
                                    :aria-pressed="isWishlisted"
                                    class="flex-shrink-0 inline-flex items-center gap-2 px-4 h-10 rounded-xl border text-sm font-semibold transition-colors disabled:opacity-60"
                                    :class="isWishlisted ? 'border-red-200 bg-red-50 text-red-700' : 'border-gray-200 text-gray-700 hover:bg-gray-50'"
                                >
                                    <Heart class="w-4 h-4" :class="isWishlisted ? 'fill-current text-red-500' : ''" />
                                    {{ isWishlisted ? 'Difavoritkan' : 'Favoritkan' }}
                                </button>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div v-if="product.reviewCount > 0" class="flex items-center space-x-0.5" aria-hidden="true">
                                    <span v-for="i in 5" :key="i" class="relative w-5 h-5">
                                        <Star class="absolute inset-0 w-5 h-5 text-gray-300" />
                                        <span v-if="starState(i) !== 'empty'" class="absolute inset-0 overflow-hidden" :class="starState(i) === 'half' ? 'w-1/2' : 'w-full'">
                                            <Star class="w-5 h-5 text-yellow-400 fill-current" />
                                        </span>
                                    </span>
                                </div>
                                <span class="text-sm text-gray-600">{{ reviewSummary }}</span>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="space-y-2">
                            <div class="flex items-center space-x-3">
                                <span class="text-3xl font-bold text-red-600">{{ formatPrice(product.price) }}</span>
                                <span v-if="discountPercentage > 0" class="text-xl text-gray-400 line-through">{{ formatPrice(product.original_price!) }}</span>
                                <span v-if="discountPercentage > 0" class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm font-semibold">-{{ discountPercentage }}%</span>
                            </div>
                            <p v-if="flashSaleEndsLabel" class="inline-flex items-center gap-1.5 rounded-md bg-gradient-to-r from-red-600 to-orange-500 px-3 py-1 text-sm font-semibold text-white">
                                ⚡ Harga Flash Sale, berlaku s/d {{ flashSaleEndsLabel }}
                            </p>
                        </div>

                        <!-- Stock Status -->
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 rounded-full" :class="(product.made_to_order || product.stock > 20) ? 'bg-green-500' : 'bg-red-500'"></div>
                            <span class="text-sm" :class="(product.made_to_order || product.stock > 20) ? 'text-green-600' : 'text-red-600'">
                                {{ stockLabel }}
                            </span>
                        </div>

                        <!-- Quantity Selector -->
                        <div class="space-y-3">
                            <p class="text-sm font-medium text-gray-700">Jumlah:</p>
                            <div class="flex items-center space-x-3">
                                <button
                                    type="button"
                                    @click="decrementQuantity"
                                    :disabled="quantity <= 1 || isOutOfStock"
                                    aria-label="Kurangi jumlah"
                                    class="w-10 h-10 border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <Minus class="w-4 h-4" />
                                </button>
                                <input
                            type="number"
                            inputmode="numeric"
                            min="1"
                            :max="Math.max(1, product.stock)"
                            :value="quantity"
                            :disabled="isOutOfStock"
                            aria-label="Jumlah"
                            class="w-20 text-lg text-center font-medium border border-gray-300 rounded-lg h-10 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none focus:outline-none focus:ring-2 focus:ring-red-500"
                            @input="onQuantityInput"
                            @blur="onQuantityBlur"
                        />
                                <button
                                    type="button"
                                    @click="incrementQuantity"
                                    aria-label="Tambah jumlah"
                                    :disabled="quantity >= product.stock"
                                    class="w-10 h-10 border border-gray-300 rounded-lg flex items-center justify-center hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <Plus class="w-4 h-4" />
                                </button>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-3">
                            <!-- Main Action Buttons Row -->
                            <div class="grid grid-cols-2 gap-3">
                                <button
                                    type="button"
                                    @click="addToCartHandler"
                                    :disabled="isOutOfStock"
                                    class="border-2 border-red-600 text-red-700 bg-white py-4 px-6 rounded-xl font-semibold hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                >
                                    <ShoppingCart class="w-5 h-5 inline mr-2" />
                                    {{ justAdded ? '✓ Ditambahkan' : 'Tambah ke Keranjang' }}
                                </button>
                                <button
                                    type="button"
                                    @click="buyNow"
                                    :disabled="isOutOfStock"
                                    class="bg-red-700 text-white py-4 px-6 rounded-xl font-semibold hover:bg-red-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                >
                                    {{ isOutOfStock ? 'Stok Habis' : 'Beli Sekarang' }}
                                </button>
                            </div>
                            
                            <!-- Social Media Buttons Section -->
                            <div v-if="whatsappNumber || product.shopee_link" class="space-y-2">
                                <p class="text-sm text-gray-600 font-medium">Atau beli melalui:</p>
                                <div class="flex justify-start space-x-4">
                                <!-- Circular WhatsApp Button -->
                                <button
                                    v-if="whatsappNumber"
                            type="button"
                            aria-label="Beli via WhatsApp"
                            @click="checkoutViaWhatsApp"
                                    class="w-16 h-16 bg-green-500 text-white rounded-full font-semibold hover:bg-green-600 transition-colors flex items-center justify-center"
                                    title="Beli via WhatsApp"
                                >
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                    </svg>
                                </button>
                                <!-- Circular Shopee Button -->
                                <button
                                    v-if="product.shopee_link"
                                    type="button"
                            aria-label="Lihat di Shopee"
                            @click="openShopeeLink"
                                    class="w-16 h-16 bg-orange-500 text-white rounded-full font-semibold hover:bg-orange-600 transition-colors flex items-center justify-center p-3"
                                    title="Lihat di Shopee"
                                >
                                    <img loading="lazy" decoding="async" 
                                        src="/shopee.png" 
                                        alt="" 
                                        class="w-10 h-10 object-contain"
                                    />
                                </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Description - Moved below images -->
                <div class="bg-white rounded-xl p-8 mt-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Deskripsi Produk</h3>
                    <div class="text-gray-600 leading-relaxed whitespace-pre-line break-words text-base">{{ product.description }}</div>
                </div>

                <!-- Related Products -->
                <div v-if="relatedProducts && relatedProducts.length > 0" class="mt-16">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-2xl font-bold text-gray-900">Produk Terkait</h2>
                        <Link
                            href="/products"
                            class="text-red-600 font-medium hover:text-red-700 transition-colors"
                        >
                            Lihat Semua
                        </Link>
                    </div>
                    <div class="grid grid-cols-5 gap-6">
                        <div
                            v-for="relatedProduct in relatedProducts"
                            :key="relatedProduct.id"
                            class="bg-white rounded-xl overflow-hidden transition-all duration-300 transform hover:-translate-y-1"
                        >
                            <Link :href="`/products/${relatedProduct.slug || relatedProduct.id}`" class="block">
                                <div class="relative aspect-square">
                                    <img loading="lazy" decoding="async"
                                        :src="relatedProduct.image"
                                        :alt="relatedProduct.name"
                                        class="w-full h-full object-cover"
                                    />
                                    <div v-if="relatedProduct.discount" class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded font-bold">
                                        -{{ relatedProduct.discount }}%
                                    </div>
                                </div>
                            </Link>
                            <div class="p-4">
                                <Link :href="`/products/${relatedProduct.slug || relatedProduct.id}`" class="block">
                                    <h3 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 hover:text-red-600 transition-colors">
                                        {{ relatedProduct.name }}
                                    </h3>
                                </Link>
                                <div class="flex items-center space-x-2 mb-3">
                                    <span v-if="relatedProduct.original_price && relatedProduct.original_price > relatedProduct.price" class="text-gray-400 line-through text-sm">
                                        {{ formatPrice(relatedProduct.original_price) }}
                                    </span>
                                    <span class="text-red-600 font-bold text-lg">
                                        {{ formatPrice(relatedProduct.price) }}
                                    </span>
                                </div>
                                                                 <button
                                    type="button"
                                    :disabled="relatedProduct.stock <= 0 || addingRelatedId === relatedProduct.id"
                                    :aria-label="`Tambah ${relatedProduct.name} ke keranjang`"
                                    class="w-full bg-red-600 text-white py-2 px-4 rounded-lg text-sm font-medium hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                                    @click="addRelatedToCart(relatedProduct.id)"
                                >
                                    {{ relatedProduct.stock <= 0 ? 'Stok habis' : addedRelatedId === relatedProduct.id ? '✓ Ditambahkan' : 'Tambah ke Keranjang' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
