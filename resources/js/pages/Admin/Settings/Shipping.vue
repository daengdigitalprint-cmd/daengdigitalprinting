<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Checkbox } from '@/components/ui/checkbox';
import { 
    Truck, 
    Settings, 
    Save, 
    TestTube, 
    AlertCircle, 
    CheckCircle, 
    Loader2,
    Globe,
    MapPin,
    Package,
    Shield
} from 'lucide-vue-next';
import { showSuccessMessage, showErrorMessage } from '@/lib/authHelpers';

interface ShippingConfig {
    rajaongkir_api_key: string;
    rajaongkir_base_url: string;
    rajaongkir_type: string;
    default_origin_city: string;
    default_origin_city_id: string;
    enable_rajaongkir: boolean;
    fallback_shipping_methods: boolean;
    test_mode: boolean;
    cache_duration: number;
    max_weight: number;
    insurance_enabled: boolean;
    insurance_rate: number;
}

const form = ref<ShippingConfig>({
    rajaongkir_api_key: '',
    rajaongkir_base_url: 'https://api.rajaongkir.com',
    rajaongkir_type: 'starter',
    default_origin_city: '',
    default_origin_city_id: '',
    enable_rajaongkir: true,
    fallback_shipping_methods: true,
    test_mode: false,
    cache_duration: 3600,
    max_weight: 30,
    insurance_enabled: false,
    insurance_rate: 0.5
});

const isSaving = ref(false);
const isTesting = ref(false);
const testResult = ref<any>(null);
const showTestResult = ref(false);

const provinces = ref<any[]>([]);
const cities = ref<any[]>([]);
const selectedProvince = ref<number | null>(null);
const isLoadingProvinces = ref(false);
const isLoadingCities = ref(false);

const saveSettings = async () => {
    try {
        isSaving.value = true;
        
        const response = await fetch('/admin/settings/shipping', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify(form.value)
        });

        if (response.ok) {
            showSuccessMessage('Berhasil', 'Pengaturan berhasil disimpan!');
        } else {
            const errorData = await response.json();
            const errorMessage = errorData.message || 'Terjadi kesalahan saat menyimpan pengaturan';
            showErrorMessage('Error', errorMessage);
        }
    } catch (error) {
        console.error('Error saving settings:', error);
        showErrorMessage('Error', 'Terjadi kesalahan saat menyimpan pengaturan');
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
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                api_key: form.value.rajaongkir_api_key,
                base_url: form.value.rajaongkir_base_url,
                type: form.value.rajaongkir_type
            })
        });

        const result = await response.json();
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

// Load provinces from API
const loadProvinces = async () => {
    isLoadingProvinces.value = true;
    try {
        const response = await fetch('/api/shipping/provinces');
        const result = await response.json();
        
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
        const response = await fetch(`/api/shipping/cities?province_id=${selectedProvince.value}`);
        const result = await response.json();
        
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

// Load provinces on component mount
onMounted(async () => {
    // Load existing configuration first
    try {
        const response = await fetch('/admin/settings/shipping/config');
        if (response.ok) {
            const data = await response.json();
            form.value = { ...form.value, ...data };
            
            // Load provinces
            await loadProvinces();
            
            // If we have a default city ID, try to find its province
            if (form.value.default_origin_city_id && provinces.value.length > 0) {
                // This is a simplified approach - in production you might need to
                // make an API call to get the province ID for the city
                // For now, we'll just load all provinces and let admin select
            }
        }
    } catch (error) {
        console.error('Error loading shipping settings:', error);
    }
});
</script>

<template>
    <AdminLayout>
        <Head title="Pengaturan Pengiriman - Admin" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Pengaturan Pengiriman</h1>
                    <p class="text-gray-600">Konfigurasi API RajaOngkir dan pengaturan pengiriman</p>
                </div>
                <div class="flex items-center space-x-3">
                    <Button
                        @click="testConnection"
                        :disabled="isTesting || !form.rajaongkir_api_key"
                        variant="outline"
                        class="flex items-center space-x-2"
                    >
                        <TestTube v-if="!isTesting" class="w-4 h-4" />
                        <Loader2 v-else class="w-4 h-4 animate-spin" />
                        <span>{{ isTesting ? 'Menguji...' : 'Test Koneksi' }}</span>
                    </Button>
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

            <!-- Test Result Alert -->
            <div v-if="showTestResult && testResult" class="rounded-lg p-4" :class="testResult.success ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'">
                <div class="flex items-center space-x-3">
                    <CheckCircle v-if="testResult.success" class="w-5 h-5 text-green-600" />
                    <AlertCircle v-else class="w-5 h-5 text-red-600" />
                    <div>
                        <h3 class="font-medium" :class="testResult.success ? 'text-green-800' : 'text-red-800'">
                            {{ testResult.success ? 'Koneksi Berhasil' : 'Koneksi Gagal' }}
                        </h3>
                        <p class="text-sm" :class="testResult.success ? 'text-green-700' : 'text-red-700'">
                            {{ testResult.message }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- RajaOngkir Configuration -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Truck class="w-5 h-5 text-blue-600" />
                            <span>Konfigurasi RajaOngkir</span>
                        </CardTitle>
                        <CardDescription>
                            Pengaturan API key dan konfigurasi dasar RajaOngkir
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="api_key">API Key RajaOngkir *</Label>
                            <Input
                                id="api_key"
                                v-model="form.rajaongkir_api_key"
                                type="password"
                                placeholder="Masukkan API key RajaOngkir"
                                class="font-mono text-sm"
                            />
                            <p class="text-xs text-gray-500">
                                API key yang sudah disediakan: fa39f5b47d942f0f06a8231bba2b6a78
                            </p>
                        </div>

                        <div class="space-y-2">
                            <Label for="base_url">Base URL</Label>
                            <Input
                                id="base_url"
                                v-model="form.rajaongkir_base_url"
                                placeholder="https://api.rajaongkir.com"
                            />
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
                                v-model:checked="form.enable_rajaongkir"
                            />
                            <Label for="enable_rajaongkir">Aktifkan RajaOngkir</Label>
                        </div>

                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="test_mode"
                                v-model:checked="form.test_mode"
                            />
                            <Label for="test_mode">Mode Testing</Label>
                        </div>
                    </CardContent>
                </Card>

                <!-- Origin City Configuration -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <MapPin class="w-5 h-5 text-green-600" />
                            <span>Kota Asal</span>
                        </CardTitle>
                        <CardDescription>
                            Pengaturan kota asal untuk perhitungan ongkir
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
                            Pengaturan tambahan untuk layanan pengiriman
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="fallback_shipping"
                                v-model:checked="form.fallback_shipping_methods"
                            />
                            <Label for="fallback_shipping">Aktifkan Metode Pengiriman Cadangan</Label>
                        </div>

                        <div class="space-y-2">
                            <Label for="max_weight">Berat Maksimal (kg)</Label>
                            <Input
                                id="max_weight"
                                v-model.number="form.max_weight"
                                type="number"
                                min="1"
                                max="100"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="cache_duration">Durasi Cache (detik)</Label>
                            <Input
                                id="cache_duration"
                                v-model.number="form.cache_duration"
                                type="number"
                                min="300"
                                max="86400"
                            />
                        </div>
                    </CardContent>
                </Card>

                <!-- Insurance Settings -->
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <Shield class="w-5 h-5 text-orange-600" />
                            <span>Pengaturan Asuransi</span>
                        </CardTitle>
                        <CardDescription>
                            Konfigurasi asuransi pengiriman
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center space-x-2">
                            <Checkbox
                                id="insurance_enabled"
                                v-model:checked="form.insurance_enabled"
                            />
                            <Label for="insurance_enabled">Aktifkan Asuransi</Label>
                        </div>

                        <div v-if="form.insurance_enabled" class="space-y-2">
                            <Label for="insurance_rate">Rate Asuransi (%)</Label>
                            <Input
                                id="insurance_rate"
                                v-model.number="form.insurance_rate"
                                type="number"
                                step="0.1"
                                min="0"
                                max="10"
                            />
                            <p class="text-xs text-gray-500">
                                Persentase dari nilai barang untuk asuransi
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Information Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <Truck class="w-5 h-5 text-blue-600" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">RajaOngkir</h3>
                                <p class="text-sm text-gray-600">Layanan ongkir terintegrasi</p>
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
                                    {{ form.enable_rajaongkir ? 'Aktif' : 'Nonaktif' }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <Settings class="w-5 h-5 text-purple-600" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">Mode</h3>
                                <p class="text-sm text-gray-600">
                                    {{ form.test_mode ? 'Testing' : 'Production' }}
                                </p>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AdminLayout>
</template> 
