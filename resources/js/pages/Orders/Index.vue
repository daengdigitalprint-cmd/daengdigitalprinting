<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Package, Clock, CheckCircle, XCircle, Search, Truck, ChevronRight } from 'lucide-vue-next';

interface Order {
    id: number;
    order_number: string;
    status: string;
    total: number;
    created_at: string;
    items_count: number;
    delivered_at?: string | null;
    first_product?: {
        name: string;
        image_url: string | null;
    } | null;
    products_list?: Array<{
        name: string;
        quantity: number;
    }>;
    payment_method: string;
    payment_name?: string;
    midtrans_payment_type?: string | null;
}

interface Props {
    orders: Order[];
    whatsapp?: {
        number: string;
        business_name: string;
    };
}

const props = defineProps<Props>();
const page = usePage();

const currentTab = ref('Semua');

// Logic for tabs
const tabs = ['Semua', 'Berlangsung', 'Selesai', 'Dibatalkan'];

const filteredOrders = computed(() => {
    if (currentTab.value === 'Semua') return props.orders;
    
    return props.orders.filter(order => {
        if (currentTab.value === 'Berlangsung') {
            return ['pending', 'processing', 'shipped'].includes(order.status);
        }
        if (currentTab.value === 'Selesai') {
            return ['delivered', 'completed'].includes(order.status);
        }
        if (currentTab.value === 'Dibatalkan') {
            return order.status === 'cancelled';
        }
        return true;
    });
});

onMounted(() => {
    // Check if status in URL
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    
    if (status) {
        if (['pending', 'processing', 'shipped'].includes(status)) {
            currentTab.value = 'Berlangsung';
        } else if (['delivered', 'completed'].includes(status)) {
            currentTab.value = 'Selesai';
        } else if (status === 'cancelled') {
            currentTab.value = 'Dibatalkan';
        }
    }
});

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);
};

const getStatusColor = (status: string) => {
    switch (status) {
        case 'pending':
            return 'text-yellow-600 bg-yellow-50 border-yellow-100';
        case 'processing':
            return 'text-blue-600 bg-blue-50 border-blue-100';
        case 'status': // Fallback or typo safety
        case 'shipped':
            return 'text-purple-600 bg-purple-50 border-purple-100';
        case 'delivered':
        case 'completed':
            return 'text-green-600 bg-green-50 border-green-100';
        case 'cancelled':
            return 'text-red-600 bg-red-50 border-red-100';
        default:
            return 'text-gray-600 bg-gray-50 border-gray-100';
    }
};

const getStatusIcon = (status: string) => {
    switch (status) {
        case 'pending':
            return Clock;
        case 'processing':
            return Package;
        case 'shipped':
            return Truck;
        case 'delivered':
        case 'completed':
            return CheckCircle;
        case 'cancelled':
            return XCircle;
        default:
            return Clock;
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
        case 'completed':
            return 'Selesai';
        case 'cancelled':
            return 'Dibatalkan';
        default:
            return status;
    }
};

const contactViaWhatsApp = (order: Order) => {
    const message = `Halo! Saya ingin menanyakan tentang pesanan saya:

Order ID: ${order.order_number}
Status: ${getStatusText(order.status)}
Total: ${formatPrice(order.total)}

Mohon informasi status pesanan. Terima kasih!`;

    const encodedMessage = encodeURIComponent(message);
    const whatsappNumber = props.whatsapp?.number || '6281234567890';
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
    window.open(whatsappUrl, '_blank');
};

const getBankLogo = (paymentType?: string | null) => {
    const type = paymentType?.toLowerCase();
    if (!type) return null;

    if (type.includes('bca')) return 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg';
    if (type.includes('bni')) return 'https://upload.wikimedia.org/wikipedia/commons/2/27/BNI_logo.svg';
    if (type.includes('bri')) return 'https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_Logo.svg';
    if (type.includes('mandiri') || type.includes('echannel')) return 'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg';
    if (type.includes('gopay')) return 'https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg';
    if (type.includes('shopeepay')) return 'https://upload.wikimedia.org/wikipedia/commons/f/fe/ShopeePay_logo.svg';
    if (type.includes('qris')) return 'https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg';
    if (type.includes('permata')) return 'https://upload.wikimedia.org/wikipedia/commons/9/9e/Logo_Bank_Permata.svg';
    return null;
};
</script>

<template>
    <StoreLayout>
        <Head title="Pesanan Saya - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50/50 pb-12">
            <!-- Breadcrumb Navigation (Consistent with Show.vue) -->
            <div class="bg-white border-b border-gray-100 py-4 px-4 sm:px-6">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <Link href="/account" class="inline-flex items-center text-sm font-bold text-gray-500 hover:text-red-600 transition-colors group">
                           <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-2 group-hover:bg-red-50 transition-colors border border-gray-100">
                               <ArrowLeft class="w-4 h-4" />
                           </div>
                           Akun Saya
                        </Link>
                        <div class="w-px h-4 bg-gray-200"></div>
                        <div class="flex items-center space-x-2">
                             <Package class="w-5 h-5 text-red-600" />
                             <h1 class="text-base font-black text-gray-900 uppercase tracking-wider">Pesanan Saya</h1>
                        </div>
                    </div>
                    <Link 
                        href="/orders/tracking"
                        class="flex items-center justify-center space-x-2 px-3 sm:px-6 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all font-black text-xs uppercase tracking-widest border border-red-500"
                    >
                        <Search class="w-4 h-4" />
                        <span class="hidden sm:inline">Lacak Pesanan</span>
                    </Link>
                </div>
            </div>



            <!-- Content -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <!-- Global Empty State (No orders at all) -->
                <div v-if="orders.length === 0" class="bg-white rounded-3xl border border-gray-100 p-16 text-center">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8 border border-gray-100">
                        <Package class="w-12 h-12 text-gray-300" />
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2 uppercase italic tracking-tighter">Belum ada pesanan</h3>
                    <p class="text-gray-500 mb-10 max-w-sm mx-auto font-medium">Mulai berbelanja produk berkualitas kami dan pantau pesanan Anda di sini.</p>
                    <Link 
                        href="/products" 
                        class="inline-flex items-center px-10 py-4 bg-red-600 text-white rounded-2xl font-black uppercase tracking-widest text-sm hover:bg-red-700 transition-all border border-red-500 active:scale-95"
                    >
                        Mulai Berbelanja
                    </Link>
                </div>

                <div v-else class="space-y-8">
                    <!-- Filters/Tabs -->
                    <div class="flex items-center space-x-2 overflow-x-auto pb-6 scrollbar-hide -mx-4 px-4 sm:mx-0 sm:px-0">
                        <div 
                            v-for="tab in tabs" 
                            :key="tab"
                            @click="currentTab = tab"
                            class="px-6 py-2.5 rounded-full text-[10px] font-black uppercase tracking-widest whitespace-nowrap cursor-pointer transition-all border"
                            :class="currentTab === tab 
                                ? 'bg-red-600 text-white border-red-600' 
                                : 'bg-white text-gray-500 border-gray-200 hover:border-red-200 hover:text-red-600'"
                        >
                            {{ tab }}
                        </div>
                    </div>

                    <!-- Orders Grid View (3 Columns on Desktop) -->
                    <div v-if="filteredOrders.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div 
                            v-for="order in filteredOrders" 
                            :key="order.id"
                            class="bg-white rounded-3xl border border-gray-100 overflow-hidden transition-all duration-500 group flex flex-col border-b-4 border-b-gray-50 hover:border-b-red-100 hover:border-red-100"
                        >
                            <!-- Card Header (Compact for Grid) -->
                            <div class="p-5 border-b border-gray-50 flex items-center justify-between bg-gradient-to-r from-gray-50/80 to-white">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center border border-gray-100 group-hover:scale-110 transition-transform">
                                        <Package class="w-5 h-5 text-red-600" />
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-0.5 leading-none">ID Pesanan</p>
                                        <p class="text-[12px] font-black text-gray-900 tracking-tight truncate">{{ order.order_number }}</p>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span 
                                        class="inline-block text-[9px] uppercase font-black tracking-widest px-2.5 py-1 rounded-lg border"
                                        :class="getStatusColor(order.status)"
                                    >
                                        {{ getStatusText(order.status) }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="p-5 flex-1 flex flex-col">
                                <Link :href="`/orders/${order.id}`" class="block flex-1 group/item">
                                    <div class="flex gap-4 mb-4">
                                        <!-- Product Thumbnail -->
                                        <div class="w-16 h-16 flex-shrink-0 bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 group-hover/item:border-red-100 transition-colors">
                                            <img 
                                                v-if="order.first_product?.image_url" 
                                                :src="order.first_product.image_url" 
                                                :alt="order.first_product.name"
                                                class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500"
                                            />
                                            <div v-else class="w-full h-full flex items-center justify-center">
                                                <Package class="w-6 h-6 text-gray-200" />
                                            </div>
                                        </div>

                                        <!-- Simple Info -->
                                        <div class="flex-1 min-w-0 flex flex-col justify-center">
                                            <h4 class="text-xs font-black text-gray-900 line-clamp-1 mb-1 group-hover/item:text-red-600 transition-colors uppercase tracking-tight">
                                                {{ order.first_product?.name || 'Pesanan Produk' }}
                                            </h4>
                                            <div class="flex items-center space-x-2">
                                                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ order.items_count }} Item</span>
                                                <div v-if="order.items_count > 1" class="w-0.5 h-0.5 bg-gray-300 rounded-full"></div>
                                                <span v-if="order.items_count > 1" class="text-[9px] font-bold text-red-400 italic">+{{ order.items_count - 1 }} LAINNYA</span>
                                            </div>
                                            <div class="flex items-center space-x-2 mt-2 bg-gray-50 border border-gray-100 rounded-lg px-2 py-1 w-fit">
                                                <div class="w-8 h-4 bg-white rounded border border-gray-50 flex items-center justify-center p-0.5" v-if="getBankLogo(order.midtrans_payment_type)">
                                                    <img :src="getBankLogo(order.midtrans_payment_type)!" class="max-w-full max-h-full object-contain" />
                                                </div>
                                                <span class="text-[8px] font-black text-gray-500 uppercase tracking-widest">{{ order.payment_name || order.payment_method }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50/50">
                                        <div class="flex flex-col">
                                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Bayar</span>
                                            <span class="text-base font-black text-red-600">{{ formatPrice(order.total) }}</span>
                                        </div>
                                        <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center group-hover/item:bg-red-50 transition-colors">
                                            <ChevronRight class="w-4 h-4 text-gray-400 group-hover/item:text-red-600" />
                                        </div>
                                    </div>
                                </Link>
                                
                                <!-- Action Buttons -->
                                <div class="mt-5 flex items-center space-x-2">
                                    <button
                                        @click.stop="contactViaWhatsApp(order)"
                                        class="p-3 bg-green-50 text-green-700 rounded-2xl hover:bg-green-100 transition-all border border-green-100 group/wa flex-shrink-0"
                                        title="Bantuan WA"
                                    >
                                        <svg class="w-4 h-4 group-hover/wa:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                        </svg>
                                    </button>
                                    
                                    <Link
                                        :href="`/orders/${order.id}`"
                                        class="flex-1 flex items-center justify-center space-x-2 px-4 py-3 bg-gray-900 text-white rounded-2xl hover:bg-red-600 transition-all text-[9px] font-black uppercase tracking-widest border border-gray-900 hover:border-red-600 active:scale-95"
                                    >
                                        <span>Rincian</span>
                                        <ChevronRight class="w-3 h-3" />
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty Filter State -->
                    <div v-else class="bg-white rounded-3xl border border-dashed border-gray-200 p-12 text-center max-w-4xl mx-auto">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <Clock class="w-8 h-8 text-gray-300" />
                        </div>
                        <h4 class="text-sm font-black text-gray-900 uppercase">Tidak Ada Pesanan</h4>
                        <p class="text-xs text-gray-500 mt-1">Belum ada pesanan dengan status <span class="font-bold text-red-600 tracking-wider">"{{ currentTab }}"</span></p>
                    </div>
                </div>
            </div>
        </div>
    </StoreLayout>
</template>
