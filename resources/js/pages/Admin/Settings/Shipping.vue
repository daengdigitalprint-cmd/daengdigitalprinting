<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { 
    Truck, 
    Save, 
    TestTube, 
    AlertCircle, 
    CheckCircle, 
    Loader2,
    Globe,
    MapPin,
    Package,
    Search
} from 'lucide-vue-next';
import { showSuccessMessage, showErrorMessage } from '@/lib/authHelpers';

interface ShippingConfig {
    shipping_api_provider: string;
    rajaongkir_api_key: string;
    rajaongkir_base_url: string;
    rajaongkir_type: string;
    default_origin_city: string;
    default_origin_city_id: string;
    enable_rajaongkir: boolean;
    api_co_id_api_key: string;
    api_co_id_base_url: string;
    api_co_id_enabled: boolean;
    api_co_id_origin_village_code: string;
    fallback_shipping_methods: boolean;
    test_mode: boolean;
    cache_duration: number;
    max_weight: number;
    insurance_enabled: boolean;
    insurance_rate: number;
    rajaongkir_api_key_set?: boolean;
    api_co_id_api_key_set?: boolean;
}

const form = ref<ShippingConfig>({
    shipping_api_provider: 'rajaongkir',
    rajaongkir_api_key: '',
    rajaongkir_base_url: 'https://api.rajaongkir.com',
    rajaongkir_type: 'starter',
    default_origin_city: '',
    default_origin_city_id: '',
    enable_rajaongkir: true,
    api_co_id_api_key: '',
    api_co_id_base_url: 'https://use.api.co.id',
    api_co_id_enabled: false,
    api_co_id_origin_village_code: '',
    fallback_shipping_methods: true,
    test_mode: false,
    cache_duration: 3600,
    max_weight: 30,
    insurance_enabled: false,
    insurance_rate: 0.5
});

const isSaving = ref(false);
const isLoaded = ref(false);
const errors = ref<Record<string, string>>({});
const savedSnapshot = ref('');
const originVillageName = ref('');
const villageSearchError = ref('');

// API key tidak dikirim dari server; kolom kosong = pakai key yang tersimpan.
const snapshot = () => JSON.stringify({ ...form.value, rajaongkir_api_key_set: undefined, api_co_id_api_key_set: undefined });
const isDirty = computed(() => isLoaded.value && snapshot() !== savedSnapshot.value);

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// Baca respons JSON dengan aman (419/500 bisa berupa halaman HTML).
const readJson = async (response: Response) => {
    try {
        return await response.json();
    } catch {
        if (response.status === 419) {
            return { success: false, message: 'Sesi login sudah habis. Muat ulang halaman lalu coba lagi.' };
        }
        return { success: false, message: `Server mengembalikan kesalahan (${response.status}). Coba lagi.` };
    }
};

const beforeUnload = (e: BeforeUnloadEvent) => {
    if (isDirty.value) {
        e.preventDefault();
        e.returnValue = '';
    }
};
const removeLeaveGuard = router.on('before', (event) => {
    if (isDirty.value && event.detail.visit.method === 'get' && !window.confirm('Ada perubahan yang belum disimpan. Tinggalkan halaman ini?')) {
        event.preventDefault();
    }
});
onBeforeUnmount(() => {
    window.removeEventListener('beforeunload', beforeUnload);
    removeLeaveGuard();
});
const isTesting = ref(false);
const isTestingApiCoId = ref(false);
const testResult = ref<any>(null);
const testResultApiCoId = ref<any>(null);
const showTestResult = ref(false);
const showTestResultApiCoId = ref(false);

const provinces = ref<any[]>([]);
const cities = ref<any[]>([]);
const selectedProvince = ref<number | null>(null);
const isLoadingProvinces = ref(false);
const isLoadingCities = ref(false);

// Village search for api.co.id
const villageSearchQuery = ref('');
const villageSearchResults = ref<any[]>([]);
const isSearchingVillages = ref(false);
const showVillageResults = ref(false);

// Watch provider change to auto-enable/disable
watch(() => form.value.shipping_api_provider, (newVal) => {
    if (newVal === 'api_co_id') {
        form.value.api_co_id_enabled = true;
    } else {
        form.value.enable_rajaongkir = true;
        if (isLoaded.value && provinces.value.length === 0) loadProvinces();
    }
});

const saveSettings = async () => {
    try {
        isSaving.value = true;
        errors.value = {};

        const response = await fetch('/admin/settings/shipping', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify(form.value)
        });
        const result = await readJson(response);

        if (response.ok && result.success !== false) {
            if (form.value.rajaongkir_api_key) form.value.rajaongkir_api_key_set = true;
            if (form.value.api_co_id_api_key) form.value.api_co_id_api_key_set = true;
            form.value.rajaongkir_api_key = '';
            form.value.api_co_id_api_key = '';
            savedSnapshot.value = snapshot();
            showSuccessMessage('Berhasil', 'Pengaturan pengiriman disimpan dan langsung berlaku.');
        } else {
            const fieldErrors: Record<string, string> = {};
            for (const [key, value] of Object.entries(result.errors || {})) {
                fieldErrors[key] = Array.isArray(value) ? String(value[0]) : String(value);
            }
            errors.value = fieldErrors;
            const list = Object.values(fieldErrors);
            showErrorMessage('Belum tersimpan', list.length > 1 ? list.join('\n') : (result.message || 'Terjadi kesalahan saat menyimpan pengaturan'));
        }
    } catch (error) {
        console.error('Error saving settings:', error);
        showErrorMessage('Belum tersimpan', 'Koneksi terputus. Periksa internet lalu coba lagi.');
    } finally {
        isSaving.value = false;
    }
};

const testConnection = async () => {
    isTesting.value = true;
    showTestResult.value = false;
    testResult.value = null;

    try {
        const response = await fetch('/admin/settings/shipping/test', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({
                api_key: form.value.rajaongkir_api_key,
                base_url: form.value.rajaongkir_base_url,
                type: form.value.rajaongkir_type
            })
        });

        const result = await readJson(response);
        testResult.value = result;
        showTestResult.value = true;
    } catch (error) {
        console.error('Error testing connection:', error);
        testResult.value = {
            success: false,
            message: 'Terjadi kesalahan saat menguji koneksi'
        };
        showTestResult.value = true;
    } finally {
        isTesting.value = false;
    }
};

const testApiCoIdConnection = async () => {
    isTestingApiCoId.value = true;
    showTestResultApiCoId.value = false;
    testResultApiCoId.value = null;

    try {
        const response = await fetch('/admin/settings/shipping/test-apicoid', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
            },
            body: JSON.stringify({
                api_key: form.value.api_co_id_api_key,
            })
        });

        const result = await readJson(response);
        testResultApiCoId.value = result;
        showTestResultApiCoId.value = true;
    } catch (error) {
        console.error('Error testing api.co.id connection:', error);
        testResultApiCoId.value = {
            success: false,
            message: 'Terjadi kesalahan saat menguji koneksi api.co.id'
        };
        showTestResultApiCoId.value = true;
    } finally {
        isTestingApiCoId.value = false;
    }
};

// Search villages for api.co.id
const searchVillages = async () => {
    if (villageSearchQuery.value.length < 3) return;
    
    isSearchingVillages.value = true;
    showVillageResults.value = true;
    villageSearchError.value = '';

    try {
        const response = await fetch(`/api/shipping/villages?search=${encodeURIComponent(villageSearchQuery.value)}`, { headers: { Accept: 'application/json' } });
        const result = await readJson(response);

        if (result.success) {
            villageSearchResults.value = result.data || [];
        } else {
            villageSearchResults.value = [];
            villageSearchError.value = response.status === 429
                ? 'Terlalu banyak pencarian. Tunggu sebentar lalu coba lagi.'
                : (result.message || 'Pencarian gagal. Coba lagi.');
        }
    } catch (error) {
        console.error('Error searching villages:', error);
        villageSearchResults.value = [];
        villageSearchError.value = 'Koneksi terputus. Coba lagi.';
    } finally {
        isSearchingVillages.value = false;
    }
};

const selectOriginVillage = (village: any) => {
    form.value.api_co_id_origin_village_code = String(village.code || village.id || '');
    const name = village.name || village.village_name || '';
    const area = [village.district_name || village.sub_district, village.city_name || village.city].filter(Boolean).join(', ');
    originVillageName.value = area ? `${name} (${area})` : name;
    villageSearchQuery.value = name;
    showVillageResults.value = false;
    delete errors.value.api_co_id_origin_village_code;
};

// Load provinces from API
const loadProvinces = async () => {
    isLoadingProvinces.value = true;
    try {
        const response = await fetch('/admin/settings/shipping/provinces', { headers: { Accept: 'application/json' } });
        const result = await readJson(response);
        
        if (result.success) {
            provinces.value = result.data;
        } else {
            console.error('Error loading provinces:', result.message);
        }
    } catch (error) {
        console.error('Error loading provinces:', error);
    } finally {
        isLoadingProvinces.value = false;
    }
};

// Load cities when province changes
const onProvinceChange = async () => {
    if (!selectedProvince.value) {
        cities.value = [];
        form.value.default_origin_city_id = '';
        form.value.default_origin_city = '';
        return;
    }
    
    isLoadingCities.value = true;
    cities.value = [];
    
    try {
        const response = await fetch('/admin/settings/shipping/cities', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken() },
            body: JSON.stringify({ province_id: selectedProvince.value }),
        });
        const result = await readJson(response);
        
        if (result.success) {
            cities.value = result.data;
        } else {
            console.error('Error loading cities:', result.message);
        }
    } catch (error) {
        console.error('Error loading cities:', error);
    } finally {
        isLoadingCities.value = false;
    }
};

// Update city name when city is selected
const onCityChange = () => {
    if (form.value.default_origin_city_id) {
        const selectedCity = cities.value.find(city => city.id == form.value.default_origin_city_id);
        if (selectedCity) {
            form.value.default_origin_city = selectedCity.name;
            // Ensure city ID is stored as string
            form.value.default_origin_city_id = String(form.value.default_origin_city_id);
        }
    } else {
        form.value.default_origin_city = '';
        form.value.default_origin_city_id = '';
    }
};

onMounted(async () => {
    window.addEventListener('beforeunload', beforeUnload);
    try {
        const response = await fetch('/admin/settings/shipping/config', { headers: { Accept: 'application/json' } });
        if (response.ok) {
            const data = await response.json();
            form.value = { ...form.value, ...data };
        }
    } catch (error) {
        console.error('Error loading shipping settings:', error);
        showErrorMessage('Gagal memuat', 'Pengaturan pengiriman gagal dimuat. Muat ulang halaman.');
    }
    savedSnapshot.value = snapshot();
    isLoaded.value = true;

    // Data wilayah RajaOngkir hanya perlu saat RajaOngkir dipakai
    if (form.value.shipping_api_provider === 'rajaongkir') {
        await loadProvinces();
    }
});
</script>

<template>
    <AdminLayout>
        <Head title="Pengaturan Pengiriman - Admin" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Pengaturan Pengiriman</h1>
                    <p class="text-gray-600">Konfigurasi API ongkir dan pengaturan pengiriman</p>
                </div>
                <div class="hidden sm:flex items-center gap-3">
                    <span v-if="isDirty" class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-md px-2 py-1">Belum disimpan</span>
                    <Button
                        @click="saveSettings"
                        :disabled="isSaving"
                        class="flex items-center space-x-2"
                    >
                        <Save v-if="!isSaving" class="w-4 h-4" />
                        <Loader2 v-else class="w-4 h-4 animate-spin" />
                        <span>{{ isSaving ? 'Menyimpan...' : 'Simpan Pengaturan' }}</span>
                    </Button>
                </div>
            </div>

            <!-- Provider Selection -->
            <Card class="border-2 border-blue-200 bg-blue-50/30">
                <CardHeader>
                    <CardTitle class="flex items-center space-x-2">
                        <Truck class="w-5 h-5 text-blue-600" />
                        <span>Pilih Provider API Ongkir</span>
                    </CardTitle>
                    <CardDescription>
                        Pilih API yang akan digunakan untuk menghitung ongkos kirim
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label 
                            class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all"
                            :class="form.shipping_api_provider === 'rajaongkir' ? 'border-blue-500 bg-blue-50 shadow-md' : 'border-gray-200 bg-white hover:border-gray-300'"
                        >
                            <input 
                                type="radio" 
                                v-model="form.shipping_api_provider" 
                                value="rajaongkir" 
                                class="sr-only"
                            />
                            <div class="flex items-center space-x-3 w-full">
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <Truck class="w-6 h-6 text-orange-600" />
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">RajaOngkir</h3>
                                    <p class="text-sm text-gray-500">API ongkir populer (per-kurir)</p>
                                </div>
                                <div v-if="form.shipping_api_provider === 'rajaongkir'" class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                                    <CheckCircle class="w-4 h-4 text-white" />
                                </div>
                            </div>
                        </label>

                        <label 
                            class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition-all"
                            :class="form.shipping_api_provider === 'api_co_id' ? 'border-blue-500 bg-blue-50 shadow-md' : 'border-gray-200 bg-white hover:border-gray-300'"
                        >
                            <input 
                                type="radio" 
                                v-model="form.shipping_api_provider" 
                                value="api_co_id" 
                                class="sr-only"
                            />
                            <div class="flex items-center space-x-3 w-full">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <Globe class="w-6 h-6 text-green-600" />
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">api.co.id</h3>
                                    <p class="text-sm text-gray-500">Multi-kurir dalam 1 panggilan</p>
                                </div>
                                <div v-if="form.shipping_api_provider === 'api_co_id'" class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                                    <CheckCircle class="w-4 h-4 text-white" />
                                </div>
                            </div>
                        </label>
                    </div>
                </CardContent>
            </Card>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- RajaOngkir Configuration -->
                <Card :class="form.shipping_api_provider !== 'rajaongkir' ? 'opacity-60' : ''">
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Truck class="w-5 h-5 text-orange-600" />
                            <span>Konfigurasi RajaOngkir</span>
                        </CardTitle>
                        <CardDescription>
                            Pengaturan API key dan konfigurasi dasar RajaOngkir
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="api_key">API Key RajaOngkir <span v-if="form.shipping_api_provider === 'rajaongkir' && !form.rajaongkir_api_key_set">*</span></Label>
                            <Input
                                id="api_key"
                                v-model="form.rajaongkir_api_key"
                                type="password"
                                autocomplete="off"
                                :placeholder="form.rajaongkir_api_key_set ? 'Tersimpan — isi hanya untuk mengganti' : 'Masukkan API key RajaOngkir'"
                                :aria-invalid="!!errors.rajaongkir_api_key"
                                class="font-mono text-sm"
                            />
                            <p v-if="errors.rajaongkir_api_key" class="text-sm text-red-600" role="alert">{{ errors.rajaongkir_api_key }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="base_url">Base URL</Label>
                            <Input
                                id="base_url"
                                v-model="form.rajaongkir_base_url"
                                placeholder="https://api.rajaongkir.com"
                                :aria-invalid="!!errors.rajaongkir_base_url"
                            />
                            <p v-if="errors.rajaongkir_base_url" class="text-sm text-red-600" role="alert">{{ errors.rajaongkir_base_url }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="type">Tipe Akun</Label>
                            <select
                                id="type"
                                v-model="form.rajaongkir_type"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                                <option value="starter">Starter</option>
                                <option value="basic">Basic</option>
                                <option value="pro">Pro</option>
                            </select>
                        </div>

                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="enable_rajaongkir"
                                v-model="form.enable_rajaongkir"
                            />
                            <Label for="enable_rajaongkir">Aktifkan RajaOngkir</Label>
                        </div>

                        <!-- Test RajaOngkir -->
                        <Button
                            @click="testConnection"
                            :disabled="isTesting || (!form.rajaongkir_api_key && !form.rajaongkir_api_key_set)"
                            variant="outline"
                            class="w-full flex items-center justify-center space-x-2"
                        >
                            <TestTube v-if="!isTesting" class="w-4 h-4" />
                            <Loader2 v-else class="w-4 h-4 animate-spin" />
                            <span>{{ isTesting ? 'Menguji...' : 'Test Koneksi RajaOngkir' }}</span>
                        </Button>

                        <div v-if="showTestResult && testResult" class="rounded-lg p-3" :class="testResult.success ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'">
                            <div class="flex items-center space-x-2">
                                <CheckCircle v-if="testResult.success" class="w-4 h-4 text-green-600 flex-shrink-0" />
                                <AlertCircle v-else class="w-4 h-4 text-red-600 flex-shrink-0" />
                                <p class="text-sm" :class="testResult.success ? 'text-green-700' : 'text-red-700'">
                                    {{ testResult.message }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- api.co.id Configuration -->
                <Card :class="form.shipping_api_provider !== 'api_co_id' ? 'opacity-60' : ''">
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Globe class="w-5 h-5 text-green-600" />
                            <span>Konfigurasi api.co.id</span>
                        </CardTitle>
                        <CardDescription>
                            API ongkir multi-kurir (JNE, SiCepat, SAP, iDexpress, J&T, Lion, AnterAja, Ninja)
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="apicoid_key">API Key (x-api-co-id) <span v-if="form.shipping_api_provider === 'api_co_id' && !form.api_co_id_api_key_set">*</span></Label>
                            <Input
                                id="apicoid_key"
                                v-model="form.api_co_id_api_key"
                                type="password"
                                autocomplete="off"
                                :placeholder="form.api_co_id_api_key_set ? 'Tersimpan — isi hanya untuk mengganti' : 'sk-...'"
                                :aria-invalid="!!errors.api_co_id_api_key"
                                class="font-mono text-sm"
                            />
                            <p v-if="errors.api_co_id_api_key" class="text-sm text-red-600" role="alert">{{ errors.api_co_id_api_key }}</p>
                            <p class="text-xs text-gray-500">
                                Dapatkan API key dari <a href="https://api.co.id" target="_blank" class="text-blue-600 hover:underline">api.co.id</a>
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="apicoid_url">Base URL</Label>
                            <Input
                                id="apicoid_url"
                                v-model="form.api_co_id_base_url"
                                placeholder="https://use.api.co.id"
                                :aria-invalid="!!errors.api_co_id_base_url"
                            />
                            <p v-if="errors.api_co_id_base_url" class="text-sm text-red-600" role="alert">{{ errors.api_co_id_base_url }}</p>
                        </div>

                        <div class="space-y-2">
                            <Label for="apicoid_village">Kode Desa Asal (10 digit) *</Label>
                            <div class="relative">
                                <Input
                                    id="apicoid_village"
                                    v-model="form.api_co_id_origin_village_code"
                                    placeholder="cth: 7371021003"
                                    maxlength="10"
                                    inputmode="numeric"
                                    :aria-invalid="!!errors.api_co_id_origin_village_code"
                                    class="font-mono text-sm"
                                />
                            </div>
                            <p v-if="originVillageName" class="text-sm text-green-700">Dipilih: {{ originVillageName }}</p>
                            <p v-if="errors.api_co_id_origin_village_code" class="text-sm text-red-600" role="alert">{{ errors.api_co_id_origin_village_code }}</p>
                            <p class="text-xs text-gray-500">
                                Kode desa/kelurahan asal pengiriman. Cari kode di 
                                <a href="https://api.co.id/indonesia-regional-api/" target="_blank" class="text-blue-600 hover:underline">Regional API</a>
                            </p>
                        </div>

                        <!-- Village Search -->
                        <div class="space-y-2">
                            <Label for="village_search">Cari Desa/Kelurahan Asal</Label>
                            <div class="flex space-x-2">
                                <div class="relative flex-1">
                                    <Input
                                        id="village_search"
                                        type="search"
                                        v-model="villageSearchQuery"
                                        placeholder="Ketik nama desa/kelurahan (min 3 huruf)..."
                                        @keyup.enter="searchVillages"
                                        class="pl-9"
                                    />
                                    <Search class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                                </div>
                                <Button
                                    @click="searchVillages"
                                    :disabled="isSearchingVillages || villageSearchQuery.length < 3"
                                    variant="outline"
                                    size="sm"
                                >
                                    <Loader2 v-if="isSearchingVillages" class="w-4 h-4 animate-spin" />
                                    <span v-else>Cari</span>
                                </Button>
                            </div>
                            
                            <!-- Results -->
                            <div v-if="showVillageResults && villageSearchResults.length > 0" class="max-h-48 overflow-y-auto border border-gray-200 rounded-lg">
                                <button
                                    v-for="(village, index) in villageSearchResults"
                                    :key="index"
                                    type="button"
                                    @click="selectOriginVillage(village)"
                                    class="w-full text-left px-3 py-2 hover:bg-blue-50 border-b border-gray-100 last:border-b-0 text-sm transition-colors"
                                >
                                    <span class="font-medium">{{ village.name || village.village_name }}</span>
                                    <span v-if="village.code || village.id" class="text-gray-500 ml-2 font-mono text-xs">
                                        ({{ village.code || village.id }})
                                    </span>
                                    <span v-if="village.district_name || village.sub_district" class="text-gray-400 block text-xs">
                                        {{ village.district_name || village.sub_district }}, {{ village.city_name || village.city }}, {{ village.province_name || village.province }}
                                    </span>
                                </button>
                            </div>
                            <p v-if="villageSearchError" class="text-sm text-red-600">{{ villageSearchError }}</p>
                            <p v-else-if="showVillageResults && villageSearchResults.length === 0 && !isSearchingVillages" class="text-sm text-gray-500">
                                Tidak ada hasil ditemukan
                            </p>
                        </div>

                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="enable_apicoid"
                                v-model="form.api_co_id_enabled"
                            />
                            <Label for="enable_apicoid">Aktifkan api.co.id</Label>
                        </div>

                        <!-- Test api.co.id -->
                        <Button
                            @click="testApiCoIdConnection"
                            :disabled="isTestingApiCoId || (!form.api_co_id_api_key && !form.api_co_id_api_key_set)"
                            variant="outline"
                            class="w-full flex items-center justify-center space-x-2"
                        >
                            <TestTube v-if="!isTestingApiCoId" class="w-4 h-4" />
                            <Loader2 v-else class="w-4 h-4 animate-spin" />
                            <span>{{ isTestingApiCoId ? 'Menguji...' : 'Test Koneksi api.co.id' }}</span>
                        </Button>

                        <div v-if="showTestResultApiCoId && testResultApiCoId" class="rounded-lg p-3" :class="testResultApiCoId.success ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'">
                            <div class="flex items-center space-x-2">
                                <CheckCircle v-if="testResultApiCoId.success" class="w-4 h-4 text-green-600 flex-shrink-0" />
                                <AlertCircle v-else class="w-4 h-4 text-red-600 flex-shrink-0" />
                                <p class="text-sm" :class="testResultApiCoId.success ? 'text-green-700' : 'text-red-700'">
                                    {{ testResultApiCoId.message }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <!-- Origin City Configuration (RajaOngkir) -->
                <Card :class="form.shipping_api_provider !== 'rajaongkir' ? 'opacity-60' : ''">
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <MapPin class="w-5 h-5 text-green-600" />
                            <span>Kota Asal (RajaOngkir)</span>
                        </CardTitle>
                        <CardDescription>
                            Pengaturan kota asal untuk perhitungan ongkir RajaOngkir
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="origin_province">Provinsi</Label>
                            <select
                                id="origin_province"
                                v-model="selectedProvince"
                                @change="onProvinceChange"
                                class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none"
                                :disabled="isLoadingProvinces"
                            >
                                <option value="">Pilih Provinsi</option>
                                <option v-for="province in provinces" :key="province.id" :value="province.id">
                                    {{ province.name }}
                                </option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <Label for="origin_city">Kota Asal</Label>
                            <select
                                id="origin_city"
                                v-model="form.default_origin_city_id"
                                @change="onCityChange"
                                class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent appearance-none"
                                :disabled="!selectedProvince || isLoadingCities"
                            >
                                <option value="">Pilih Kota Asal</option>
                                <option v-for="city in cities" :key="city.id" :value="city.id">
                                    {{ city.name }}
                                </option>
                            </select>
                        </div>

                        <div v-if="form.default_origin_city" class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-sm text-gray-700">
                                <span class="font-medium">Kota terpilih:</span> {{ form.default_origin_city }}
                            </p>
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">ID Kota:</span> {{ form.default_origin_city_id }}
                            </p>
                        </div>

                        <Button
                            @click="loadProvinces"
                            variant="outline"
                            class="w-full"
                            :disabled="isLoadingProvinces"
                        >
                            <Globe v-if="!isLoadingProvinces" class="w-4 h-4 mr-2" />
                            <Loader2 v-else class="w-4 h-4 mr-2 animate-spin" />
                            {{ isLoadingProvinces ? 'Memuat...' : 'Muat Ulang Data' }}
                        </Button>
                    </CardContent>
                </Card>

                <!-- Shipping Options -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Package class="w-5 h-5 text-purple-600" />
                            <span>Opsi Pengiriman</span>
                        </CardTitle>
                        <CardDescription>
                            Pengaturan tambahan untuk cek ongkir
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="cache_duration">Durasi Cache (detik)</Label>
                            <Input
                                id="cache_duration"
                                v-model.number="form.cache_duration"
                                type="number"
                                inputmode="numeric"
                                min="300"
                                max="86400"
                                :aria-invalid="!!errors.cache_duration"
                            />
                            <p v-if="errors.cache_duration" class="text-sm text-red-600" role="alert">{{ errors.cache_duration }}</p>
                        </div>

                        <p class="text-xs text-gray-500">
                            Berapa lama hasil cek ongkir disimpan sebelum ditanyakan ulang ke API. Bawaan 3600 detik (1 jam).
                        </p>
                    </CardContent>
                </Card>
            </div>

            <!-- Information Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <Truck class="w-5 h-5 text-blue-600" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Provider Aktif</h3>
                                <p class="text-sm text-gray-600">
                                    {{ form.shipping_api_provider === 'api_co_id' ? 'api.co.id' : 'RajaOngkir' }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <CheckCircle class="w-5 h-5 text-green-600" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Status</h3>
                                <p class="text-sm text-gray-600">
                                    {{ (form.shipping_api_provider === 'api_co_id' ? form.api_co_id_enabled : form.enable_rajaongkir) ? 'Aktif' : 'Nonaktif' }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

            </div>

            <!-- Tombol simpan menempel di bawah layar HP -->
            <div class="sm:hidden sticky bottom-0 z-10 -mx-4 px-4 py-3 bg-white border-t border-gray-200 flex items-center gap-3">
                <span v-if="isDirty" class="text-xs text-amber-700 flex-1">Belum disimpan</span>
                <span v-else class="text-xs text-gray-500 flex-1">Semua tersimpan</span>
                <Button @click="saveSettings" :disabled="isSaving" class="h-11 px-5">
                    <Save v-if="!isSaving" class="w-4 h-4 mr-2" />
                    <Loader2 v-else class="w-4 h-4 mr-2 animate-spin" />
                    {{ isSaving ? 'Menyimpan...' : 'Simpan' }}
                </Button>
            </div>
        </div>
    </AdminLayout>
</template> 
