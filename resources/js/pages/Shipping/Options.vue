<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import { 
    ArrowLeft, 
    Truck, 
    Package, 
    MapPin,
    Clock,
    CheckCircle,
    ChevronRight
} from 'lucide-vue-next';

interface ShippingService {
    service: string;
    description: string;
    cost: number;
    etd: string;
    note: string;
}

interface ShippingCourier {
    courier: string;
    services: ShippingService[];
}

interface ShippingOption {
    courier: string;
    service: string;
    description: string;
    cost: number;
    etd: string;
    note: string;
}

const shippingOptions = ref<ShippingCourier[]>([]);
const selectedOption = ref<ShippingOption | null>(null);
const isLoading = ref(false);
const error = ref('');

const loadShippingOptions = async () => {
    isLoading.value = true;
    error.value = '';

    try {
        const response = await fetch('/shipping/options');
        const data = await response.json();

        if (data.success) {
            shippingOptions.value = data.data;
        } else {
            // Jika tidak ada data, tampilkan pesan
            shippingOptions.value = [];
            error.value = 'Tidak ada opsi pengiriman yang tersedia saat ini';
        }
    } catch (err) {
        console.error('Error loading shipping options:', err);
        // Jika error, tampilkan pesan
        shippingOptions.value = [];
        error.value = 'Gagal memuat opsi pengiriman. Silakan coba lagi.';
    } finally {
        isLoading.value = false;
    }
};

const selectShippingOption = (courier: string, service: ShippingService) => {
    selectedOption.value = {
        courier,
        service: service.service,
        description: service.description,
        cost: service.cost,
        etd: service.etd,
        note: service.note
    };
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const confirmShipping = () => {
    if (selectedOption.value) {
        // Simpan opsi pengiriman ke session/localStorage
        try {
            localStorage.setItem('selectedShipping', JSON.stringify(selectedOption.value));
        } catch (error) {
            console.error('Error saving shipping option to localStorage:', error);
        }
        
        // Redirect ke checkout atau halaman berikutnya
        window.location.href = '/checkout';
    }
};

onMounted(() => {
    loadShippingOptions();
});
</script>

<template>
    <StoreLayout>
        <Head title="Pilih Pengiriman - Daeng Digital Printing" />
        
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <div class="bg-white border-b border-gray-200 px-4 py-3">
                <div class="flex items-center space-x-3">
                    <Link href="/checkout" class="text-gray-600 hover:text-gray-800">
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <div class="flex items-center space-x-2">
                        <Truck class="w-6 h-6 text-green-600" />
                        <h1 class="text-lg font-bold text-gray-900">Pilih Pengiriman</h1>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="px-4 py-6">
                <!-- Shipping Address Info -->
                <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-3">Alamat Pengiriman</h2>
                    <div class="flex items-start space-x-3">
                        <MapPin class="w-5 h-5 text-gray-400 mt-0.5" />
                        <div class="text-sm text-gray-600">
                            <p class="font-medium">John Doe</p>
                            <p>+62 812-3456-7890</p>
                            <p>Jl. Contoh No. 123, Jakarta Pusat, 12345</p>
                        </div>
                    </div>
                </div>

                <!-- Loading State -->
                <div v-if="isLoading" class="text-center py-12">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-4"></div>
                    <p class="text-gray-500">Memuat opsi pengiriman...</p>
                </div>

                <!-- Error State -->
                <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <p class="text-red-600">{{ error }}</p>
                </div>

                <!-- Shipping Options -->
                <div v-else class="space-y-4">
                    <div 
                        v-for="courier in shippingOptions" 
                        :key="courier.courier"
                        class="bg-white rounded-lg border border-gray-200 overflow-hidden"
                    >
                        <div class="p-4 border-b border-gray-100">
                            <div class="flex items-center space-x-3">
                                <Truck class="w-5 h-5 text-green-600" />
                                <h3 class="font-semibold text-gray-900">{{ courier.courier }}</h3>
                            </div>
                        </div>
                        
                        <div class="divide-y divide-gray-100">
                            <div 
                                v-for="service in courier.services" 
                                :key="service.service"
                                class="p-4 hover:bg-gray-50 transition-colors cursor-pointer"
                                :class="{ 'bg-green-50 border-l-4 border-green-500': selectedOption?.courier === courier.courier && selectedOption?.service === service.service }"
                                @click="selectShippingOption(courier.courier, service)"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-1">
                                            <h4 class="font-medium text-gray-900">{{ service.description }}</h4>
                                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                                {{ service.service }}
                                            </span>
                                        </div>
                                        <div class="flex items-center space-x-4 text-sm text-gray-600">
                                            <div class="flex items-center space-x-1">
                                                <Clock class="w-4 h-4" />
                                                <span>{{ service.etd }}</span>
                                            </div>
                                            <div class="flex items-center space-x-1">
                                                <Package class="w-4 h-4" />
                                                <span>{{ service.note }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-green-600 text-lg">{{ formatPrice(service.cost) }}</p>
                                        <div class="flex items-center justify-end mt-1">
                                            <CheckCircle 
                                                v-if="selectedOption?.courier === courier.courier && selectedOption?.service === service.service"
                                                class="w-5 h-5 text-green-600" 
                                            />
                                            <ChevronRight v-else class="w-5 h-5 text-gray-400" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Selected Option Summary -->
                <div v-if="selectedOption" class="mt-6 bg-white rounded-lg border border-gray-200 p-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Opsi Terpilih</h3>
                    <div class="bg-green-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ selectedOption.courier }} - {{ selectedOption.description }}</h4>
                                <p class="text-sm text-gray-600">{{ selectedOption.etd }} • {{ selectedOption.note }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-green-600 text-lg">{{ formatPrice(selectedOption.cost) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="mt-6">
                    <button 
                        @click="confirmShipping"
                        :disabled="!selectedOption"
                        class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                    >
                        {{ selectedOption ? 'Lanjutkan ke Pembayaran' : 'Pilih Opsi Pengiriman' }}
                    </button>
                </div>
            </div>
        </div>
    </StoreLayout>
</template> 
