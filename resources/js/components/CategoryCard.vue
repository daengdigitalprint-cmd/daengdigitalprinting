<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Category {
    id: number;
    name: string;
    slug: string;
    description: string;
    image: string | null;
}

interface Props {
    category: Category;
}

defineProps<Props>();
</script>

<template>
    <Link 
        :href="`/categories/${category.slug}`"
        class="group block w-full text-center"
    >
        <div class="bg-white rounded-full overflow-hidden hover:shadow-md transition-all duration-200 w-14 h-14 sm:w-16 sm:h-16 md:w-18 md:h-18 mx-auto">
            <!-- Category Image -->
            <div class="relative aspect-square overflow-hidden rounded-full w-full h-full">
                <img loading="lazy" decoding="async" 
                    :src="category.image || '/images/placeholder-category.svg'" 
                    :alt="category.name"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                    @error="($event.target as HTMLImageElement).src = '/images/placeholder-category.svg'"
                />
                <!-- Overlay for better text readability -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-full"></div>
            </div>
        </div>

        <!-- Category Title -->
        <div class="mt-2">
                                    <h3 class="font-medium text-gray-900 text-xs group-hover:text-red-600 transition-colors line-clamp-1">
                {{ category.name }}
            </h3>
        </div>
    </Link>
</template> 
