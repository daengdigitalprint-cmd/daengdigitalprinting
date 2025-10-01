import { ref, computed } from 'vue';

interface Province {
    id: number;
    name: string;
}

interface City {
    id: number;
    name: string;
    type?: string;
    postal_code?: string;
}

interface District {
    id: number;
    name: string;
    city_id?: number;
}

interface Subdistrict {
    id: number;
    name: string;
    district_id?: number;
}

interface ShippingCost {
    service: string;
    description: string;
    cost: number;
    etd: string;
    note?: string;
}

interface ShippingCalculation {
    success: boolean;
    courier?: string;
    costs?: ShippingCost[];
    message?: string;
}

export function useShipping() {
    const provinces = ref<Province[]>([]);
    const cities = ref<City[]>([]);
    const districts = ref<District[]>([]);
    const subdistricts = ref<Subdistrict[]>([]);
    const couriers = ref<any[]>([]);
    const selectedProvince = ref<Province | null>(null);
    const selectedCity = ref<City | null>(null);
    const selectedDistrict = ref<District | null>(null);
    const selectedSubdistrict = ref<Subdistrict | null>(null);
    const selectedCourier = ref<string>('');
    const shippingCosts = ref<ShippingCost[]>([]);
    const isLoading = ref(false);
    const error = ref<string>('');

    // Load provinces
    const loadProvinces = async () => {
        try {
            console.log('useShipping: loadProvinces called');
            isLoading.value = true;
            error.value = '';
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout to match backend
            
            console.log('useShipping: Making request to /api/shipping/provinces');
            const response = await fetch('/api/shipping/provinces', {
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            console.log('useShipping: Response status:', response.status);
            console.log('useShipping: Response ok:', response.ok);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            console.log('useShipping: Response data:', data);
            
            if (data.success) {
                console.log('useShipping: Setting provinces:', data.data);
                provinces.value = data.data;
                console.log('useShipping: Provinces set, length:', provinces.value.length);
            } else {
                console.error('useShipping: API returned success: false, message:', data.message);
                error.value = data.message || 'Gagal memuat data provinsi';
                provinces.value = [];
            }
        } catch (err) {
            console.error('useShipping: Error in loadProvinces:', err);
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data provinsi';
            } else {
                error.value = 'Terjadi kesalahan saat memuat data provinsi';
            }
            provinces.value = [];
        } finally {
            console.log('useShipping: loadProvinces completed, isLoading set to false');
            isLoading.value = false;
        }
    };

    // Load cities by province
    const loadCities = async (provinceId: number) => {
        console.log('useShipping: loadCities called for province ID:', provinceId);
        try {
            isLoading.value = true;
            error.value = '';
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout to match backend
            
            const response = await fetch(`/api/shipping/cities?province_id=${provinceId}`, {
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            console.log('useShipping: Cities API response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            console.log('useShipping: Cities API response data:', data);
            
            if (data.success) {
                cities.value = data.data;
                console.log('useShipping: Cities set to:', cities.value);
            } else {
                error.value = data.message || 'Gagal memuat data kota';
                cities.value = [];
                console.log('useShipping: Cities API error:', error.value);
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data kota';
            } else {
                error.value = 'Terjadi kesalahan saat memuat data kota';
                console.error('Error loading cities:', err);
            }
            cities.value = [];
        } finally {
            isLoading.value = false;
        }
    };

    // Load districts by city
    const loadDistricts = async (cityId: number) => {
        try {
            isLoading.value = true;
            error.value = '';
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout to match backend
            
            const response = await fetch(`/api/shipping/districts?city_id=${cityId}`, {
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                districts.value = data.data;
            } else {
                error.value = data.message || 'Gagal memuat data district';
                districts.value = [];
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data district';
            } else {
                error.value = 'Terjadi kesalahan saat memuat data district';
                console.error('Error loading districts:', err);
            }
            districts.value = [];
        } finally {
            isLoading.value = false;
        }
    };

    // Load subdistricts by district
    const loadSubdistricts = async (districtId: number) => {
        try {
            isLoading.value = true;
            error.value = '';
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout to match backend
            
            const response = await fetch(`/api/shipping/subdistricts?district_id=${districtId}`, {
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                subdistricts.value = data.data;
            } else {
                error.value = data.message || 'Gagal memuat data subdistrict';
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data subdistrict';
            } else {
                error.value = 'Terjadi kesalahan saat memuat data subdistrict';
                console.error('Error loading subdistricts:', err);
            }
        } finally {
            isLoading.value = false;
        }
    };

    // Load couriers
    const loadCouriers = async () => {
        try {
            isLoading.value = true;
            error.value = '';
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout to match backend
            
            const response = await fetch('/api/shipping/couriers', {
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                couriers.value = data.data;
            } else {
                error.value = data.message || 'Gagal memuat data kurir';
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data kurir';
            } else {
                error.value = 'Terjadi kesalahan saat memuat data kurir';
                console.error('Error loading couriers:', err);
            }
        } finally {
            isLoading.value = false;
        }
    };

    // Calculate shipping cost
    const calculateShipping = async (origin: number, destination: number, weight: number, courier: string): Promise<ShippingCalculation> => {
        try {
            isLoading.value = true;
            error.value = '';
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout to match backend
            
            const response = await fetch('/api/shipping/calculate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
                body: JSON.stringify({
                    origin,
                    destination,
                    weight,
                    courier
                }),
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                // Handle both direct data and nested data structure
                const shippingData = data.data || data;
                shippingCosts.value = shippingData.costs || [];
                
                return {
                    success: true,
                    courier: shippingData.courier,
                    costs: shippingData.costs
                };
            } else {
                error.value = data.message || 'Gagal menghitung ongkir';
                return {
                    success: false,
                    message: data.message
                };
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal menghitung ongkir';
                return {
                    success: false,
                    message: 'Request timeout - gagal menghitung ongkir'
                };
            } else {
                error.value = 'Terjadi kesalahan saat menghitung ongkir';
                console.error('Error calculating shipping:', err);
                return {
                    success: false,
                    message: 'Terjadi kesalahan saat menghitung ongkir'
                };
            }
        } finally {
            isLoading.value = false;
        }
    };

    // Handle province selection
    const selectProvince = async (province: Province) => {
        console.log('useShipping: selectProvince called with:', province);
        selectedProvince.value = province;
        selectedCity.value = null;
        selectedDistrict.value = null;
        selectedSubdistrict.value = null;
        cities.value = [];
        districts.value = [];
        subdistricts.value = [];
        
        if (province) {
            console.log('useShipping: Loading cities for province ID:', province.id);
            await loadCities(province.id);
            console.log('useShipping: Cities loaded:', cities.value);
        }
    };

    // Handle city selection
    const selectCity = async (city: City) => {
        console.log('useShipping: selectCity called with:', city);
        selectedCity.value = city;
        selectedDistrict.value = null;
        selectedSubdistrict.value = null;
        districts.value = [];
        subdistricts.value = [];
        
        if (city) {
            console.log('useShipping: Loading districts for city ID:', city.id);
            await loadDistricts(city.id);
            console.log('useShipping: Districts loaded:', districts.value);
        }
    };

    // Handle district selection
    const selectDistrict = async (district: District) => {
        selectedDistrict.value = district;
        selectedSubdistrict.value = null;
        subdistricts.value = [];
        
        if (district) {
            await loadSubdistricts(district.id);
        }
    };

    // Handle subdistrict selection
    const selectSubdistrict = (subdistrict: Subdistrict) => {
        selectedSubdistrict.value = subdistrict;
    };

    // Handle courier selection
    const selectCourier = (courier: string) => {
        selectedCourier.value = courier;
    };

    // Reset shipping data
    const resetShipping = () => {
        selectedProvince.value = null;
        selectedCity.value = null;
        selectedDistrict.value = null;
        selectedSubdistrict.value = null;
        selectedCourier.value = '';
        cities.value = [];
        districts.value = [];
        subdistricts.value = [];
        shippingCosts.value = [];
        error.value = '';
    };

    return {
        // State
        provinces,
        cities,
        districts,
        subdistricts,
        couriers,
        selectedProvince,
        selectedCity,
        selectedDistrict,
        selectedSubdistrict,
        selectedCourier,
        shippingCosts,
        isLoading,
        error,

        // Methods
        loadProvinces,
        loadCities,
        loadDistricts,
        loadSubdistricts,
        loadCouriers,
        calculateShipping,
        selectProvince,
        selectCity,
        selectDistrict,
        selectSubdistrict,
        selectCourier,
        resetShipping,
    };
} 