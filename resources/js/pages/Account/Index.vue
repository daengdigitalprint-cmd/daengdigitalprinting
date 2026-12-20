<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import ConfirmLogoutModal from '@/components/ConfirmLogoutModal.vue';
import EditProfileModal from '@/components/EditProfileModal.vue';
import ProfilePhotoUpload from '@/components/ProfilePhotoUpload.vue';
import AddressModal from '@/components/AddressModal.vue';
import { alertConfirm } from '@/lib/sweetalert';
import {
    User,
    CreditCard,
    ShoppingBag,
    Heart,
    Headphones,
    ChevronRight,
    LogOut,
    Package,
    Edit,
    MapPin,
    Plus,
    Trash2,
    Download,
    KeyRound,
    Truck,
    Camera,
    AlertTriangle,
    CheckCircle2,
} from 'lucide-vue-next';
import { AwaitingPaymentIcon, PackingIcon, ShippingIcon, CompletedIcon } from '@/components/icons/src';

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

const page = usePage();
const pageTitle = computed(() => `Akun Saya - ${(page.props.name as string) || 'Daeng Digital Printing'}`);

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

const deleteAddress = async (address: Address) => {
    const others = props.addresses.length > 1;
    const text = address.is_primary && others
        ? 'Alamat ini dihapus permanen dan alamat terbaru Anda yang lain menjadi alamat utama.'
        : 'Alamat ini akan dihapus permanen.';
    const result = await alertConfirm('Hapus alamat?', text, 'Hapus');
    if (result.isConfirmed) {
        router.delete(`/addresses/${address.id}`, { preserveScroll: true });
    }
};

const settingPrimaryId = ref<number | null>(null);
const setPrimary = (address: Address) => {
    if (settingPrimaryId.value) return;
    settingPrimaryId.value = address.id;
    router.patch(`/addresses/${address.id}/primary`, {}, {
        preserveScroll: true,
        onFinish: () => (settingPrimaryId.value = null),
    });
};

// Ongkir di checkout butuh kecamatan dan kelurahan
const isAddressComplete = (address: Address) =>
    !!(address.province_id && address.city_id && address.district_id && address.subdistrict_id);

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
    { id: 'pending', label: 'Belum Bayar', icon: AwaitingPaymentIcon, color: 'text-orange-600', bg: 'bg-orange-50' },
    { id: 'processing', label: 'Dikemas', icon: PackingIcon, color: 'text-blue-600', bg: 'bg-blue-50' },
    { id: 'shipped', label: 'Dikirim', icon: ShippingIcon, color: 'text-purple-600', bg: 'bg-purple-50' },
    { id: 'completed', label: 'Selesai', icon: CompletedIcon, color: 'text-green-600', bg: 'bg-green-50' },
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
        <Head :title="pageTitle">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="min-h-screen bg-gray-50 pb-24 lg:pb-12">
            <div class="bg-white border-b border-gray-100 mb-4 lg:mb-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <nav aria-label="Breadcrumb" class="hidden lg:flex items-center text-sm text-gray-500 mb-2">
                        <Link href="/" class="hover:text-red-600 transition-colors">Beranda</Link>
                        <ChevronRight class="w-4 h-4 mx-2" aria-hidden="true" />
                        <span class="text-gray-900 font-medium" aria-current="page">Akun Saya</span>
                    </nav>
                    <h1 class="text-xl lg:text-2xl font-black text-gray-900">Akun Saya</h1>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row lg:items-start gap-4 lg:gap-8">
                    <!-- Kolom kiri: profil (menempel saat digulir di desktop) -->
                    <div class="lg:w-1/3 space-y-4 lg:sticky lg:top-24">
                        <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                            <div class="h-16 bg-gradient-to-r from-red-600 to-red-700"></div>
                            <div class="px-5 pb-5 -mt-10">
                                <div class="relative inline-block mb-3">
                                    <div class="w-20 h-20 bg-white p-1 rounded-full border border-gray-100">
                                        <div class="w-full h-full bg-gray-50 rounded-full flex items-center justify-center overflow-hidden border border-gray-100">
                                            <img v-if="props.user.avatar" :src="props.user.avatar" :alt="`Foto profil ${props.user.name}`" class="w-full h-full object-cover" />
                                            <User v-else class="w-10 h-10 text-gray-400" aria-hidden="true" />
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        @click="isPhotoUploadModalOpen = true"
                                        aria-label="Ganti foto profil"
                                        class="absolute -bottom-1 -right-1 w-10 h-10 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition-all active:scale-95 border-2 border-white"
                                    >
                                        <Camera class="w-4 h-4" aria-hidden="true" />
                                    </button>
                                </div>

                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h2 class="text-lg font-black text-gray-900 truncate">{{ props.user.name }}</h2>
                                        <p class="text-sm text-gray-600 truncate">{{ props.user.email }}</p>
                                        <p v-if="props.user.phone" class="text-sm text-gray-600">{{ props.user.phone }}</p>
                                        <button
                                            v-else
                                            type="button"
                                            @click="isEditProfileModalOpen = true"
                                            class="-ml-1 inline-flex items-center min-h-[40px] px-1 text-sm font-semibold text-red-700 hover:text-red-800"
                                        >
                                            + Tambah nomor HP
                                        </button>
                                    </div>
                                    <button
                                        type="button"
                                        @click="isEditProfileModalOpen = true"
                                        class="inline-flex items-center gap-1.5 h-10 px-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl transition-colors text-sm font-semibold text-gray-700 flex-shrink-0"
                                    >
                                        <Edit class="w-4 h-4" aria-hidden="true" />
                                        Ubah Profil
                                    </button>
                                </div>

                                <Link
                                    href="/orders"
                                    class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-sm text-gray-600 hover:text-red-700 min-h-[44px]"
                                >
                                    <span>Total pesanan</span>
                                    <span class="flex items-center gap-1 text-base font-black text-gray-900">
                                        {{ props.totalOrders }}
                                        <ChevronRight class="w-4 h-4 text-gray-400" aria-hidden="true" />
                                    </span>
                                </Link>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="isLogoutModalOpen = true"
                            class="hidden lg:flex w-full items-center justify-center gap-2 h-12 bg-white border border-red-100 text-red-600 rounded-2xl font-bold text-sm hover:bg-red-50 transition-all active:scale-95"
                        >
                            <LogOut class="w-4 h-4" aria-hidden="true" />
                            Keluar Akun
                        </button>
                    </div>

                    <!-- Kolom kanan -->
                    <div class="lg:w-2/3 space-y-4 min-w-0">
                        <!-- Status pesanan -->
                        <section aria-labelledby="order-status-title" class="bg-white rounded-3xl border border-gray-100 p-4 sm:p-6">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100">
                                        <Package class="w-5 h-5 text-blue-600" aria-hidden="true" />
                                    </div>
                                    <h2 id="order-status-title" class="text-base font-black text-gray-900">Status Pesanan</h2>
                                </div>
                                <Link href="/orders" class="-mr-2 inline-flex items-center h-10 px-2 text-red-700 hover:text-red-800 text-sm font-semibold">
                                    Lihat semua <ChevronRight class="w-4 h-4 ml-0.5" aria-hidden="true" />
                                </Link>
                            </div>

                            <div class="grid grid-cols-4 gap-1 sm:gap-4">
                                <Link
                                    v-for="status in orderStatuses"
                                    :key="status.id"
                                    :href="`/orders?status=${status.id}`"
                                    :aria-label="`${status.label}: ${props.orderStatusCounts[status.id]} pesanan`"
                                    class="flex flex-col items-center py-2 px-1 lg:p-4 rounded-2xl hover:bg-gray-50 transition-all group"
                                >
                                    <div class="relative mb-2">
                                        <div :class="[status.bg, 'w-12 h-12 lg:w-14 lg:h-14 rounded-xl lg:rounded-2xl flex items-center justify-center transition-transform group-hover:scale-105']">
                                            <component :is="status.icon" :class="['w-6 h-6 lg:w-7 lg:h-7', status.color]" />
                                        </div>
                                        <span
                                            v-if="props.orderStatusCounts[status.id] > 0"
                                            aria-hidden="true"
                                            class="absolute -top-2 -right-2 min-w-[22px] h-[22px] bg-red-600 rounded-full flex items-center justify-center px-1.5 border-2 border-white text-xs text-white font-bold"
                                        >{{ props.orderStatusCounts[status.id] > 99 ? '99+' : props.orderStatusCounts[status.id] }}</span>
                                    </div>
                                    <span class="text-[13px] sm:text-sm font-semibold text-gray-700 text-center leading-tight">{{ status.label }}</span>
                                </Link>
                            </div>
                        </section>

                        <!-- Menu: langsung di bawah status agar mudah dijangkau di HP -->
                        <nav aria-label="Menu akun" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                            <section
                                v-for="section in menuItems"
                                :key="section.section"
                                class="bg-white rounded-3xl border border-gray-100 overflow-hidden"
                            >
                                <h2 class="px-4 pt-4 pb-1 text-sm font-bold text-gray-500">{{ section.section }}</h2>
                                <div class="divide-y divide-gray-100">
                                    <Link
                                        v-for="item in section.items"
                                        :key="item.id"
                                        :href="item.href"
                                        class="flex items-center justify-between gap-2 px-4 py-3 min-h-[60px] hover:bg-red-50 active:bg-red-50 transition-colors group"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-9 h-9 flex-shrink-0 bg-gray-50 rounded-xl flex items-center justify-center group-hover:bg-white transition-colors border border-gray-100">
                                                <component :is="item.icon" class="w-4 h-4 text-gray-600 group-hover:text-red-600" aria-hidden="true" />
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-gray-900 group-hover:text-red-700">{{ item.title }}</p>
                                                <p class="text-[13px] text-gray-600 leading-snug">{{ item.description }}</p>
                                            </div>
                                        </div>
                                        <ChevronRight class="w-4 h-4 flex-shrink-0 text-gray-400 group-hover:text-red-400" aria-hidden="true" />
                                    </Link>
                                </div>
                            </section>
                        </nav>

                        <!-- Alamat -->
                        <section aria-labelledby="address-title" class="bg-white rounded-3xl border border-gray-100 p-4 sm:p-6">
                            <div class="flex items-center justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="hidden sm:flex w-10 h-10 flex-shrink-0 bg-red-50 rounded-xl items-center justify-center border border-red-100">
                                        <MapPin class="w-5 h-5 text-red-600" aria-hidden="true" />
                                    </div>
                                    <div class="min-w-0">
                                        <h2 id="address-title" class="text-base font-black text-gray-900">Alamat Pengiriman</h2>
                                        <p class="text-[13px] text-gray-600">Alamat utama dipakai saat checkout</p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="openAddressModal()"
                                    class="flex-shrink-0 h-10 px-4 bg-red-600 text-white text-sm font-bold rounded-xl hover:bg-red-700 transition-all active:scale-95 flex items-center"
                                >
                                    <Plus class="w-4 h-4 mr-1.5" aria-hidden="true" />
                                    Tambah
                                </button>
                            </div>

                            <div v-if="props.addresses.length === 0" class="text-center py-10 px-4 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                                <MapPin class="w-10 h-10 text-gray-300 mx-auto mb-3" aria-hidden="true" />
                                <p class="text-gray-900 font-bold text-sm">Belum ada alamat</p>
                                <p class="text-gray-600 text-sm mb-4">Simpan alamat agar checkout lebih cepat.</p>
                                <button
                                    type="button"
                                    @click="openAddressModal()"
                                    class="h-11 px-5 bg-red-600 text-white text-sm font-bold rounded-xl hover:bg-red-700"
                                >
                                    Tambah Alamat
                                </button>
                            </div>

                            <ul v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <li
                                    v-for="address in props.addresses"
                                    :key="address.id"
                                    :class="[
                                        'flex flex-col border rounded-2xl p-4 sm:p-5 transition-all',
                                        address.is_primary ? 'border-red-200 bg-red-50/30' : 'border-gray-200',
                                    ]"
                                >
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="font-bold text-gray-900 text-sm min-w-0 break-words">{{ address.name }}</p>
                                        <span
                                            v-if="address.is_primary"
                                            class="flex-shrink-0 inline-flex items-center gap-1 bg-red-100 text-red-800 text-xs font-bold px-2 py-0.5 rounded-lg"
                                        >
                                            <CheckCircle2 class="w-3.5 h-3.5" aria-hidden="true" /> Utama
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-2">{{ address.phone }}</p>
                                    <p class="text-sm text-gray-800 leading-relaxed break-words">{{ address.address }}</p>
                                    <p class="text-sm text-gray-600 leading-relaxed">{{ regionLine(address) }}</p>

                                    <div
                                        v-if="!isAddressComplete(address)"
                                        class="mt-3 flex items-start gap-2 rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-sm text-amber-800"
                                    >
                                        <AlertTriangle class="w-4 h-4 mt-0.5 flex-shrink-0" aria-hidden="true" />
                                        <div>
                                            <p>Kecamatan/kelurahan belum diisi, jadi ongkir bisa gagal dihitung.</p>
                                            <button
                                                type="button"
                                                @click="openAddressModal(address)"
                                                class="mt-1 -ml-1 inline-flex items-center min-h-[40px] px-1 font-bold underline underline-offset-2"
                                            >
                                                Lengkapi alamat
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mt-auto pt-3">
                                        <div class="pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2">
                                            <button
                                                type="button"
                                                @click="openAddressModal(address)"
                                                :aria-label="`Ubah alamat ${address.name}`"
                                                class="inline-flex items-center gap-1.5 px-3 h-10 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors"
                                            >
                                                <Edit class="w-4 h-4" aria-hidden="true" /> Ubah
                                            </button>
                                            <button
                                                type="button"
                                                @click="deleteAddress(address)"
                                                :aria-label="`Hapus alamat ${address.name}`"
                                                class="inline-flex items-center gap-1.5 px-3 h-10 text-sm font-semibold text-red-700 bg-red-50 hover:bg-red-100 rounded-xl transition-colors"
                                            >
                                                <Trash2 class="w-4 h-4" aria-hidden="true" /> Hapus
                                            </button>
                                            <button
                                                v-if="!address.is_primary"
                                                type="button"
                                                @click="setPrimary(address)"
                                                :disabled="settingPrimaryId !== null"
                                                class="ml-auto inline-flex items-center px-3 h-10 text-sm font-semibold text-red-700 hover:bg-red-50 rounded-xl transition-colors disabled:opacity-50"
                                            >
                                                {{ settingPrimaryId === address.id ? 'Menyimpan...' : 'Jadikan Utama' }}
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </section>

                        <button
                            type="button"
                            @click="isLogoutModalOpen = true"
                            class="lg:hidden w-full flex items-center justify-center gap-2 h-12 bg-white border border-red-100 text-red-600 rounded-2xl font-bold text-sm active:scale-95"
                        >
                            <LogOut class="w-4 h-4" aria-hidden="true" />
                            Keluar Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <ConfirmLogoutModal :is-open="isLogoutModalOpen" @close="isLogoutModalOpen = false" @confirm="router.post('/logout')" />
        <EditProfileModal :is-open="isEditProfileModalOpen" :user="props.user" @close="isEditProfileModalOpen = false" />
        <ProfilePhotoUpload :is-open="isPhotoUploadModalOpen" :current-photo="props.user.avatar" @close="isPhotoUploadModalOpen = false" />
        <AddressModal
            :is-open="isAddressModalOpen"
            :address="selectedAddress"
            :is-edit="isEditAddress"
            :is-first="!isEditAddress && props.addresses.length === 0"
            @close="isAddressModalOpen = false"
        />
    </StoreLayout>
</template>
