<template>
  <StoreLayout>
    <SEO 
      :title="blog.title"
      :description="blog.excerpt || blog.title"
      :keywords="`${blog.category?.name || 'blog'}, digital printing, ${blog.title}`"
      type="article"
      :image="blog.featured_image || ''"
      :structuredData="blogStructuredData"
    />
    
    <!-- Breadcrumb -->
    <section class="bg-gray-50 py-3">
      <div class="max-w-6xl mx-auto px-6">
        <nav class="flex items-center space-x-2 text-sm text-gray-600">
          <Link href="/" class="hover:text-red-600">Beranda</Link>
          <span>›</span>
          <Link href="/blog" class="hover:text-red-600">Blog</Link>
          <span>›</span>
          <span class="text-gray-900">{{ blog.title }}</span>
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
                   <span class="font-medium">Redaksi</span>
                   <div class="w-2 h-2 bg-red-600 rounded-full"></div>
                 </div>
                 <span>{{ blog.formatted_published_at }}</span>
               </div>
             </div>

             <!-- Featured Image -->
             <div class="mb-6">
               <div class="w-full h-80 bg-gradient-to-br from-red-500 to-red-600 rounded-lg overflow-hidden">
                 <img 
                   v-if="blog.featured_image" 
                   :src="blog.featured_image" 
                   :alt="blog.title"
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

             <!-- Article Footer -->
             <div class="mt-12 pt-8 border-t border-gray-200">
               <div class="flex items-center justify-between">
                 <div class="flex items-center space-x-4">
                   <span class="text-gray-600 font-medium">Bagikan artikel:</span>
                   <div class="flex space-x-3">
                     <button class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full flex items-center justify-center hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                       <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                         <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                       </svg>
                     </button>
                     <button class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-full flex items-center justify-center hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                       <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                         <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.654 3.107 3.4-.66zm-1.977-7.584c.407-.66 1.08-1.075 1.793-1.075.275 0 .545.052.797.155.252.103.487.249.697.435.21.187.39.4.535.64.145.242.252.51.318.793.066.283.082.58.048.873-.034.292-.116.573-.243.834-.127.262-.297.498-.504.704-.207.206-.449.367-.72.479-.271.112-.566.168-.868.168-.275 0-.545-.052-.797-.155-.252-.103-.487-.249-.697-.435-.21-.187-.39-.4-.535-.64-.145-.242-.252-.51-.318-.793-.066-.283-.082-.58-.048-.873.034-.292.116-.573.243-.834.127-.262.297-.498.504-.704.207-.206.449-.367.72-.479.271-.112.566-.168.868-.168.275 0 .545.052.797.155.252.103.487.249.697.435.21.187.39.4.535.64.145.242.252.51.318.793.066.283.082.58.048.873-.034.292-.116.573-.243.834-.127.262-.297.498-.504.704-.207.206-.449.367-.72.479-.271.112-.566.168-.868.168z"/>
                       </svg>
                     </button>
                     <button class="w-10 h-10 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-full flex items-center justify-center hover:from-red-600 hover:to-red-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                       <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                         <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-5.934 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                       </svg>
                     </button>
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
              <h3 class="text-lg font-semibold text-gray-700 mb-4">Tag Populer</h3>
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
              <h3 class="text-xl font-bold text-gray-800 mb-6">Post Populer</h3>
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
              <li><Link href="/privacy-policy" class="text-gray-600 hover:text-gray-800 transition-colors">Privacy Policy</Link></li>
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
              <a href="#" class="w-10 h-10 bg-gray-800/20 rounded-full flex items-center justify-center hover:bg-gray-800/30 transition-colors">
                <span class="text-sm font-bold text-white">f</span>
              </a>
              <a href="#" class="w-10 h-10 bg-gray-800/20 rounded-full flex items-center justify-center hover:bg-gray-800/30 transition-colors">
                <span class="text-sm font-bold text-white">📷</span>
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
  reading_time: string;
  author: Author;
  category: Category | null;
}

interface Props {
  blog: Blog;
  relatedBlogs: Blog[];
  recentBlogs: Blog[];
  popularTags: string[];
}

const props = defineProps<Props>();

const blogStructuredData = computed(() => [
    {
        '@context': 'https://schema.org',
        '@type': 'Article',
        'headline': props.blog.title,
        'description': props.blog.excerpt || props.blog.title,
        'image': props.blog.featured_image || '',
        'datePublished': props.blog.formatted_published_at || '',
        'author': {
            '@type': 'Person',
            'name': props.blog.author?.name || 'Daeng Digital Printing'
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
        'itemListElement': [
            {
                '@type': 'ListItem',
                'position': 1,
                'name': 'Beranda',
                'item': siteUrl
            },
            {
                '@type': 'ListItem',
                'position': 2,
                'name': 'Blog',
                'item': `${siteUrl}/blog`
            },
            {
                '@type': 'ListItem',
                'position': 3,
                'name': props.blog.title,
                'item': `${siteUrl}/blog/${props.blog.slug}`
            }
        ]
    }
]);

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
