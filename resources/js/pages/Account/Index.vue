<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ConfirmLogoutModal from '@/components/ConfirmLogoutModal.vue';
import EditProfileModal from '@/components/EditProfileModal.vue';
import ProfilePhotoUpload from '@/components/ProfilePhotoUpload.vue';
import AddressModal from '@/components/AddressModal.vue';
import { alertConfirm } from '@/lib/sweetalert';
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
    const result = await alertConfirm(
        'Hapus Alamat',
        'Alamat akan dihapus secara permanen',
        'Hapus'
    );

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
        <Head title="Akun Saya - Daeng Digital Printing" />

        <div class="min-h-screen bg-gray-50 pb-12">
            <!-- Desktop Breadcrumb & Header -->
            <div class="hidden lg:block bg-white border-b border-gray-100 mb-6 mt-2">
                <div class="max-w-7xl mx-auto px-6 py-4">
                    <div class="flex items-center text-sm text-gray-500 mb-2">
                        <Link href="/" class="hover:text-red-600 transition-colors">Beranda</Link>
                        <ChevronRight class="w-4 h-4 mx-2" />
                        <span class="text-gray-900 font-medium">Akun Saya</span>
                    </div>
                    <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Akun Saya</h1>
                </div>
            </div>

            <!-- Mobile Header -->
            <div class="lg:hidden px-4 py-4 mb-2">
                <h1 class="text-xl font-bold text-gray-900">Akun</h1>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-4 lg:gap-8">
                    <!-- Left Column: User Profile Sidebar (Desktop) -->
                    <div class="lg:w-1/3 space-y-4">
                        <!-- User Profile Card -->
                        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                            <div class="h-16 bg-gradient-to-r from-red-600 to-red-700"></div>
                            <div class="px-6 pb-4 lg:pb-6 -mt-10">
                                <div class="relative inline-block mb-3">
                                    <div class="w-20 h-20 bg-white p-1 rounded-full border border-gray-100">
                                        <div class="w-full h-full bg-gray-50 rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                                            <img 
                                                v-if="props.user.avatar" 
                                                :src="props.user.avatar" 
                                                :alt="props.user.name"
                                                class="w-full h-full object-cover"
                                            />
                                            <User v-else class="w-10 h-10 text-gray-400" />
                                        </div>
                                    </div>
                                    <button
                                        @click="openPhotoUpload"
                                        class="absolute bottom-0 right-0 w-7 h-7 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-all active:scale-95 border-2 border-white"
                                        title="Ganti Foto"
                                    >
                                        <Edit class="w-3.5 h-3.5" />
                                    </button>
                                </div>
                                
                                <div class="flex items-center justify-between mb-1">
                                    <div>
                                        <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight">{{ props.user.name }}</h2>
                                        <p class="text-[11px] font-bold text-gray-400">{{ props.user.email }}</p>
                                    </div>
                                    <button
                                        @click="openEditProfile"
                                        class="p-2 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors text-gray-600"
                                        title="Edit Profil"
                                    >
                                        <Edit class="w-5 h-5" />
                                    </button>
                                </div>

                                <div class="mt-2 pt-2 border-t border-gray-50 text-center">
                                    <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Total Pesanan</p>
                                    <p class="text-base font-black text-gray-900">{{ totalOrders }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Menu Sections - Sidebar Style on Desktop -->
                        <div class="hidden lg:block space-y-3">
                            <div
                                v-for="section in menuItems"
                                :key="section.section"
                                class="bg-white rounded-3xl border border-gray-100 overflow-hidden"
                            >
                                <div class="px-4 py-3 bg-gray-50 border-b border-gray-50">
                                    <h3 class="text-[10px] font-black text-gray-900 uppercase tracking-widest">{{ section.section }}</h3>
                                </div>
                                <div class="divide-y divide-gray-50">
                                    <Link
                                        v-for="item in section.items"
                                        :key="item.id"
                                        :href="item.href"
                                        class="flex items-center justify-between p-3.5 hover:bg-red-50 transition-colors group"
                                    >
                                        <div class="flex items-center space-x-3">
                                            <div class="w-9 h-9 bg-gray-50 rounded-xl flex items-center justify-center group-hover:bg-white transition-colors border border-gray-100">
                                                <component :is="item.icon" class="w-4 h-4 text-gray-600 group-hover:text-red-600" />
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-black text-gray-900 group-hover:text-red-700 tracking-tight">{{ item.title }}</h4>
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ item.description }}</p>
                                            </div>
                                        </div>
                                        <ChevronRight class="w-5 h-5 text-gray-400 group-hover:text-red-400 group-hover:translate-x-1 transition-all" />
                                    </Link>
                                </div>
                            </div>
                            
                            <!-- Logout Button Desktop -->
                            <button
                                @click="logout"
                                class="w-full flex items-center justify-center space-x-2 p-4 bg-white border border-red-100 text-red-600 rounded-3xl font-black text-[11px] uppercase tracking-widest hover:bg-red-50 transition-all active:scale-95"
                            >
                                <LogOut class="w-4 h-4" />
                                <span>Keluar Akun</span>
                            </button>
                        </div>
                    </div>

                    <!-- Right Column: Main Content -->
                    <div class="lg:w-2/3 space-y-3 lg:space-y-4">
                        <!-- Order Status Row -->
                        <div class="bg-white rounded-3xl border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-5">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-blue-50/50 rounded-xl flex items-center justify-center border border-blue-100">
                                        <Package class="w-5 h-5 text-blue-600" />
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Status Pesanan</h3>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Update hari ini</p>
                                    </div>
                                </div>
                                <Link
                                    href="/orders"
                                    class="text-red-600 hover:text-red-700 text-[10px] font-black uppercase tracking-widest flex items-center group"
                                >
                                    Semua <ChevronRight class="w-3 h-3 ml-1 group-hover:translate-x-1 transition-all" />
                                </Link>
                            </div>
                            
                            <div class="grid grid-cols-4 gap-4">
                                <!-- Status Items -->
                                <Link 
                                    v-for="(status, key) in [
                                        { id: 'pending', label: 'Belum Bayar', icon: Receipt, color: 'text-orange-500', bg: 'bg-orange-50' },
                                        { id: 'processing', label: 'Dikemas', icon: Package, color: 'text-blue-500', bg: 'bg-blue-50' },
                                        { id: 'shipped', label: 'Dikirim', icon: ShoppingBag, color: 'text-purple-500', bg: 'bg-purple-50' },
                                        { id: 'completed', label: 'Selesai', icon: Star, color: 'text-green-500', bg: 'bg-green-50' }
                                    ]" 
                                    :key="status.id"
                                    :href="`/orders?status=${status.id}`" 
                                    class="flex flex-col items-center p-2 lg:p-4 rounded-2xl hover:bg-gray-50 transition-all duration-300 group"
                                >
                                    <div class="relative mb-2 lg:mb-3">
                                        <div :class="[status.bg, 'w-10 h-10 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110 border border-white lg:border-none']">
                                            <component :is="status.icon" :class="['w-5 h-5 lg:w-7 lg:h-7', status.color]" />
                                        </div>
                                        <div v-if="props.orderStatusCounts[status.id as keyof typeof props.orderStatusCounts] > 0" 
                                             class="absolute -top-2 -right-2 min-w-[22px] h-[22px] bg-red-600 rounded-full flex items-center justify-center px-1.5 border-2 border-white shadow-sm">
                                            <span class="text-[10px] text-white font-bold">{{ props.orderStatusCounts[status.id as keyof typeof props.orderStatusCounts] }}</span>
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold text-gray-700 text-center tracking-tight">{{ status.label }}</span>
                                </Link>
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="bg-white rounded-3xl border border-gray-100 p-6">
                            <div class="flex items-center justify-between mb-5">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-50/50 rounded-xl flex items-center justify-center border border-green-100">
                                        <MapPin class="w-6 h-6 text-green-600" />
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Alamat Pengiriman</h3>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Atur lokasi pengiriman</p>
                                    </div>
                                </div>
                                <button
                                    @click="openAddressModal()"
                                    class="px-5 py-2.5 bg-green-600 text-white text-[11px] font-black uppercase tracking-widest rounded-2xl hover:bg-green-700 transition-all active:scale-95 flex items-center border border-green-500"
                                >
                                    <Plus class="w-4 h-4 mr-1.5" />
                                    <span>Tambah</span>
                                </button>
                            </div>
                            
                            <div v-if="props.addresses.length === 0" class="text-center py-10 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-100">
                                <MapPin class="w-12 h-12 text-gray-200 mx-auto mb-3" />
                                <p class="text-gray-900 font-black text-[11px] uppercase tracking-widest">Belum Ada Alamat</p>
                                <p class="text-gray-400 text-[10px] uppercase font-bold tracking-widest">Tambahkan alamat untuk checkout</p>
                            </div>
                            
                            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div 
                                    v-for="address in props.addresses" 
                                    :key="address.id"
                                    class="relative border border-gray-100 rounded-3xl p-5 hover:border-green-300 hover:bg-green-50/10 transition-all duration-300 group"
                                >
                                    <div v-if="address.is_primary" class="absolute top-4 right-4 bg-green-100 text-green-800 text-[10px] uppercase font-bold px-2 py-0.5 rounded-lg">
                                        Utama
                                    </div>
                                    
                                    <div class="pr-12">
                                        <h4 class="font-black text-gray-900 uppercase tracking-tight mb-0.5 flex items-center text-sm">
                                            {{ address.name }}
                                        </h4>
                                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-3">{{ address.phone }}</p>
                                        <div class="space-y-1">
                                            <p class="text-sm text-gray-700 leading-relaxed font-medium">{{ address.address }}</p>
                                            <p class="text-xs text-gray-400 font-bold uppercase tracking-tight">{{ address.city }}, {{ address.postal_code }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 pt-4 border-t border-gray-50 flex items-center space-x-4">
                                        <button
                                            @click="openAddressModal(address)"
                                            class="text-[10px] font-black uppercase tracking-widest text-blue-600 hover:text-blue-700 flex items-center transition-all bg-blue-50 px-2 py-1 rounded-lg"
                                        >
                                            <Edit class="w-3 h-3 mr-1" /> Edit
                                        </button>
                                        <button
                                            @click="deleteAddress(address.id)"
                                            class="text-[10px] font-black uppercase tracking-widest text-red-600 hover:text-red-700 flex items-center transition-all bg-red-50 px-2 py-1 rounded-lg"
                                        >
                                            <Trash2 class="w-3 h-3 mr-1" /> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile-only Menu Sections (shown at bottom on mobile) -->
                        <div class="lg:hidden space-y-4 pb-6">
                            <div
                                v-for="section in menuItems"
                                :key="section.section"
                                class="bg-white rounded-3xl border border-gray-100 overflow-hidden"
                            >
                                <div class="px-3 py-2 bg-gray-50 border-b border-gray-50">
                                    <h3 class="text-[10px] font-black text-gray-900 uppercase tracking-widest">{{ section.section }}</h3>
                                </div>
                                <div class="divide-y divide-gray-50">
                                    <Link
                                        v-for="item in section.items"
                                        :key="item.id"
                                        :href="item.href"
                                        class="flex items-center justify-between p-3.5 active:bg-gray-50 transition-colors"
                                    >
                                        <div class="flex items-center space-x-3">
                                            <div class="w-9 h-9 bg-gray-50 rounded-xl flex items-center justify-center border border-gray-100">
                                                <component :is="item.icon" class="w-4 h-4 text-gray-500" />
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-black text-gray-900 tracking-tight">{{ item.title }}</h4>
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ item.description }}</p>
                                            </div>
                                        </div>
                                        <ChevronRight class="w-4 h-4 text-gray-400" />
                                    </Link>
                                </div>
                            </div>

                            <button
                                @click="logout"
                                class="w-full flex items-center justify-center space-x-2 py-4 bg-white border border-red-100 text-red-600 rounded-3xl font-black text-[11px] uppercase tracking-widest active:scale-95"
                            >
                                <LogOut class="w-4 h-4" />
                                <span>Keluar Sekarang</span>
                            </button>
                        </div>
                    </div>
                </div>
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
