<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Zap, Play } from 'lucide-vue-next';
import FlashSaleTimer from './FlashSaleTimer.vue';

// Interface untuk data flash sale
interface FlashSaleProduct {
    id: number;
    name: string;
    slug?: string;
    model: string;
    originalPrice: number;
    salePrice: number;
    discount: number;
    image: string;
    stock: number;
    status: string;
    statusColor: 'red' | 'orange' | 'green';
    hasVideo: boolean;
    endAt: string;
}

// Props untuk menerima data flash sale dari parent component
interface Props {
    flashSales?: FlashSaleProduct[];
}

const props = withDefaults(defineProps<Props>(), {
    flashSales: () => []
});

// Gunakan data dari props
const flashSaleProducts = ref<FlashSaleProduct[]>(props.flashSales);





const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

// Drag and drop functionality
const isDragging = ref(false);
const startX = ref(0);
const scrollLeft = ref(0);
let container: HTMLElement | null = null;

const handleMouseDown = (e: MouseEvent) => {
    if (!container) return;
    isDragging.value = true;
    startX.value = e.pageX - container.offsetLeft;
    scrollLeft.value = container.scrollLeft;
    container.style.cursor = 'grabbing';
    container.style.userSelect = 'none';
};

const handleMouseMove = (e: MouseEvent) => {
    if (!isDragging.value || !container) return;
    e.preventDefault();
    const x = e.pageX - container.offsetLeft;
    const walk = (x - startX.value) * 2; // Scroll speed multiplier
    container.scrollLeft = scrollLeft.value - walk;
};

const handleMouseUp = () => {
    if (!container) return;
    isDragging.value = false;
    container.style.cursor = 'grab';
    container.style.removeProperty('user-select');
};

const handleMouseLeave = () => {
    if (!container) return;
    isDragging.value = false;
    container.style.cursor = 'grab';
    container.style.removeProperty('user-select');
};

onMounted(() => {
    // Mobile container
    container = document.querySelector('.flash-sale-container') as HTMLElement;
    if (container) {
        container.addEventListener('mousedown', handleMouseDown);
        container.addEventListener('mousemove', handleMouseMove);
        container.addEventListener('mouseup', handleMouseUp);
        container.addEventListener('mouseleave', handleMouseLeave);
    }
    
    // Desktop swipe container
    const desktopContainer = document.querySelector('.flash-sale-container-desktop') as HTMLElement;
    if (desktopContainer) {
        desktopContainer.addEventListener('mousedown', handleMouseDown);
        desktopContainer.addEventListener('mousemove', handleMouseMove);
        desktopContainer.addEventListener('mouseup', handleMouseUp);
        desktopContainer.addEventListener('mouseleave', handleMouseLeave);
    }
});

onUnmounted(() => {
    if (container) {
        container.removeEventListener('mousedown', handleMouseDown);
        container.removeEventListener('mousemove', handleMouseMove);
        container.removeEventListener('mouseup', handleMouseUp);
        container.removeEventListener('mouseleave', handleMouseLeave);
    }
    
    const desktopContainer = document.querySelector('.flash-sale-container-desktop') as HTMLElement;
    if (desktopContainer) {
        desktopContainer.removeEventListener('mousedown', handleMouseDown);
        desktopContainer.removeEventListener('mousemove', handleMouseMove);
        desktopContainer.removeEventListener('mouseup', handleMouseUp);
        desktopContainer.removeEventListener('mouseleave', handleMouseLeave);
    }
});
</script>

<template>
    <section v-if="flashSaleProducts.length > 0" class="py-1">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-gradient-to-r from-gray-300 to-gray-400 rounded-3xl p-6 text-gray-800">
            <!-- Flash Sale Header -->
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <Zap class="w-5 h-5 text-red-600" />
                    <h2 class="text-lg font-bold text-gray-800">FLASH SALE</h2>
                </div>
                <div class="flex items-center space-x-3">
                    <!-- Timer -->
                    <FlashSaleTimer :end-time="new Date(Date.now() + 11 * 60 * 60 * 1000 + 47 * 60 * 1000 + 25 * 1000)" />
                </div>
            </div>



            <!-- Flash Sale Products - Desktop Horizontal Scroll -->
            <div class="hidden lg:block flash-sale-container-desktop overflow-x-auto">
                <div class="flash-sale-scroll-desktop">
                    <Link 
                        :href="`/products/${product.slug || product.id}`"
                        v-for="product in flashSaleProducts" 
                        :key="product.id"
                        class="flash-sale-item-desktop-swipe hover:shadow-md transition-shadow"
                    >
                        <div class="relative">
                            <!-- Product Image -->
                            <div class="relative mb-3">
                                <img loading="lazy" decoding="async" 
                                    :src="product.image"
                                    :alt="product.name"
                                    class="w-full h-28 object-cover rounded-lg"
                                />
                                <!-- Video Icon -->
                                <div v-if="product.hasVideo" class="absolute top-2 right-2 w-6 h-6 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                                    <Play class="w-3 h-3 text-white" />
                                </div>
                                <!-- Discount Badge -->
                                <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded font-bold">
                                    ▼{{ product.discount }}%
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-1.5">
                                <!-- Product Name -->
                                <h3 class="font-semibold text-xs">{{ product.name }}</h3>

                                <!-- Price -->
                                <div class="flex flex-col space-y-1">
                                    <span class="text-red-600 font-bold text-sm">
                                        {{ formatPrice(product.salePrice) }}
                                    </span>
                                    <span class="text-gray-400 text-xs line-through">
                                        {{ formatPrice(product.originalPrice) }}
                                    </span>
                                </div>

                                <!-- Stock Bar -->
                                <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                    <div 
                                        class="h-2 rounded-full"
                                        :class="{
                                            'bg-orange-500': product.statusColor === 'orange',
                                            'bg-green-500': product.statusColor === 'green',
                                            'bg-red-500': product.statusColor === 'red'
                                        }"
                                        :style="`width: ${product.stock}%`"
                                    ></div>
                                </div>

                                <!-- Status -->
                                <p 
                                    class="text-xs"
                                    :class="{
                                        'text-orange-600': product.statusColor === 'orange',
                                        'text-green-600': product.statusColor === 'green',
                                        'text-red-600': product.statusColor === 'red'
                                    }"
                                >
                                    {{ product.status }}
                                </p>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Flash Sale Products - Mobile Horizontal Scroll -->
            <div class="lg:hidden flash-sale-container pl-4 pr-0 -mr-4">
                <div class="flash-sale-scroll">
                    <Link 
                        :href="`/products/${product.slug || product.id}`"
                        v-for="product in flashSaleProducts" 
                        :key="product.id"
                        class="flash-sale-item hover:shadow-md transition-shadow"
                    >
                        <div class="relative">
                            <!-- Product Image -->
                            <div class="relative mb-3">
                                <img loading="lazy" decoding="async" 
                                    :src="product.image"
                                    :alt="product.name"
                                    class="w-full h-32 object-cover rounded-lg"
                                />
                                <!-- Video Icon -->
                                <div v-if="product.hasVideo" class="absolute top-2 right-2 w-6 h-6 bg-black bg-opacity-50 rounded-full flex items-center justify-center">
                                    <Play class="w-3 h-3 text-white" />
                                </div>
                                <!-- Discount Badge -->
                                <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded font-bold">
                                    ▼{{ product.discount }}%
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="space-y-2">
                                <!-- Product Name -->
                                <h3 class="font-semibold text-sm">{{ product.name }}</h3>

                                <!-- Price -->
                                <div class="flex flex-col space-y-1">
                                    <span class="text-red-600 font-bold text-base">
                                        {{ formatPrice(product.salePrice) }}
                                    </span>
                                    <span class="text-gray-400 text-xs line-through">
                                        {{ formatPrice(product.originalPrice) }}
                                    </span>
                                </div>

                                <!-- Stock Bar -->
                                <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                                    <div 
                                        class="h-2 rounded-full"
                                        :class="{
                                            'bg-orange-500': product.statusColor === 'orange',
                                            'bg-green-500': product.statusColor === 'green',
                                            'bg-red-500': product.statusColor === 'red'
                                        }"
                                        :style="`width: ${product.stock}%`"
                                    ></div>
                                </div>

                                <!-- Status -->
                                <p 
                                    class="text-xs"
                                    :class="{
                                        'text-orange-600': product.statusColor === 'orange',
                                        'text-green-600': product.statusColor === 'green',
                                        'text-red-600': product.statusColor === 'red'
                                    }"
                                >
                                    {{ product.status }}
                                </p>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </div>
    </section>
</template>

<style scoped>
/* Flash Sale Container */
.flash-sale-container {
    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE and Edge */
    cursor: grab;
    user-select: none;
}

.flash-sale-container::-webkit-scrollbar {
    display: none; /* Chrome, Safari and Opera */
}

/* Flash Sale Scroll */
.flash-sale-scroll {
    display: flex;
    gap: 1rem;
    padding-bottom: 1rem;
    min-width: max-content;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
}

/* Flash Sale Item - Mobile */
.flash-sale-item {
    position: relative;
    z-index: 1;
    background: white;
    border-radius: 0.5rem;
    padding: 0.75rem 0.75rem 0.75rem 0.75rem;
    color: #1f2937;
    flex-shrink: 0;
    scroll-snap-align: start;
    width: 180px;
    cursor: grab;
    user-select: none;
    pointer-events: none; /* Prevent text selection during drag */
}

.flash-sale-item:nth-child(2) {
    z-index: 2;
    transform: translateX(-10px);
}

.flash-sale-item:nth-child(3) {
    z-index: 3;
    transform: translateX(-20px);
}

.flash-sale-item:nth-child(4) {
    z-index: 4;
    transform: translateX(-30px);
}



/* Flash Sale Container - Desktop Swipe */
.flash-sale-container-desktop {
    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE and Edge */
    cursor: grab;
    user-select: none;
}

.flash-sale-container-desktop::-webkit-scrollbar {
    display: none; /* Chrome, Safari and Opera */
}

/* Flash Sale Scroll - Desktop */
.flash-sale-scroll-desktop {
    display: flex;
    gap: 1.5rem;
    padding-bottom: 1rem;
    min-width: max-content;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
}

/* Flash Sale Item - Desktop Swipe */
.flash-sale-item-desktop-swipe {
    background: white;
    border-radius: 0.5rem;
    padding: 0.75rem;
    color: #1f2937;
    transition: all 0.2s ease;
    border: 1px solid #e5e7eb;
    flex-shrink: 0;
    scroll-snap-align: start;
    width: 200px;
    cursor: grab;
    user-select: none;
}

/* Mobile optimizations */
@media (max-width: 640px) {
    .flash-sale-item {
        width: 140px;
        padding: 0.75rem 0.75rem 0.75rem 0.75rem;
    }
    
    .flash-sale-scroll {
        gap: 1rem;
    }
}

.flash-sale-item:active {
    cursor: grabbing;
}

.flash-sale-item-desktop-swipe:active {
    cursor: grabbing;
}

/* Smooth scrolling for all devices */
.flash-sale-container {
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
}

/* Enable mouse wheel scrolling */
.flash-sale-container {
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.flash-sale-container::-webkit-scrollbar {
    display: none;
}

/* Hover effect for desktop */
@media (hover: hover) {
    .flash-sale-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all 0.2s ease;
    }
    

    
    .flash-sale-item-desktop-swipe:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }
}

/* Touch device optimizations */
@media (hover: none) and (pointer: coarse) {
    .flash-sale-container {
        scroll-snap-type: x mandatory;
    }
    
    .flash-sale-item {
        scroll-snap-align: start;
        pointer-events: auto; /* Re-enable for touch devices */
    }
}

/* Prevent text selection during drag */
.flash-sale-container * {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

/* Glassmorphism effect for Flash Sale section */
.backdrop-blur-sm {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
</style> 
