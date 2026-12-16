<template>
  <StoreLayout>
    <SEO 
      :title="blog.meta_title || blog.title"
      :description="blog.meta_description || blog.excerpt || blog.title"
      :keywords="blog.meta_keywords || `${blog.category?.name || 'blog'}, digital printing`"
      type="article"
      :url="articleUrl"
      :image="blog.featured_image || undefined"
      :structuredData="blogStructuredData"
    />
    
    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-3">
      <div class="max-w-6xl mx-auto px-6">
        <nav class="flex items-center space-x-2 text-sm text-gray-600">
          <Link href="/" class="hover:text-red-600">Beranda</Link>
          <span>›</span>
          <Link href="/blog" class="hover:text-red-600">Blog</Link>
          <template v-if="blog.category">
            <span>›</span>
            <Link :href="`/blog/category/${blog.category.slug}`" class="hover:text-red-600">{{ blog.category.name }}</Link>
          </template>
          <span>›</span>
          <span class="text-gray-900 line-clamp-1">{{ blog.title }}</span>
        </nav>
      </div>
    </section>

    <!-- Main Content -->
    <section class="py-8 bg-white">
      <div class="max-w-6xl mx-auto px-6">
                 <div class="flex flex-col lg:flex-row gap-8">
           <!-- Article Content -->
           <div class="lg:w-2/3">
             <!-- Article Title -->
             <div class="mb-6">
               <h1 class="text-3xl lg:text-4xl font-bold text-red-600 mb-4 leading-tight">
                 {{ blog.title }}
               </h1>
               
               <!-- Article Meta -->
               <div class="flex items-center gap-4 text-sm text-gray-600 mb-6">
                 <div class="flex items-center space-x-2">
                   <span class="font-medium">Redaksi Daeng Digital Printing</span>
                   <div class="w-2 h-2 bg-red-600 rounded-full"></div>
                 </div>
                 <time v-if="blog.published_at" :datetime="blog.published_at">{{ blog.formatted_published_at }}</time>
                 <span v-if="blog.reading_time">{{ blog.reading_time }}</span>
               </div>
             </div>

             <!-- Featured Image -->
             <div class="mb-6">
               <div class="w-full h-80 bg-gradient-to-br from-red-500 to-red-600 rounded-lg overflow-hidden">
                 <img 
                   v-if="blog.featured_image" 
                   :src="blog.featured_image" 
                   :alt="blog.title"
                   width="1200"
                   height="630"
                   fetchpriority="high"
                   class="w-full h-full object-cover"
                   @error="($event.target as HTMLImageElement).style.display = 'none'"
                 />
                 <div v-if="!blog.featured_image" class="w-full h-full flex items-center justify-center">
                   <span class="text-white text-6xl font-bold">{{ blog.title.charAt(0) }}</span>
                 </div>
               </div>
             </div>
             
                           <!-- Article Body -->
              <article class="prose prose-lg max-w-none blog-content">
                <div v-html="blog.content"></div>
              </article>

             <!-- Produk yang dibahas artikel -->
             <section v-if="relatedProducts && relatedProducts.length" class="mt-10 p-5 rounded-2xl bg-red-50 border border-red-100">
               <h2 class="text-xl font-bold text-gray-900 mb-4">Pesan Produknya di Daeng Digital Printing</h2>
               <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                 <Link
                   v-for="product in relatedProducts"
                   :key="product.id"
                   :href="`/products/${product.slug}`"
                   class="block bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow"
                 >
                   <img v-if="product.image" :src="product.image" :alt="product.name" loading="lazy" width="200" height="200" class="w-full aspect-square object-cover" />
                   <span class="block p-2 text-sm font-semibold text-gray-900 line-clamp-2">{{ product.name }}</span>
                   <span class="block px-2 pb-2 text-sm font-bold text-red-600">Rp {{ product.price.toLocaleString('id-ID') }}</span>
                 </Link>
               </div>
             </section>

             <!-- Article Footer -->
             <div class="mt-12 pt-8 border-t border-gray-200">
               <div class="flex items-center justify-between">
                 <div class="flex items-center space-x-4">
                   <span class="text-gray-600 font-medium">Bagikan artikel:</span>
                   <div class="flex space-x-3">
                     <a :href="`https://wa.me/?text=${encodeURIComponent(blog.title + ' ' + articleUrl)}`" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp" class="inline-flex items-center h-10 px-4 rounded-full bg-green-600 text-white text-sm font-semibold hover:bg-green-700">WhatsApp</a>
                     <a :href="`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(articleUrl)}`" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook" class="inline-flex items-center h-10 px-4 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Facebook</a>
                     <a :href="`https://x.com/intent/post?url=${encodeURIComponent(articleUrl)}&text=${encodeURIComponent(blog.title)}`" target="_blank" rel="noopener" aria-label="Bagikan ke X" class="inline-flex items-center h-10 px-4 rounded-full bg-gray-900 text-white text-sm font-semibold hover:bg-black">X</a>
                   </div>
                 </div>
                 <Link 
                   href="/blog"
                   class="text-red-600 hover:text-red-700 font-medium"
                 >
                   ← Kembali ke Blog
                 </Link>
               </div>
             </div>
           </div>

           <!-- Sidebar -->
           <div class="lg:w-1/3">
            <!-- Tag Populer -->
            <div v-if="popularTags && popularTags.length > 0" class="mb-8">
              <h2 class="text-lg font-semibold text-gray-700 mb-4">Tag Populer</h2>
              <div class="flex flex-wrap gap-2">
                <Link 
                  v-for="tag in popularTags" 
                  :key="tag"
                  :href="`/blog/tag/${encodeURIComponent(tag)}`"
                  class="px-4 py-2 bg-red-600 text-white text-sm rounded-full hover:bg-red-700 transition-colors cursor-pointer"
                >
                  {{ tag }}
                </Link>
              </div>
            </div>

                        <!-- Post Populer -->
            <div class="sticky top-4">
              <h2 class="text-xl font-bold text-gray-800 mb-6">Artikel Terbaru</h2>
              <div class="space-y-3">
                <div 
                  v-for="(popularBlog, index) in recentBlogs.slice(0, 8)" 
                  :key="popularBlog.id"
                  class="flex items-start space-x-4 p-2 hover:bg-gray-50 rounded-lg transition-all duration-200"
                >
                  <div class="flex-shrink-0">
                    <span class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-gray-500 to-gray-600 text-white text-lg font-bold rounded-xl shadow-lg">
                      #{{ index + 1 }}
                    </span>
                  </div>
                  <div class="flex-1 min-w-0">
                    <Link 
                      :href="`/blog/${popularBlog.slug}`"
                      class="text-lg font-bold text-gray-900 hover:text-red-600 line-clamp-2 leading-tight block"
                    >
                      {{ popularBlog.title }}
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Artikel Terkait -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-6xl mx-auto px-6">
        <div class="flex items-center justify-between mb-8">
          <h2 class="text-2xl font-bold text-gray-900">Artikel Terkait</h2>
          <div class="flex items-center space-x-2">
            <button 
              @click="scrollLeft" 
              class="w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full flex items-center justify-center transition-colors"
              :disabled="canScrollLeft"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
            <button 
              @click="scrollRight" 
              class="w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full flex items-center justify-center transition-colors"
              :disabled="canScrollRight"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>
          </div>
        </div>
        
        <div class="relative">
          <div 
            ref="scrollContainer" 
            class="flex space-x-6 overflow-x-auto scrollbar-hide scroll-smooth pb-4"
            @scroll="handleScroll"
          >
                         <Link 
               v-for="relatedBlog in relatedBlogs" 
               :key="relatedBlog.id"
               :href="`/blog/${relatedBlog.slug}`"
               class="flex-shrink-0 w-80 bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 cursor-pointer"
             >
               <div class="relative">
                 <div class="w-full h-48 bg-gradient-to-br from-red-500 to-red-600 rounded-t-xl overflow-hidden">
                   <img 
                     v-if="relatedBlog.featured_image" 
                     :src="relatedBlog.featured_image" 
                     :alt="relatedBlog.title"
                     class="w-full h-full object-cover"
                     @error="($event.target as HTMLImageElement).style.display = 'none'"
                   />
                   <div v-if="!relatedBlog.featured_image" class="text-white text-4xl font-bold w-full h-full flex items-center justify-center">
                     {{ relatedBlog.title.charAt(0) }}
                   </div>
                 </div>
                 <div class="absolute top-3 left-3">
                   <span class="px-3 py-1 bg-red-600 text-white text-xs font-semibold rounded-full">
                     {{ relatedBlog.category?.name || 'Blog' }}
                   </span>
                 </div>
               </div>
               
               <div class="p-6">
                 <div class="flex items-center text-xs text-gray-500 mb-3">
                   <span>{{ relatedBlog.formatted_published_at }}</span>
                   <span class="mx-2">•</span>
                   <span>{{ relatedBlog.reading_time }}</span>
                 </div>
                 
                 <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 leading-tight">
                   {{ relatedBlog.title }}
                 </h3>
                 
                 <p class="text-gray-600 text-sm line-clamp-3 leading-relaxed mb-4">
                   {{ relatedBlog.excerpt }}
                 </p>
               </div>
             </Link>
           </div>
           
           <!-- Scroll Indicator -->
          <div class="flex justify-center mt-6 space-x-2">
            <div 
              v-for="(_, index) in Math.ceil(relatedBlogs.length / 3)" 
              :key="index"
              class="w-2 h-2 rounded-full transition-colors"
              :class="currentPage === index ? 'bg-red-600' : 'bg-gray-300'"
            ></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-800 mt-16">
      <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-4 gap-8">
          <!-- Download App -->
          <div>
            <img 
              src="/logo.png" 
              alt="Daeng Digital Printing" 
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
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Print on Paper</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Kalender</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Large Sticker</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Perlengkapan Bisnis</Link></li>
              <li><Link href="/products" class="text-gray-600 hover:text-gray-800 transition-colors">Merchandise</Link></li>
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
        
        <div class="border-t border-gray-300 mt-8 pt-8">
          <div class="flex items-center justify-between">
            <div>
              <h5 class="font-semibold mb-2">Find Us</h5>
              <p class="text-gray-600 text-sm">Jl. Perintis Kemerdekaan, Makassar</p>
              <p class="text-gray-600 text-sm">Phone: +62 851 5920 5506</p>
            </div>
            <div class="flex space-x-4">
              <a
                v-if="$page.props.storeWhatsapp"
                :href="`https://wa.me/${$page.props.storeWhatsapp}`"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center h-10 px-4 rounded-full bg-green-600 text-sm font-semibold text-white hover:bg-green-700 transition-colors"
              >
                Chat WhatsApp
              </a>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </StoreLayout>
</template>

<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import { ref, computed, onMounted } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';

// Alamat situs yang sedang dipakai (bukan domain yang ditulis tetap)
const siteUrl: string = ((usePage().props as any).ziggy?.url as string | undefined) || (typeof window !== 'undefined' ? window.location.origin : '');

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
  view_count: number;
  formatted_published_at: string;
  published_at?: string | null;
  updated_at?: string | null;
  meta_title?: string | null;
  meta_description?: string | null;
  meta_keywords?: string | null;
  reading_time: string;
  author: Author;
  category: Category | null;
}

interface RelatedProduct {
  id: number;
  name: string;
  slug: string;
  price: number;
  image: string | null;
}

interface Props {
  blog: Blog;
  relatedBlogs: Blog[];
  recentBlogs: Blog[];
  popularTags: string[];
  relatedProducts?: RelatedProduct[];
}

const props = defineProps<Props>();

const articleUrl = computed(() => `${siteUrl}/blog/${props.blog.slug}`);

const blogStructuredData = computed(() => {
    const breadcrumb = [
        { name: 'Beranda', item: siteUrl },
        { name: 'Blog', item: `${siteUrl}/blog` },
        ...(props.blog.category ? [{ name: props.blog.category.name, item: `${siteUrl}/blog/category/${props.blog.category.slug}` }] : []),
        { name: props.blog.title, item: articleUrl.value },
    ];

    return [
        {
            '@context': 'https://schema.org',
            '@type': 'BlogPosting',
            'mainEntityOfPage': { '@type': 'WebPage', '@id': articleUrl.value },
            'headline': props.blog.title.slice(0, 110),
            'description': props.blog.meta_description || props.blog.excerpt || props.blog.title,
            ...(props.blog.featured_image ? { 'image': [props.blog.featured_image] } : {}),
            // Format ISO 8601 (Google tidak membaca "14 Aug 2025")
            ...(props.blog.published_at ? { 'datePublished': props.blog.published_at } : {}),
            ...(props.blog.updated_at || props.blog.published_at ? { 'dateModified': props.blog.updated_at || props.blog.published_at } : {}),
            ...(props.blog.category ? { 'articleSection': props.blog.category.name } : {}),
            'inLanguage': 'id-ID',
            'author': {
                '@type': 'Organization',
                'name': 'Daeng Digital Printing',
                'url': siteUrl,
            },
            'publisher': {
                '@type': 'Organization',
                'name': 'Daeng Digital Printing',
                'logo': {
                    '@type': 'ImageObject',
                    'url': `${siteUrl}/images/logo.png`
                }
            }
        },
        {
            '@context': 'https://schema.org',
            '@type': 'BreadcrumbList',
            'itemListElement': breadcrumb.map((crumb, index) => ({
                '@type': 'ListItem',
                'position': index + 1,
                'name': crumb.name,
                'item': crumb.item,
            })),
        },
    ];
});

// Scroll functionality for related articles
const scrollContainer = ref<HTMLElement>();
const currentPage = ref(0);

const canScrollLeft = computed(() => currentPage.value === 0);
const canScrollRight = computed(() => {
  if (!scrollContainer.value) return false;
  const maxScroll = scrollContainer.value.scrollWidth - scrollContainer.value.clientWidth;
  return scrollContainer.value.scrollLeft >= maxScroll;
});

const scrollLeft = () => {
  if (!scrollContainer.value || canScrollLeft.value) return;
  
  const container = scrollContainer.value;
  const cardWidth = 320; // w-80 = 320px
  const spacing = 24; // space-x-6 = 24px
  const scrollAmount = cardWidth + spacing;
  
  container.scrollBy({
    left: -scrollAmount,
    behavior: 'smooth'
  });
  
  currentPage.value = Math.max(0, currentPage.value - 1);
};

const scrollRight = () => {
  if (!scrollContainer.value || canScrollRight.value) return;
  
  const container = scrollContainer.value;
  const cardWidth = 320; // w-80 = 320px
  const spacing = 24; // space-x-6 = 24px
  const scrollAmount = cardWidth + spacing;
  
  container.scrollBy({
    left: scrollAmount,
    behavior: 'smooth'
  });
  
  currentPage.value = Math.min(
    Math.ceil(props.relatedBlogs.length / 3) - 1,
    currentPage.value + 1
  );
};

const handleScroll = () => {
  if (!scrollContainer.value) return;
  
  const container = scrollContainer.value;
  const cardWidth = 320; // w-80 = 320px
  const spacing = 24; // space-x-6 = 24px
  const scrollAmount = cardWidth + spacing;
  
  currentPage.value = Math.round(container.scrollLeft / scrollAmount);
};

onMounted(() => {
  // Initialize scroll position
  if (scrollContainer.value) {
    currentPage.value = 0;
  }
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Sticky sidebar */
@media (min-width: 1024px) {
  .sticky {
    position: sticky;
    top: 1rem;
  }
}

/* Tag styles */
.tag-popular {
  transition: all 0.2s ease;
}

.tag-popular:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Custom prose styles */
.prose h2 {
  font-size: 1.5rem;
  font-weight: 700;
  color: #111827;
  margin-bottom: 1.5rem;
  margin-top: 2.5rem;
}

.prose h3 {
  font-size: 1.25rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 1rem;
  margin-top: 2rem;
}

.prose p {
  color: #374151;
  margin-bottom: 1.5rem;
  line-height: 1.75;
  font-size: 1.1rem;
}

.prose ul {
  margin-bottom: 1.5rem;
  margin-top: 1rem;
}

.prose li {
  color: #374151;
  margin-bottom: 0.5rem;
  line-height: 1.6;
}

.prose strong {
  font-weight: 600;
  color: #111827;
}

/* Article content specific styles */
.article-content {
  line-height: 1.8;
}

.article-content p {
  margin-bottom: 1.8rem;
  text-align: justify;
  text-justify: inter-word;
}

.article-content h1 {
  font-size: 2.5rem;
  font-weight: 800;
  color: #111827;
  margin-top: 3rem;
  margin-bottom: 2rem;
  line-height: 1.2;
  border-bottom: 3px solid #ef4444;
  padding-bottom: 1rem;
}

.article-content h2 {
  font-size: 2rem;
  font-weight: 700;
  color: #1f2937;
  margin-top: 3rem;
  margin-bottom: 2rem;
  padding-bottom: 0.5rem;
  border-bottom: 2px solid #f3f4f6;
}

.article-content h3 {
  font-size: 1.5rem;
  font-weight: 600;
  color: #374151;
  margin-top: 2.5rem;
  margin-bottom: 1.5rem;
}

.article-content h4 {
  font-size: 1.25rem;
  font-weight: 600;
  color: #4b5563;
  margin-top: 2rem;
  margin-bottom: 1rem;
}

.article-content h5 {
  font-size: 1.125rem;
  font-weight: 600;
  color: #6b7280;
  margin-top: 1.5rem;
  margin-bottom: 0.75rem;
}

.article-content h6 {
  font-size: 1rem;
  font-weight: 600;
  color: #9ca3af;
  margin-top: 1.25rem;
  margin-bottom: 0.5rem;
}

.article-content ul {
  margin: 2rem 0;
  padding-left: 1.5rem;
}

.article-content ol {
  margin: 2rem 0;
  padding-left: 1.5rem;
}

.article-content li {
  margin-bottom: 0.8rem;
  line-height: 1.7;
}

.article-content strong {
  font-weight: 700;
  color: #111827;
}

.article-content blockquote {
  border-left: 4px solid #ef4444;
  padding-left: 1.5rem;
  margin: 2rem 0;
  font-style: italic;
  color: #6b7280;
  background-color: #f9fafb;
  padding: 1.5rem;
  border-radius: 0.5rem;
}

.article-content table {
  width: 100%;
  border-collapse: collapse;
  margin: 2rem 0;
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  overflow: hidden;
}

.article-content th {
  background-color: #f9fafb;
  padding: 1rem;
  text-align: left;
  font-weight: 600;
  color: #374151;
  border-bottom: 1px solid #e5e7eb;
}

.article-content td {
  padding: 1rem;
  border-bottom: 1px solid #e5e7eb;
  color: #374151;
}

.article-content tr:hover {
  background-color: #f9fafb;
}

/* Hide scrollbar for webkit browsers */
.scrollbar-hide {
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;  /* Firefox */
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;
}

/* Smooth scrolling */
.scroll-smooth {
  scroll-behavior: smooth;
}
</style>
