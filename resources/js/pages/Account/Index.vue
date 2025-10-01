<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ConfirmLogoutModal from '@/components/ConfirmLogoutModal.vue';
import EditProfileModal from '@/components/EditProfileModal.vue';
import ProfilePhotoUpload from '@/components/ProfilePhotoUpload.vue';
import AddressModal from '@/components/AddressModal.vue';
import Swal from 'sweetalert2';
import {
    User,
    CreditCard,
    Star,
    ShoppingBag,
    Heart,
    AlertCircle,
    Headphones,
    ChevronRight,
    Receipt,
    LogOut,
    Package,
    Edit,
    MapPin,
    Plus,
    Trash2,
    Download
} from 'lucide-vue-next';

interface User {
    id: number;
    name: string;
    email: string;
    phone?: string | null;
    avatar?: string | null;
    balance: number;
    gopayBalance: number;
}

interface Address {
    id: number;
    name: string;
    phone: string;
    address: string;
    city: string;
    postal_code: string;
    is_primary: boolean;
}

interface Review {
    id: number;
    productName: string;
    productImage: string;
    rating: number;
    comment: string;
}

interface Props {
    user: User;
    reviews: Review[];
    addresses: Address[];
    orderStatusCounts: {
        pending: number;
        processing: number;
        shipped: number;
        completed: number;
    };
}

const props = defineProps<Props>();

// Computed properties
const totalOrders = computed(() => {
    return Object.values(props.orderStatusCounts).reduce((sum, count) => sum + count, 0);
});

// Modal state
const isLogoutModalOpen = ref(false);
const isEditProfileModalOpen = ref(false);
const isPhotoUploadModalOpen = ref(false);
const isAddressModalOpen = ref(false);
const selectedAddress = ref<Address | null>(null);
const isEditAddress = ref(false);

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const logout = () => {
    isLogoutModalOpen.value = true;
};

const handleLogoutConfirm = () => {
    router.post('/logout');
};

const openEditProfile = () => {
    isEditProfileModalOpen.value = true;
};

const openPhotoUpload = () => {
    isPhotoUploadModalOpen.value = true;
};

const openAddressModal = (address?: Address) => {
    selectedAddress.value = address || null;
    isEditAddress.value = !!address;
    isAddressModalOpen.value = true;
};

const deleteAddress = async (addressId: number) => {
    const result = await Swal.fire({
        title: 'Hapus Alamat',
        text: 'Alamat akan dihapus secara permanen',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        width: '320px',
        padding: '20px',
        customClass: {
            popup: 'swal2-compact'
        }
    });

    if (result.isConfirmed) {
        router.delete(`/addresses/${addressId}`);
    }
};

const menuItems = [
    // Orders & Transactions
    {
        section: 'Orders & Transactions',
        items: [
            {
                id: 'orders',
                title: 'Pesanan Saya',
                description: 'Lihat semua pesanan',
                icon: Package,
                href: '/orders',
                badge: null
            },
            {
                id: 'transactions',
                title: 'Riwayat Transaksi',
                description: 'Riwayat pembayaran',
                icon: CreditCard,
                href: '/transactions',
                badge: null
            }
        ]
    },
    // Shopping Actions
    {
        section: 'Shopping Actions',
        items: [
            {
                id: 'liked-products',
                title: 'Produk Favorit',
                description: 'Produk yang disukai',
                icon: Heart,
                href: '/liked-products',
                badge: null
            },
            {
                id: 'digital-downloads',
                title: 'Download Digital',
                description: 'Riwayat download produk digital',
                icon: Download,
                href: '/digital-products/download-history',
                badge: null
            }
        ]
    },
    // Support & Tools
    {
        section: 'Support & Tools',
        items: [
            {
                id: 'help',
                title: 'Bantuan Daeng Digital Printing Care',
                description: 'Layanan pelanggan',
                icon: Headphones,
                href: '/help',
                badge: null
            }
        ]
    }
];
</script>

<template>
    <StoreLayout>
        <Head title="Akun - Daeng Digital Printing" />

        <div class="px-3 py-4">
            <!-- Header -->
            <div class="mb-4">
                <h1 class="text-xl font-bold text-gray-900">Akun</h1>
            </div>

            <!-- User Profile Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-4">
                                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="relative">
                                    <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-orange-400 rounded-full flex items-center justify-center overflow-hidden">
                                        <img 
                                            v-if="props.user.avatar" 
                                            :src="props.user.avatar" 
                                            :alt="props.user.name"
                                            class="w-full h-full object-cover"
                                        />
                                        <User v-else class="w-6 h-6 text-white" />
                                    </div>
                                    <button
                                        @click="openPhotoUpload"
                                        class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-600 rounded-full flex items-center justify-center hover:bg-green-700 transition-colors"
                                        title="Ganti Foto"
                                    >
                                        <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-gray-900">{{ props.user.name }}</h2>
                                    <p class="text-sm text-gray-600">{{ props.user.email }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button
                                    @click="openEditProfile"
                                    class="p-2 hover:bg-gray-100 rounded-full transition-colors"
                                    title="Edit Profil"
                                >
                                    <Edit class="w-5 h-5 text-gray-600" />
                                </button>
                            </div>
                        </div>
            </div>

            <!-- Order Status Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-4">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <Package class="w-5 h-5 text-blue-600" />
                        <h3 class="text-base font-semibold text-gray-900">Status Pesanan</h3>
                        <span v-if="totalOrders > 0" class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full">
                            {{ totalOrders }} pesanan
                        </span>
                    </div>
                    <Link
                        href="/orders"
                        class="text-blue-600 hover:text-blue-700 text-sm font-medium"
                    >
                        Lihat Semua
                    </Link>
                </div>
                
                <div class="flex justify-between items-center">
                    <!-- Unpaid Orders -->
                    <Link href="/orders?status=pending" class="flex flex-col items-center space-y-2 group">
                        <div class="relative">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </div>
                            <div v-if="props.orderStatusCounts.pending > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                <span class="text-xs text-white font-bold">{{ props.orderStatusCounts.pending }}</span>
                            </div>
                        </div>
                        <span class="text-xs text-gray-700 text-center">Belum Bayar</span>
                    </Link>

                    <!-- Packaged Orders -->
                    <Link href="/orders?status=processing" class="flex flex-col items-center space-y-2 group">
                        <div class="relative">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                            </div>
                            <div v-if="props.orderStatusCounts.processing > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                <span class="text-xs text-white font-bold">{{ props.orderStatusCounts.processing }}</span>
                            </div>
                        </div>
                        <span class="text-xs text-gray-700 text-center">Dikemas</span>
                    </Link>

                    <!-- Shipped Orders -->
                    <Link href="/orders?status=shipped" class="flex flex-col items-center space-y-2 group">
                        <div class="relative">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <div v-if="props.orderStatusCounts.shipped > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                <span class="text-xs text-white font-bold">{{ props.orderStatusCounts.shipped }}</span>
                            </div>
                        </div>
                        <span class="text-xs text-gray-700 text-center">Dikirim</span>
                    </Link>

                    <!-- Give Rating -->
                    <Link href="/orders?status=completed" class="flex flex-col items-center space-y-2 group">
                        <div class="relative">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                            </div>
                            <div v-if="props.orderStatusCounts.completed > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center">
                                <span class="text-xs text-white font-bold">{{ props.orderStatusCounts.completed }}</span>
                            </div>
                        </div>
                        <span class="text-xs text-gray-700 text-center">Beri Penilaian</span>
                    </Link>
                </div>
            </div>

            <!-- Address Section -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-4">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center space-x-2">
                        <MapPin class="w-5 h-5 text-green-600" />
                        <h3 class="text-base font-semibold text-gray-900">Alamat Pengiriman</h3>
                    </div>
                    <button
                        @click="openAddressModal()"
                        class="flex items-center space-x-1 text-green-600 hover:text-green-700 text-sm font-medium"
                    >
                        <Plus class="w-4 h-4" />
                        <span>Tambah Alamat</span>
                    </button>
                </div>
                
                <div v-if="props.addresses.length === 0" class="text-center py-6">
                    <MapPin class="w-12 h-12 text-gray-300 mx-auto mb-2" />
                    <p class="text-gray-500 text-sm">Belum ada alamat tersimpan</p>
                    <p class="text-gray-400 text-xs">Tambahkan alamat untuk memudahkan checkout</p>
                </div>
                
                <div v-else class="space-y-3">
                    <div 
                        v-for="address in props.addresses" 
                        :key="address.id"
                        class="border border-gray-200 rounded-lg p-3 hover:border-green-300 transition-colors"
                    >
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <h4 class="font-medium text-gray-900">{{ address.name }}</h4>
                                    <span v-if="address.is_primary" class="bg-green-100 text-green-800 text-xs px-2 py-0.5 rounded-full">
                                        Utama
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-1">{{ address.phone }}</p>
                                <p class="text-sm text-gray-700">{{ address.address }}</p>
                                <p class="text-sm text-gray-600">{{ address.city }}, {{ address.postal_code }}</p>
                            </div>
                            <div class="flex items-center space-x-1 ml-2">
                                <button
                                    @click="openAddressModal(address)"
                                    class="p-1 text-gray-400 hover:text-green-600 transition-colors"
                                    title="Edit alamat"
                                >
                                    <Edit class="w-4 h-4" />
                                </button>
                                <button
                                    @click="deleteAddress(address.id)"
                                    class="p-1 text-gray-400 hover:text-red-600 transition-colors"
                                    title="Hapus alamat"
                                >
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Sections -->
            <div class="space-y-4">
                <div
                    v-for="section in menuItems"
                    :key="section.section"
                    class="bg-white rounded-lg shadow-sm border border-gray-200"
                >
                    <div class="p-3 border-b border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-900">{{ section.section }}</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <Link
                            v-for="item in section.items"
                            :key="item.id"
                            :href="item.href"
                            class="flex items-center justify-between p-3 hover:bg-gray-50 transition-colors"
                        >
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                    <component :is="item.icon" class="w-4 h-4 text-gray-600" />
                                </div>
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">{{ item.title }}</h4>
                                    <p class="text-xs text-gray-600">{{ item.description }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span
                                    v-if="item.badge"
                                    class="bg-red-500 text-white text-xs px-2 py-1 rounded-full"
                                >
                                    {{ item.badge }}
                                </span>
                                <ChevronRight class="w-4 h-4 text-gray-400" />
                            </div>
                        </Link>
                    </div>
                </div>
            </div>



            <!-- Logout Button -->
            <div class="mt-6">
                <button
                    @click="logout"
                    class="w-full bg-red-50 text-red-600 py-3 px-4 rounded-lg font-medium hover:bg-red-100 transition-colors flex items-center justify-center space-x-2"
                >
                    <LogOut class="w-4 h-4" />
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
        
        <!-- Edit Profile Modal -->
        <EditProfileModal 
            :is-open="isEditProfileModalOpen"
            :user="props.user"
            @close="isEditProfileModalOpen = false"
        />
        
        <!-- Photo Upload Modal -->
        <ProfilePhotoUpload 
            :is-open="isPhotoUploadModalOpen"
            :current-photo="props.user.avatar"
            @close="isPhotoUploadModalOpen = false"
        />
        
        <!-- Address Modal -->
        <AddressModal 
            :is-open="isAddressModalOpen"
            :address="selectedAddress"
            :is-edit="isEditAddress"
            @close="isAddressModalOpen = false"
        />
    </StoreLayout>
</template> 
