<template>
  <AdminLayout page-title="Manajemen Blog">
    <Head title="Blog - Admin" />

    <!-- Header Actions -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Blog</h1>
        <p class="text-gray-600">Kelola artikel dan konten blog</p>
      </div>
      <Link
        href="/admin/blogs/create"
        class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors"
      >
        <Plus class="w-4 h-4 mr-2" />
        Tambah Blog
      </Link>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
          <input
            v-model="searchForm.search"
            type="text"
            placeholder="Cari judul atau konten..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
            @keyup.enter="search"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select
            v-model="searchForm.status"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
            @change="search"
          >
            <option value="">Semua Status</option>
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="archived">Archived</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
          <select
            v-model="searchForm.category"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm"
            @change="search"
          >
            <option value="">Semua Kategori</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>
        <div class="flex items-end">
          <button
            @click="resetFilters"
            class="px-4 py-2 text-gray-600 hover:text-gray-800 text-sm font-medium"
          >
            Reset Filter
          </button>
        </div>
      </div>
    </div>

    <!-- Blog Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Blog
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Kategori
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Views
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Tanggal
              </th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                Aksi
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="blog in blogs.data" :key="blog.id" class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <div class="flex items-start space-x-3">
                  <div class="w-16 h-12 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                    <img
                      v-if="blog.featured_image"
                      :src="`/storage/${blog.featured_image}`"
                      :alt="blog.title"
                      class="w-full h-full object-cover"
                    />
                    <div v-else class="w-full h-full bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                      <FileText class="w-6 h-6 text-white" />
                    </div>
                  </div>
                  <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-medium text-gray-900 line-clamp-2">
                      {{ blog.title }}
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                      oleh {{ blog.author.name }}
                    </p>
                    <div class="flex items-center mt-1 space-x-2">
                      <span
                        v-if="blog.is_featured"
                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800"
                      >
                        <Star class="w-3 h-3 mr-1" />
                        Featured
                      </span>
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span v-if="blog.category" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  {{ blog.category.name }}
                </span>
                <span v-else class="text-gray-400 text-sm">-</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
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
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <div class="flex items-center">
                  <Eye class="w-4 h-4 mr-1 text-gray-400" />
                  {{ blog.view_count }}
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(blog.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end space-x-2">
                  <button
                    @click="viewBlog(blog.slug)"
                    class="text-blue-600 hover:text-blue-900"
                    title="Lihat"
                  >
                    <Eye class="w-4 h-4" />
                  </button>
                  <button
                    @click="editBlog(blog.slug)"
                    class="text-green-600 hover:text-green-900"
                    title="Edit"
                  >
                    <Edit class="w-4 h-4" />
                  </button>
                  <button
                    @click="toggleFeatured(blog)"
                    :class="blog.is_featured ? 'text-yellow-600 hover:text-yellow-900' : 'text-gray-400 hover:text-yellow-600'"
                    title="Toggle Featured"
                  >
                    <Star class="w-4 h-4" />
                  </button>
                  <button
                    @click="confirmDelete(blog)"
                    class="text-red-600 hover:text-red-900"
                    title="Hapus"
                  >
                    <Trash2 class="w-4 h-4" />
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Empty State -->
      <div v-if="blogs.data.length === 0" class="text-center py-12">
        <FileText class="w-12 h-12 text-gray-400 mx-auto mb-4" />
        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada blog</h3>
        <p class="text-gray-500 mb-6">Mulai dengan membuat blog pertama Anda</p>
        <Link
          href="/admin/blogs/create"
          class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Blog
        </Link>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="blogs.data.length > 0 && blogs.last_page > 1" class="mt-6">
      <Pagination :links="blogs.links" />
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Pagination from '@/components/Pagination.vue';
import {
  Plus,
  Eye,
  Edit,
  Trash2,
  Star,
  FileText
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
  status: string;
  is_featured: boolean;
  view_count: number;
  featured_image: string | null;
  created_at: string;
  author: Author;
  category: Category | null;
}

interface PaginatedBlogs {
  data: Blog[];
  last_page: number;
  links: any[];
}

interface Props {
  blogs: PaginatedBlogs;
  categories: Category[];
  filters: {
    status: string;
    category: string;
    search: string;
  };
}

const props = defineProps<Props>();

const searchForm = reactive({
  search: props.filters.search || '',
  status: props.filters.status || '',
  category: props.filters.category || '',
});

const search = () => {
  router.get('/admin/blogs', searchForm, {
    preserveState: true,
    replace: true,
  });
};

const resetFilters = () => {
  searchForm.search = '';
  searchForm.status = '';
  searchForm.category = '';
  search();
};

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
    month: 'short',
    day: 'numeric'
  });
};

const toggleFeatured = (blog: Blog) => {
  router.patch(`/admin/blogs/${blog.slug}/toggle-featured`, {}, {
    preserveScroll: true,
    onSuccess: () => {
      blog.is_featured = !blog.is_featured;
    }
  });
};

const viewBlog = (blogSlug: string) => {
  router.visit(`/admin/blogs/${blogSlug}`);
};

const editBlog = (blogSlug: string) => {
  router.visit(`/admin/blogs/${blogSlug}/edit`);
};

const confirmDelete = (blog: Blog) => {
  Swal.fire({
    title: 'Hapus Blog?',
    text: `Apakah Anda yakin ingin menghapus blog "${blog.title}"?`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#dc2626',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      router.delete(`/admin/blogs/${blog.slug}`, {
        onSuccess: () => {
          Swal.fire('Terhapus!', 'Blog berhasil dihapus.', 'success');
        }
      });
    }
  });
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
