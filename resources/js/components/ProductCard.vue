<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Heart, ShoppingCart, Truck } from 'lucide-vue-next';
import { useLike } from '@/composables/useLike';
import { useCart } from '@/composables/useCart';
import { ref, computed } from 'vue';
import { formatPrice } from '@/lib/utils';

interface Product {
    id: number;
    name: string;
    slug: string;
    price: number;
    original_price?: number | null;
    image: string;
    image_url?: string;
    image_srcset?: string | null;
    stock: number;
    isLiked?: boolean;
    is_digital?: boolean;
    digital_file_name?: string;
    digital_file_size?: string;
    digital_instructions?: string;
}

interface Props {
    product: Product;
}

const props = defineProps<Props>();

const { toggleLike } = useLike();
const { addToCart } = useCart();
const isLiked = ref(props.product.isLiked || false);
const isLiking = ref(false);
const isAddingToCart = ref(false);
const showCartIcon = ref(false);

const discountPercentage = computed(() => {
    if (props.product.original_price && props.product.price < props.product.original_price) {
        return Math.round(((props.product.original_price - props.product.price) / props.product.original_price) * 100);
    }
    return 0;
});

// Produk digital punya halaman sendiri
// Label "Gratis Ongkir": ada kurir toko gratis ongkir dan harga produk ini
// sudah mencapai minimal belanjanya
const page = usePage();
const freeShipping = computed(() => {
    const offer = (page.props as any).freeShipping as { min_order: number; city: string | null } | null | undefined;
    if (!offer || props.product.is_digital || Number(props.product.price) < offer.min_order) return null;
    const where = offer.city ? ` untuk alamat di ${offer.city}` : '';
    const min = offer.min_order > 0 ? ` dengan belanja minimal ${formatPrice(offer.min_order)}` : '';
    return { title: `Gratis ongkir kurir toko${where}${min}` };
});

const productUrl = computed(() => (props.product.is_digital ? '/digital-products/' : '/products/') + props.product.slug);

// Stok hanya ditampilkan bila perlu diperhatikan pembeli
const LOW_STOCK = 20;
const stockNote = computed(() => {
    if (props.product.is_digital) return null;
    if (props.product.stock <= 0) return 'Habis';
    if (props.product.stock <= LOW_STOCK) return `Sisa ${props.product.stock}`;
    return null;
});

const handleLike = async () => {
    if (isLiking.value) return;
    
    isLiking.value = true;
    const result = await toggleLike(props.product.id);
    
    if (result && result.success) {
        // Toggle local state karena response tidak mengembalikan isLiked
        isLiked.value = !isLiked.value;
    }
    
    isLiking.value = false;
};

const handleAddToCart = async (e: Event) => {
    e.preventDefault();
    e.stopPropagation();
    
    if (isAddingToCart.value || props.product.stock <= 0) return;
    
    isAddingToCart.value = true;
    const result = await addToCart(props.product.id, 1);
    
    if (!result.success) {
        console.error('Failed to add to cart:', result.message);
    }
    
    isAddingToCart.value = false;
};

const handleMouseEnter = () => {
    showCartIcon.value = true;
};

const handleMouseLeave = () => {
    showCartIcon.value = false;
};

const handleTouchStart = () => {
    showCartIcon.value = true;
};

const handleTouchEnd = () => {
    setTimeout(() => {
        showCartIcon.value = false;
    }, 2000); // Hide after 2 seconds on mobile
};
</script>

<template>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden group">
        <div 
            class="relative aspect-square cursor-pointer"
            @mouseenter="handleMouseEnter"
            @mouseleave="handleMouseLeave"
            @touchstart="handleTouchStart"
            @touchend="handleTouchEnd"
        >
            <Link :href="productUrl" class="block">
                <img loading="lazy" decoding="async"
                    :srcset="product.image_srcset || undefined"
                    sizes="(min-width: 1280px) 240px, (min-width: 768px) 30vw, 50vw"
                    :src="product.image_url || product.image"
                    :alt="product.name"
                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                    @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                />
            </Link>
            
            <!-- Like Button -->
            <button
                @click.prevent="handleLike"
                :disabled="isLiking"
                :aria-label="isLiked ? `Hapus ${product.name} dari favorit` : `Tambahkan ${product.name} ke favorit`"
                :aria-pressed="isLiked"
                class="absolute top-1.5 right-1.5 w-9 h-9 flex items-center justify-center rounded-full bg-white/90 hover:bg-white shadow-sm z-10"
                :class="{ 'text-red-500': isLiked, 'text-gray-400': !isLiked }"
            >
                <Heart 
                    class="w-[18px] h-[18px]"
                    :class="{ 'fill-current': isLiked }"
                    aria-hidden="true"
                />
            </button>
            
            <!-- Discount Badge -->
            <div v-if="discountPercentage > 0" class="absolute top-2 left-2 bg-red-600 text-white text-xs px-1.5 py-0.5 rounded-md font-bold z-10">
                {{ discountPercentage }}%
            </div>
            
            <!-- Cart Icon Animation -->
            <Transition name="slide-up-corner">
                <button
                    v-show="showCartIcon && product.stock > 0"
                    @click="handleAddToCart"
                    :disabled="isAddingToCart"
                    :aria-label="`Tambahkan ${product.name} ke keranjang`"
                    class="absolute bottom-2 right-2 bg-red-600 text-white p-2 rounded-full hover:bg-red-700 transition-colors disabled:opacity-50 z-10"
                >
                    <ShoppingCart class="w-4 h-4" />
                </button>
            </Transition>
        </div>
        
        <div class="p-2.5 sm:p-3">
            <Link :href="productUrl" class="block">
                <h3 class="text-[13px] sm:text-sm text-gray-900 leading-snug line-clamp-2 min-h-[2.5em] hover:text-red-600">
                    {{ product.name }}
                </h3>
            </Link>

            <p class="mt-1 text-[15px] sm:text-base font-bold text-red-600 leading-tight">{{ formatPrice(product.price) }}</p>
            <p v-if="discountPercentage > 0" class="text-xs text-gray-500">
                <span class="line-through">{{ formatPrice(product.original_price!) }}</span>
            </p>

            <p
                v-if="freeShipping"
                :title="freeShipping.title"
                class="relative mt-1 inline-flex items-center gap-1 rounded border border-green-600 px-1 py-px text-[11px] font-semibold leading-tight text-green-700"
            >
                <Truck class="h-3 w-3" aria-hidden="true" />
                Gratis Ongkir
                <span class="sr-only">: {{ freeShipping.title }}</span>
            </p>
            <p v-if="product.is_digital" class="mt-1 text-xs font-semibold text-red-700">Produk digital</p>
            <p v-else-if="stockNote" :class="['mt-1 text-xs font-semibold', product.stock <= 0 ? 'text-gray-500' : 'text-amber-700']">
                {{ stockNote }}
            </p>
        </div>
    </div>
</template>

<style scoped>
.slide-up-corner-enter-active,
.slide-up-corner-leave-active {
    transition: all 0.3s ease-out;
}

.slide-up-corner-enter-from {
    opacity: 0;
    transform: translateY(20px) translateX(5px) scale(0.8);
}

.slide-up-corner-leave-to {
    opacity: 0;
    transform: translateY(20px) translateX(5px) scale(0.8);
}

.slide-up-corner-enter-to,
.slide-up-corner-leave-from {
    opacity: 1;
    transform: translateY(0) translateX(0) scale(1);
}
</style> 
