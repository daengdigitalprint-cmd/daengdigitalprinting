<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { ArrowLeft, Star, Package } from 'lucide-vue-next';
import Swal from 'sweetalert2';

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
    total: number;
    created_at: string;
    items: OrderItem[];
}

interface Props {
    order: Order;
}

const props = defineProps<Props>();

const rating = ref(0);
const comment = ref('');
const isAnonymous = ref(false);
const isSubmitting = ref(false);

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(price);
};

const setRating = (value: number) => {
    rating.value = value;
};

const submitRating = async () => {
    if (rating.value === 0) {
        await Swal.fire({
            title: 'Peringatan',
            text: 'Silakan berikan rating terlebih dahulu',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
        return;
    }

    isSubmitting.value = true;

    try {
        const response = await fetch(`/rating/${props.order.id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                rating: rating.value,
                comment: comment.value,
                is_anonymous: isAnonymous.value
            })
        });

        const data = await response.json();

        if (data.success) {
            await Swal.fire({
                title: 'Berhasil!',
                text: 'Terima kasih atas penilaian Anda',
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
            
            // Redirect ke halaman order
            window.location.href = `/orders/${props.order.id}`;
        } else {
            await Swal.fire({
                title: 'Gagal!',
                text: data.message || 'Terjadi kesalahan saat menyimpan penilaian',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        }
    } catch (error) {
        console.error('Error submitting rating:', error);
        await Swal.fire({
            title: 'Gagal!',
            text: 'Terjadi kesalahan saat menyimpan penilaian',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<template>
    <StoreLayout>
        <Head title="Berikan Penilaian - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <Link href="/orders" class="text-gray-600 hover:text-gray-800">
                            <ArrowLeft class="w-5 h-5" />
                        </Link>
                        <div class="flex items-center space-x-2">
                            <Star class="w-6 h-6 text-yellow-500" />
                            <h1 class="text-lg font-bold text-gray-900">Berikan Penilaian</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <!-- Order Info -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">Pesanan #{{ order.order_number }}</h2>
                            <p class="text-sm text-gray-500">{{ new Date(order.created_at).toLocaleDateString('id-ID', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric'
                            }) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Total</p>
                            <p class="text-xl font-bold text-green-600">{{ formatPrice(order.total) }}</p>
                        </div>
                    </div>
                    
                    <!-- Order Items -->
                    <div class="space-y-3">
                        <h3 class="font-medium text-gray-900">Item Pesanan:</h3>
                        <div 
                            v-for="item in order.items" 
                            :key="item.id"
                            class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg"
                        >
                            <img 
                                :src="item.product_image" 
                                :alt="item.product_name"
                                class="w-12 h-12 object-cover rounded-lg"
                            />
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ item.product_name }}</h4>
                                <p class="text-sm text-gray-500">Qty: {{ item.quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-green-600">{{ formatPrice(item.subtotal) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rating Form -->
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Berikan Penilaian Anda</h3>
                    
                    <!-- Rating Stars -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Rating (1-5 bintang):</label>
                        <div class="flex items-center space-x-2">
                            <button
                                v-for="star in 5"
                                :key="star"
                                @click="setRating(star)"
                                class="focus:outline-none"
                                :class="star <= rating ? 'text-yellow-400' : 'text-gray-300'"
                            >
                                <Star class="w-8 h-8" :class="star <= rating ? 'fill-current' : ''" />
                            </button>
                            <span class="ml-3 text-sm text-gray-600">{{ rating }}/5</span>
                        </div>
                    </div>

                    <!-- Comment -->
                    <div class="mb-6">
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                            Komentar (opsional):
                        </label>
                        <textarea
                            id="comment"
                            v-model="comment"
                            rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Bagikan pengalaman Anda dengan pesanan ini..."
                        ></textarea>
                    </div>

                    <!-- Anonymous Option -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input
                                type="checkbox"
                                v-model="isAnonymous"
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                            />
                            <span class="ml-2 text-sm text-gray-700">Sembunyikan nama saya (review anonymous)</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        @click="submitRating"
                        :disabled="isSubmitting || rating === 0"
                        class="w-full flex items-center justify-center space-x-2 px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <Star v-if="!isSubmitting" class="w-5 h-5" />
                        <svg v-if="isSubmitting" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>{{ isSubmitting ? 'Menyimpan...' : 'Kirim Penilaian' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
