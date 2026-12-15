<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import SEO from '@/components/SEO.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import {
    ArrowLeft,
    Headphones,
    ShoppingBag,
    User,
    Package,
    Info,
    MessageCircle,
    Mail,
    Phone,
    Clock,
    MapPin,
    ChevronRight,
    ChevronDown,
    Truck,
    Receipt,
} from 'lucide-vue-next';

interface HelpItem {
    id: string;
    title: string;
    description: string;
    href?: string;
    answer?: string;
}

interface HelpCategory {
    id: string;
    title: string;
    icon: string;
    items: HelpItem[];
}

interface ContactInfo {
    whatsapp: string | null;
    whatsapp_label: string | null;
    email: string | null;
    phone: string | null;
    phone_label: string | null;
    hours: string | null;
    address: string | null;
}

const props = defineProps<{
    helpCategories: HelpCategory[];
    contactInfo: ContactInfo;
    isLoggedIn: boolean;
}>();

const icons: Record<string, any> = { 'shopping-bag': ShoppingBag, user: User, package: Package, info: Info };

const whatsappUrl = computed(() =>
    props.contactInfo.whatsapp
        ? `https://wa.me/${props.contactInfo.whatsapp}?text=${encodeURIComponent('Halo, saya butuh bantuan.')}`
        : null,
);

// Tautan internal (Inertia) vs alamat penuh dari server
const internalHref = (href: string) => {
    try {
        const url = new URL(href, 'https://x.invalid');
        return url.host === 'x.invalid' || (typeof window !== 'undefined' && url.host === window.location.host)
            ? url.pathname + url.search
            : href;
    } catch {
        return href;
    }
};
</script>

<template>
    <StoreLayout>
        <SEO
            title="Pusat Bantuan"
            description="Pusat bantuan Daeng Digital Printing: cara memesan, pembayaran, pengiriman, lacak pesanan, dan kontak layanan pelanggan."
            keywords="bantuan, layanan pelanggan, cara memesan, lacak pesanan, digital printing makassar"
        />

        <div class="min-h-screen bg-gray-50 pb-12">
            <div class="bg-white border-b border-gray-200">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-3">
                    <Link
                        :href="props.isLoggedIn ? '/account' : '/'"
                        :aria-label="props.isLoggedIn ? 'Kembali ke Akun' : 'Kembali ke Beranda'"
                        class="w-10 h-10 -ml-2 flex items-center justify-center rounded-full text-gray-600 hover:bg-gray-100"
                    >
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <h1 class="text-lg font-bold text-gray-900">Pusat Bantuan</h1>
                </div>
            </div>

            <div class="max-w-3xl mx-auto px-4 sm:px-6 py-4 space-y-4">
                <!-- Kontak -->
                <section class="bg-gradient-to-br from-red-600 to-red-700 rounded-2xl p-5 text-white">
                    <div class="flex items-center gap-3 mb-1">
                        <Headphones class="w-6 h-6" aria-hidden="true" />
                        <h2 class="text-lg font-bold">Butuh bantuan?</h2>
                    </div>
                    <p class="text-sm text-red-50 mb-4">
                        Hubungi kami<template v-if="props.contactInfo.hours"> ({{ props.contactInfo.hours }})</template>. Sertakan nomor pesanan agar kami bisa membantu lebih cepat.
                    </p>

                    <div class="grid gap-2 sm:grid-cols-3">
                        <a
                            v-if="whatsappUrl"
                            :href="whatsappUrl"
                            target="_blank"
                            rel="noopener"
                            class="flex items-center justify-center gap-2 h-11 rounded-xl bg-white text-red-700 font-semibold hover:bg-red-50"
                        >
                            <MessageCircle class="w-5 h-5" /> WhatsApp
                        </a>
                        <a
                            v-if="props.contactInfo.phone"
                            :href="`tel:${props.contactInfo.phone}`"
                            class="flex items-center justify-center gap-2 h-11 rounded-xl bg-white/15 border border-white/30 font-semibold hover:bg-white/25"
                        >
                            <Phone class="w-5 h-5" /> Telepon
                        </a>
                        <a
                            v-if="props.contactInfo.email"
                            :href="`mailto:${props.contactInfo.email}`"
                            class="flex items-center justify-center gap-2 h-11 rounded-xl bg-white/15 border border-white/30 font-semibold hover:bg-white/25"
                        >
                            <Mail class="w-5 h-5" /> Email
                        </a>
                    </div>

                    <dl class="mt-4 space-y-1 text-sm text-red-50">
                        <div v-if="props.contactInfo.whatsapp_label" class="flex gap-2"><dt class="sr-only">WhatsApp</dt><MessageCircle class="w-4 h-4 mt-0.5 flex-shrink-0" aria-hidden="true" /><dd>{{ props.contactInfo.whatsapp_label }}</dd></div>
                        <div v-if="props.contactInfo.phone_label" class="flex gap-2"><dt class="sr-only">Telepon</dt><Phone class="w-4 h-4 mt-0.5 flex-shrink-0" aria-hidden="true" /><dd>{{ props.contactInfo.phone_label }}</dd></div>
                        <div v-if="props.contactInfo.email" class="flex gap-2"><dt class="sr-only">Email</dt><Mail class="w-4 h-4 mt-0.5 flex-shrink-0" aria-hidden="true" /><dd class="break-all">{{ props.contactInfo.email }}</dd></div>
                    </dl>
                </section>

                <!-- Pintasan -->
                <div class="grid grid-cols-2 gap-3">
                    <Link href="/orders/tracking" class="flex items-center gap-3 p-4 bg-white rounded-2xl border border-gray-200 hover:border-red-200 hover:bg-red-50/40">
                        <Truck class="w-6 h-6 text-red-600 flex-shrink-0" aria-hidden="true" />
                        <span class="text-sm font-semibold text-gray-900">Lacak Pesanan</span>
                    </Link>
                    <Link
                        :href="props.isLoggedIn ? '/orders' : '/how-to-order'"
                        class="flex items-center gap-3 p-4 bg-white rounded-2xl border border-gray-200 hover:border-red-200 hover:bg-red-50/40"
                    >
                        <component :is="props.isLoggedIn ? Receipt : ShoppingBag" class="w-6 h-6 text-red-600 flex-shrink-0" aria-hidden="true" />
                        <span class="text-sm font-semibold text-gray-900">{{ props.isLoggedIn ? 'Pesanan Saya' : 'Cara Memesan' }}</span>
                    </Link>
                </div>

                <!-- Topik -->
                <section
                    v-for="category in props.helpCategories"
                    :key="category.id"
                    class="bg-white rounded-2xl border border-gray-200 overflow-hidden"
                    :aria-labelledby="`help-${category.id}`"
                >
                    <h2 :id="`help-${category.id}`" class="px-4 py-3 border-b border-gray-100 flex items-center gap-2 font-bold text-gray-900">
                        <component :is="icons[category.icon] || Headphones" class="w-5 h-5 text-red-600" aria-hidden="true" />
                        {{ category.title }}
                    </h2>

                    <ul class="divide-y divide-gray-100">
                        <li v-for="item in category.items" :key="item.id">
                            <Link v-if="item.href" :href="internalHref(item.href)" class="flex items-center justify-between gap-3 p-4 hover:bg-gray-50">
                                <span>
                                    <span class="block font-semibold text-gray-900">{{ item.title }}</span>
                                    <span class="block text-sm text-gray-600">{{ item.description }}</span>
                                </span>
                                <ChevronRight class="w-5 h-5 text-gray-400 flex-shrink-0" aria-hidden="true" />
                            </Link>

                            <details v-else class="group">
                                <summary class="flex items-center justify-between gap-3 p-4 cursor-pointer list-none hover:bg-gray-50 [&::-webkit-details-marker]:hidden">
                                    <span>
                                        <span class="block font-semibold text-gray-900">{{ item.title }}</span>
                                        <span class="block text-sm text-gray-600">{{ item.description }}</span>
                                    </span>
                                    <ChevronDown class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform group-open:rotate-180" aria-hidden="true" />
                                </summary>
                                <p class="px-4 pb-4 text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ item.answer }}</p>
                            </details>
                        </li>
                    </ul>
                </section>

                <!-- Info toko -->
                <section v-if="props.contactInfo.hours || props.contactInfo.address" class="bg-white rounded-2xl border border-gray-200 p-4 space-y-3">
                    <h2 class="font-bold text-gray-900">Informasi Toko</h2>
                    <div v-if="props.contactInfo.hours" class="flex items-start gap-3">
                        <Clock class="w-5 h-5 text-gray-400 mt-0.5" aria-hidden="true" />
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Jam Layanan</p>
                            <p class="text-sm text-gray-600">{{ props.contactInfo.hours }}</p>
                        </div>
                    </div>
                    <div v-if="props.contactInfo.address" class="flex items-start gap-3">
                        <MapPin class="w-5 h-5 text-gray-400 mt-0.5" aria-hidden="true" />
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Alamat</p>
                            <p class="text-sm text-gray-600">{{ props.contactInfo.address }}</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </StoreLayout>
</template>
