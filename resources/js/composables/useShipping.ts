import { ref, computed } from 'vue';
import { getCSRFTokenInfo } from '@/lib/domUtils';

export interface Province {
    id: number;
    name: string;
}

export interface City {
    id: number;
    name: string;
    type?: string;
    postal_code?: string;
}

export interface District {
    id: number;
    name: string;
    city_id?: number;
}

export interface Subdistrict {
    id: number;
    name: string;
    district_id?: number;
}

export interface ShippingCost {
    service: string;
    description: string;
    cost: number;
    etd: string;
    note?: string;
}

export interface ApiCoIdShippingCost {
    courier_code: string;
    courier_name: string;
    service: string;
    description: string;
    cost: number;
    price: number;
    weight: number;
    etd: string;
    estimation: string | null;
    note?: string;
}

export interface ShippingCalculation {
    success: boolean;
    courier?: string;
    costs?: ShippingCost[];
    message?: string;
    provider?: string;
}

export interface ProviderInfo {
    provider: string;
    api_co_id_enabled: boolean;
    rajaongkir_enabled: boolean;
    origin_village_code: string;
}

export interface Village {
    id?: string;
    code?: string;
    name?: string;
    village_name?: string;
    district_name?: string;
    city_name?: string;
    province_name?: string;
    sub_district?: string;
    city?: string;
    province?: string;
}

const sleep = (ms: number) => new Promise((resolve) => setTimeout(resolve, ms));

/**
 * fetch dengan percobaan ulang. Sinyal HP yang putus sesaat sebelumnya membuat
 * daftar provinsi/kurir kosong tanpa pesan. Kegagalan jaringan dan galat 5xx
 * dicoba ulang (jeda 0,6 dtk lalu 2,4 dtk); tiap percobaan dibatasi 20 detik.
 */
export async function fetchRetry(url: string, init: RequestInit = {}, attempts = 3): Promise<Response> {
    let lastError: unknown = null;
    for (let attempt = 0; attempt < attempts; attempt++) {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 20000);
        try {
            const response = await fetch(url, {
                credentials: 'same-origin',
                ...init,
                headers: { Accept: 'application/json', ...((init.headers as Record<string, string>) || {}) },
                signal: controller.signal,
            });
            if (response.status < 500 || attempt === attempts - 1) {
                return response;
            }
            lastError = new Error(`HTTP error! status: ${response.status}`);
        } catch (err) {
            lastError = err;
        } finally {
            clearTimeout(timeoutId);
        }
        if (attempt < attempts - 1) {
            await sleep(600 * (attempt + 1) * (attempt + 1));
        }
    }
    throw lastError;
}

export interface RegionLoadError {
    message: string;
    retry: () => Promise<void>;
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
    // Gagal memuat daftar wilayah/kurir: ditampilkan di formulir dengan tombol "Coba lagi"
    const regionError = ref<RegionLoadError | null>(null);

    // Provider state
    const shippingProvider = ref<string>('rajaongkir');
    const originVillageCode = ref<string>('');
    const providerLoaded = ref(false);

    // Load provinces
    const loadProvinces = async () => {
        try {
            isLoading.value = true;
            error.value = '';
            regionError.value = null;

            const response = await fetchRetry('/api/shipping/provinces');


            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                // Normalize data: ensure each item has 'id' and 'name'
                const normalizedData = (data.data || []).map((item: any) => ({
                    id: item.id || item.province_id || item.code,
                    name: item.name || item.province || item.province_name,
                    ...item
                }));
                provinces.value = normalizedData;
                if (normalizedData.length === 0) {
                    regionError.value = { message: 'Daftar provinsi belum tersedia. Coba lagi beberapa saat lagi.', retry: () => loadProvinces() };
                }
            } else {
                console.error('useShipping: API returned success: false, message:', data.message);
                error.value = data.message || 'Gagal memuat data provinsi';
                regionError.value = { message: 'Gagal memuat daftar provinsi. Periksa koneksi internet Anda.', retry: () => loadProvinces() };
                provinces.value = [];
            }
        } catch (err) {
            console.error('useShipping: Error in loadProvinces:', err);
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data provinsi';
                regionError.value = { message: 'Gagal memuat daftar provinsi. Periksa koneksi internet Anda.', retry: () => loadProvinces() };
            } else {
                error.value = 'Terjadi kesalahan saat memuat data provinsi';
                regionError.value = { message: 'Gagal memuat daftar provinsi. Periksa koneksi internet Anda.', retry: () => loadProvinces() };
            }
            provinces.value = [];
        } finally {
            isLoading.value = false;
        }
    };

    // Load cities by province
    const loadCities = async (provinceId: number) => {
        try {
            isLoading.value = true;
            error.value = '';
            regionError.value = null;

            const response = await fetchRetry(`/api/shipping/cities?province_id=${provinceId}`);


            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                // Normalize data: ensure each item has 'id' and 'name'
                const normalizedData = (data.data || []).map((item: any) => ({
                    id: item.id || item.city_id || item.regency_id || item.code,
                    name: item.name || item.city_name || item.city || item.regency || item.regency_name,
                    ...item
                }));
                cities.value = normalizedData;
            } else {
                error.value = data.message || 'Gagal memuat data kota';
                regionError.value = { message: 'Gagal memuat daftar kota/kabupaten. Periksa koneksi internet Anda.', retry: () => loadCities(provinceId) };
                cities.value = [];
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data kota';
                regionError.value = { message: 'Gagal memuat daftar kota/kabupaten. Periksa koneksi internet Anda.', retry: () => loadCities(provinceId) };
            } else {
                error.value = 'Terjadi kesalahan saat memuat data kota';
                regionError.value = { message: 'Gagal memuat daftar kota/kabupaten. Periksa koneksi internet Anda.', retry: () => loadCities(provinceId) };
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
            regionError.value = null;

            const response = await fetchRetry(`/api/shipping/districts?city_id=${cityId}`);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                // Normalize data: ensure each item has 'id' and 'name'
                const normalizedData = (data.data || []).map((item: any) => ({
                    id: item.id || item.district_id || item.code,
                    name: item.name || item.district_name || item.district,
                    ...item
                }));
                districts.value = normalizedData;
            } else {
                error.value = data.message || 'Gagal memuat data district';
                regionError.value = { message: 'Gagal memuat daftar kecamatan. Periksa koneksi internet Anda.', retry: () => loadDistricts(cityId) };
                districts.value = [];
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data district';
                regionError.value = { message: 'Gagal memuat daftar kecamatan. Periksa koneksi internet Anda.', retry: () => loadDistricts(cityId) };
            } else {
                error.value = 'Terjadi kesalahan saat memuat data district';
                regionError.value = { message: 'Gagal memuat daftar kecamatan. Periksa koneksi internet Anda.', retry: () => loadDistricts(cityId) };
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
            regionError.value = null;

            const response = await fetchRetry(`/api/shipping/subdistricts?district_id=${districtId}`);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                // Normalize data: ensure each item has 'id' and 'name'
                const normalizedData = (data.data || []).map((item: any) => ({
                    id: item.id || item.subdistrict_id || item.village_id || item.code,
                    name: item.name || item.subdistrict_name || item.village_name || item.village || item.subdistrict,
                    ...item
                }));
                subdistricts.value = normalizedData;
            } else {
                error.value = data.message || 'Gagal memuat data subdistrict';
                regionError.value = { message: 'Gagal memuat daftar kelurahan. Periksa koneksi internet Anda.', retry: () => loadSubdistricts(districtId) };
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal memuat data subdistrict';
                regionError.value = { message: 'Gagal memuat daftar kelurahan. Periksa koneksi internet Anda.', retry: () => loadSubdistricts(districtId) };
            } else {
                error.value = 'Terjadi kesalahan saat memuat data subdistrict';
                regionError.value = { message: 'Gagal memuat daftar kelurahan. Periksa koneksi internet Anda.', retry: () => loadSubdistricts(districtId) };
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

            const response = await fetchRetry('/api/shipping/couriers');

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
    const calculateShipping = async (origin: number | string, destination: number | string, weight: number, courier: string, isRetry: boolean = false): Promise<ShippingCalculation> => {
        try {
            isLoading.value = true;
            error.value = '';

            const csrfInfo = await getCSRFTokenInfo();

            const response = await fetchRetry('/api/shipping/calculate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    [csrfInfo.header]: csrfInfo.value,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    origin,
                    destination,
                    weight,
                    courier
                }),
                credentials: 'same-origin'
            });

            if (response.status === 419 && !isRetry) {
                try {
                    await fetch('/cart/count', { credentials: 'same-origin' });
                    return await calculateShipping(origin, destination, weight, courier, true);
                } catch (e) {
                    console.error('useShipping: Failed to refresh token:', e);
                }
            }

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
        selectedProvince.value = province;
        selectedCity.value = null;
        selectedDistrict.value = null;
        selectedSubdistrict.value = null;
        cities.value = [];
        districts.value = [];
        subdistricts.value = [];

        if (province) {
            await loadCities(province.id);
        }
    };

    // Handle city selection
    const selectCity = async (city: City) => {
        selectedCity.value = city;
        selectedDistrict.value = null;
        selectedSubdistrict.value = null;
        districts.value = [];
        subdistricts.value = [];

        if (city) {
            await loadDistricts(city.id);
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

    // Get the active shipping provider from backend
    const getShippingProvider = async (): Promise<ProviderInfo | null> => {
        try {
            const response = await fetchRetry('/api/shipping/provider');
            if (!response.ok) return null;
            const data = await response.json();
            if (data.success) {
                shippingProvider.value = data.provider;
                originVillageCode.value = data.origin_village_code || '';
                providerLoaded.value = true;
                return data as ProviderInfo;
            }
            return null;
        } catch (err) {
            console.error('Error getting shipping provider:', err);
            return null;
        }
    };

    // Calculate shipping using api.co.id (all couriers in 1 call)
    const calculateShippingApiCoId = async (
        originVillageCode: string,
        destinationVillageCode: string,
        weight: number,
        isRetry: boolean = false
    ): Promise<ShippingCalculation> => {
        try {
            isLoading.value = true;
            error.value = '';

            const csrfInfo = await getCSRFTokenInfo();

            const response = await fetchRetry('/api/shipping/calculate-apicoid', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    [csrfInfo.header]: csrfInfo.value,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    origin_village_code: originVillageCode,
                    destination_village_code: destinationVillageCode,
                    weight,
                }),
                credentials: 'same-origin',
            });

            if (response.status === 419 && !isRetry) {
                try {
                    await fetch('/cart/count', { credentials: 'same-origin' });
                    return await calculateShippingApiCoId(originVillageCode, destinationVillageCode, weight, true);
                } catch (e) {
                    console.error('useShipping: Failed to refresh token:', e);
                }
            }

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                shippingCosts.value = data.costs || [];
                return {
                    success: true,
                    costs: data.costs,
                    provider: 'api_co_id',
                };
            } else {
                error.value = data.message || 'Gagal menghitung ongkir';
                return {
                    success: false,
                    message: data.message,
                };
            }
        } catch (err) {
            if (err instanceof Error && err.name === 'AbortError') {
                error.value = 'Request timeout - gagal menghitung ongkir';
                return { success: false, message: 'Request timeout' };
            }
            error.value = 'Terjadi kesalahan saat menghitung ongkir';
            console.error('Error calculating shipping (api.co.id):', err);
            return { success: false, message: 'Terjadi kesalahan' };
        } finally {
            isLoading.value = false;
        }
    };

    // Search villages for api.co.id
    const searchVillages = async (query: string): Promise<Village[]> => {
        if (!query || query.length < 3) return [];
        try {
            const response = await fetchRetry(`/api/shipping/villages?search=${encodeURIComponent(query)}`, {}, 2);
            if (!response.ok) return [];
            const data = await response.json();
            return data.success ? data.data : [];
        } catch (err) {
            console.error('Error searching villages:', err);
            return [];
        }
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
        regionError,
        shippingProvider,
        originVillageCode,
        providerLoaded,

        // Methods
        loadProvinces,
        loadCities,
        loadDistricts,
        loadSubdistricts,
        loadCouriers,
        calculateShipping,
        calculateShippingApiCoId,
        getShippingProvider,
        searchVillages,
        selectProvince,
        selectCity,
        selectDistrict,
        selectSubdistrict,
        selectCourier,
        resetShipping,
    };
} 