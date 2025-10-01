<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ConfirmLogoutModal from '@/components/ConfirmLogoutModal.vue';
import ProfilePhotoUpload from '@/components/ProfilePhotoUpload.vue';
import { 
    User, 
    Package, 
    MapPin, 
    Settings, 
    Heart, 
    CreditCard, 
    HelpCircle, 
    LogOut,
    ChevronRight,
    Star,
    Calendar,
    Truck,
    CheckCircle,
    Clock
} from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
    email: string;
    phone?: string | null;
    avatar?: string | null;
    created_at?: string;
}

interface Order {
    id: number;
    order_number: string;
    total: number;
    status: string;
    created_at: string;
    items_count: number;
}

interface Props {
    user: User;
    recentOrders: Order[];
}

const props = defineProps<Props>();

// Modal state
const isLogoutModalOpen = ref(false);
const isPhotoUploadModalOpen = ref(false);

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'text-yellow-600 bg-yellow-100';
        case 'processing':
            return 'text-blue-600 bg-blue-100';
        case 'shipped':
            return 'text-purple-600 bg-purple-100';
        case 'delivered':
            return 'text-green-600 bg-green-100';
        case 'cancelled':
            return 'text-red-600 bg-red-100';
        default:
            return 'text-gray-600 bg-gray-100';
    }
};

const getStatusText = (status: string) => {
    switch (status) {
        case 'pending':
            return 'Menunggu Pembayaran';
        case 'processing':
            return 'Diproses';
        case 'shipped':
            return 'Dikirim';
        case 'delivered':
            return 'Diterima';
        case 'cancelled':
            return 'Dibatalkan';
        default:
            return status;
    }
};

const menuItems = [
    {
        id: 'orders',
        title: 'Pesanan Saya',
        description: 'Lihat riwayat pesanan',
        icon: Package,
        href: '/orders',
        badge: props.recentOrders?.length || 0
    },
    {
        id: 'wishlist',
        title: 'Wishlist',
        description: 'Produk yang disukai',
        icon: Heart,
        href: '/wishlist',
        badge: 0
    },
    {
        id: 'addresses',
        title: 'Alamat',
        description: 'Kelola alamat pengiriman',
        icon: MapPin,
        href: '/addresses',
        badge: 0
    },
    {
        id: 'payments',
        title: 'Metode Pembayaran',
        description: 'Kartu kredit, e-wallet',
        icon: CreditCard,
        href: '/payments',
        badge: 0
    },
    {
        id: 'settings',
        title: 'Pengaturan',
        description: 'Profil, notifikasi, keamanan',
        icon: Settings,
        href: '/settings',
        badge: 0
    },
    {
        id: 'help',
        title: 'Bantuan',
        description: 'FAQ, kontak support',
        icon: HelpCircle,
        href: '/help',
        badge: 0
    }
];

const logout = () => {
    isLogoutModalOpen.value = true;
};

const handleLogoutConfirm = () => {
    router.post('/logout');
};

const openPhotoUpload = () => {
    isPhotoUploadModalOpen.value = true;
};
</script>

<template>
    <StoreLayout>
        <Head title="Akun Saya - Daeng Digital Printing" />

        <div class="px-4 py-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Akun Saya</h1>
            </div>

            <!-- User Profile Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center overflow-hidden">
                            <img 
                                v-if="props.user.avatar" 
                                :src="props.user.avatar" 
                                :alt="props.user.name"
                                class="w-full h-full object-cover"
                            />
                            <User v-else class="w-8 h-8 text-green-600" />
                        </div>
                        <button
                            @click="openPhotoUpload"
                            class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-600 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors"
                        >
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-900">{{ props.user.name }}</h2>
                        <p class="text-gray-600">{{ props.user.email }}</p>
                        <p class="text-sm text-gray-500">Member sejak {{ formatDate(props.user.created_at || new Date().toISOString()) }}</p>
                    </div>
                    <Link
                        href="/profile/edit"
                        class="text-green-600 hover:text-green-700 text-sm font-medium"
                    >
                        Edit
                    </Link>
                </div>
            </div>

            <!-- Recent Orders -->
            <div v-if="props.recentOrders && props.recentOrders.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Pesanan Terbaru</h2>
                        <Link
                            href="/orders"
                            class="text-green-600 hover:text-green-700 text-sm font-medium"
                        >
                            Lihat Semua
                        </Link>
                    </div>
                </div>

                <div class="divide-y divide-gray-200">
                    <div
                        v-for="order in props.recentOrders.slice(0, 3)"
                        :key="order.id"
                        class="p-6"
                    >
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="font-medium text-gray-900">#{{ order.order_number }}</h3>
                                <p class="text-sm text-gray-500">{{ formatDate(order.created_at) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-green-600">{{ formatPrice(order.total) }}</p>
                                <span 
                                    class="inline-block px-2 py-1 text-xs rounded-full"
                                    :class="getStatusColor(order.status)"
                                >
                                    {{ getStatusText(order.status) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-600">{{ order.items_count }} item</p>
                            <Link
                                :href="`/orders/${order.id}`"
                                class="text-green-600 hover:text-green-700 text-sm font-medium"
                            >
                                Detail Pesanan
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Items -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="divide-y divide-gray-200">
                    <Link
                        v-for="item in menuItems"
                        :key="item.id"
                        :href="item.href"
                        class="flex items-center justify-between p-6 hover:bg-gray-50 transition-colors"
                    >
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <component :is="item.icon" class="w-5 h-5 text-green-600" />
                            </div>
                            <div>
                                <h3 class="font-medium text-gray-900">{{ item.title }}</h3>
                                <p class="text-sm text-gray-600">{{ item.description }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span v-if="item.badge > 0" class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                {{ item.badge }}
                            </span>
                            <ChevronRight class="w-5 h-5 text-gray-400" />
                        </div>
                    </Link>
                </div>
            </div>

            <!-- Logout Button -->
            <div class="mt-6">
                <button
                    @click="logout"
                    class="w-full bg-red-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-red-700 transition-colors flex items-center justify-center space-x-2"
                >
                    <LogOut class="w-5 h-5" />
                    <span>Keluar</span>
                </button>
            </div>
        </div>
        
        <!-- Logout Confirmation Modal -->
        <ConfirmLogoutModal 
            :is-open="isLogoutModalOpen"
            @close="isLogoutModalOpen = false"
            @confirm="handleLogoutConfirm"
        />
        
        <!-- Photo Upload Modal -->
        <ProfilePhotoUpload 
            :is-open="isPhotoUploadModalOpen"
            :current-photo="props.user.avatar"
            @close="isPhotoUploadModalOpen = false"
        />
    </StoreLayout>
</template> 
