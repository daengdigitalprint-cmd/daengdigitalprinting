<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useShipping } from '../composables/useShipping';
import { alertError } from '@/lib/sweetalert';

import { Home, User, Phone, ChevronDown, X } from 'lucide-vue-next';

interface Address {
    id?: number;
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
    isOpen: boolean;
    address?: Address | null;
    isEdit?: boolean;
}

interface Emits {
    (e: 'close'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

// RajaOngkir shipping composable
const {
    provinces,
    cities,
    districts,
    subdistricts,
    isLoading: isShippingLoading,
    error: shippingError,
    loadProvinces,
    loadCities,
    loadDistricts,
    loadSubdistricts,
    selectProvince,
    selectCity,
    selectDistrict,
    selectSubdistrict
} = useShipping();

// Form state
const form = ref({
    name: props.address?.name || '',
    phone: props.address?.phone || '',
    address: props.address?.address || '',
    province: null as any,
    city: null as any,
    district: null as any,
    subdistrict: null as any,
    city_name: props.address?.city_name || '',
    postal_code: props.address?.postal_code || '',
    is_primary: props.address?.is_primary || false,
});

// Address change handlers
const onProvinceChange = async () => {
    console.log('AddressModal: Province changed:', form.value.province);
    if (form.value.province && typeof form.value.province === 'object') {
        console.log('AddressModal: Loading cities for province:', form.value.province);
        await selectProvince(form.value.province);
        form.value.city = null;
        form.value.district = null;
        form.value.subdistrict = null;
        console.log('AddressModal: Cities loaded:', cities.value);
    }
};

const onCityChange = async () => {
    console.log('AddressModal: City changed:', form.value.city);
    if (form.value.city && typeof form.value.city === 'object') {
        console.log('AddressModal: Loading districts for city:', form.value.city);
        await selectCity(form.value.city);
        form.value.district = null;
        form.value.subdistrict = null;
        
        // Update postal code if available
        if (form.value.city.postal_code) {
            form.value.postal_code = form.value.city.postal_code;
        }
        // Update city name for backward compatibility
        form.value.city_name = form.value.city.name;
        console.log('AddressModal: Districts loaded:', districts.value);
    }
};

const onDistrictChange = async () => {
    if (form.value.district && typeof form.value.district === 'object') {
        await selectDistrict(form.value.district);
        form.value.subdistrict = null;
    }
};

const onSubdistrictChange = () => {
    if (form.value.subdistrict && typeof form.value.subdistrict === 'object') {
        selectSubdistrict(form.value.subdistrict);
    }
};

// Load RajaOngkir data when modal opens
onMounted(async () => {
    if (props.isOpen) {
        console.log('AddressModal: onMounted - Modal is open, loading provinces...');
        console.log('AddressModal: Current provinces value:', provinces.value);
        console.log('AddressModal: isShippingLoading value:', isShippingLoading.value);
        
        try {
            console.log('AddressModal: Calling loadProvinces()...');
            await loadProvinces();
            console.log('AddressModal: loadProvinces completed');
            console.log('AddressModal: Provinces loaded from API:', provinces.value);
            console.log('AddressModal: Provinces length:', provinces.value.length);
            console.log('AddressModal: isShippingLoading after load:', isShippingLoading.value);
            
            // If editing, populate form with existing address data
            if (props.isEdit && props.address) {
                await populateFormWithAddressData(props.address);
            }
        } catch (error) {
            console.error('AddressModal: Error loading provinces from API:', error);
            if (error instanceof Error) {
                console.error('AddressModal: Error details:', {
                    message: error.message,
                    stack: error.stack,
                    provinces: provinces.value,
                    isShippingLoading: isShippingLoading.value
                });
            }
        }
    }
});

// Watch for modal open/close
watch(() => props.isOpen, async (isOpen) => {
    if (isOpen) {
        console.log('AddressModal: watch - Modal opened, loading provinces from API...');
        console.log('AddressModal: Current provinces value:', provinces.value);
        console.log('AddressModal: isShippingLoading value:', isShippingLoading.value);
        
        try {
            console.log('AddressModal: Calling loadProvinces()...');
            await loadProvinces();
            console.log('AddressModal: loadProvinces completed');
            console.log('AddressModal: Provinces loaded from API:', provinces.value);
            console.log('AddressModal: Provinces length:', provinces.value.length);
            console.log('AddressModal: isShippingLoading after load:', isShippingLoading.value);
            
            // If editing, populate form with existing address data
            if (props.isEdit && props.address) {
                await populateFormWithAddressData(props.address);
            }
        } catch (error) {
            console.error('AddressModal: Error loading provinces from API:', error);
            if (error instanceof Error) {
                console.error('AddressModal: Error details:', {
                    message: error.message,
                    stack: error.stack,
                    provinces: provinces.value,
                    isShippingLoading: isShippingLoading.value
                });
            }
        }
    }
});

// Function to populate form with existing address data
const populateFormWithAddressData = async (address: Address) => {
    console.log('AddressModal: Populating form with address data:', address);
    
    // Set basic form data
    form.value.name = address.name;
    form.value.phone = address.phone;
    form.value.address = address.address;
    form.value.postal_code = address.postal_code;
    form.value.is_primary = address.is_primary;
    
    // If we have province_id, try to load and select province
    if (address.province_id) {
        const provinceObj = provinces.value.find(p => p.id === address.province_id);
        if (provinceObj) {
            console.log('AddressModal: Found province:', provinceObj);
            form.value.province = provinceObj;
            
            // Load cities for this province
            try {
                await loadCities(provinceObj.id);
                
                // If we have city_id, try to load and select city
                if (address.city_id) {
                    const cityObj = cities.value.find(c => c.id === address.city_id);
                    if (cityObj) {
                        console.log('AddressModal: Found city:', cityObj);
                        form.value.city = cityObj;
                        form.value.city_name = cityObj.name;
                        
                        // Load districts for this city
                        try {
                            await loadDistricts(cityObj.id);
                            
                            // If we have district_id, try to load and select district
                            if (address.district_id) {
                                const districtObj = districts.value.find(d => d.id === address.district_id);
                                if (districtObj) {
                                    console.log('AddressModal: Found district:', districtObj);
                                    form.value.district = districtObj;
                                    
                                    // Load subdistricts for this district
                                    try {
                                        await loadSubdistricts(districtObj.id);
                                        
                                        // If we have subdistrict_id, try to load and select subdistrict
                                        if (address.subdistrict_id) {
                                            const subdistrictObj = subdistricts.value.find(s => s.id === address.subdistrict_id);
                                            if (subdistrictObj) {
                                                console.log('AddressModal: Found subdistrict:', subdistrictObj);
                                                form.value.subdistrict = subdistrictObj;
                                            }
                                        }
                                    } catch (error) {
                                        console.error('AddressModal: Error loading subdistricts:', error);
                                    }
                                }
                            }
                        } catch (error) {
                            console.error('AddressModal: Error loading districts:', error);
                        }
                    }
                }
            } catch (error) {
                console.error('AddressModal: Error loading cities:', error);
            }
        }
    }
};

const isSubmitting = ref(false);

const handleSubmit = () => {
    // Validate required fields
    if (!form.value.name || !form.value.phone || !form.value.address) {
        alertError('Lengkapi Data', 'Mohon lengkapi data alamat (nama, telepon, dan alamat)');
        return;
    }

    // Validation bypassed for testing
    /*
    if (!form.value.province) {
        alertError('Pilih Provinsi', 'Mohon pilih provinsi');
        return;
    }

    if (!form.value.city) {
        alertError('Pilih Kota', 'Mohon pilih kota/kabupaten');
        return;
    }

    if (!form.value.district) {
        alertError('Pilih Kecamatan', 'Mohon pilih kecamatan');
        return;
    }

    if (!form.value.subdistrict) {
        alertError('Pilih Kelurahan', 'Mohon pilih kelurahan/desa');
        return;
    }
    */

    isSubmitting.value = true;
    
    const url = props.isEdit ? `/addresses/${props.address?.id}` : '/addresses';
    const method = props.isEdit ? 'put' : 'post';
    
    // Prepare form data with RajaOngkir structure
    const formData = {
        name: form.value.name,
        phone: form.value.phone,
        address: form.value.address,
        province_id: form.value.province?.id,
        province_name: form.value.province?.name,
        city_id: form.value.city?.id,
        city_name: form.value.city?.name,
        district_id: form.value.district?.id,
        district_name: form.value.district?.name,
        subdistrict_id: form.value.subdistrict?.id,
        subdistrict_name: form.value.subdistrict?.name,
        city: form.value.city_name, // For backward compatibility
        postal_code: form.value.postal_code,
        is_primary: form.value.is_primary,
        _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
    };
    
    router[method](url, formData, {
        preserveScroll: true,
        onSuccess: () => {
            isSubmitting.value = false;
            handleClose();
        },
        onFinish: () => {
            isSubmitting.value = false;
        },
        onError: (errors) => {
            console.error('Address form submission error:', errors);
            isSubmitting.value = false;
        }
    });
};

const handleClose = () => {
    form.value = {
        name: props.address?.name || '',
        phone: props.address?.phone || '',
        address: props.address?.address || '',
        province: null as any,
        city: null as any,
        district: null as any,
        subdistrict: null as any,
        city_name: props.address?.city_name || '',
        postal_code: props.address?.postal_code || '',
        is_primary: props.address?.is_primary || false,
    };
    emit('close');
};
</script>

<template>
    <!-- Modal Overlay -->
    <div v-if="isOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4 max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ props.isEdit ? 'Edit Alamat' : 'Tambah Alamat Baru' }}
                    </h3>
                    <p class="text-gray-600 mt-1 text-sm">
                        {{ props.isEdit ? 'Update informasi alamat Anda' : 'Tambahkan alamat pengiriman baru' }}
                    </p>
                </div>
                <button
                    @click="handleClose"
                    class="text-gray-400 hover:text-gray-600 transition-colors"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>
            
            <form @submit.prevent="handleSubmit" class="p-6 space-y-4">
                <!-- Error Message -->
                <div v-if="shippingError" class="bg-red-50 border border-red-200 rounded-lg p-3">
                    <p class="text-sm text-red-600">{{ shippingError }}</p>
                </div>

                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">
                        Nama Penerima
                    </label>
                    <div class="relative">
                        <User class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            placeholder="Masukkan nama penerima"
                            class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required
                        />
                    </div>
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <label for="phone" class="block text-sm font-medium text-gray-700">
                        Nomor Telepon
                    </label>
                    <div class="relative">
                        <Phone class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            placeholder="Masukkan nomor telepon"
                            class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required
                        />
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-2">
                    <label for="address" class="block text-sm font-medium text-gray-700">
                        Alamat Lengkap
                    </label>
                    <div class="relative">
                        <Home class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
                        <input
                            id="address"
                            v-model="form.address"
                            type="text"
                            placeholder="Masukkan alamat lengkap"
                            class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            required
                        />
                    </div>
                </div>

                <!-- Province -->
                <div class="space-y-2">
                    <label for="province" class="block text-sm font-medium text-gray-700">
                        Provinsi *
                    </label>
                    <div class="relative">

                        <select
                            id="province"
                            v-model="form.province"
                            @change="onProvinceChange"
                            class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent appearance-none"
                            :disabled="isShippingLoading"
                        >
                            <option value="">Pilih Provinsi</option>
                            <option
                                v-for="province in provinces"
                                :key="province.id"
                                :value="province"
                            >
                                {{ province.name }}
                            </option>
                        </select>
                        <ChevronDown class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
                    </div>
                </div>

                <!-- City -->
                <div class="space-y-2">
                    <label for="city" class="block text-sm font-medium text-gray-700">
                        Kota/Kabupaten *
                    </label>
                    <div class="relative">
                        <select
                            id="city"
                            v-model="form.city"
                            @change="onCityChange"
                            class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent appearance-none"
                            :disabled="!form.province || isShippingLoading"
                        >
                            <option value="">Pilih Kota/Kabupaten</option>
                            <option
                                v-for="city in cities"
                                :key="city.id"
                                :value="city"
                            >
                                {{ city.name }}
                            </option>
                        </select>
                        <ChevronDown class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
                    </div>
                </div>

                <!-- District -->
                <div class="space-y-2">
                    <label for="district" class="block text-sm font-medium text-gray-700">
                        Kecamatan *
                    </label>
                    <div class="relative">
                        <select
                            id="district"
                            v-model="form.district"
                            @change="onDistrictChange"
                            class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent appearance-none"
                            :disabled="!form.city || isShippingLoading"
                        >
                            <option value="">Pilih Kecamatan</option>
                            <option
                                v-for="district in districts"
                                :key="district.id"
                                :value="district"
                            >
                                {{ district.name }}
                            </option>
                        </select>
                        <ChevronDown class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
                    </div>
                </div>

                <!-- Subdistrict -->
                <div class="space-y-2">
                    <label for="subdistrict" class="block text-sm font-medium text-gray-700">
                        Kelurahan/Desa *
                    </label>
                    <div class="relative">
                        <select
                            id="subdistrict"
                            v-model="form.subdistrict"
                            @change="onSubdistrictChange"
                            class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent appearance-none"
                            :disabled="!form.district || isShippingLoading"
                        >
                            <option value="">Pilih Kelurahan/Desa</option>
                            <option
                                v-for="subdistrict in subdistricts"
                                :key="subdistrict.id"
                                :value="subdistrict"
                            >
                                {{ subdistrict.name }}
                            </option>
                        </select>
                        <ChevronDown class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
                    </div>
                </div>

                <!-- Postal Code -->
                <div class="space-y-2">
                    <label for="postal_code" class="block text-sm font-medium text-gray-700">
                        Kode Pos
                    </label>
                    <input
                        id="postal_code"
                        v-model="form.postal_code"
                        type="text"
                        placeholder="Masukkan kode pos"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        required
                    />
                </div>

                <!-- Primary Address -->
                <div class="flex items-center space-x-2">
                    <input
                        id="is_primary"
                        v-model="form.is_primary"
                        type="checkbox"
                                                    class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500"
                    />
                    <label for="is_primary" class="text-sm text-gray-700">
                        Jadikan alamat utama
                    </label>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button
                        type="button"
                        @click="handleClose"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="isSubmitting"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{ isSubmitting ? 'Menyimpan...' : (props.isEdit ? 'Update' : 'Simpan') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template> 
