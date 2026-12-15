<script setup lang="ts">
import { ref } from 'vue';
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
    Headphones,
    ChevronRight,
    Receipt,
    LogOut,
    Package,
    Edit,
    MapPin,
    Plus,
    Trash2,
    Download,
    KeyRound,
    Truck,
} from 'lucide-vue-next';

interface UserData {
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
    province_id?: number;
    province_name?: string;
    city_id?: number;
    city_name?: string;
    district_id?: number;
    district_name?: string;
    subdistrict_id?: number;
    subdistrict_name?: string;
    postal_code: string;
    is_primary: boolean;
}

interface Props {
    user: UserData;
    addresses: Address[];
    orderStatusCounts: {
        pending: number;
        processing: number;
        shipped: number;
        completed: number;
        cancelled: number;
    };
    totalOrders: number;
}

const props = defineProps<Props>();

const isLogoutModalOpen = ref(false);
const isEditProfileModalOpen = ref(false);
const isPhotoUploadModalOpen = ref(false);
const isAddressModalOpen = ref(false);
const selectedAddress = ref<Address | null>(null);
const isEditAddress = ref(false);

const openAddressModal = (address?: Address) => {
    selectedAddress.value = address || null;
    isEditAddress.value = !!address;
    isAddressModalOpen.value = true;
};

const deleteAddress = async (addressId: number) => {
    const result = await alertConfirm('Hapus Alamat', 'Alamat akan dihapus secara permanen', 'Hapus');
    if (result.isConfirmed) {
        router.delete(`/addresses/${addressId}`, { preserveScroll: true });
    }
};

// Kecamatan, kelurahan, kota, provinsi, kode pos dalam satu baris
const regionLine = (address: Address) =>
    [
        address.subdistrict_name,
        address.district_name ? `Kec. ${address.district_name}` : null,
        address.city_name || address.city,
        address.province_name,
    ]
        .filter(Boolean)
        .join(', ') + (address.postal_code ? ` ${address.postal_code}` : '');

const orderStatuses = [
    { id: 'pending', label: 'Belum Bayar', icon: Receipt, color: 'text-orange-600', bg: 'bg-orange-50' },
    { id: 'processing', label: 'Dikemas', icon: Package, color: 'text-blue-600', bg: 'bg-blue-50' },
    { id: 'shipped', label: 'Dikirim', icon: Truck, color: 'text-purple-600', bg: 'bg-purple-50' },
    { id: 'completed', label: 'Selesai', icon: Star, color: 'text-green-600', bg: 'bg-green-50' },
] as const;

const menuItems = [
    {
        section: 'Pesanan & Transaksi',
        items: [
            { id: 'orders', title: 'Pesanan Saya', description: 'Lihat semua pesanan', icon: ShoppingBag, href: '/orders' },
            { id: 'tracking', title: 'Lacak Pesanan', description: 'Cari pesanan dengan nomor pesanan', icon: Truck, href: '/orders/tracking' },
            { id: 'transactions', title: 'Riwayat Transaksi', description: 'Riwayat pembayaran', icon: CreditCard, href: '/transactions' },
        ],
    },
    {
        section: 'Belanja',
        items: [
            { id: 'liked-products', title: 'Produk Favorit', description: 'Produk yang Anda sukai', icon: Heart, href: '/liked-products' },
            { id: 'digital-downloads', title: 'Produk Digital Saya', description: 'Unduh produk digital yang sudah dibeli', icon: Download, href: '/digital-products/download-history' },
        ],
    },
    {
        section: 'Akun & Bantuan',
        items: [
            { id: 'password', title: 'Ubah Password', description: 'Ganti password akun Anda', icon: KeyRound, href: '/settings/password' },
            { id: 'help', title: 'Bantuan', description: 'Hubungi layanan pelanggan', icon: Headphones, href: '/help' },
        ],
    },
];
</script>

<template>
    <StoreLayout>
        <Head title="Akun Saya - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50 pb-12">
            <!-- Header (satu h1 untuk semua ukuran layar) -->
            <div class="bg-white border-b border-gray-100 mb-4 lg:mb-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4">
                    <nav aria-label="Breadcrumb" class="hidden lg:flex items-center text-sm text-gray-500 mb-2">
                        <Link href="/" class="hover:text-red-600 transition-colors">Beranda</Link>
                        <ChevronRight class="w-4 h-4 mx-2" />
                        <span class="text-gray-900 font-medium">Akun Saya</span>
                    </nav>
                    <h1 class="text-xl lg:text-2xl font-black text-gray-900">Akun Saya</h1>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-4 lg:gap-8">
                    <!-- Kolom kiri: profil & menu -->
                    <div class="lg:w-1/3 space-y-4">
                        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                            <div class="h-16 bg-gradient-to-r from-red-600 to-red-700"></div>
                            <div class="px-5 pb-5 -mt-10">
                                <div class="relative inline-block mb-3">
                                    <div class="w-20 h-20 bg-white p-1 rounded-full border border-gray-100">
                                        <div class="w-full h-full bg-gray-50 rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                                            <img v-if="props.user.avatar" :src="props.user.avatar" :alt="props.user.name" class="w-full h-full object-cover" />
                                            <User v-else class="w-10 h-10 text-gray-400" />
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="isPhotoUploadModalOpen = true"
                                        aria-label="Ganti foto profil"
                                        class="absolute bottom-0 right-0 w-8 h-8 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-all active:scale-95 border-2 border-white"
                                    >
                                        <Edit class="w-4 h-4" />
                                    </button>
                                </div>

                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h2 class="text-lg font-black text-gray-900 truncate">{{ props.user.name }}</h2>
                                        <p class="text-sm text-gray-500 truncate">{{ props.user.email }}</p>
                                        <p v-if="props.user.phone" class="text-sm text-gray-500">{{ props.user.phone }}</p>
                                    </div>
                                    <button
                                        type="button"
                                        @click="isEditProfileModalOpen = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-sm font-semibold text-gray-700 flex-shrink-0"
                                    >
                                        <Edit class="w-4 h-4" />
                                        Ubah Profil
                                    </button>
                                </div>

                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                                    <span class="text-sm text-gray-500">Total pesanan</span>
                                    <span class="text-base font-black text-gray-900">{{ props.totalOrders }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Menu (desktop di kiri) -->
                        <div class="hidden lg:block space-y-3">
                            <div v-for="section in menuItems" :key="section.section" class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <h3 class="px-4 py-3 bg-gray-50 border-b border-gray-100 text-xs font-black text-gray-700 uppercase tracking-wider">{{ section.section }}</h3>
                                <div class="divide-y divide-gray-50">
                                    <Link
                                        v-for="item in section.items"
                                        :key="item.id"
                                        :href="item.href"
                                        class="flex items-center justify-between p-3.5 hover:bg-red-50 transition-colors group"
                                    >
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 bg-gray-50 rounded-xl flex items-center justify-center group-hover:bg-white transition-colors border border-gray-100">
                                                <component :is="item.icon" class="w-4 h-4 text-gray-600 group-hover:text-red-600" />
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-900 group-hover:text-red-700">{{ item.title }}</p>
                                                <p class="text-xs text-gray-500">{{ item.description }}</p>
                                            </div>
                                        </div>
                                        <ChevronRight class="w-5 h-5 text-gray-400 group-hover:text-red-400" />
                                    </Link>
                                </div>
                            </div>

                            <button
                                type="button"
                                @click="isLogoutModalOpen = true"
                                class="w-full flex items-center justify-center gap-2 p-4 bg-white border border-red-100 text-red-600 rounded-3xl font-bold text-sm hover:bg-red-50 transition-all active:scale-95"
                            >
                                <LogOut class="w-4 h-4" />
                                <span>Keluar Akun</span>
                            </button>
                        </div>
                    </div>

                    <!-- Kolom kanan -->
                    <div class="lg:w-2/3 space-y-4">
                        <!-- Status pesanan -->
                        <section class="bg-white rounded-3xl border border-gray-100 p-5 sm:p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100">
                                        <Package class="w-5 h-5 text-blue-600" />
                                    </div>
                                    <h3 class="text-base font-black text-gray-900">Status Pesanan</h3>
                                </div>
                                <Link href="/orders" class="text-red-700 hover:text-red-800 text-sm font-semibold flex items-center">
                                    Lihat semua <ChevronRight class="w-4 h-4 ml-0.5" />
                                </Link>
                            </div>

                            <div class="grid grid-cols-4 gap-2 sm:gap-4">
                                <Link
                                    v-for="status in orderStatuses"
                                    :key="status.id"
                                    :href="`/orders?status=${status.id}`"
                                    :aria-label="`${status.label}: ${props.orderStatusCounts[status.id]} pesanan`"
                                    class="flex flex-col items-center p-2 lg:p-4 rounded-2xl hover:bg-gray-50 transition-all group"
                                >
                                    <div class="relative mb-2">
                                        <div :class="[status.bg, 'w-11 h-11 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl flex items-center justify-center transition-transform group-hover:scale-105']">
                                            <component :is="status.icon" :class="['w-5 h-5 lg:w-7 lg:h-7', status.color]" />
                                        </div>
                                        <span
                                            v-if="props.orderStatusCounts[status.id] > 0"
                                            class="absolute -top-2 -right-2 min-w-[22px] h-[22px] bg-red-600 rounded-full flex items-center justify-center px-1.5 border-2 border-white text-xs text-white font-bold"
                                        >{{ props.orderStatusCounts[status.id] }}</span>
                                    </div>
                                    <span class="text-xs sm:text-sm font-semibold text-gray-700 text-center">{{ status.label }}</span>
                                </Link>
                            </div>
                        </section>

                        <!-- Alamat -->
                        <section class="bg-white rounded-3xl border border-gray-100 p-5 sm:p-6">
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center border border-green-100">
                                        <MapPin class="w-5 h-5 text-green-600" />
                                    </div>
                                    <div>
                                        <h3 class="text-base font-black text-gray-900">Alamat Pengiriman</h3>
                                        <p class="text-xs text-gray-500">Dipakai otomatis saat checkout</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="openAddressModal()"
                                    class="px-4 py-2.5 bg-green-600 text-white text-sm font-bold rounded-xl hover:bg-green-700 transition-all active:scale-95 flex items-center"
                                >
                                    <Plus class="w-4 h-4 mr-1.5" />
                                    <span>Tambah</span>
                                </button>
                            </div>

                            <div v-if="props.addresses.length === 0" class="text-center py-10 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                                <MapPin class="w-10 h-10 text-gray-300 mx-auto mb-3" />
                                <p class="text-gray-900 font-bold text-sm">Belum ada alamat</p>
                                <p class="text-gray-500 text-sm">Tambahkan alamat agar checkout lebih cepat.</p>
                            </div>

                            <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div
                                    v-for="address in props.addresses"
                                    :key="address.id"
                                    class="relative border border-gray-100 rounded-2xl p-4 sm:p-5 hover:border-green-300 transition-all"
                                >
                                    <span v-if="address.is_primary" class="absolute top-4 right-4 bg-green-100 text-green-800 text-xs font-bold px-2 py-0.5 rounded-lg">Utama</span>

                                    <div class="pr-14">
                                        <p class="font-bold text-gray-900 text-sm">{{ address.name }}</p>
                                        <p class="text-sm text-gray-500 mb-2">{{ address.phone }}</p>
                                        <p class="text-sm text-gray-700 leading-relaxed">{{ address.address }}</p>
                                        <p class="text-sm text-gray-500 leading-relaxed">{{ regionLine(address) }}</p>
                                    </div>

                                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="openAddressModal(address)"
                                            :aria-label="`Ubah alamat ${address.name}`"
                                            class="inline-flex items-center gap-1.5 px-3 h-9 text-sm font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-xl transition-colors"
                                        >
                                            <Edit class="w-4 h-4" /> Ubah
                                        </button>
                                        <button
                                            type="button"
                                            @click="deleteAddress(address.id)"
                                            :aria-label="`Hapus alamat ${address.name}`"
                                            class="inline-flex items-center gap-1.5 px-3 h-9 text-sm font-semibold text-red-700 bg-red-50 hover:bg-red-100 rounded-xl transition-colors"
                                        >
                                            <Trash2 class="w-4 h-4" /> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Menu (HP di bawah) -->
                        <div class="lg:hidden space-y-4 pb-6">
                            <div v-for="section in menuItems" :key="section.section" class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                <h3 class="px-4 py-2.5 bg-gray-50 border-b border-gray-100 text-xs font-black text-gray-700 uppercase tracking-wider">{{ section.section }}</h3>
                                <div class="divide-y divide-gray-50">
                                    <Link
                                        v-for="item in section.items"
                                        :key="item.id"
                                        :href="item.href"
                                        class="flex items-center justify-between p-3.5 active:bg-gray-50 transition-colors"
                                    >
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 bg-gray-50 rounded-xl flex items-center justify-center border border-gray-100">
                                                <component :is="item.icon" class="w-4 h-4 text-gray-500" />
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">{{ item.title }}</p>
                                                <p class="text-xs text-gray-500">{{ item.description }}</p>
                                            </div>
                                        </div>
                                        <ChevronRight class="w-4 h-4 text-gray-400" />
                                    </Link>
                                </div>
                            </div>

                            <button
                                type="button"
                                @click="isLogoutModalOpen = true"
                                class="w-full flex items-center justify-center gap-2 py-4 bg-white border border-red-100 text-red-600 rounded-3xl font-bold text-sm active:scale-95"
                            >
                                <LogOut class="w-4 h-4" />
                                <span>Keluar Akun</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmLogoutModal :is-open="isLogoutModalOpen" @close="isLogoutModalOpen = false" @confirm="router.post('/logout')" />
        <EditProfileModal :is-open="isEditProfileModalOpen" :user="props.user" @close="isEditProfileModalOpen = false" />
        <ProfilePhotoUpload :is-open="isPhotoUploadModalOpen" :current-photo="props.user.avatar" @close="isPhotoUploadModalOpen = false" />
        <AddressModal :is-open="isAddressModalOpen" :address="selectedAddress" :is-edit="isEditAddress" @close="isAddressModalOpen = false" />
    </StoreLayout>
</template>
