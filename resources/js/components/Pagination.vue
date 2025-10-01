<template>
  <div v-if="links.length > 3" class="flex items-center justify-center space-x-1">
    <!-- Previous Page -->
    <Link
      v-if="links[0].url"
      :href="links[0].url as string"
      class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition-colors"
    >
      ← Sebelumnya
    </Link>
    <span
      v-else
      class="px-3 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed"
    >
      ← Sebelumnya
    </span>

    <!-- Page Numbers -->
    <template v-for="(link, index) in links.slice(1, -1)" :key="index">
      <Link
        v-if="link.url && !link.active"
        :href="link.url"
        class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 transition-colors"
      >
        {{ link.label }}
      </Link>
      <span
        v-else-if="link.active"
        class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-lg"
      >
        {{ link.label }}
      </span>
      <span
        v-else
        class="px-3 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed"
      >
        {{ link.label }}
      </span>
    </template>

    <!-- Next Page -->
    <Link
      v-if="links[links.length - 1].url"
      :href="links[links.length - 1].url as string"
      class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-700 transition-colors"
    >
      Selanjutnya →
    </Link>
    <span
      v-else
      class="px-3 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed"
    >
      Selanjutnya →
    </span>
  </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface PaginationLink {
  url: string | null;
  label: string;
  active: boolean;
}

interface Props {
  links: PaginationLink[];
}

defineProps<Props>();
</script> 
