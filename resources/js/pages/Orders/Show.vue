<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Package, Clock, CheckCircle, XCircle, Truck, MapPin, Phone, User, Star, Shield } from 'lucide-vue-next';
import { alertConfirm, alertSuccess, alertError } from '@/lib/sweetalert';
import { shouldRedirectToSnap, snapRedirectUrl } from '@/lib/midtrans';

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
    snap_token?: string | null;
    shipping_address: {
        name: string;
        phone: string;
        address: string;
        city: string;
        province: string;
        postal_code: string;
    };
    items: OrderItem[];
    delivered_at?: string | null;
    bank_account?: {
        bank_name: string;
        account_number: string;
        account_name: string;
    };
    rating?: {
        rating: number;
        comment: string;
        created_at: string;
    } | null;
    midtrans_payment_type?: string | null;
    payment_name?: string;
}

interface Props {
    order: Order;
    midtransClientKey?: string;
    midtransSnapUrl?: string;
}

// Declare Snap global type
declare global {
    interface Window {
        snap?: {
            pay: (token: string, options?: any) => void;
            embed: (token: string, options?: any) => void;
            hide: () => void;
        };
    }
}

const props = defineProps<Props>();

// Loading state for mark as delivered
const isMarkingAsDelivered = ref(false);
const isPaying = ref(false);
const isMidtransLoaded = ref(false);

// Load Midtrans Snap.js
const loadMidtransSnap = () => {
    if (isMidtransLoaded.value || !props.midtransClientKey || !props.midtransSnapUrl) return;
    
    if (window.snap) {
        isMidtransLoaded.value = true;
        return;
    }
    
    const script = document.createElement('script');
    script.src = props.midtransSnapUrl;
    script.setAttribute('data-client-key', props.midtransClientKey);
    script.onload = () => {
        isMidtransLoaded.value = true;
        console.log('Midtrans Snap.js loaded');
    };
    script.onerror = () => {
        console.error('Failed to load Midtrans Snap.js');
    };
    document.head.appendChild(script);
};

// Initial load
import { onMounted } from 'vue';
onMounted(() => {
    if (props.order.status === 'pending' && props.order.payment_method === 'midtrans') {
        loadMidtransSnap();
    }
});

const payNow = async () => {
    if (isPaying.value) return;
    
    try {
        isPaying.value = true;
        
        let snapToken = props.order.snap_token;
        
        // If no token, request one
        if (!snapToken) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) throw new Error('CSRF token tidak ditemukan');
            
            const response = await fetch('/midtrans/create-transaction', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ 
                    order_id: props.order.id,
                    payment_type: props.order.midtrans_payment_type 
                })
            });
            
            const data = await response.json();
            if (data.success) {
                snapToken = data.snap_token;
            } else {
                throw new Error(data.message || 'Gagal mendapatkan token pembayaran');
            }
        }
        
        // Di HP/tablet popup Snap bisa tampil terpotong; arahkan ke halaman
        // pembayaran Midtrans (lihat lib/midtrans.ts).
        if (shouldRedirectToSnap()) {
            const url = snapRedirectUrl(props.midtransSnapUrl, snapToken!);
            if (url) {
                window.location.href = url;
                return;
            }
        }

        if (!window.snap) {
            throw new Error('Midtrans Snap belum dimuat. Silakan refresh halaman.');
        }

        window.snap.pay(snapToken!, {
            onSuccess: (result: any) => {
                console.log('Payment success:', result);
                window.location.reload();
            },
            onPending: (result: any) => {
                console.log('Payment pending:', result);
                window.location.reload();
            },
            onError: (result: any) => {
                console.error('Payment error:', result);
                alertError('Gagal!', 'Pembayaran gagal diproses.');
            },
            onClose: () => {
                console.log('Snap closed');
            }
        });
    } catch (error: any) {
        console.error('Pay Now error:', error);
        alertError('Gagal!', error.message || 'Terjadi kesalahan.');
    } finally {
        isPaying.value = false;
    }
};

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

const getStatusIcon = (status: string) => {
    switch (status) {
        case 'pending':
            return Clock;
        case 'processing':
            return Package;
        case 'shipped':
            return Truck;
        case 'delivered':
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
            return 'Diterima';
        case 'cancelled':
            return 'Dibatalkan';
        default:
            return status;
    }
};

const markAsDelivered = async () => {
    const result = await alertConfirm(
        'Konfirmasi Pesanan Diterima',
        'Apakah Anda yakin pesanan sudah diterima?',
        'Ya, Pesanan Diterima'
    );

    if (!result.isConfirmed) {
        return;
    }

    // Add to loading state
    isMarkingAsDelivered.value = true;

    try {
        // Get CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        if (!csrfToken) {
            throw new Error('CSRF token tidak ditemukan');
        }

        console.log('Sending request to mark order as delivered:', {
            orderId: props.order.id,
            csrfToken: csrfToken.substring(0, 10) + '...',
            url: `/orders/${props.order.id}/mark-delivered`
        });

        const response = await fetch(`/orders/${props.order.id}/mark-delivered`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({})
        });

        console.log('Response status:', response.status);
        console.log('Response headers:', Object.fromEntries(response.headers.entries()));

        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            console.error('Error response data:', errorData);
            throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        console.log('Success response data:', data);

        if (data.success) {
            // Show success SweetAlert
            await alertSuccess('Berhasil!', 'Pesanan berhasil ditandai sebagai diterima');
            
            // Reload the page to update the status
            window.location.reload();
        } else {
            // Show error SweetAlert
            await alertError('Gagal!', data.message || 'Terjadi kesalahan saat menandai pesanan sebagai diterima');
        }
    } catch (error) {
        const errorMessage = error instanceof Error ? error.message : 'Terjadi kesalahan saat menandai pesanan sebagai diterima';
        
        // Show error SweetAlert
        await alertError('Gagal!', errorMessage);
    } finally {
        // Remove from loading state
        isMarkingAsDelivered.value = false;
    }
};

const getBankLogo = (bankName: string, paymentType?: string | null) => {
    const name = bankName.toLowerCase();
    const type = paymentType?.toLowerCase();
    
    // Check by payment type first (Midtrans) - use local logos
    if (type) {
        if (type.includes('bca')) return '/logo/bca.png';
        if (type.includes('bni')) return '/logo/BNI.png';
        if (type.includes('bri')) return '/logo/BRI.png';
        if (type.includes('mandiri') || type.includes('echannel')) return '/logo/mandiri.png';
        if (type.includes('gopay')) return '/logo/gopay.png';
        if (type.includes('shopeepay')) return '/logo/shopeepay.png';
        if (type.includes('qris')) return '/logo/qris.png';
        if (type.includes('permata')) return '/logo/permata.png';
    }

    // Fallback to bank name check
    if (name.includes('bca')) return '/logo/bca.png';
    if (name.includes('mandiri')) return '/logo/mandiri.png';
    if (name.includes('bni')) return '/logo/BNI.png';
    if (name.includes('bri')) return '/logo/BRI.png';
    return null;
};
</script>

<template>
    <StoreLayout>
        <Head :title="`Detail Pesanan ${order.order_number} - Daeng Digital Printing`" />
        
        <div class="min-h-screen bg-gray-50/50">
            <!-- Breadcrumb Navigation -->
            <div class="bg-white border-b border-gray-100 py-4 px-4 sm:px-6">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <Link href="/orders" class="inline-flex items-center text-sm font-bold text-gray-500 hover:text-red-600 transition-colors group">
                           <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-2 group-hover:bg-red-50 transition-colors">
                               <ArrowLeft class="w-4 h-4" />
                           </div>
                           Daftar Pesanan
                        </Link>
                        <div class="w-px h-4 bg-gray-200"></div>
                        <div class="flex items-center space-x-2">
                             <Package class="w-5 h-5 text-red-600" />
                             <h1 class="text-base font-black text-gray-900 uppercase tracking-wider">Detail Pesanan</h1>
                        </div>
                    </div>
                    <div class="hidden sm:block">
                        <span class="text-xs font-black text-gray-300 tracking-widest">{{ order.order_number }}</span>
                    </div>
                </div>
            </div>

            <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    
                    <!-- Left Column: Order Main Info -->
                    <div class="lg:col-span-8 space-y-6">
                        
                        <!-- Status Card -->
                        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="p-6 border-b border-gray-50 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center" :class="getStatusColor(order.status)">
                                        <component :is="getStatusIcon(order.status)" class="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-0.5">Status Pesanan</p>
                                        <h3 class="text-lg font-black text-gray-900 leading-none">{{ getStatusText(order.status) }}</h3>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Dipesan Pada</p>
                                    <p class="text-sm font-bold text-gray-900">{{ new Date(order.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}</p>
                                </div>
                            </div>
                            
                            <!-- Detailed Delivery Info for Shipped/Delivered -->
                            <div v-if="order.status === 'delivered' && order.delivered_at" class="px-6 py-4 bg-green-50/30 flex items-center space-x-3">
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <p class="text-sm font-bold text-green-700">Diterima pada: {{ new Date(order.delivered_at).toLocaleDateString('id-ID', { hour: '2-digit', minute: '2-digit', day: 'numeric', month: 'long' }) }}</p>
                            </div>

                            <!-- Shipped Info & Actions -->
                            <div v-if="order.status === 'shipped'" class="p-6 bg-blue-50/30">
                                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                     <div class="flex items-center space-x-3">
                                         <Truck class="w-5 h-5 text-blue-600" />
                                         <p class="text-sm font-bold text-blue-800">Pesanan telah dikirim! Pastikan barang diterima sebelum konfirmasi.</p>
                                     </div>
                                     <button
                                        @click="markAsDelivered"
                                        :disabled="isMarkingAsDelivered"
                                        class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white rounded-xl font-black text-sm uppercase tracking-widest hover:bg-blue-700 border border-blue-500 disabled:opacity-50 transition-all flex items-center justify-center space-x-2"
                                     >
                                        <CheckCircle v-if="!isMarkingAsDelivered" class="w-4 h-4" />
                                        <div v-else class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                        <span>Konfirmasi Diterima</span>
                                     </button>
                                </div>
                            </div>

                            <!-- Rating Actions -->
                            <div v-if="order.status === 'delivered' && !order.rating" class="p-6">
                                <Link
                                    :href="`/rating/${order.id}`"
                                    class="w-full flex items-center justify-center space-x-2 px-6 py-4 bg-gradient-to-r from-yellow-400 to-orange-400 text-white rounded-xl font-black text-sm uppercase tracking-widest active:scale-95 transition-all border border-yellow-300"
                                >
                                    <Star class="w-5 h-5" />
                                    <span>Berikan Penilaian & Ulasan</span>
                                </Link>
                            </div>

                             <!-- Rating Display -->
                            <div v-if="order.status === 'delivered' && order.rating" class="p-6 border-t border-gray-50">
                                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center space-x-2">
                                            <Star class="w-5 h-5 text-yellow-500 fill-yellow-400" />
                                            <span class="font-black text-gray-900 uppercase tracking-widest text-sm">Penilaian Anda</span>
                                        </div>
                                        <div class="flex space-x-1">
                                            <Star v-for="s in 5" :key="s" class="w-4 h-4" :class="s <= order.rating.rating ? 'text-yellow-400 fill-current' : 'text-gray-300'" />
                                        </div>
                                    </div>
                                    <p class="text-gray-700 font-medium italic text-sm mb-4">"{{ order.rating.comment }}"</p>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Diberikan pada {{ new Date(order.rating.created_at).toLocaleDateString() }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items Card -->
                        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/30">
                                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest">Daftar Produk</h3>
                            </div>
                            <div class="divide-y divide-gray-50">
                                <div v-for="item in order.items" :key="item.id" class="p-6">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-gray-50 border border-gray-100">
                                             <img :src="item.product_image" :alt="item.product_name" class="w-full h-full object-cover" />
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-base font-black text-gray-900 line-clamp-1 mb-1">{{ item.product_name }}</h4>
                                            <div class="flex items-center space-x-4">
                                                 <span class="text-xs font-bold text-gray-500">Qty: {{ item.quantity }}</span>
                                                 <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded">{{ formatPrice(item.price) }}</span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-base font-black text-gray-900">{{ formatPrice(item.subtotal) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                         <!-- Shipping Info Card -->
                        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/30">
                                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest flex items-center">
                                    <MapPin class="w-4 h-4 mr-2 text-green-600" />
                                    Informasi Pengiriman
                                </h3>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Penerima</p>
                                        <div class="flex items-center space-x-4">
                                             <div class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400">
                                                 <User class="w-5 h-5" />
                                             </div>
                                             <div>
                                                 <p class="text-sm font-black text-gray-900">{{ order.shipping_address.name }}</p>
                                                 <p class="text-xs font-bold text-gray-500">{{ order.shipping_address.phone }}</p>
                                             </div>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Alamat Lengkap</p>
                                        <p class="text-sm font-bold text-gray-700 leading-relaxed">
                                            {{ order.shipping_address.address }}, {{ order.shipping_address.city }}, {{ order.shipping_address.province }} {{ order.shipping_address.postal_code }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Summary & Payment -->
                    <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                        
                        <!-- Payment Section -->
                        <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/30">
                                <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest flex items-center">
                                    <Shield class="w-4 h-4 mr-2 text-blue-600" />
                                    Pembayaran
                                </h3>
                            </div>
                            <div class="p-6">
                                <!-- Order Total Summary -->
                                <div class="space-y-4 mb-6">
                                    <div class="flex justify-between items-center text-sm">
                                        <span class="font-bold text-gray-500">Jumlah Item</span>
                                        <span class="font-black text-gray-900">{{ order.items.length }}</span>
                                    </div>
                                    <div class="flex justify-between items-center text-sm border-t border-dashed border-gray-100 pt-4">
                                        <span class="font-bold text-gray-900">Total Tagihan</span>
                                        <span class="text-xl font-black text-green-600">{{ formatPrice(order.total) }}</span>
                                    </div>
                                </div>

                                <!-- Payment Details (Local logos integration) -->
                                <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100 mb-6 font-bold">
                                     <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Metode Pembayaran</p>
                                     <div class="flex items-center space-x-3">
                                         <div class="w-12 h-8 bg-white rounded border border-gray-100 flex items-center justify-center p-1">
                                             <img v-if="order.bank_account && getBankLogo(order.bank_account.bank_name, order.midtrans_payment_type)" :src="getBankLogo(order.bank_account.bank_name, order.midtrans_payment_type)!" class="max-w-full max-h-full object-contain" />
                                             <img v-else-if="order.payment_method === 'midtrans' && getBankLogo('', order.midtrans_payment_type)" :src="getBankLogo('', order.midtrans_payment_type)!" class="max-w-full max-h-full object-contain" />
                                             <CreditCard v-else class="w-5 h-5 text-gray-400" />
                                         </div>
                                         <p class="text-sm text-gray-900">{{ order.payment_name || order.payment_method }}</p>
                                     </div>
                                 </div>

                                <!-- Action for Pending -->
                                <div v-if="order.status === 'pending'">
                                     <div v-if="order.payment_method === 'midtrans'" class="space-y-3">
                                         <button 
                                            @click="payNow"
                                            class="w-full py-4 bg-red-600 text-white rounded-xl font-black text-sm uppercase tracking-widest hover:bg-red-700 transition-all flex items-center justify-center space-x-2 border border-red-500 active:scale-95"
                                            :disabled="isPaying"
                                         >
                                            <CreditCard v-if="!isPaying" class="w-5 h-5" />
                                            <div v-else class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                            <span>Bayar Sekarang</span>
                                         </button>
                                         <p class="text-[10px] text-gray-400 text-center italic">Klik untuk memunculkan instruksi pembayaran online</p>
                                     </div>
                                     <div v-else-if="order.bank_account" class="space-y-4">
                                          <div class="p-4 bg-amber-50 rounded-xl border border-amber-100">
                                              <p class="text-xs font-black text-amber-800 uppercase tracking-widest mb-2">Instruksi Transfer</p>
                                              <div class="space-y-2">
                                                   <div>
                                                       <p class="text-[10px] text-amber-700">Bank</p>
                                                       <p class="text-sm font-black text-amber-900">{{ order.bank_account.bank_name }}</p>
                                                   </div>
                                                   <div>
                                                       <p class="text-[10px] text-amber-700">Nomor Rekening</p>
                                                       <div class="flex items-center justify-between">
                                                            <p class="text-sm font-black text-amber-900 tracking-widest">{{ order.bank_account.account_number }}</p>
                                                       </div>
                                                   </div>
                                                   <div>
                                                       <p class="text-[10px] text-amber-700">Atas Nama</p>
                                                       <p class="text-sm font-black text-amber-900">{{ order.bank_account.account_name }}</p>
                                                   </div>
                                              </div>
                                          </div>
                                          <p class="text-[10px] text-gray-500 text-center">Silakan lampirkan bukti transfer ke WhatsApp admin kami untuk konfirmasi lebih cepat.</p>
                                     </div>
                                </div>
                            </div>
                        </div>

                        <!-- Secondary Info -->
                         <div class="bg-white rounded-2xl border border-gray-100 p-6 flex items-center space-x-3">
                             <Shield class="w-8 h-8 text-green-500 flex-shrink-0" />
                             <div>
                                 <p class="text-xs font-black text-gray-900 uppercase">Perlindungan Pembelian</p>
                                 <p class="text-[10px] text-gray-500">Saldo Anda aman dan akan dikembalikan jika barang tidak sampai atau cacat.</p>
                             </div>
                         </div>
                    </div>
                </div>
            </main>
        </div>
    </StoreLayout>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    line-clamp: 1;
    overflow: hidden;
}
</style>
