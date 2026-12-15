<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref, reactive } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { 
    ArrowLeft, 
    Search, 
    Package, 
    ShoppingCart, 
    CreditCard, 
    Truck, 
    MapPin, 
    CheckCircle, 
    Calendar,
    Clock,
    User,
    Phone,
    MapPin as MapPinIcon
} from 'lucide-vue-next';

interface TimelineItem {
    status: string;
    title: string;
    description: string;
    time: string;
    icon: string;
    completed: boolean;
}

interface OrderItem {
    id: number;
    product_name: string;
    product_image: string;
    quantity: number;
    price: number;
    subtotal: number;
}

interface Order {
    id: number;
    order_number: string;
    status: string;
    total: number;
    created_at: string;
    updated_at: string;
    payment_method: string;
    shipping_address: any;
    items: OrderItem[];
    timeline: TimelineItem[];
}

const orderNumber = ref('');
const isLoading = ref(false);
const order = ref<Order | null>(null);
const error = ref('');

const getIcon = (iconName: string) => {
    switch (iconName) {
        case 'shopping-cart':
            return ShoppingCart;
        case 'credit-card':
            return CreditCard;
        case 'package':
            return Package;
        case 'truck':
            return Truck;
        case 'map-pin':
            return MapPin;
        case 'check-circle':
            return CheckCircle;
        case 'calendar':
            return Calendar;
        default:
            return Package;
    }
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'bg-yellow-100 text-yellow-800';
        case 'processing':
            return 'bg-blue-100 text-blue-800';
        case 'shipped':
            return 'bg-purple-100 text-purple-800';
        case 'delivered':
            return 'bg-green-100 text-green-800';
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'cancelled':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

const getStatusText = (status: string) => {
    switch (status) {
        case 'pending':
            return 'Menunggu Pembayaran';
        case 'processing':
            return 'Sedang Diproses';
        case 'shipped':
            return 'Dikirim';
        case 'delivered':
            return 'Diterima';
        case 'completed':
            return 'Selesai';
        case 'cancelled':
            return 'Dibatalkan';
        default:
            return 'Tidak Diketahui';
    }
};

const searchOrder = async () => {
    if (!orderNumber.value.trim()) {
        error.value = 'Masukkan nomor pesanan';
        return;
    }

    isLoading.value = true;
    error.value = '';
    order.value = null;

    try {
        const response = await fetch('/orders/search', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                order_number: orderNumber.value.trim()
            })
        });

        const data = await response.json();

        if (data.success) {
            order.value = data.order;
        } else {
            error.value = data.message;
        }
    } catch (err) {
        error.value = 'Terjadi kesalahan saat mencari pesanan';
        console.error('Error searching order:', err);
    } finally {
        isLoading.value = false;
    }
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<template>
    <StoreLayout>
        <Head title="Lacak Pesanan - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50/50 pb-12">
            <!-- Breadcrumb / Header (Consistent with Index.vue) -->
            <div class="bg-white border-b border-gray-100 py-4 px-4 sm:px-6">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <Link href="/orders" class="inline-flex items-center text-sm font-bold text-gray-500 hover:text-red-600 transition-colors group">
                           <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-2 group-hover:bg-red-50 transition-colors">
                               <ArrowLeft class="w-4 h-4" />
                           </div>
                           Pesanan Saya
                        </Link>
                        <div class="w-px h-4 bg-gray-200"></div>
                        <div class="flex items-center space-x-2">
                             <Search class="w-5 h-5 text-red-600" />
                             <h1 class="text-base font-black text-gray-900 uppercase tracking-wider">Lacak Pesanan</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Only Header (Sticky - Consistent with Index.vue) -->
            <div class="lg:hidden bg-white border-b border-gray-100 px-4 py-4 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center space-x-3">
                    <Link href="/orders" class="text-gray-600">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <h1 class="text-lg font-black text-gray-900 uppercase tracking-wider">Lacak Pesanan</h1>
                </div>
                <div class="w-10 h-10 flex items-center justify-center">
                    <Search class="w-5 h-5 text-red-600" />
                </div>
            </div>

            <!-- Content -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <!-- Search Section (Integrated Application Theme) -->
                <div class="max-w-3xl mx-auto mb-12">
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-xl shadow-gray-200/50 p-8 md:p-12 relative overflow-hidden group">
                        <!-- Branding Accent -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-red-600/5 rounded-bl-[100px] -mr-8 -mt-8"></div>
                        
                        <div class="relative z-10 text-center max-w-xl mx-auto">
                            <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                                <Search class="w-8 h-8 text-red-600" />
                            </div>
                            <h2 class="text-3xl font-black text-gray-900 mb-2 uppercase italic tracking-tighter">Cari Pesanan Anda</h2>
                            <p class="text-gray-500 mb-8 font-medium">Lacak status pengiriman paket Anda secara instan.</p>
                            
                            <div class="flex flex-col gap-4">
                                <div class="relative">
                                    <input 
                                        v-model="orderNumber"
                                        type="text"
                                        placeholder="Masukkan Nomor Pesanan (TKK-XXXXXXXXXXXXX)"
                                        class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-red-600 focus:outline-none transition-all font-black tracking-widest text-gray-900 text-center sm:text-left placeholder:text-gray-300 placeholder:font-normal placeholder:tracking-normal"
                                        @keyup.enter="searchOrder"
                                    />
                                </div>
                                <button 
                                    @click="searchOrder"
                                    :disabled="isLoading"
                                    class="w-full py-4 bg-gray-900 text-white rounded-2xl font-black uppercase tracking-widest text-sm hover:bg-red-600 transition-all shadow-lg hover:shadow-red-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center group/btn active:scale-95"
                                >
                                    <span v-if="isLoading" class="flex items-center">
                                        <Clock class="w-4 h-4 mr-2 animate-spin" /> Sedang Mencari...
                                    </span>
                                    <span v-else class="flex items-center">
                                        Cek Status Sekarang <ChevronRight class="w-4 h-4 ml-2 group-hover/btn:translate-x-1 transition-transform" />
                                    </span>
                                </button>
                            </div>

                            <div v-if="error" class="mt-4 flex items-center justify-center px-4 py-2 text-red-600 font-bold uppercase tracking-widest text-[10px] animate-pulse">
                                <XCircle class="w-4 h-4 mr-2" /> {{ error }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results Section -->
                <div v-if="order" class="max-w-4xl mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
                    <!-- Order Main Info Card (Matching Index Cards) -->
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden flex flex-col md:flex-row border-b-4 border-b-red-600">
                        <div class="p-8 border-b md:border-b-0 md:border-r border-gray-100 bg-gradient-to-br from-gray-50/80 to-white flex-1">
                            <div class="flex items-center justify-between mb-8">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1.5 leading-none">ID Pesanan</p>
                                    <h3 class="text-2xl font-black text-gray-900 tracking-tight">{{ order.order_number }}</h3>
                                </div>
                                <span 
                                    class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border"
                                    :class="getStatusColor(order.status)"
                                >
                                    {{ getStatusText(order.status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-8">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 leading-none">Tanggal Pesanan</p>
                                    <p class="text-sm font-black text-gray-900 uppercase">{{ new Date(order.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1 leading-none">Total Pembayaran</p>
                                    <p class="text-xl font-black text-red-600 underline decoration-red-100 decoration-4 underline-offset-4">{{ formatPrice(order.total) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Address Info -->
                        <div v-if="order.shipping_address" class="p-8 bg-white flex-1 relative overflow-hidden">
                             <MapPinIcon class="absolute -bottom-4 -right-4 w-32 h-32 text-red-500/5 z-0" />
                             <div class="relative z-10 h-full flex flex-col">
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-4 leading-none">Informasi Pengiriman</p>
                                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100/50 flex flex-col h-full space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center border border-gray-100 flex-shrink-0">
                                            <User class="w-5 h-5 text-red-600" />
                                        </div>
                                        <p class="font-black text-gray-900 leading-tight uppercase tracking-tight">{{ order.shipping_address.name }}</p>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center border border-gray-100 flex-shrink-0">
                                            <Phone class="w-5 h-5 text-gray-400" />
                                        </div>
                                        <p class="text-[10px] font-black text-gray-400 tracking-widest">{{ order.shipping_address.phone }}</p>
                                    </div>
                                    <div class="flex items-start space-x-3">
                                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center border border-gray-100 flex-shrink-0 mt-0.5">
                                            <MapPinIcon class="w-5 h-5 text-gray-400" />
                                        </div>
                                        <p class="text-[11px] text-gray-500 font-bold leading-relaxed uppercase tracking-tight">
                                            {{ order.shipping_address.address }}, {{ order.shipping_address.city }}, {{ order.shipping_address.postal_code }}
                                        </p>
                                    </div>
                                </div>
                             </div>
                        </div>
                    </div>

                    <!-- Items & Timeline Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                         <!-- Products List (Consistent with List Style) -->
                         <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8 h-fit border-b-4 border-b-gray-50">
                            <div class="flex items-center space-x-3 mb-8">
                                <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center shadow-sm">
                                    <Package class="w-5 h-5 text-red-600" />
                                </div>
                                <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest">Item Pesanan</h4>
                            </div>

                            <div class="space-y-4">
                                <div 
                                    v-for="item in order.items" 
                                    :key="item.id"
                                    class="flex items-center space-x-4 p-4 bg-gray-50 rounded-2xl hover:bg-white border border-transparent hover:border-gray-100 transition-all group"
                                >
                                    <div class="w-16 h-16 bg-white rounded-xl overflow-hidden border border-gray-100 group-hover:scale-105 transition-transform flex-shrink-0">
                                        <img :src="item.product_image" :alt="item.product_name" class="w-full h-full object-cover" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h5 class="text-xs font-black text-gray-900 line-clamp-1 uppercase tracking-tight">{{ item.product_name }}</h5>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ item.quantity }} Item</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[11px] font-black text-red-600">{{ formatPrice(item.subtotal) }}</p>
                                    </div>
                                </div>
                            </div>
                         </div>

                         <!-- Tracking Timeline (Themed Progress) -->
                         <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8 border-b-4 border-b-gray-50">
                            <div class="flex items-center space-x-3 mb-10">
                                <div class="w-10 h-10 bg-gray-900 rounded-xl flex items-center justify-center shadow-sm">
                                    <Truck class="w-5 h-5 text-white" />
                                </div>
                                <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest">Detail Pelacakan</h4>
                            </div>

                            <div class="relative pl-12 space-y-10">
                                <!-- Vertical Progress Line (Application Style) -->
                                <div class="absolute left-[20px] top-6 bottom-6 w-1 bg-gray-50 rounded-full overflow-hidden">
                                     <div 
                                        class="w-full bg-red-600 transition-all duration-1000"
                                        :style="{ height: (order.timeline.filter(t => t.completed).length / order.timeline.length) * 100 + '%' }"
                                     ></div>
                                </div>

                                <div 
                                    v-for="(item, index) in order.timeline" 
                                    :key="item.status"
                                    class="relative"
                                >
                                    <!-- Timeline Dot (Premium Red Theme) -->
                                    <div 
                                        class="absolute -left-[44px] top-0 w-11 h-11 rounded-2xl flex items-center justify-center transition-all duration-500 border-4 border-white shadow-sm z-10"
                                        :class="item.completed ? 'bg-red-600 text-white scale-110' : 'bg-gray-100 text-gray-400 scale-90'"
                                    >
                                        <component :is="getIcon(item.icon)" class="w-5 h-5" />
                                    </div>
                                    
                                    <div class="flex flex-col">
                                        <div class="flex items-center justify-between mb-1">
                                            <h5 class="text-xs font-black uppercase tracking-tight" :class="item.completed ? 'text-gray-900' : 'text-gray-400'">
                                                {{ item.title }}
                                            </h5>
                                            <span v-if="item.completed" class="text-[9px] font-black text-gray-400 uppercase tracking-widest bg-gray-50 px-2 py-1 rounded-lg">
                                                {{ new Date(item.time).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] leading-relaxed" :class="item.completed ? 'text-gray-500 font-bold uppercase tracking-tight' : 'text-gray-400'">
                                            {{ item.description }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                         </div>
                    </div>
                </div>

                <!-- Initial State (Application Theme Consistency) -->
                <div v-else-if="!isLoading && !error" class="max-w-2xl mx-auto py-20 text-center">
                    <div class="w-24 h-24 bg-white rounded-3xl shadow-xl shadow-gray-100 flex items-center justify-center mx-auto mb-10 border border-gray-50">
                        <Package class="w-10 h-10 text-red-100" />
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2 uppercase italic tracking-tighter">Lacak Paket Anda</h3>
                    <p class="text-gray-500 max-w-sm mx-auto font-medium">Pantau setiap langkah pengiriman pesanan Anda hingga sampai ke tujuan dengan aman.</p>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
