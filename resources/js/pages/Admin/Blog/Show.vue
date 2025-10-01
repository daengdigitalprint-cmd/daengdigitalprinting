<template>
  <AdminLayout page-title="Detail Blog">
    <Head :title="`${blog.title} - Admin`" />

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Detail Blog</h1>
        <p class="text-gray-600">Lihat detail artikel blog</p>
      </div>
      <div class="flex items-center space-x-3">
        <a
          :href="`/blog/${blog.slug}`"
          target="_blank"
          class="inline-flex items-center px-4 py-2 text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors"
        >
          <ExternalLink class="w-4 h-4 mr-2" />
          Lihat di Website
        </a>
        <Link
          :href="`/admin/blogs/${blog.id}/edit`"
          class="inline-flex items-center px-4 py-2 text-green-700 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors"
        >
          <Edit class="w-4 h-4 mr-2" />
          Edit
        </Link>
        <Link
          href="/admin/blogs"
          class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <ArrowLeft class="w-4 h-4 mr-2" />
          Kembali
        </Link>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Main Content -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Blog Info -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
              <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ blog.title }}</h2>
              <div class="flex items-center space-x-4 text-sm text-gray-500">
                <span>oleh {{ blog.author.name }}</span>
                <span>•</span>
                <span>{{ formatDate(blog.created_at) }}</span>
                <span>•</span>
                <span>{{ blog.reading_time }}</span>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <span
                :class="{
                  'bg-green-100 text-green-800': blog.status === 'published',
                  'bg-yellow-100 text-yellow-800': blog.status === 'draft',
                  'bg-gray-100 text-gray-800': blog.status === 'archived'
                }"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
              >
                {{ getStatusLabel(blog.status) }}
              </span>
              <span
                v-if="blog.is_featured"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"
              >
                <Star class="w-3 h-3 mr-1" />
                Featured
              </span>
            </div>
          </div>

          <!-- Featured Image -->
          <div v-if="blog.featured_image" class="mb-6">
            <img 
              :src="`/storage/${blog.featured_image}`" 
              :alt="blog.title"
              class="w-full h-80 object-cover rounded-lg"
            />
          </div>

          <!-- Excerpt -->
          <div v-if="blog.excerpt" class="mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Excerpt</h3>
            <p class="text-gray-700 leading-relaxed">{{ blog.excerpt }}</p>
          </div>

          <!-- Content -->
          <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Konten</h3>
            <div class="prose prose-lg max-w-none" v-html="blog.content"></div>
          </div>
        </div>

        <!-- SEO Info -->
        <div v-if="blog.meta_title || blog.meta_description || blog.meta_keywords" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">SEO & Meta Information</h3>
          
          <div class="space-y-4">
            <div v-if="blog.meta_title">
              <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
              <p class="text-gray-900">{{ blog.meta_title }}</p>
            </div>

            <div v-if="blog.meta_description">
              <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
              <p class="text-gray-900">{{ blog.meta_description }}</p>
            </div>

            <div v-if="blog.meta_keywords">
              <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
              <div class="flex flex-wrap gap-2">
                <span 
                  v-for="keyword in blog.meta_keywords.split(',')" 
                  :key="keyword.trim()"
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                >
                  {{ keyword.trim() }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="space-y-6">
        <!-- Quick Stats -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik</h3>
          
          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Views</span>
              <div class="flex items-center">
                <Eye class="w-4 h-4 mr-1 text-gray-400" />
                <span class="font-medium">{{ blog.view_count }}</span>
              </div>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Status</span>
              <span
                :class="{
                  'bg-green-100 text-green-800': blog.status === 'published',
                  'bg-yellow-100 text-yellow-800': blog.status === 'draft',
                  'bg-gray-100 text-gray-800': blog.status === 'archived'
                }"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
              >
                {{ getStatusLabel(blog.status) }}
              </span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Featured</span>
              <span class="font-medium">{{ blog.is_featured ? 'Ya' : 'Tidak' }}</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Dibuat</span>
              <span class="font-medium">{{ formatDate(blog.created_at) }}</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Diperbarui</span>
              <span class="font-medium">{{ formatDate(blog.updated_at) }}</span>
            </div>

            <div v-if="blog.published_at" class="flex items-center justify-between">
              <span class="text-sm text-gray-600">Dipublish</span>
              <span class="font-medium">{{ formatDate(blog.published_at) }}</span>
            </div>
          </div>
        </div>

        <!-- Category & Author -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi</h3>
          
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
              <div class="flex items-center">
                <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center mr-3">
                  <span class="text-white font-medium text-sm">{{ blog.author.name.charAt(0) }}</span>
                </div>
                <span class="font-medium">{{ blog.author.name }}</span>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
              <span v-if="blog.category" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                {{ blog.category.name }}
              </span>
              <span v-else class="text-gray-400 text-sm">Tidak ada kategori</span>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
              <code class="text-sm bg-gray-100 px-2 py-1 rounded">{{ blog.slug }}</code>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
          
          <div class="space-y-3">
            <button
              @click="toggleFeatured"
              :class="blog.is_featured ? 'bg-yellow-50 text-yellow-700 border-yellow-200' : 'bg-gray-50 text-gray-700 border-gray-200'"
              class="w-full px-4 py-2 border rounded-lg hover:bg-opacity-80 transition-colors flex items-center justify-center"
            >
              <Star class="w-4 h-4 mr-2" />
              {{ blog.is_featured ? 'Hapus dari Featured' : 'Jadikan Featured' }}
            </button>

            <div class="flex space-x-2">
              <select
                v-model="statusForm.status"
                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
              >
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
              </select>
              <button
                @click="updateStatus"
                :disabled="statusForm.status === blog.status"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-sm"
              >
                Update
              </button>
            </div>

            <button
              @click="confirmDelete"
              class="w-full px-4 py-2 bg-red-50 text-red-700 border border-red-200 rounded-lg hover:bg-red-100 transition-colors flex items-center justify-center"
            >
              <Trash2 class="w-4 h-4 mr-2" />
              Hapus Blog
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { reactive } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import {
  ArrowLeft,
  Edit,
  ExternalLink,
  Eye,
  Star,
  Trash2
} from 'lucide-vue-next';
import Swal from 'sweetalert2';

interface Author {
  id: number;
  name: string;
}

interface Category {
  id: number;
  name: string;
  slug: string;
}

interface Blog {
  id: number;
  title: string;
  slug: string;
  excerpt: string;
  content: string;
  featured_image: string | null;
  meta_title: string;
  meta_description: string;
  meta_keywords: string;
  status: string;
  is_featured: boolean;
  view_count: number;
  reading_time: string;
  created_at: string;
  updated_at: string;
  published_at: string | null;
  author: Author;
  category: Category | null;
}

interface Props {
  blog: Blog;
}

const props = defineProps<Props>();

const statusForm = reactive({
  status: props.blog.status
});

const getStatusLabel = (status: string) => {
  const labels = {
    draft: 'Draft',
    published: 'Published',
    archived: 'Archived'
  };
  return labels[status as keyof typeof labels] || status;
};

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

const toggleFeatured = () => {
  router.patch(`/admin/blogs/${props.blog.id}/toggle-featured`, {}, {
    preserveScroll: true,
    onSuccess: () => {
      props.blog.is_featured = !props.blog.is_featured;
    }
  });
};

const updateStatus = () => {
  router.patch(`/admin/blogs/${props.blog.id}/update-status`, {
    status: statusForm.status
  }, {
    preserveScroll: true,
    onSuccess: () => {
      props.blog.status = statusForm.status;
    }
  });
};

const confirmDelete = () => {
  Swal.fire({
    title: 'Hapus Blog?',
    text: `Apakah Anda yakin ingin menghapus blog "${props.blog.title}"?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      router.delete(`/admin/blogs/${props.blog.id}`, {
        onSuccess: () => {
          Swal.fire('Terhapus!', 'Blog berhasil dihapus.', 'success');
        }
      });
    }
  });
};
</script>

<style scoped>
/* Custom prose styles */
.prose h2 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 1rem;
  margin-top: 2rem;
}

.prose h3 {
  font-size: 1.25rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 0.75rem;
  margin-top: 1.5rem;
}

.prose p {
  color: #374151;
  margin-bottom: 1rem;
  line-height: 1.625;
}

.prose ul {
  margin-bottom: 1rem;
  margin-top: 0.5rem;
}

.prose li {
  color: #374151;
}

.prose strong {
  font-weight: 600;
  color: #111827;
}
</style>
