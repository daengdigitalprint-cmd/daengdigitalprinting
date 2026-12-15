<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Heart, ShoppingCart } from 'lucide-vue-next';
import { useLike } from '@/composables/useLike';
import { useCart } from '@/composables/useCart';
import { ref, computed } from 'vue';
import { formatPrice } from '@/lib/utils';

interface Product {
    id: number;
    name: string;
    slug: string;
    price: number;
    original_price?: number;
    image: string;
    image_url?: string;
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
            <Link :href="`/products/${product.slug}`" class="block">
                <img loading="lazy" decoding="async"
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
                class="absolute top-2 right-2 p-1.5 rounded-full bg-white/90 hover:bg-white z-10"
                :class="{ 'text-red-500': isLiked, 'text-gray-400': !isLiked }"
            >
                <Heart 
                    class="w-4 h-4" 
                    :class="{ 'fill-current': isLiked }"
                />
            </button>
            
            <!-- Discount Badge -->
            <div v-if="discountPercentage > 0" class="absolute top-2 left-2 bg-red-500 text-white text-xs px-1 py-0.5 rounded font-bold z-10">
                {{ discountPercentage }}%
            </div>
            
            <!-- Cart Icon Animation -->
            <Transition name="slide-up-corner">
                <button
                    v-show="showCartIcon && product.stock > 0"
                    @click="handleAddToCart"
                    :disabled="isAddingToCart"
                    class="absolute bottom-2 right-2 bg-red-600 text-white p-2 rounded-full hover:bg-red-700 transition-colors disabled:opacity-50 z-10"
                >
                    <ShoppingCart class="w-4 h-4" />
                </button>
            </Transition>
        </div>
        
        <div class="p-3">
            <Link :href="`/products/${product.slug}`" class="block">
                <h4 class="font-medium text-gray-900 text-xs mb-1 line-clamp-2 hover:text-red-600">
                    {{ product.name }}
                </h4>
            </Link>
            
            <div class="flex items-center justify-between">
                <div class="flex flex-col">
                    <span class="text-red-600 font-bold text-xs">
                        {{ formatPrice(product.price) }}
                    </span>
                    <span v-if="discountPercentage > 0" class="text-xs text-gray-400 line-through">
                        {{ formatPrice(product.original_price!) }}
                    </span>
                </div>
                <div class="flex flex-col items-end">
                    <span v-if="discountPercentage > 0" class="bg-red-500 text-white text-xs px-0.5 py-0.5 rounded font-bold">
                        {{ discountPercentage }}%
                    </span>
                    <span v-if="product.is_digital" class="text-xs text-red-600 font-medium">
                        Digital
                    </span>
                    <span v-else class="text-xs text-gray-500">
                        Stok: {{ product.stock }}
                    </span>
                </div>
            </div>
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
