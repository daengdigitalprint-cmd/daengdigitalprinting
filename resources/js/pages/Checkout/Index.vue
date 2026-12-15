<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import AddressSelector from '@/components/AddressSelector.vue';
import { useShipping } from '@/composables/useShipping';
import { clearCart } from '@/composables/useCart';
import { ArrowLeft, MapPin, User, CreditCard, Truck, Shield, CheckCircle, ShoppingBag, Banknote, Store, Ticket, Search, X, Percent, Clock } from 'lucide-vue-next';
import { getCSRFTokenInfo } from '@/lib/domUtils';
import { alertError } from '@/lib/sweetalert';
import { shouldRedirectToSnap, snapRedirectUrl } from '@/lib/midtrans';

interface CheckoutItem {
    id: string;
    quantity: number;
    is_digital?: boolean;
    product: {
        id: number;
        name: string;
        price: number;
        image: string;
        image_url?: string;
        stock: number;
        weight?: number;
        is_digital?: boolean;
        digital_file_name?: string;
        digital_file_size?: string;
    };
}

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
    district_id?: number; // Added for RajaOngkir V2
    district_name?: string; // Added for RajaOngkir V2
    subdistrict_id?: number; // Added for RajaOngkir V2
    subdistrict_name?: string; // Added for RajaOngkir V2
}

interface BankAccount {
    id: number;
    bank_name: string;
    account_number: string;
    account_name: string;
    logo?: string;
    is_active: boolean;
    sort_order: number;
}

interface Props {
    checkoutItems: CheckoutItem[];
    activeVouchers?: any[];
    addresses?: Address[];
    bankAccounts?: BankAccount[];
    originCityId?: string | number;
    midtransClientKey?: string;
    midtransSnapUrl?: string;
    isGuest?: boolean;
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

const props = withDefaults(defineProps<Props>(), {
    checkoutItems: () => [],
    activeVouchers: () => [],
    addresses: () => [],
    bankAccounts: () => [],
    originCityId: () => 6742, // Default to Makassar District
    midtransClientKey: '',
    midtransSnapUrl: '',
    isGuest: false,
});

// Tamu = server bilang tamu ATAU tidak ada user login di props bersama. Prop
// isGuest saja tidak cukup: bila hilang (default false), data tamu tidak
// terkirim dan server menolak pesanan ("guest name field is required").
const page = usePage();
const isGuest = computed(() => props.isGuest || !(page.props as any).auth?.user);

const checkoutItems = ref<CheckoutItem[]>(props.checkoutItems || []);
const isProcessing = ref(false);
const showMidtransEmbedded = ref(false);
const isVoucherValidating = ref(false);

// Check if all products are digital
const isAllDigital = computed(() => {
    return checkoutItems.value.length > 0 && checkoutItems.value.every((item: CheckoutItem) => item.product.is_digital);
});

// RajaOngkir data for address selection
const {
    provinces,
    cities,
    districts,
    subdistricts,
    loadProvinces,
    loadCities,
    loadDistricts,
    loadSubdistricts,
    loadCouriers,
    calculateShipping,
    calculateShippingApiCoId,
    getShippingProvider,
    searchVillages: searchVillagesApi,
    selectProvince,
    selectCity,
    selectDistrict,
    selectSubdistrict,
    shippingProvider,
    originVillageCode: configOriginVillageCode,
} = useShipping();

// Village search state for api.co.id
const villageSearchQuery = ref('');
const villageSearchResults = ref<any[]>([]);
const isSearchingVillages = ref(false);
const showVillageDropdown = ref(false);
const selectedDestinationVillage = ref<any>(null);

// Voucher state
const isVoucherValid = ref(false);
const voucherDiscount = ref(0);
const voucherMessage = ref('');
const appliedVoucher = ref<any>(null);
const showVouchersModal = ref(false);
const voucherSearchQuery = ref('');

// Address state
const selectedAddress = ref<Address | null>(null);
const showAddressSelector = ref(false);
const showManualAddressForm = ref(false);

const handleAddNewAddress = () => {
    showAddressSelector.value = false;
    showManualAddressForm.value = true;
    selectedAddress.value = null;
    
    // reset form partially
    form.value.name = '';
    form.value.phone = '';
    form.value.address = '';
    form.value.postalCode = '';
    form.value.province = null as any;
    form.value.city = null as any;
    form.value.district = null as any;
    form.value.subdistrict = null as any;
};

// Bank account state
const selectedBankAccount = ref<BankAccount | null>(null);

// Shipping state
const shippingMethods = ref<any[]>([]);
const isLoadingShipping = ref(false);
const shippingError = ref('');

// Midtrans state
const isMidtransLoaded = ref(false);
const midtransError = ref('');

// Load Midtrans Snap.js
const loadMidtransSnap = () => {
    if (isMidtransLoaded.value || !props.midtransClientKey || !props.midtransSnapUrl) return;
    
    // Check if already loaded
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
        midtransError.value = 'Gagal memuat Midtrans. Silakan refresh halaman.';
        console.error('Failed to load Midtrans Snap.js');
    };
    document.head.appendChild(script);
};

// Load checkout items from localStorage if backend data is empty
onMounted(async () => {
    if (checkoutItems.value.length === 0) {
        const savedCheckoutItems = localStorage.getItem('checkoutItems');
        if (savedCheckoutItems) {
            try {
                checkoutItems.value = JSON.parse(savedCheckoutItems);
            } catch (error) {
                console.error('Error loading checkout items:', error);
            }
        }
    }
    
    // Ensure checkout items are always available
    if (checkoutItems.value.length === 0) {
        // Redirect to cart if no items
        router.visit('/cart');
        return;
    }
    
    // Load Midtrans Snap.js
    loadMidtransSnap();
    
    // Load shipping provider info first
    try {
        await getShippingProvider();
        console.log('Shipping provider:', shippingProvider.value);
    } catch (error) {
        console.error('Error loading shipping provider:', error);
    }

    // Load RajaOngkir data for address selection
    try {
        await Promise.all([
            loadProvinces(),
            loadCouriers()
        ]);
    } catch (error) {
        console.error('Error loading RajaOngkir data:', error);
        // Continue without RajaOngkir data
    }
    
    // Auto-select primary address if available (after RajaOngkir data is loaded)
    if (props.addresses && props.addresses.length > 0) {
        const primaryAddress = props.addresses.find((addr: Address) => addr.is_primary);
        if (primaryAddress && primaryAddress.city_id) {
            selectedAddress.value = primaryAddress;
            // Only load shipping methods if not all products are digital
            if (!isAllDigital.value) {
                await loadShippingMethods(primaryAddress);
            }
            // Also populate form with address data including district/subdistrict
            await selectAddress(primaryAddress);
        }
    }
    
    // Fallback: just set the basic address data without RajaOngkir mapping
    if (!selectedAddress.value && props.addresses && props.addresses.length > 0) {
        selectedAddress.value = props.addresses[0];
        if (props.addresses[0].city_id) {
            // Only load shipping methods if not all products are digital
            if (!isAllDigital.value) {
                await loadShippingMethods(props.addresses[0]);
            }
            // Also populate form with address data including district/subdistrict
            await selectAddress(props.addresses[0]);
        }
    }
    
    // Load saved form data
    loadFormData();
    
    // Auto-select first bank account if available
    if (props.bankAccounts && props.bankAccounts.length > 0) {
        selectedBankAccount.value = props.bankAccounts[0];
    }
    
    // Initial UI state
    if (!props.addresses || props.addresses.length === 0) {
        showManualAddressForm.value = true;
    }
});

// Load shipping methods based on selected address
const loadShippingMethods = async (address: Address) => {
    console.log('loadShippingMethods called with:', {
        address,
        isAllDigital: isAllDigital.value,
        checkoutItems: checkoutItems.value
    });
    
    // Skip shipping calculation for digital products
    if (isAllDigital.value) {
        console.log('Skipping shipping for digital products');
        shippingMethods.value = [];
        isLoadingShipping.value = false;
        shippingError.value = '';
        return;
    }
    
    if (!address || !address.city_id) {
        console.log('No address or city_id, clearing shipping methods');
        shippingMethods.value = [];
        return;
    }
    
    console.log('Loading shipping methods for address:', address);
    isLoadingShipping.value = true;
    shippingError.value = '';
    
    try {
        // Calculate total weight
        const totalWeight = checkoutItems.value.reduce((weight: number, item: CheckoutItem) => {
            const itemWeight = (item.product.weight || 0.5) * item.quantity;
            return weight + itemWeight;
        }, 0);
        
        // Convert weight from gram to kg for store couriers API
        const totalWeightInKg = totalWeight / 1000;
        
        // === api.co.id FLOW ===
        if (shippingProvider.value === 'api_co_id') {
            if (!configOriginVillageCode.value) {
                shippingError.value = 'Kode desa asal belum diatur di pengaturan admin.';
                isLoadingShipping.value = false;
                return;
            }

            if (!selectedDestinationVillage.value?.code) {
                shippingError.value = 'Mohon lengkapi alamat pengiriman atau pilih desa/kelurahan untuk menghitung ongkir.';
                isLoadingShipping.value = false;
                return;
            }

            console.log('Using api.co.id for shipping calculation');
            const destVillageCode = selectedDestinationVillage.value.code;
            const weightKg = Math.max(0.1, totalWeightInKg || 1);
            
            const result = await calculateShippingApiCoId(
                configOriginVillageCode.value,
                destVillageCode,
                weightKg
            );
            
            const shippingResults: any[] = [];
            
            if (result.success && result.costs && result.costs.length > 0) {
                result.costs.forEach((cost: any) => {
                    shippingResults.push({
                        id: `apicoid_${(cost.courier_code || cost.service || '').toLowerCase().replace(/\s+/g, '_')}`,
                        name: cost.courier_name || cost.description,
                        description: cost.estimation || cost.etd || 'N/A',
                        price: cost.cost || cost.price,
                        courier: (cost.courier_code || '').toLowerCase(),
                        service: cost.courier_code || cost.service,
                        etd: cost.estimation || cost.etd || '',
                        note: '',
                        icon: Truck,
                    });
                });
            }
            
            // Also add store couriers
            try {
                const csrfInfo = await getCSRFTokenInfo();
                const storeCouriersResponse = await fetch('/api/store-couriers/shipping-methods', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        [csrfInfo.header]: csrfInfo.value,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ weight: totalWeightInKg }),
                    credentials: 'same-origin'
                });
                if (storeCouriersResponse.ok) {
                    const storeCouriersData = await storeCouriersResponse.json();
                    if (storeCouriersData.success && storeCouriersData.methods) {
                        storeCouriersData.methods.forEach((method: any) => {
                            method.icon = Store;
                            shippingResults.unshift(method);
                        });
                    }
                }
            } catch (error) {
                console.error('Error loading store couriers:', error);
            }
            
            if (shippingResults.length === 0) {
                shippingError.value = 'Tidak ada kurir tersedia untuk rute ini. Pastikan kode desa tujuan sudah benar.';
            }
            
            shippingMethods.value = shippingResults;
            
            // Auto-select first shipping method
            if (shippingResults.length > 0 && !form.value.shippingMethod) {
                form.value.shippingMethod = shippingResults[0].id;
            }
            
            isLoadingShipping.value = false;
            return;
        }
        
        // === RAJAONGKIR FLOW (existing) ===
        // Weight already calculated above
        console.log('=== WEIGHT CALCULATION DEBUG ===');
        console.log('Checkout items:', checkoutItems.value);
        console.log('Calculated total weight:', totalWeight);
        console.log('Weight type:', typeof totalWeight);
        console.log('Weight is valid number:', !isNaN(totalWeight) && isFinite(totalWeight));
        console.log('=== WEIGHT CALCULATION DEBUG END ===');
        
        console.log('Calculated total weight:', totalWeight);
        
        // Get origin city from settings (Jakarta as default)
        const originCityId = props.originCityId || 6742;
        
        // Get destination ID (prioritize subdistrict for RajaOngkir V2/Komerce)
        const destinationId = address.subdistrict_id || address.district_id || address.city_id;
        console.log(`Using destination ID ${destinationId} for shipping calculation`);
        
        // Calculate shipping for each courier
        const availableCouriers = ['jne', 'jnt', 'pos', 'tiki'];
        const shippingResults: any[] = [];
        
        console.log('Starting RajaOngkir API calls for couriers:', availableCouriers);
        
        for (const courier of availableCouriers) {
            try {
                console.log(`Calculating shipping for ${courier}...`);
                const result = await calculateShipping(
                    originCityId,
                    destinationId,
                    totalWeight,
                    courier
                );
                
                console.log(`Result for ${courier}:`, result);
                
                if (result.success && result.costs && result.costs.length > 0) {
                    console.log(`Successfully got costs for ${courier}:`, result.costs);
                    // Add each service as a shipping method
                    result.costs.forEach((cost: any) => {
                        const method = {
                            id: `${courier}_${cost.service.toLowerCase().replace(/\s+/g, '_')}`,
                            name: `${result.courier} ${cost.service}`,
                            description: `${cost.etd} hari kerja`,
                            price: cost.cost,
                            courier: courier,
                            service: cost.service,
                            etd: cost.etd,
                            note: cost.note,
                            icon: Truck
                        };
                        console.log(`Adding RajaOngkir method:`, method);
                        shippingResults.push(method);
                    });
                } else {
                    console.log(`No costs returned for ${courier}:`, result);
                }
            } catch (error) {
                console.error(`Error calculating shipping for ${courier}:`, error);
                // Continue with other couriers
            }
        }
        
        console.log('Final RajaOngkir shipping results:', shippingResults);
        
        // If no API results, use fallback methods
        if (shippingResults.length === 0) {
            // Try to get real shipping costs from RajaOngkir API
            console.log('No API results, trying to get real shipping costs...');
            
            const destinationCityId = address.city_id;
            
            console.log('Calculating real shipping costs:', {
                originCityId,
                destinationCityId,
                totalWeight,
                products: checkoutItems.value.map((item: CheckoutItem) => ({
                    name: item.product.name,
                    weight: item.product.weight || 0.5,
                    quantity: item.quantity,
                    totalWeight: (item.product.weight || 0.5) * item.quantity
                }))
            });
            
            // Try to get real costs from API for each courier
            const availableCouriers = ['jne', 'jnt', 'pos', 'tiki'];
            
            for (const courier of availableCouriers) {
                try {
                    const result = await calculateShipping(
                        originCityId,
                        destinationCityId,
                        totalWeight,
                        courier
                    );
                    
                    if (result.success && result.costs && result.costs.length > 0) {
                        // Add real costs from API
                        result.costs.forEach((cost: any) => {
                            shippingResults.push({
                                id: `${courier}_${cost.service.toLowerCase().replace(/\s+/g, '_')}`,
                                name: `${result.courier} ${cost.service}`,
                                description: `${cost.etd} hari kerja`,
                                price: cost.cost,
                                courier: courier,
                                service: cost.service,
                                etd: cost.etd,
                                note: `Harga real dari ${result.courier}`,
                                icon: Truck
                            });
                        });
                    }
                } catch (error) {
                    console.error(`Error getting real shipping cost for ${courier}:`, error);
                }
            }
            
            // If still no results, use fallback methods
            if (shippingResults.length === 0) {
                console.log('No real shipping costs available from API, using fallback methods');
                
                // Add fallback shipping methods
                const fallbackMethods = [
                    {
                        id: 'jne_reg',
                        name: 'JNE Regular',
                        description: '2-3 hari kerja',
                        price: 15000,
                        courier: 'jne',
                        service: 'REG',
                        etd: '2-3',
                        note: 'Estimasi ongkir',
                        icon: Truck
                    },
                    {
                        id: 'jnt_reg',
                        name: 'J&T Regular',
                        description: '2-3 hari kerja',
                        price: 12000,
                        courier: 'jnt',
                        service: 'REG',
                        etd: '2-3',
                        note: 'Estimasi ongkir',
                        icon: Truck
                    },
                    {
                        id: 'pos_reg',
                        name: 'POS Indonesia',
                        description: '3-5 hari kerja',
                        price: 10000,
                        courier: 'pos',
                        service: 'REG',
                        etd: '3-5',
                        note: 'Estimasi ongkir',
                        icon: Truck
                    }
                ];
                
                console.log('Adding fallback methods:', fallbackMethods);
                shippingResults.push(...fallbackMethods);
                shippingError.value = 'Menggunakan estimasi ongkir karena API tidak tersedia. Silakan hubungi customer service untuk informasi ongkir yang akurat.';
            }
        }

        // Add store couriers (kurir toko) as additional options
        try {
            console.log('=== STORE COURIERS DEBUG START ===');
            console.log('Loading store couriers...');
            console.log('Total weight (gram):', totalWeight);
            console.log('Total weight (kg):', totalWeightInKg);
            console.log('Weight type:', typeof totalWeightInKg);
            console.log('Weight value (kg):', totalWeightInKg);
            
            const csrfInfo = await getCSRFTokenInfo();
            
            const requestBody = {
                weight: totalWeightInKg
            };
            
            const storeCouriersResponse = await fetch('/api/store-couriers/shipping-methods', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    [csrfInfo.header]: csrfInfo.value,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(requestBody),
                credentials: 'same-origin'
            });

            console.log('Store couriers response status:', storeCouriersResponse.status);
            console.log('Store couriers response ok:', storeCouriersResponse.ok);
            console.log('Store couriers response headers:', Object.fromEntries(storeCouriersResponse.headers.entries()));

            if (storeCouriersResponse.ok) {
                const storeCouriersData = await storeCouriersResponse.json();
                console.log('Store couriers raw response:', storeCouriersData);
                console.log('Response success:', storeCouriersData.success);
                console.log('Response methods:', storeCouriersData.methods);
                console.log('Methods type:', typeof storeCouriersData.methods);
                console.log('Methods length:', storeCouriersData.methods?.length);
                
                if (storeCouriersData.success && storeCouriersData.methods) {
                    console.log('Store couriers loaded successfully:', storeCouriersData.methods);
                    console.log('Store couriers count:', storeCouriersData.methods.length);
                    
                    // Add store couriers to the beginning of the list
                    storeCouriersData.methods.forEach((method: any, index: number) => {
                        console.log(`Processing method ${index}:`, method);
                        method.icon = Store; // Use Store icon for store couriers
                        console.log(`Adding store courier method:`, method);
                        shippingResults.unshift(method); // Add to beginning
                    });
                    
                    console.log('Shipping results after adding store couriers:', shippingResults);
                } else {
                    console.log('Store couriers response not successful:', storeCouriersData);
                    console.log('Success field:', storeCouriersData.success);
                    console.log('Methods field:', storeCouriersData.methods);
                }
            } else {
                console.log('Store couriers response not ok:', storeCouriersResponse.status, storeCouriersResponse.statusText);
                const errorText = await storeCouriersResponse.text();
                console.log('Store couriers error response:', errorText);
            }
            console.log('=== STORE COURIERS DEBUG END ===');
        } catch (error) {
            console.error('Error loading store couriers:', error);
            if (error instanceof Error) {
                console.error('Error stack:', error.stack);
            }
            // Continue without store couriers
        }
        
        console.log('Final shipping methods before setting:', shippingResults);
        shippingMethods.value = shippingResults;
        console.log('Final shipping methods set to component:', shippingMethods.value);
        
        // Auto-select first shipping method if none selected
        if (shippingResults.length > 0 && !form.value.shippingMethod) {
            form.value.shippingMethod = shippingResults[0].id;
            console.log('Auto-selected shipping method:', shippingResults[0].id);
        }
        
    } catch (error) {
        console.error('Error loading shipping methods:', error);
        shippingError.value = 'Gagal memuat metode pengiriman';
        shippingMethods.value = [];
    } finally {
        isLoadingShipping.value = false;
    }
};

// Load saved form data
const loadFormData = () => {
    const savedFormData = localStorage.getItem('checkoutFormData');
    if (savedFormData) {
        try {
            const parsedData = JSON.parse(savedFormData);
            // Only restore non-sensitive form data
            form.value.name = parsedData.name || '';
            form.value.phone = parsedData.phone || '';
            form.value.email = parsedData.email || '';
            form.value.address = parsedData.address || '';
            form.value.postalCode = parsedData.postalCode || '';
            form.value.notes = parsedData.notes || '';
            form.value.paymentMethod = parsedData.paymentMethod || 'bank_transfer';
            form.value.shippingMethod = parsedData.shippingMethod || '';
            form.value.province = parsedData.province || null;
            form.value.city = parsedData.city || null;
            form.value.district = parsedData.district || null;
            form.value.subdistrict = parsedData.subdistrict || null;
        } catch (error) {
            console.error('Error loading saved form data:', error);
        }
    }
};

// Form data
const form = ref({
    name: '',
    phone: '',
    email: '',
    address: '',
    province: null as any,
    city: null as any,
    district: null as any,
    subdistrict: null as any,
    postalCode: '',
    notes: '',
    paymentMethod: 'midtrans', // default method
    midtransType: 'qris', // default sub-method
    shippingMethod: '',
    voucherCode: '',
    showShippingDropdown: false,
    showPaymentDropdown: false,
});

const midtransPayments = [
    { id: 'bca', name: 'BCA', logo: 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg', type: 'bca_va' }, // Keeping CDN for BCA as it's missing in local
    { id: 'mandiri', name: 'Mandiri', logo: '/logo/mandiri.png', type: 'echannel' },
    { id: 'bni', name: 'BNI', logo: '/logo/BNI.png', type: 'bni_va' },
    { id: 'bri', name: 'BRI', logo: '/logo/BRI.png', type: 'bri_va' },
    { id: 'qris', name: 'QRIS', logo: '/logo/qris.png', type: 'qris' },
];

const getBankLogo = (bankName: string) => {
    const name = bankName.toLowerCase();
    if (name.includes('bca')) return 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg';
    if (name.includes('mandiri')) return '/logo/mandiri.png';
    if (name.includes('bni')) return '/logo/BNI.png';
    if (name.includes('bri')) return '/logo/BRI.png';
    return null;
};

const selectMidtransType = (typeValue: string) => {
    form.value.paymentMethod = 'midtrans';
    form.value.midtransType = typeValue;
    selectedBankAccount.value = null;
    loadMidtransSnap();
};

const selectManualAccount = (account: BankAccount) => {
    form.value.paymentMethod = 'bank_transfer';
    form.value.midtransType = '';
    selectedBankAccount.value = account;
};



// Handle province change
const onProvinceChange = async () => {
    if (form.value.province && typeof form.value.province === 'object') {
        await selectProvince(form.value.province);
        form.value.city = null;
        form.value.district = null;
        form.value.subdistrict = null;
    }
};

// Handle city change
const onCityChange = async () => {
    if (form.value.city && typeof form.value.city === 'object') {
        await selectCity(form.value.city);
        form.value.district = null;
        form.value.subdistrict = null;
    }
};

// Handle district change
const onDistrictChange = async () => {
    if (form.value.district && typeof form.value.district === 'object') {
        await selectDistrict(form.value.district);
        form.value.subdistrict = null;
    }
};

// Handle subdistrict change
const onSubdistrictChange = async () => {
    if (form.value.subdistrict && typeof form.value.subdistrict === 'object') {
        selectSubdistrict(form.value.subdistrict);
        
        // If api.co.id is active, selecting subdistrict is selecting a village
        if (shippingProvider.value === 'api_co_id') {
            const villageCode = form.value.subdistrict.code || form.value.subdistrict.id;
            if (villageCode) {
                console.log('Village selected via dropdown, updating destination village code:', villageCode);
                selectedDestinationVillage.value = {
                    code: villageCode,
                    name: form.value.subdistrict.name
                };
                await loadShippingMethods({ ...selectedAddress.value, city_id: 1 } as any);
            }
        }
    }
};

// Bank account methods
const copyAccountNumber = async (accountNumber: string) => {
    try {
        await navigator.clipboard.writeText(accountNumber);
        // You can add a toast notification here if needed
    } catch (error) {
        console.error('Error copying to clipboard:', error);
        // Fallback: try to copy using document.execCommand
        try {
            const textArea = document.createElement('textarea');
            textArea.value = accountNumber;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
        } catch (fallbackError) {
            console.error('Fallback copy also failed:', fallbackError);
        }
    }
};

// Auto-save form data to localStorage when form changes
const saveFormData = () => {
    try {
        const formData = {
            name: form.value.name,
            phone: form.value.phone,
            email: form.value.email,
            address: form.value.address,
            postalCode: form.value.postalCode,
            notes: form.value.notes,
            paymentMethod: form.value.paymentMethod,
            shippingMethod: form.value.shippingMethod,
            province: form.value.province,
            city: form.value.city,
            district: form.value.district,
            subdistrict: form.value.subdistrict,
        };
        localStorage.setItem('checkoutFormData', JSON.stringify(formData));
    } catch (error) {
        console.error('Error saving form data:', error);
    }
};

// Watch for form changes and auto-save
watch(form, saveFormData, { deep: true });

// Watch for address changes to reload shipping methods
watch(() => form.value.city, async (newCity) => {
    if (newCity && typeof newCity === 'object' && !isAllDigital.value) {
        console.log('City changed, reloading shipping methods');
        await loadShippingMethods({
            ...form.value,
            city_id: newCity.id,
            province_id: form.value.province?.id
        } as any);
    }
});

watch(() => form.value.district, async (newDistrict) => {
    if (newDistrict && typeof newDistrict === 'object' && !isAllDigital.value) {
        console.log('District changed, reloading shipping methods');
        await loadShippingMethods({
            ...form.value,
            district_id: newDistrict.id,
            city_id: form.value.city?.id
        } as any);
    }
});

watch(() => form.value.subdistrict, async (newSubdistrict) => {
    if (newSubdistrict && typeof newSubdistrict === 'object' && !isAllDigital.value) {
        console.log('Subdistrict changed, reloading shipping methods');
        await loadShippingMethods({
            ...form.value,
            subdistrict_id: newSubdistrict.id,
            district_id: form.value.district?.id
        } as any);
    }
});

const activeBankAccounts = computed(() => {
    return props.bankAccounts.filter((acc: BankAccount) => acc.is_active);
});

// Computed properties
const subtotal = computed(() => {
    return checkoutItems.value.reduce((total: number, item: CheckoutItem) => {
        return total + (item.product.price * item.quantity);
    }, 0);
});

const shippingCost = computed(() => {
    // For digital products, shipping cost is 0
    if (isAllDigital.value) {
        return 0;
    }
    // Use static shipping methods
    const selectedShipping = shippingMethods.value.find((method: any) => method.id === form.value.shippingMethod);
    return selectedShipping ? selectedShipping.price : 0;
});

const total = computed(() => {
    return subtotal.value + shippingCost.value - voucherDiscount.value;
});



const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};



// Voucher methods
const applyVoucher = async (isRetry: boolean = false) => {
    if (!form.value.voucherCode.trim()) {
        voucherMessage.value = 'Masukkan kode voucher';
        isVoucherValid.value = false;
        voucherDiscount.value = 0;
        return;
    }

    isVoucherValidating.value = true;
    try {
        const csrfInfo = await getCSRFTokenInfo();
        
        const response = await fetch('/checkout/validate-voucher', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                [csrfInfo.header]: csrfInfo.value,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                code: form.value.voucherCode,
                subtotal: subtotal.value
            }),
            credentials: 'same-origin'
        });

        if (response.status === 419 && !isRetry) {
            console.log('Checkout: CSRF expired, retrying voucher validation...');
            await fetch('/cart/count', { credentials: 'same-origin' });
            return await applyVoucher(true);
        }

        const data = await response.json();

        if (data.success) {
            voucherMessage.value = data.message;
            isVoucherValid.value = true;
            appliedVoucher.value = data.voucher;
            
            // Calculate discount based on voucher type
            if (data.voucher.type === 'shipping') {
                voucherDiscount.value = shippingCost.value; // Free shipping
            } else {
                voucherDiscount.value = data.voucher.discount;
            }
            
            // Update saved form data
            saveFormData();
        } else {
            voucherMessage.value = data.message;
            isVoucherValid.value = false;
            voucherDiscount.value = 0;
            appliedVoucher.value = null;
            
            // Update saved form data
            saveFormData();
        }
    } catch (error) {
        console.error('Error applying voucher:', error);
        voucherMessage.value = 'Terjadi kesalahan saat menerapkan voucher';
        isVoucherValid.value = false;
        voucherDiscount.value = 0;
        appliedVoucher.value = null;
        
        // Update saved form data
        saveFormData();
    } finally {
        isVoucherValidating.value = false;
    }
};



const removeVoucher = () => {
    form.value.voucherCode = '';
    voucherDiscount.value = 0;
    voucherMessage.value = '';
    isVoucherValid.value = false;
    appliedVoucher.value = null;
    
    // Update saved form data
    saveFormData();
};

const filteredVouchers = computed(() => {
    let vouchers = props.activeVouchers.filter(voucher => 
        voucher.status === 'active' && 
        voucher.used_count < voucher.usage_limit &&
        canApplyVoucher(voucher)
    );
    
    if (voucherSearchQuery.value) {
        const query = voucherSearchQuery.value.toLowerCase();
        vouchers = vouchers.filter(voucher => 
            voucher.code.toLowerCase().includes(query) ||
            voucher.name.toLowerCase().includes(query) ||
            voucher.description.toLowerCase().includes(query)
        );
    }
    
    return vouchers;
});

const canApplyVoucher = (voucher: any) => {
    return subtotal.value >= voucher.min_purchase;
};

const getVoucherValue = (voucher: any) => {
    switch (voucher.type) {
        case 'percentage':
            return `${voucher.value}%`;
        case 'fixed':
            return formatPrice(voucher.value);
        case 'shipping':
            return 'Gratis Ongkir';
        default:
            return '';
    }
};

const clearVoucherSearch = () => {
    voucherSearchQuery.value = '';
};

const selectVoucherFromModal = (voucher: any) => {
    form.value.voucherCode = voucher.code;
    applyVoucher();
    showVouchersModal.value = false;
};





onMounted(async () => {
    // Add click outside listener
    document.addEventListener('click', (e) => {
        const shippingDropdown = document.querySelector('.shipping-dropdown');
        const paymentDropdown = document.querySelector('.payment-dropdown');
        
        if (shippingDropdown && !shippingDropdown.contains(e.target as Node)) {
            form.value.showShippingDropdown = false;
        }
        
        if (paymentDropdown && !paymentDropdown.contains(e.target as Node)) {
            form.value.showPaymentDropdown = false;
        }
    });
    
    // Check for selected voucher from voucher page
    const selectedVoucher = localStorage.getItem('selectedVoucher');
    if (selectedVoucher) {
        try {
            const voucher = JSON.parse(selectedVoucher);
            form.value.voucherCode = voucher.code;
            applyVoucher();
            localStorage.removeItem('selectedVoucher');
        } catch (error) {
            console.error('Error parsing selected voucher:', error);
        }
    }
    
    // Ensure checkout items are preserved when returning from voucher page
    if (checkoutItems.value.length === 0) {
        const savedCheckoutItems = localStorage.getItem('checkoutItems');
        if (savedCheckoutItems) {
            try {
                checkoutItems.value = JSON.parse(savedCheckoutItems);
            } catch (error) {
                console.error('Error loading checkout items after voucher selection:', error);
            }
        }
    }
});

const selectAddress = async (address: Address) => {
    selectedAddress.value = address;
    showManualAddressForm.value = false;
    form.value.name = address.name;
    form.value.phone = address.phone;
    form.value.address = address.address;
    form.value.postalCode = address.postal_code;
    
    // Only load shipping methods if not all products are digital
    if (!isAllDigital.value) {
        // If api_co_id is active, try to auto-search village
        if (shippingProvider.value === 'api_co_id' && address.subdistrict_name) {
            console.log('api_co_id is active, auto-searching village for:', address.subdistrict_name);
            villageSearchQuery.value = address.subdistrict_name;
            isSearchingVillages.value = true;
            try {
                const results = await searchVillagesApi(address.subdistrict_name);
                villageSearchResults.value = results;
                if (results.length > 0) {
                    showVillageDropdown.value = true;
                    // If we find an exact match, auto-select it
                    const exactMatch = results.find(v => 
                        (v.name || v.village_name || '').toLowerCase() === address.subdistrict_name!.toLowerCase() &&
                        (v.city_name || v.city || '').toLowerCase().includes((address.city_name || '').toLowerCase())
                    );
                    if (exactMatch) {
                        selectedDestinationVillage.value = exactMatch;
                        showVillageDropdown.value = false;
                        console.log('Auto-selected matching village:', exactMatch);
                    }
                }
            } catch (err) {
                console.error('Error auto-searching village:', err);
            } finally {
                isSearchingVillages.value = false;
            }
        }
        await loadShippingMethods(address);
    }
    
    // Always populate province, city, district, and subdistrict fields
    // First, try to populate with string values as fallback
    form.value.province = address.province_name || '';
    form.value.city = address.city_name || '';
    form.value.district = address.district_name || '';
    form.value.subdistrict = address.subdistrict_name || '';
    
    // Then try to map with RajaOngkir data if available
    if (address.province_id && address.province_name) {
        try {
            // Find province object from loaded provinces
            const provinceObj = provinces.value.find((p: any) => p.id === address.province_id);
            if (provinceObj) {
                form.value.province = provinceObj;
                
                // Load cities for this province
                try {
                    await loadCities(provinceObj.id);
                    
                    // Find city object from loaded cities
                    if (address.city_id && address.city_name) {
                        const cityObj = cities.value.find((c: any) => c.id === address.city_id);
                        if (cityObj) {
                            form.value.city = cityObj;
                            
                            // Load districts for this city
                            try {
                                await loadDistricts(cityObj.id);
                                
                                // Find district object from loaded districts
                                if (address.district_id && address.district_name) {
                                    const districtObj = districts.value.find((d: any) => d.id === address.district_id);
                                    if (districtObj) {
                                        form.value.district = districtObj;
                                        
                                        // Load subdistricts for this district
                                        try {
                                            await loadSubdistricts(districtObj.id);
                                            
                                            // Find subdistrict object from loaded subdistricts
                                            if (address.subdistrict_id && address.subdistrict_name) {
                                                const subdistrictObj = subdistricts.value.find((s: any) => s.id === address.subdistrict_id);
                                                if (subdistrictObj) {
                                                    form.value.subdistrict = subdistrictObj;
                                                }
                                            }
                                        } catch (error) {
                                            console.error('Error loading subdistricts for district:', error);
                                        }
                                    }
                                }
                            } catch (error) {
                                console.error('Error loading districts for city:', error);
                            }
                        }
                    }
                } catch (error) {
                    console.error('Error loading cities for province:', error);
                }
            }
        } catch (error) {
            console.error('Error processing RajaOngkir data:', error);
        }
    }
};

const openAddressSelector = () => {
    showAddressSelector.value = true;
};

const submitOrder = async () => {
    if (!form.value.name || !form.value.phone) {
        alertError('Data Kontak', 'Mohon lengkapi data kontak (nama dan telepon)');
        return;
    }

    if (isGuest.value && !form.value.email) {
        alertError('Email Diperlukan', 'Mohon isi email untuk pelacakan pesanan Anda');
        return;
    }

    // For digital products, only require basic contact info
    if (isAllDigital.value) {
        if (!form.value.name || !form.value.phone) {
            alertError('Data Kontak', 'Mohon lengkapi data kontak (nama dan telepon)');
            return;
        }
    } else {
        // For physical products, require full shipping address
        if (!form.value.address) {
            alertError('Alamat Pengiriman', 'Mohon lengkapi data pengiriman (alamat)');
            return;
        }

        if (!form.value.province) {
            alertError('Pilih Provinsi', 'Mohon pilih provinsi');
            return;
        }

        if (!form.value.city) {
            alertError('Pilih Kota', 'Mohon pilih kota/kabupaten');
            return;
        }

        if (!form.value.shippingMethod) {
            alertError('Metode Pengiriman', 'Mohon pilih metode pengiriman');
            return;
        }
    }

    // Validate bank account selection for bank transfer
    if (form.value.paymentMethod === 'bank_transfer' && !selectedBankAccount.value) {
        alertError('Pilih Rekening', 'Pilih rekening bank terlebih dahulu');
        return;
    }

    // Validate Midtrans is loaded
    if (form.value.paymentMethod === 'midtrans' && !isMidtransLoaded.value) {
        alertError('Sistem Pembayaran', 'Sistem pembayaran sedang dimuat, silakan tunggu sebentar...');
        loadMidtransSnap();
        return;
    }

    isProcessing.value = true;
    try {
        // Calculate total
        const orderTotal = checkoutItems.value.reduce((sum: number, item: CheckoutItem) => {
            return sum + (item.product.price * item.quantity);
        }, 0) + shippingCost.value - voucherDiscount.value;

        // Get selected shipping method (only for non-digital products)
        const selectedShipping = !isAllDigital.value ? shippingMethods.value.find((method: any) => method.id === form.value.shippingMethod) : null;

        // Prepare order data
        const orderData: any = {
            checkoutItems: checkoutItems.value,
            total: orderTotal,
            shipping_address: {
                name: form.value.name,
                phone: form.value.phone,
                email: form.value.email,
                address: form.value.address || 'Produk Digital - Tidak memerlukan alamat pengiriman',
                province: !isAllDigital.value ? (typeof form.value.province === 'object' ? form.value.province.name : form.value.province) : 'Produk Digital',
                city: !isAllDigital.value ? (typeof form.value.city === 'object' ? form.value.city.name : form.value.city) : 'Produk Digital',
                postal_code: form.value.postalCode || '',
                notes: form.value.notes || 'Produk Digital'
            },
            shipping_method: !isAllDigital.value ? {
                id: form.value.shippingMethod,
                name: selectedShipping?.name || '',
                price: selectedShipping?.price || 0
            } : {
                id: 'digital_delivery',
                name: 'Pengiriman Digital',
                price: 0
            },
            voucher: appliedVoucher.value ? {
                id: appliedVoucher.value.id,
                code: appliedVoucher.value.code,
                name: appliedVoucher.value.name,
                type: appliedVoucher.value.type,
                value: appliedVoucher.value.value,
                discount: voucherDiscount.value,
                isApplied: isVoucherValid.value
            } : null,
            payment_method: form.value.paymentMethod,
            midtrans_payment_type: form.value.midtransType,
            bankAccount: selectedBankAccount.value
        };

        if (isGuest.value) {
            orderData.guest_name = form.value.name;
            orderData.guest_email = form.value.email;
            orderData.guest_phone = form.value.phone;
        }

        // === MIDTRANS PAYMENT FLOW ===
        if (form.value.paymentMethod === 'midtrans') {
            await handleMidtransPayment(orderData);
            return;
        }

        // === STANDARD PAYMENT FLOW (Bank Transfer / COD) ===
        router.post('/orders', orderData);
        
        // Clear cart after successful order submission
        clearCart();
        clearLocalStorage();
    } catch (error) {
        console.error('Error submitting order:', error);
        alertError('Kesalahan Pesanan', 'Terjadi kesalahan saat memproses pesanan');
    } finally {
        isProcessing.value = false;
    }
};

// Handle Midtrans payment flow
const handleMidtransPayment = async (orderData: any) => {
    try {
        const csrfInfo = await getCSRFTokenInfo();

        // Step 1: Create order via fetch (returns JSON with order_id)
        const createResponse = await fetch('/orders', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                [csrfInfo.header]: csrfInfo.value,
            },
            credentials: 'same-origin',
            body: JSON.stringify(orderData),
        });

        if (!createResponse.ok) {
            const errorData = await createResponse.json().catch(() => null);
            throw new Error(errorData?.message || 'Gagal membuat pesanan');
        }

        const createResult = await createResponse.json();

        if (!createResult.success || !createResult.order_id) {
            throw new Error(createResult.message || 'Gagal membuat pesanan');
        }

        // Step 2: Get Snap token
        const csrfInfo2 = await getCSRFTokenInfo();
        const tokenResponse = await fetch('/midtrans/create-transaction', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                [csrfInfo2.header]: csrfInfo2.value,
            },
            credentials: 'same-origin',
            body: JSON.stringify({ 
                order_id: createResult.order_id,
                payment_type: form.value.midtransType
            }),
        });

        if (!tokenResponse.ok) {
            const errorData = await tokenResponse.json().catch(() => null);
            throw new Error(errorData?.message || 'Gagal mendapatkan token pembayaran');
        }

        const tokenResult = await tokenResponse.json();

        if (!tokenResult.success || !tokenResult.snap_token) {
            throw new Error(tokenResult.message || 'Gagal mendapatkan token pembayaran');
        }

        // Step 3: Open Snap popup
        if (!window.snap) {
            throw new Error('Midtrans Snap belum dimuat. Silakan refresh halaman.');
        }

        // Clear cart before showing payment popup
        clearCart();
        clearLocalStorage();

        const snapCallbacks = {
            onSuccess: (result: any) => {
                console.log('Midtrans Payment Success:', result);
                router.visit(`/orders/${createResult.order_id}/confirmation`);
            },
            onPending: (result: any) => {
                console.log('Midtrans Payment Pending:', result);
                router.visit(`/orders/${createResult.order_id}/confirmation`);
            },
            onError: (result: any) => {
                console.error('Midtrans Payment Error:', result);
                alertError('Pembayaran Gagal', 'Silakan coba lagi dari halaman pesanan Anda.');
                router.visit(`/orders/${createResult.order_id}`);
            },
            onClose: () => {
                console.log('Midtrans Snap closed by user');
                // Popup ditutup sebelum bayar: pesanan tetap ada, bisa dibayar
                // dari halaman detail pesanan.
                router.visit(`/orders/${createResult.order_id}`);
            },
        };

        // Di layar < 1024px embed maupun popup Snap bisa tampil terpotong
        // (iframe mengecil, scroll horizontal), jadi arahkan ke halaman
        // pembayaran Midtrans sendiri. Midtrans mengembalikan pembeli ke
        // /midtrans/finish|unfinish|error setelahnya. Embed hanya di desktop.
        if (shouldRedirectToSnap()) {
            const url = snapRedirectUrl(props.midtransSnapUrl, tokenResult.snap_token);
            if (url) {
                window.location.href = url;
            } else {
                window.snap!.pay(tokenResult.snap_token, snapCallbacks);
            }
            return;
        }

        showMidtransEmbedded.value = true;

        // Ensure UI updates to reveal the container before embedding
        setTimeout(() => {
            // Safety: hide any existing snap instances
            if (window.snap && typeof window.snap.hide === 'function') {
                try {
                    window.snap.hide();
                } catch (e) {
                    console.warn('Click hide failed:', e);
                }
            }

            window.snap!.embed(tokenResult.snap_token, {
                embedId: 'snap-container',
                ...snapCallbacks,
            });

            // Smooth scroll to the payment module
            const container = document.getElementById('snap-container');
            if (container) {
                container.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, 300);
    } catch (error: any) {
        console.error('Midtrans payment error:', error);
        alertError('Kesalahan Pembayaran', error.message || 'Terjadi kesalahan saat memproses pembayaran');
    } finally {
        isProcessing.value = false;
    }
};

// Helper to clear localStorage
const clearLocalStorage = () => {
    try {
        localStorage.removeItem('checkoutFormData');
        localStorage.removeItem('checkoutItems');
        localStorage.removeItem('checkout_items');
        localStorage.removeItem('selectedVoucher');
    } catch (error) {
        console.error('Error clearing localStorage:', error);
    }
};

const goBack = () => {
    // Clear saved form data when going back to cart
    try {
        localStorage.removeItem('checkoutFormData');
        localStorage.removeItem('checkoutItems');
        localStorage.removeItem('checkout_items');
        localStorage.removeItem('selectedVoucher');
    } catch (error) {
        console.error('Error clearing localStorage in goBack:', error);
    }
    
    router.visit('/cart');
};

const goToVouchers = () => {
    showVouchersModal.value = true;
};
</script>

<template>
    <CheckoutLayout>
        <Head title="Checkout - Daeng Digital Printing" />

        <div class="bg-gray-50">
            <!-- Top Promotional Banner (Consistent with Cart) -->
            <div class="bg-red-700">
                <div class="max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h1 class="text-white font-bold text-lg">Checkout</h1>
                            <p class="text-white text-sm opacity-90">Lengkapi data pengiriman dan pembayaran</p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                            <CreditCard class="w-6 h-6 text-white" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Specific Header (Matches Cart Page) -->
            <div class="hidden lg:block bg-white border-b border-gray-200 py-6 mb-8">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <button
                                @click="goBack"
                                class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                <ArrowLeft class="w-5 h-5 mr-2" />
                                Kembali ke Keranjang
                            </button>
                            <div class="w-px h-6 bg-gray-300"></div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900">Pembayaran</h1>
                                <p class="text-gray-600 mt-1">Selesaikan pesanan Anda dengan aman</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <Shield class="w-6 h-6 text-red-600" />
                            <span class="text-lg font-semibold text-gray-900">Pembayaran Aman</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-0 sm:py-8 max-w-7xl mx-auto">
                <!-- Mobile Header Only -->
                <div class="lg:hidden mb-4">
                    <button
                        @click="goBack"
                        class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-2"
                    >
                        <ArrowLeft class="w-4 h-4 mr-2" />
                        Kembali ke Keranjang
                    </button>
                </div>

                <div v-if="checkoutItems.length === 0" class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <ShoppingBag class="w-12 h-12 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada item untuk checkout</h3>
                    <p class="text-gray-600 mb-6">Silakan pilih produk di keranjang belanja</p>
                    <div class="flex gap-3 justify-center">
                        <button
                            @click="goBack"
                            class="bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition-colors"
                        >
                            Kembali ke Keranjang
                        </button>
                        <button
                            @click="router.visit('/checkout')"
                            class="bg-gray-900 text-white px-6 py-3 rounded-lg font-semibold hover:bg-black transition-colors"
                        >
                            Muat Ulang
                        </button>
                    </div>
                </div>

                <div v-else class="lg:grid lg:grid-cols-12 lg:gap-8 lg:items-start space-y-6 lg:space-y-0">
                    <!-- Left Column: Checkout Details -->
                    <div class="lg:col-span-8 space-y-6">
                    <!-- Order Items -->
                    <div class="bg-white rounded-3xl border border-gray-100">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-semibold text-gray-900">
                                Item Pesanan ({{ checkoutItems.length }})
                            </h2>
                        </div>

                        <div class="divide-y divide-gray-200">
                            <div
                                v-for="item in checkoutItems"
                                :key="item.id"
                                class="p-4"
                            >
                                <div class="flex items-center space-x-4">
                                    <!-- Product Image -->
                                    <img
                                        :src="item.product.image_url || item.product.image"
                                        :alt="item.product.name"
                                        class="w-16 h-16 object-cover rounded-lg"
                                        @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                    />

                                    <!-- Product Info -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm font-medium text-gray-900">
                                            {{ item.product.name }}
                                        </h3>
                                        <p class="text-sm text-red-600 font-semibold">
                                            {{ formatPrice(item.product.price) }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Qty: {{ item.quantity }}
                                        </p>
                                    <!-- Digital Product Info -->
                                        <div v-if="item.product.is_digital" class="mt-1">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Digital
                                            </span>
                                            <p v-if="item.product.digital_file_name" class="text-xs text-gray-500 mt-1">
                                                File: {{ item.product.digital_file_name }}
                                            </p>
                                            <p v-if="item.product.digital_file_size" class="text-xs text-gray-500">
                                                Ukuran: {{ item.product.digital_file_size }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-red-600">
                                            {{ formatPrice(item.product.price * item.quantity) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div v-if="!isAllDigital" class="bg-white rounded-3xl border border-gray-100">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <MapPin class="w-5 h-5 text-red-600" />
                                    <h2 class="text-lg font-semibold text-gray-900">Alamat Pengiriman</h2>
                                </div>
                                <button
                                    v-if="props.addresses && props.addresses.length > 0"
                                    @click="openAddressSelector"
                                    type="button"
                                    class="text-red-600 hover:text-red-700 text-sm font-medium border border-red-200 bg-red-50 px-3 py-1.5 rounded-lg transition-colors"
                                >
                                    Pilih Alamat
                                </button>
                            </div>
                        </div>

                        <div class="p-4 space-y-4">
                            <!-- Card View for Selected Address -->
                            <div v-if="selectedAddress && !showManualAddressForm" class="bg-gray-50/50 border border-gray-100 rounded-3xl p-5 flex flex-col md:flex-row md:justify-between items-start gap-3 relative overflow-hidden group hover:border-red-100 transition-colors">
                                <div>
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <p class="font-black text-gray-900 uppercase tracking-tight">{{ selectedAddress.name }}</p>
                                        <span v-if="selectedAddress.is_primary" class="bg-red-100 text-red-800 text-[9px] font-black px-2 py-0.5 rounded uppercase tracking-wider">Utama</span>
                                    </div>
                                    <p class="text-sm font-bold text-gray-500 mb-1.5">{{ selectedAddress.phone }}</p>
                                    <p class="text-sm text-gray-800 leading-relaxed font-medium">{{ selectedAddress.address }}</p>
                                    <p class="text-[11px] font-bold text-gray-400 mt-1 uppercase tracking-widest">
                                        {{ selectedAddress.province_name ? selectedAddress.province_name + ' • ' : '' }}{{ selectedAddress.city_name }} • {{ selectedAddress.postal_code }}
                                    </p>
                                </div>
                                <div class="w-full md:w-auto text-right">
                                    <button type="button" @click="showManualAddressForm = true" class="text-red-600 text-sm font-medium hover:underline py-1">Mode Edit Form</button>
                                </div>
                            </div>
                            
                            <!-- Batal Edit Manual -->
                            <div v-if="showManualAddressForm && selectedAddress" class="flex justify-end">
                                <button type="button" @click="showManualAddressForm = false" class="text-sm text-gray-600 hover:text-red-600 mb-2">
                                    Batal Edit - Kembali ke Alamat Terpilih
                                </button>
                            </div>

                            <!-- Manual Form View -->
                            <div v-show="showManualAddressForm || !selectedAddress" class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Lengkap *
                                    </label>
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="Masukkan nama lengkap"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor Telepon *
                                    </label>
                                    <input
                                        v-model="form.phone"
                                        type="tel"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="08xxxxxxxxxx"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Email {{ isGuest ? '*' : '' }}
                                    </label>
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="email@example.com"
                                    />
                                    <p v-if="isGuest" class="text-xs text-gray-500 mt-1">Diperlukan untuk pelacakan pesanan</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Kode Pos
                                    </label>
                                    <input
                                        v-model="form.postalCode"
                                        type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="12345"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Provinsi *
                                </label>
                                <select
                                    v-model="form.province"
                                    @change="onProvinceChange"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    required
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
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kota/Kabupaten *
                                </label>
                                <select
                                    v-model="form.city"
                                    @change="onCityChange"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    :disabled="!form.province || typeof form.province !== 'object'"
                                    required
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
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kecamatan *
                                </label>
                                <select
                                    v-model="form.district"
                                    @change="onDistrictChange"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    :disabled="!form.city || typeof form.city !== 'object'"
                                    required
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
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Kelurahan (Opsional)
                                </label>
                                <select
                                    v-model="form.subdistrict"
                                    @change="onSubdistrictChange"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    :disabled="!form.district || typeof form.district !== 'object'"
                                >
                                    <option value="">Pilih Kelurahan (Opsional)</option>
                                    <option
                                        v-for="subdistrict in subdistricts"
                                        :key="subdistrict.id"
                                        :value="subdistrict"
                                    >
                                        {{ subdistrict.name }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Alamat Lengkap *
                                </label>
                                <textarea
                                    v-model="form.address"
                                    rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    placeholder="Jl. Contoh No. 123, RT/RW 001/002"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Catatan (Opsional)
                                </label>
                                <textarea
                                    v-model="form.notes"
                                    rows="2"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    placeholder="Catatan tambahan untuk pengiriman"
                                ></textarea>
                            </div>
                            </div> <!-- End Manual Form Wrapper (v-show div) -->
                        </div> <!-- End p-4 space-y-4 -->
                    </div> <!-- End bg-white rounded-lg -->

                    <!-- Contact Information for Digital Products -->
                    <div v-if="isAllDigital" class="bg-white rounded-3xl border border-gray-100">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2 mb-3">
                                <User class="w-5 h-5 text-red-600" />
                                <h2 class="text-lg font-semibold text-gray-900">Data Kontak</h2>
                            </div>
                            <p class="text-sm text-gray-600">Data kontak diperlukan untuk konfirmasi pembayaran dan pengiriman produk digital</p>
                        </div>

                        <div class="p-4 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Lengkap *
                                    </label>
                                    <input
                                        v-model="form.name"
                                        type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="Masukkan nama lengkap"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor Telepon *
                                    </label>
                                    <input
                                        v-model="form.phone"
                                        type="tel"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="08xxxxxxxxxx"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Email {{ isGuest ? '*' : '' }}
                                    </label>
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="email@example.com"
                                    />
                                    <p v-if="isGuest" class="text-xs text-gray-500 mt-1">Diperlukan untuk pelacakan pesanan</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Shipping Methods from RajaOngkir -->
                    <div v-if="!isAllDigital" class="bg-white rounded-3xl border border-gray-100">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2">
                                <Truck class="w-5 h-5 text-red-600" />
                                <h2 class="text-lg font-semibold text-gray-900">Metode Pengiriman</h2>

                                <div v-if="isLoadingShipping" class="ml-2">
                                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-red-600"></div>
                                </div>
                            </div>
                        </div>



                        <div class="p-4">
                            <!-- Error Message -->
                            <div v-if="shippingError" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-sm text-red-600">{{ shippingError }}</p>
                            </div>

                            <!-- Loading State -->
                            <div v-if="isLoadingShipping" class="text-center py-8">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-red-600 mx-auto mb-2"></div>
                                <p class="text-sm text-gray-600">Memuat opsi pengiriman...</p>
                            </div>

                            <!-- Shipping Methods -->
                            <div v-else-if="shippingMethods.length > 0" class="relative shipping-dropdown">
                                <button
                                    @click="form.showShippingDropdown = !form.showShippingDropdown"
                                    class="w-full flex items-center justify-between p-3 border border-gray-300 rounded-lg bg-white hover:border-red-500 focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors"
                                >
                                    <div class="flex items-center space-x-3">
                                        <component 
                                            :is="shippingMethods.find((m: any) => m.id === form.shippingMethod)?.icon || Truck" 
                                            class="w-5 h-5 text-gray-600" 
                                        />
                                        <div class="text-left">
                                            <p class="font-medium text-gray-900">
                                                {{ shippingMethods.find((m: any) => m.id === form.shippingMethod)?.name || 'Pilih metode pengiriman' }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                {{ shippingMethods.find((m: any) => m.id === form.shippingMethod)?.description || '' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="font-semibold text-red-600">
                                            {{ formatPrice(shippingMethods.find((m: any) => m.id === form.shippingMethod)?.price || 0) }}
                                        </span>
                                        <svg
                                            class="w-4 h-4 text-gray-500 transition-transform"
                                            :class="{ 'rotate-180': form.showShippingDropdown }"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </button>

                                <!-- Dropdown Menu -->
                                <div
                                    v-if="form.showShippingDropdown"
                                    class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto"
                                >
                                    <div
                                        v-for="method in shippingMethods"
                                        :key="method.id"
                                        @click="form.shippingMethod = method.id; form.showShippingDropdown = false"
                                        class="flex items-center justify-between p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                                        :class="{ 'bg-red-50': form.shippingMethod === method.id }"
                                    >
                                        <div class="flex items-center space-x-3">
                                            <component :is="method.icon || Truck" class="w-5 h-5 text-gray-600" />
                                            <div>
                                                <p class="font-medium text-gray-900">{{ method.name }}</p>
                                                <p class="text-sm text-gray-600">{{ method.description }}</p>
                                                <p v-if="method.note" class="text-xs text-gray-500">{{ method.note }}</p>
                                            </div>
                                        </div>
                                        <span class="font-semibold text-red-600">{{ formatPrice(method.price) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- No Shipping Methods Available -->
                            <div v-else-if="!isLoadingShipping && !shippingError && shippingMethods.length === 0" class="text-center py-8">
                                <Truck class="w-12 h-12 text-gray-400 mx-auto mb-3" />
                                <p class="text-gray-600 mb-2">Tidak ada opsi pengiriman tersedia</p>
                                <p class="text-sm text-gray-500">API RajaOngkir tidak tersedia saat ini</p>
                                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <p class="text-sm text-yellow-700">
                                        <strong>Info:</strong> Silakan coba lagi nanti atau hubungi customer service untuk informasi ongkir yang akurat.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Diskon -->
                    <div class="bg-white rounded-3xl border border-gray-100">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <Ticket class="w-5 h-5 text-red-600" />
                                    <h2 class="text-lg font-bold text-gray-900">Voucher Diskon</h2>
                                </div>
                                <button
                                    @click="goToVouchers"
                                    class="text-red-600 hover:text-red-700 text-[10px] font-black uppercase tracking-widest border border-red-200 bg-red-50 px-3 py-1.5 rounded-xl transition-all active:scale-95"
                                >
                                    Pilih Voucher
                                </button>
                            </div>
                        </div>

                        <!-- Applied Voucher -->
                        <div v-if="appliedVoucher" class="p-4">
                            <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 rounded-lg p-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-bold text-red-800">{{ appliedVoucher.name }}</div>
                                            <div class="text-[10px] font-black text-red-600 uppercase tracking-widest">{{ appliedVoucher.code }}</div>
                                            <div class="text-xs font-black text-red-700 uppercase tracking-wider">
                                                Diskon: {{ formatPrice(voucherDiscount) }}
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        @click="removeVoucher"
                                        class="text-red-600 hover:text-red-800 text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-xl border border-red-100 hover:bg-red-50 transition-colors"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Section (Shopee Style) -->
                    <div class="bg-white rounded-3xl border border-gray-100 overflow-hidden">
                        <div class="px-4 py-4 border-b border-gray-200 bg-gray-50/50">
                            <div class="flex items-center space-x-2">
                                <CreditCard class="w-5 h-5 text-red-600" />
                                <h2 class="text-lg font-bold text-gray-900">Metode Pembayaran</h2>
                            </div>
                        </div>

                        <div class="p-4 space-y-6">
                            <!-- Instant Payment Group (Midtrans) -->
                            <div>
                                <div class="flex items-center justify-between mb-3 px-1">
                                    <h3 class="text-sm font-black text-gray-900 tracking-wider uppercase flex items-center">
                                        <Clock class="w-4 h-4 mr-2 text-blue-600" />
                                        Verifikasi Otomatis (Instan)
                                    </h3>
                                    <span class="px-2 py-0.5 bg-blue-100 text-[10px] font-bold text-blue-600 rounded">REKOMENDASI</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div 
                                        v-for="payment in midtransPayments" 
                                        :key="payment.id"
                                        @click="selectMidtransType(payment.type)"
                                        class="relative border-2 rounded-xl cursor-pointer transition-all duration-300 overflow-hidden group"
                                        :class="form.paymentMethod === 'midtrans' && form.midtransType === payment.type ? 'border-red-600 bg-red-50/20' : 'border-gray-100 bg-white hover:border-gray-300'"
                                    >
                                        <div class="p-3 flex items-center">
                                            <div class="w-12 h-10 rounded-lg bg-gray-50 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform px-1">
                                                <img :src="payment.logo" :alt="payment.name" class="max-w-full max-h-full object-contain" />
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-bold text-gray-900 leading-tight">{{ payment.name }} (Otomatis)</p>
                                                <p class="text-[10px] text-gray-500">Konfirmasi dalam hitungan detik</p>
                                            </div>
                                            <div v-if="form.paymentMethod === 'midtrans' && form.midtransType === payment.type" class="ml-2">
                                                <CheckCircle class="w-5 h-5 text-red-600" />
                                            </div>
                                            <div v-else class="w-5 h-5 border-2 border-gray-100 rounded-full"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Manual Payment Group -->
                            <div v-if="activeBankAccounts.length > 0">
                                <div class="flex items-center mb-3 px-1">
                                    <h3 class="text-sm font-black text-gray-900 tracking-wider uppercase flex items-center">
                                        <Banknote class="w-4 h-4 mr-2 text-green-600" />
                                        Transfer Bank (Manual)
                                    </h3>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div 
                                        v-for="account in activeBankAccounts"
                                        :key="account.id"
                                        @click="selectManualAccount(account)"
                                        class="relative border-2 rounded-xl cursor-pointer transition-all duration-300 group"
                                        :class="form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id ? 'border-green-600 bg-green-50/20' : 'border-gray-100 bg-white hover:border-gray-300'"
                                    >
                                        <div class="p-3 flex items-center">
                                            <div class="w-12 h-10 rounded-lg bg-gray-50 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform px-1">
                                                <img v-if="getBankLogo(account.bank_name)" :src="getBankLogo(account.bank_name)!" :alt="account.bank_name" class="max-w-full max-h-full object-contain" />
                                                <Banknote v-else class="w-5 h-5" :class="form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id ? 'text-green-600' : 'text-gray-400'" />
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-bold text-gray-900 leading-tight">Transfer {{ account.bank_name }}</p>
                                                <p class="text-[10px] text-gray-500">Upload bukti transfer manual</p>
                                            </div>
                                            <div v-if="form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id" class="ml-2">
                                                <CheckCircle class="w-5 h-5 text-green-600" />
                                            </div>
                                            <div v-else class="w-5 h-5 border-2 border-gray-100 rounded-full"></div>
                                        </div>
                                        
                                        <!-- Account Info Breakdown (Only when selected) -->
                                        <div v-if="form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id" class="px-3 pb-3 animate-in fade-in slide-in-from-top-2">
                                           <div class="bg-white/80 border border-green-100 rounded-lg p-2 flex items-center justify-between">
                                               <div class="min-w-0">
                                                   <p class="text-xs font-black text-gray-900 tracking-widest break-all">{{ account.account_number }}</p>
                                                   <p class="text-[9px] text-green-700 italic">a.n {{ account.account_name }}</p>
                                               </div>
                                               <button @click.stop="copyAccountNumber(account.account_number)" class="ml-2 flex-shrink-0 text-[10px] font-black text-green-600 bg-green-50 px-2 py-1 rounded hover:bg-green-100 transition-colors">SALIN</button>
                                           </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <!-- Payment Method Ends Here -->
                    </div> <!-- closes lg:col-span-8 -->

                    <!-- Right Column: Summary (Sticky) -->
                    <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24 pb-28 lg:pb-0">
                        <div class="bg-white rounded-3xl border border-gray-100 p-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal ({{ checkoutItems.length }} item)</span>
                                    <span class="font-medium">{{ formatPrice(subtotal) }}</span>
                                </div>
                                <div v-if="!isAllDigital" class="flex justify-between">
                                    <span class="text-gray-600">Ongkos Kirim</span>
                                    <span class="font-medium text-red-600">{{ formatPrice(shippingCost) }}</span>
                                </div>
                                <div v-if="isAllDigital" class="flex justify-between">
                                    <span class="text-gray-600">Pengiriman Digital</span>
                                    <span class="font-medium text-red-600">Gratis</span>
                                </div>
                                <div v-if="voucherDiscount > 0" class="flex justify-between">
                                    <span class="text-gray-600">Diskon Voucher</span>
                                    <span class="font-medium text-red-600">-{{ formatPrice(voucherDiscount) }}</span>
                                </div>
                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex justify-between">
                                        <span class="text-lg font-semibold">Total</span>
                                        <span class="text-xl font-bold text-red-600">{{ formatPrice(total) }}</span>
                                    </div>
                                </div>
                            </div>

                            <template v-if="!showMidtransEmbedded">
                                <div class="fixed bottom-[52px] left-0 right-0 bg-white border-t border-gray-200 p-3 lg:static lg:border-none lg:p-0 lg:bg-transparent z-[45] lg:shadow-none">
                                    <div class="flex items-center justify-between lg:hidden mb-2">
                                        <span class="text-gray-500 text-sm font-medium">Total Pembayaran</span>
                                        <span class="text-lg font-bold text-red-600">{{ formatPrice(total) }}</span>
                                    </div>
                                    <button
                                        @click="submitOrder()"
                                        :disabled="isProcessing"
                                        class="w-full bg-red-600 text-white py-2.5 lg:py-4 px-4 rounded-xl font-bold hover:bg-red-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-all transform hover:scale-[1.01] active:scale-[0.98] flex items-center justify-center space-x-2 text-base lg:text-lg border border-red-500"
                                    >
                                        <CheckCircle v-if="!isProcessing" class="w-5 h-5" />
                                        <div v-else class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                        <span>{{ isProcessing ? 'Memproses Pesanan...' : 'Buat Pesanan' }}</span>
                                    </button>
                                </div>
                            </template>
                            <template v-else>
                                <div class="p-2 bg-blue-50 border border-blue-100 rounded-xl mb-4 animate-pulse">
                                    <p class="text-xs text-blue-700 font-bold text-center">Silakan selesaikan pembayaran di bawah ini:</p>
                                </div>
                                <div id="snap-container" class="w-full min-h-[600px] bg-white rounded-3xl border border-gray-100 overflow-hidden">
                                    <!-- Midtrans Snap will be embedded here -->
                                </div>
                                <button 
                                    @click="showMidtransEmbedded = false" 
                                    class="w-full mt-4 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors py-2 border border-gray-200 rounded-lg"
                                >
                                    Ganti Metode Pembayaran
                                </button>
                            </template>
                        </div>
                    </div> <!-- closes lg:col-span-4 -->
                </div> <!-- closes v-else grid -->
            </div> <!-- closes px-4 max-w-7xl -->
        </div> <!-- closes bg-gray-50 -->

    <!-- Address Selector Modal -->
        <div v-if="showAddressSelector" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg max-w-md w-full mx-4 max-h-[80vh] overflow-y-auto">
                <div class="p-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Pilih Alamat</h3>
                        <button
                            @click="showAddressSelector = false"
                            class="text-gray-400 hover:text-gray-600"
                        >
                            <X class="w-6 h-6" />
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <AddressSelector
                        :addresses="props.addresses"
                        :selected-address-id="selectedAddress?.id"
                        @select="selectAddress"
                        @add-new="handleAddNewAddress"
                    />
                </div>
            </div>
        </div>

        <!-- Voucher Selection Modal -->
        <div v-if="showVouchersModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[60] p-4 sm:p-0">
            <div class="bg-white rounded-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
                <div class="p-4 sm:p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <Ticket class="w-5 h-5 text-red-600" />
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Pilih Voucher</h3>
                            <p class="text-sm text-gray-500">Tersedia {{ filteredVouchers.length }} voucher untuk Anda</p>
                        </div>
                    </div>
                    <button @click="showVouchersModal = false" class="text-gray-400 hover:text-gray-600 hover:bg-gray-200 p-2 rounded-full transition-colors">
                        <X class="w-6 h-6" />
                    </button>
                </div>
                
                <div class="px-4 sm:px-6 py-4 bg-white border-b border-gray-100">
                    <div class="relative">
                        <Search class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
                        <input
                            v-model="voucherSearchQuery"
                            type="text"
                            placeholder="Cari kode atau nama voucher..."
                            class="w-full pl-12 pr-12 py-3 bg-gray-50 border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                        />
                        <button
                            v-if="voucherSearchQuery"
                            @click="clearVoucherSearch"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                        >
                            <X class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-4 sm:p-6 bg-gray-50">
                    <div v-if="filteredVouchers.length > 0" class="space-y-4">
                        <div
                            v-for="voucher in filteredVouchers"
                            :key="voucher.id"
                            @click="selectVoucherFromModal(voucher)"
                            class="group relative bg-white border border-gray-200 rounded-2xl p-4 sm:p-5 hover:border-red-500 hover:shadow-md transition-all cursor-pointer overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                        >
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center">
                                    <Percent v-if="voucher.type === 'percentage'" class="w-6 h-6 text-red-600" />
                                    <Banknote v-else-if="voucher.type === 'fixed'" class="w-6 h-6 text-red-600" />
                                    <Truck v-else class="w-6 h-6 text-red-600" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-bold text-gray-900 text-base uppercase group-hover:text-red-700 transition-colors">
                                            {{ voucher.code }}
                                        </span>
                                    </div>
                                    <h3 class="font-medium text-gray-800 text-sm mt-0.5">{{ voucher.name }}</h3>
                                    <p class="text-xs text-gray-500 line-clamp-2 mt-1">{{ voucher.description }}</p>
                                    
                                    <div class="flex items-center mt-2 space-x-3">
                                        <div class="flex items-center text-[11px] text-gray-500 bg-gray-100 px-2 py-1 rounded-md">
                                            <Clock class="w-3 h-3 mr-1" />
                                            Berakhir: {{ new Date(voucher.end_date).toLocaleDateString('id-ID') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:flex-col sm:items-end sm:text-right border-t border-dashed sm:border-0 pt-3 sm:pt-0 border-gray-200">
                                <div class="text-lg sm:text-xl font-black text-red-600 mb-0 sm:mb-2">
                                    {{ getVoucherValue(voucher) }}
                                </div>
                                <button 
                                    class="px-4 py-1.5 bg-red-50 text-red-700 border border-red-200 rounded-lg font-bold text-sm hover:bg-red-600 hover:text-white hover:border-red-600 transition-colors"
                                >
                                    Gunakan
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="bg-white rounded-2xl p-10 text-center border border-gray-100 shadow-sm h-full flex flex-col justify-center items-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-5">
                            <Ticket class="w-10 h-10 text-gray-300" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">
                            {{ voucherSearchQuery ? 'Voucher tidak ditemukan' : 'Belum ada voucher tersedia' }}
                        </h3>
                        <p class="text-sm text-gray-500 max-w-sm mx-auto">
                            {{ voucherSearchQuery ? 'Coba periksa kembali kata kunci pencarian Anda.' : 'Voucher yang memenuhi syarat untuk keranjang Anda akan muncul di sini.' }}
                        </p>
                        <button 
                            v-if="voucherSearchQuery"
                            @click="clearVoucherSearch"
                            class="mt-6 px-6 py-2 border border-gray-200 text-gray-700 font-medium rounded-xl hover:bg-gray-50 transition-all text-sm"
                        >
                            Hapus Pencarian
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </CheckoutLayout>
</template>
