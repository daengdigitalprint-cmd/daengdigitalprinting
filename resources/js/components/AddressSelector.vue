<script setup lang="ts">
import { ref, computed } from 'vue';
import { MapPin, User, Phone, CheckCircle } from 'lucide-vue-next';

interface Address {
    id: number;
    name: string;
    phone: string;
    address: string;
    province_id?: number;
    province_name?: string;
    city_id?: number;
    city_name?: string;
    postal_code: string;
    is_primary: boolean;
    district_id?: number;
    district_name?: string;
    subdistrict_id?: number;
    subdistrict_name?: string;
}

interface Props {
    addresses: Address[];
    selectedAddressId?: number | null;
}

interface Emits {
    (e: 'select', address: Address): void;
    (e: 'add-new'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const selectedAddress = ref<number | null>(props.selectedAddressId || null);

const primaryAddress = computed(() => {
    return props.addresses.find(addr => addr.is_primary) || props.addresses[0];
});

const selectAddress = (address: Address) => {
    selectedAddress.value = address.id;
    emit('select', address);
};

const addNewAddress = () => {
    emit('add-new');
};
</script>

<template>
    <div class="space-y-4">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Pilih Alamat Pengiriman</h3>
            <button
                @click="addNewAddress"
                class="text-red-600 hover:text-red-700 text-sm font-medium"
            >
                + Tambah Alamat Baru
            </button>
        </div>

        <!-- Address List -->
        <div v-if="addresses.length === 0" class="text-center py-8">
            <MapPin class="w-12 h-12 text-gray-300 mx-auto mb-3" />
            <p class="text-gray-500 text-sm mb-2">Belum ada alamat tersimpan</p>
            <p class="text-gray-400 text-xs mb-4">Tambahkan alamat untuk memudahkan checkout</p>
            <button
                @click="addNewAddress"
                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors"
            >
                Tambah Alamat Pertama
            </button>
        </div>

        <div v-else class="space-y-3">
            <div
                v-for="address in addresses"
                :key="address.id"
                @click="selectAddress(address)"
                class="border-2 rounded-lg p-4 cursor-pointer transition-all hover:border-red-300"
                :class="{
                    'border-red-500 bg-red-50': selectedAddress === address.id,
                    'border-gray-200 hover:border-red-300': selectedAddress !== address.id
                }"
            >
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <h4 class="font-medium text-gray-900">{{ address.name }}</h4>
                            <span v-if="address.is_primary" class="bg-red-100 text-red-800 text-xs px-2 py-0.5 rounded-full">
                                Utama
                            </span>
                        </div>
                        <div class="space-y-1 text-sm">
                            <div class="flex items-center space-x-2">
                                <Phone class="w-4 h-4 text-gray-400" />
                                <span class="text-gray-600">{{ address.phone }}</span>
                            </div>
                            <div class="flex items-start space-x-2">
                                <MapPin class="w-4 h-4 text-gray-400 mt-0.5" />
                                <span class="text-gray-700">{{ address.address }}</span>
                            </div>
                            <div class="ml-6">
                                <span class="text-gray-600">
                                    {{ address.province_name ? address.province_name + ', ' : '' }}{{ address.city_name }}, {{ address.postal_code }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div v-if="selectedAddress === address.id" class="ml-3">
                        <CheckCircle class="w-5 h-5 text-red-600" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Auto-select primary address if no address selected -->
        <div v-if="addresses.length > 0 && !selectedAddress && primaryAddress" class="text-center">
            <button
                @click="selectAddress(primaryAddress)"
                class="text-red-600 hover:text-red-700 text-sm font-medium"
            >
                Gunakan alamat utama
            </button>
        </div>
    </div>
</template> 
