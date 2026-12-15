<template>
  <AdminLayout page-title="Edit Blog">
    <Head title="Edit Blog - Admin" />

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Edit Blog</h1>
        <p class="text-gray-600">Perbarui artikel blog</p>
      </div>
      <div class="flex items-center space-x-3">
        <Link
          :href="`/admin/blogs/${blog.id}`"
          class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <Eye class="w-4 h-4 mr-2" />
          Lihat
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

    <!-- Form -->
    <form @submit.prevent="submit" class="space-y-6">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Basic Info -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Dasar</h3>
            
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Judul <span class="text-red-500">*</span>
                </label>
                <input
                  v-model="form.title"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.title }"
                  @input="generateSlug"
                />
                <p v-if="errors.title" class="text-red-500 text-sm mt-1">{{ errors.title }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                <input
                  v-model="form.slug"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.slug }"
                />
                <p v-if="errors.slug" class="text-red-500 text-sm mt-1">{{ errors.slug }}</p>
                <p class="text-gray-500 text-sm mt-1">URL: /blog/{{ form.slug || 'slug-artikel' }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                <textarea
                  v-model="form.excerpt"
                  rows="3"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.excerpt }"
                  placeholder="Ringkasan singkat artikel..."
                ></textarea>
                <p v-if="errors.excerpt" class="text-red-500 text-sm mt-1">{{ errors.excerpt }}</p>
              </div>
            </div>
          </div>

          <!-- Content -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Konten</h3>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Konten <span class="text-red-500">*</span>
              </label>
              <div :class="{ 'error': errors.content }">
                <CKEditor
                  v-model="form.content"
                  placeholder="Tulis konten artikel..."
                  height="500px"
                />
              </div>
              <p v-if="errors.content" class="text-red-500 text-sm mt-1">{{ errors.content }}</p>
              <p class="text-gray-500 text-sm mt-1">Gunakan editor untuk formatting konten dengan mudah</p>
            </div>
          </div>

          <!-- SEO -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">SEO & Meta</h3>
            
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                <input
                  v-model="form.meta_title"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.meta_title }"
                  placeholder="Judul untuk SEO (opsional)"
                />
                <p v-if="errors.meta_title" class="text-red-500 text-sm mt-1">{{ errors.meta_title }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                <textarea
                  v-model="form.meta_description"
                  rows="3"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.meta_description }"
                  placeholder="Deskripsi untuk SEO (opsional)"
                ></textarea>
                <p v-if="errors.meta_description" class="text-red-500 text-sm mt-1">{{ errors.meta_description }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                <input
                  v-model="form.meta_keywords"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.meta_keywords }"
                  placeholder="keyword1, keyword2, keyword3"
                />
                <p v-if="errors.meta_keywords" class="text-red-500 text-sm mt-1">{{ errors.meta_keywords }}</p>
                <p class="text-gray-500 text-sm mt-1">Pisahkan dengan koma untuk multiple keywords</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Publish Settings -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Pengaturan Publish</h3>
            
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select
                  v-model="form.status"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.status }"
                >
                  <option value="draft">Draft</option>
                  <option value="published">Published</option>
                  <option value="archived">Archived</option>
                </select>
                <p v-if="errors.status" class="text-red-500 text-sm mt-1">{{ errors.status }}</p>
              </div>

              <div v-if="form.status === 'published'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Publish</label>
                <input
                  v-model="form.published_at"
                  type="datetime-local"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                  :class="{ 'border-red-300': errors.published_at }"
                />
                <p v-if="errors.published_at" class="text-red-500 text-sm mt-1">{{ errors.published_at }}</p>
              </div>

              <div>
                <label class="flex items-center">
                  <input
                    v-model="form.is_featured"
                    type="checkbox"
                    class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50"
                  />
                  <span class="ml-2 text-sm text-gray-700">Featured Article</span>
                </label>
              </div>
            </div>
          </div>

          <!-- Author -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Penulis</h3>
            
            <div>
              <select
                v-model="form.author_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                :class="{ 'border-red-300': errors.author_id }"
              >
                <option v-for="author in authors" :key="author.id" :value="author.id">
                  {{ author.name }}
                </option>
              </select>
              <p v-if="errors.author_id" class="text-red-500 text-sm mt-1">{{ errors.author_id }}</p>
            </div>
          </div>

          <!-- Category -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Kategori</h3>
            
            <div>
              <select
                v-model="form.category_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                :class="{ 'border-red-300': errors.category_id }"
              >
                <option value="">Pilih Kategori</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
              <p v-if="errors.category_id" class="text-red-500 text-sm mt-1">{{ errors.category_id }}</p>
            </div>
          </div>

          <!-- Featured Image -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Featured Image</h3>
            
            <div>
              <input
                ref="fileInput"
                type="file"
                accept="image/*"
                @change="handleFileUpload"
                class="hidden"
              />
              
              <div v-if="imagePreview || blog.featured_image" class="mb-4">
                <img 
                  :src="imagePreview || `/storage/${blog.featured_image}`" 
                  alt="Preview" 
                  class="w-full h-48 object-cover rounded-lg" 
                />
                <button
                  @click="removeImage"
                  type="button"
                  class="mt-2 text-red-600 hover:text-red-800 text-sm"
                >
                  Hapus Gambar
                </button>
              </div>
              
              <button
                @click="triggerFileInput"
                type="button"
                class="w-full px-4 py-2 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-gray-400 hover:text-gray-700 transition-colors"
              >
                <Upload class="w-5 h-5 mx-auto mb-2" />
                {{ blog.featured_image ? 'Ganti Gambar' : 'Upload Gambar' }}
              </button>
              
              <p v-if="errors.featured_image" class="text-red-500 text-sm mt-1">{{ errors.featured_image }}</p>
            </div>
          </div>

          <!-- Actions -->
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="space-y-3">
              <button
                type="submit"
                :disabled="processing"
                class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
              >
                <span v-if="processing">Menyimpan...</span>
                <span v-else>Update Blog</span>
              </button>
              
              <Link
                href="/admin/blogs"
                class="w-full px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-center block"
              >
                Batal
              </Link>
            </div>
          </div>
        </div>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import CKEditor from '@/components/CKEditor.vue';
import { ArrowLeft, Upload, Eye } from 'lucide-vue-next';
import { alertError } from '@/lib/sweetalert';

interface Category {
  id: number;
  name: string;
}

interface Author {
  id: number;
  name: string;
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
  published_at: string | null;
  category_id: number | null;
  author_id: number | null;
}

interface Props {
  blog: Blog;
  categories: Category[];
  authors: Author[];
}

const props = defineProps<Props>();

// Debug: log props to see what we're getting
console.log('Props received:', {
  blog: props.blog,
  authors: props.authors,
  categories: props.categories
});

const form = useForm({
  title: props.blog.title,
  slug: props.blog.slug,
  excerpt: props.blog.excerpt || '',
  content: props.blog.content,
  featured_image: null as File | null,
  meta_title: props.blog.meta_title || '',
  meta_description: props.blog.meta_description || '',
  meta_keywords: props.blog.meta_keywords || '',
  status: props.blog.status,
  is_featured: props.blog.is_featured,
  published_at: props.blog.published_at || '',
  category_id: props.blog.category_id || '',
  author_id: props.blog.author_id || 1, // Ensure we have a default value
});

const { errors, processing } = form;

const imagePreview = ref<string | null>(null);
const fileInput = ref<HTMLInputElement>();

const triggerFileInput = () => {
  fileInput.value?.click();
};

const generateSlug = () => {
  if (form.title && form.slug === props.blog.slug) {
    form.slug = form.title
      .toLowerCase()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-')
      .trim();
  }
};

const handleFileUpload = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const file = target.files?.[0];
  
  console.log('File upload event:', { file, hasFile: !!file });
  
  if (file) {
    console.log('File selected:', {
      name: file.name,
      size: file.size,
      type: file.type
    });
    
    form.featured_image = file;
    
    const reader = new FileReader();
    reader.onload = (e) => {
      imagePreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);
  }
};

const removeImage = () => {
  form.featured_image = null;
  imagePreview.value = null;
  if (fileInput.value) {
    fileInput.value.value = '';
  }
};

const submit = () => {
  console.log('=== SUBMIT FUNCTION CALLED ===');
  
  // Debug: log current form state
  console.log('Current form state:', {
    title: form.title,
    content: form.content,
    status: form.status,
    author_id: form.author_id,
    hasFile: !!form.featured_image,
    fileDetails: form.featured_image ? {
      name: form.featured_image.name,
      size: form.featured_image.size,
      type: form.featured_image.type
    } : null
  });
  
  // Debug validation
  console.log('Validation check:', {
    title: !!form.title,
    content: !!form.content,
    status: !!form.status,
    author_id: !!form.author_id,
    values: {
      title: form.title,
      content: form.content?.substring(0, 50) + '...',
      status: form.status,
      author_id: form.author_id
    }
  });
  
  // Validate required fields
  if (!form.title || !form.content || !form.status || !form.author_id) {
    alertError('Lengkapi Data', 'Judul, konten, status, dan penulis harus diisi.');
    return;
  }
  
  console.log('About to submit form with file:', {
    hasFile: !!form.featured_image,
    fileName: form.featured_image?.name
  });
  
  // Use form.post with method spoofing and forceFormData
  form.transform((data) => {
    const formData = new FormData();
    
    // Add all form fields
    Object.keys(data).forEach(key => {
      const value = (data as any)[key];
      if (key === 'featured_image' && value) {
        formData.append(key, value);
        console.log('Added file to FormData:', value.name);
      } else if (key === 'is_featured') {
        // Handle boolean field properly
        formData.append(key, value ? '1' : '0');
      } else if (value !== null && value !== undefined && value !== '') {
        formData.append(key, value.toString());
      }
    });

    // Add method spoofing
    formData.append('_method', 'PUT');

    return formData;
  }).post(`/admin/blogs/${props.blog.slug}`, {
    onSuccess: () => {
      console.log('Update successful with transform');
    },
    onError: (errors) => {
      console.error('Form errors:', errors);
      alertError('Gagal Memperbarui', 'Mohon periksa kembali formulir Anda.');
    }
  });
};
</script>
