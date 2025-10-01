<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import AddressSelector from '@/components/AddressSelector.vue';
import { useShipping } from '@/composables/useShipping';
import { clearCart } from '@/composables/useCart';
import { ArrowLeft, MapPin, User, CreditCard, Truck, Shield, CheckCircle, ShoppingBag, Wallet, Banknote, Copy, Store } from 'lucide-vue-next';

interface CheckoutItem {
    id: string;
    quantity: number;
    is_digital?: boolean;
    product: {
        id: number;
        name: string;
        price: number;
        image: string;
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
    originCityId?: number;
}

const props = withDefaults(defineProps<Props>(), {
    checkoutItems: () => [],
    activeVouchers: () => [],
    addresses: () => [],
    bankAccounts: () => [],
    originCityId: () => 1 // Default to Jakarta
});

const checkoutItems = ref<CheckoutItem[]>(props.checkoutItems || []);
const isProcessing = ref(false);
const isVoucherValidating = ref(false);

// Check if all products are digital
const isAllDigital = computed(() => {
    return checkoutItems.value.length > 0 && checkoutItems.value.every(item => item.product.is_digital);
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
    selectProvince,
    selectCity,
    selectDistrict,
    selectSubdistrict
} = useShipping();

// Voucher state
const isVoucherValid = ref(false);
const voucherDiscount = ref(0);
const voucherMessage = ref('');
const appliedVoucher = ref<any>(null);

// Address state
const selectedAddress = ref<Address | null>(null);
const showAddressSelector = ref(false);

// Bank account state
const selectedBankAccount = ref<BankAccount | null>(null);
const showBankDropdown = ref(false);

// Shipping state
const shippingMethods = ref<any[]>([]);
const isLoadingShipping = ref(false);
const shippingError = ref('');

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
        const primaryAddress = props.addresses.find(addr => addr.is_primary);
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
        // Calculate total weight (convert from gram to kg)
        const totalWeight = checkoutItems.value.reduce((weight, item) => {
            const itemWeight = (item.product.weight || 0.5) * item.quantity;
            console.log(`Item: ${item.product.name}, Weight: ${item.product.weight || 0.5}, Qty: ${item.quantity}, Total: ${itemWeight}`);
            return weight + itemWeight;
        }, 0);
        
        // Convert weight from gram to kg for store couriers API
        const totalWeightInKg = totalWeight / 1000;
        console.log('Weight conversion: gram -> kg:', totalWeight, '->', totalWeightInKg);
        
        console.log('=== WEIGHT CALCULATION DEBUG ===');
        console.log('Checkout items:', checkoutItems.value);
        console.log('Calculated total weight:', totalWeight);
        console.log('Weight type:', typeof totalWeight);
        console.log('Weight is valid number:', !isNaN(totalWeight) && isFinite(totalWeight));
        console.log('=== WEIGHT CALCULATION DEBUG END ===');
        
        console.log('Calculated total weight:', totalWeight);
        
        // Get origin city from settings
        const originCityId = props.originCityId || 151; // Default to Jakarta
        
        console.log('Shipping calculation params:', {
            originCityId,
            destinationCityId: address.city_id,
            totalWeight,
            address
        });
        
        // Calculate shipping for each courier
        const availableCouriers = ['jne', 'jnt', 'pos', 'tiki'];
        const shippingResults: any[] = [];
        
        console.log('Starting RajaOngkir API calls for couriers:', availableCouriers);
        
        for (const courier of availableCouriers) {
            try {
                console.log(`Calculating shipping for ${courier}...`);
                const result = await calculateShipping(
                    originCityId,
                    address.city_id,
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
                products: checkoutItems.value.map(item => ({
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
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            console.log('CSRF Token found:', !!csrfToken);
            console.log('CSRF Token length:', csrfToken?.length);
            
            const requestBody = {
                weight: totalWeightInKg
            };
            console.log('Request body (kg):', requestBody);
            console.log('Request body JSON:', JSON.stringify(requestBody));
            
            const storeCouriersResponse = await fetch('/api/store-couriers/shipping-methods', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || '',
                },
                body: JSON.stringify(requestBody)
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
    paymentMethod: 'bank_transfer',
    shippingMethod: '',
    voucherCode: '',
    showShippingDropdown: false,
    showPaymentDropdown: false,
});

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
const onSubdistrictChange = () => {
    if (form.value.subdistrict && typeof form.value.subdistrict === 'object') {
        selectSubdistrict(form.value.subdistrict);
    }
};

// Bank account methods
const selectBankAccount = (account: BankAccount) => {
    selectedBankAccount.value = account;
    showBankDropdown.value = false;
};

const toggleBankDropdown = () => {
    showBankDropdown.value = !showBankDropdown.value;
};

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

// Payment method change handler
const onPaymentMethodChange = () => {
    if (form.value.paymentMethod === 'bank_transfer') {
        // Auto-select first active bank account if available
        const activeAccounts = props.bankAccounts.filter(acc => acc.is_active);
        if (activeAccounts.length > 0 && !selectedBankAccount.value) {
            selectedBankAccount.value = activeAccounts[0];
        }
    } else {
        selectedBankAccount.value = null;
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

// Payment methods
const paymentMethods = [
    {
        id: 'bank_transfer',
        name: 'Transfer Bank',
        description: 'Transfer ke rekening bank',
        icon: Banknote
    },
    {
        id: 'e_wallet',
        name: 'E-Wallet',
        description: 'DANA, OVO, GoPay, LinkAja',
        icon: Wallet
    },
    {
        id: 'cod',
        name: 'Bayar di Tempat (COD)',
        description: 'Bayar saat barang diterima',
        icon: CreditCard
    },
    {
        id: 'credit_card',
        name: 'Kartu Kredit/Debit',
        description: 'Visa, Mastercard, JCB',
        icon: CreditCard
    }
];

// Computed properties
const subtotal = computed(() => {
    return checkoutItems.value.reduce((total, item) => {
        return total + (item.product.price * item.quantity);
    }, 0);
});

const shippingCost = computed(() => {
    // For digital products, shipping cost is 0
    if (isAllDigital.value) {
        return 0;
    }
    // Use static shipping methods
    const selectedShipping = shippingMethods.value.find(method => method.id === form.value.shippingMethod);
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
const applyVoucher = async () => {
    if (!form.value.voucherCode.trim()) {
        voucherMessage.value = 'Masukkan kode voucher';
        isVoucherValid.value = false;
        voucherDiscount.value = 0;
        return;
    }

    isVoucherValidating.value = true;
    try {
        const response = await fetch('/checkout/validate-voucher', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            body: JSON.stringify({
                code: form.value.voucherCode,
                subtotal: subtotal.value
            })
        });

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





onMounted(async () => {
    // Add click outside listener
    document.addEventListener('click', (e) => {
        const shippingDropdown = document.querySelector('.shipping-dropdown');
        const paymentDropdown = document.querySelector('.payment-dropdown');
        const bankDropdown = document.querySelector('.bank-dropdown');
        
        if (shippingDropdown && !shippingDropdown.contains(e.target as Node)) {
            form.value.showShippingDropdown = false;
        }
        
        if (paymentDropdown && !paymentDropdown.contains(e.target as Node)) {
            form.value.showPaymentDropdown = false;
        }
        
        if (bankDropdown && !bankDropdown.contains(e.target as Node)) {
            showBankDropdown.value = false;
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
    form.value.name = address.name;
    form.value.phone = address.phone;
    form.value.address = address.address;
    form.value.postalCode = address.postal_code;
    
    // Only load shipping methods if not all products are digital
    if (!isAllDigital.value && address.city_id) {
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
            const provinceObj = provinces.value.find(p => p.id === address.province_id);
            if (provinceObj) {
                form.value.province = provinceObj;
                
                // Load cities for this province
                try {
                    await loadCities(provinceObj.id);
                    
                    // Find city object from loaded cities
                    if (address.city_id && address.city_name) {
                        const cityObj = cities.value.find(c => c.id === address.city_id);
                        if (cityObj) {
                            form.value.city = cityObj;
                            
                            // Load districts for this city
                            try {
                                await loadDistricts(cityObj.id);
                                
                                // Find district object from loaded districts
                                if (address.district_id && address.district_name) {
                                    const districtObj = districts.value.find(d => d.id === address.district_id);
                                    if (districtObj) {
                                        form.value.district = districtObj;
                                        
                                        // Load subdistricts for this district
                                        try {
                                            await loadSubdistricts(districtObj.id);
                                            
                                            // Find subdistrict object from loaded subdistricts
                                            if (address.subdistrict_id && address.subdistrict_name) {
                                                const subdistrictObj = subdistricts.value.find(s => s.id === address.subdistrict_id);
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
    // Validate required fields
    if (!form.value.name || !form.value.phone) {
        alert('Mohon lengkapi data kontak (nama dan telepon)');
        return;
    }

    // For digital products, only require basic contact info
    if (isAllDigital.value) {
        // Only validate basic contact info for digital products
        if (!form.value.name || !form.value.phone) {
            alert('Mohon lengkapi data kontak (nama dan telepon)');
            return;
        }
    } else {
        // For physical products, require full shipping address
        if (!form.value.address) {
            alert('Mohon lengkapi data pengiriman (alamat)');
            return;
        }

        if (!form.value.province) {
            alert('Mohon pilih provinsi');
            return;
        }

        if (!form.value.city) {
            alert('Mohon pilih kota/kabupaten');
            return;
        }
    }

    // Validate bank account selection for bank transfer
    if (form.value.paymentMethod === 'bank_transfer' && !selectedBankAccount.value) {
        alert('Pilih rekening bank terlebih dahulu');
        return;
    }

    isProcessing.value = true;
    try {
        // Calculate total
        const total = checkoutItems.value.reduce((sum, item) => {
            return sum + (item.product.price * item.quantity);
        }, 0) + shippingCost.value - voucherDiscount.value;

        // Generate order number
        const orderNumber = `TKK-${Date.now()}`;

        // Get selected shipping method (only for non-digital products)
        const selectedShipping = !isAllDigital.value ? shippingMethods.value.find(method => method.id === form.value.shippingMethod) : null;

        // Prepare order data
        const orderData = {
            checkoutItems: checkoutItems.value,
            orderNumber: orderNumber,
            total: total,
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
            bankAccount: selectedBankAccount.value
        };

        // Send data to order store endpoint
        router.post('/orders', orderData);
        
        // Clear cart after successful order submission
        clearCart();
        
        // Clear saved form data after successful order submission
        try {
            localStorage.removeItem('checkoutFormData');
            localStorage.removeItem('checkoutItems');
            localStorage.removeItem('checkout_items');
            localStorage.removeItem('selectedVoucher');
        } catch (error) {
            console.error('Error clearing localStorage:', error);
        }
    } catch (error) {
        console.error('Error submitting order:', error);
        alert('Terjadi kesalahan saat memproses pesanan');
    } finally {
        isProcessing.value = false;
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
    // Store checkout items in localStorage for voucher page
    try {
        localStorage.setItem('checkoutItems', JSON.stringify(checkoutItems.value));
        
        // Also store with the old key for backward compatibility
        localStorage.setItem('checkout_items', JSON.stringify(checkoutItems.value));
        
        // Store current form data to preserve user input
        localStorage.setItem('checkoutFormData', JSON.stringify(form.value));
    } catch (error) {
        console.error('Error saving checkout data to localStorage:', error);
        // Continue anyway, the voucher page might still work
    }
    
    router.visit('/checkout/vouchers');
};
</script>

<template>
    <CheckoutLayout>
        <Head title="Checkout - Daeng Digital Printing" />

        <div class="bg-gray-50">
            <!-- Top Promotional Banner -->
            <div class="bg-green-700 px-4 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h1 class="text-white font-bold text-lg">Checkout</h1>
                        <p class="text-white text-sm opacity-90">Lengkapi data pengiriman dan pembayaran</p>
                    </div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center">
                            <span class="text-red-500 font-bold text-lg">💳</span>
                        </div>
                        <!-- Confetti elements -->
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-400 rounded-full"></div>
                        <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-blue-400 rounded-full"></div>
                        <div class="absolute top-0 left-0 w-2 h-2 bg-pink-400 rounded-full"></div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-8">
                <!-- Header -->
                <div class="mb-4">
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
                            class="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors"
                        >
                            Kembali ke Keranjang
                        </button>
                        <button
                            @click="router.visit('/checkout')"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors"
                        >
                            Muat Ulang
                        </button>
                    </div>
                </div>

                <div v-else class="space-y-6">
                    <!-- Order Items -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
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
                                        :src="item.product.image"
                                        :alt="item.product.name"
                                        class="w-16 h-16 object-cover rounded-lg"
                                    />

                                    <!-- Product Info -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm font-medium text-gray-900">
                                            {{ item.product.name }}
                                        </h3>
                                        <p class="text-sm text-green-600 font-semibold">
                                            {{ formatPrice(item.product.price) }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Qty: {{ item.quantity }}
                                        </p>
                                        <!-- Digital Product Info -->
                                        <div v-if="item.product.is_digital" class="mt-1">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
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
                                        <p class="text-sm font-semibold text-green-600">
                                            {{ formatPrice(item.product.price * item.quantity) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div v-if="!isAllDigital" class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2 mb-3">
                                <MapPin class="w-5 h-5 text-green-600" />
                                <h2 class="text-lg font-semibold text-gray-900">Alamat Pengiriman</h2>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span v-if="selectedAddress" class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded-full">
                                    Alamat dipilih
                                </span>
                                <button
                                    v-if="props.addresses.length > 0"
                                    @click="openAddressSelector"
                                    type="button"
                                    class="text-green-600 hover:text-green-700 text-sm font-medium"
                                >
                                    {{ selectedAddress ? 'Ganti Alamat' : 'Pilih Alamat Tersimpan' }}
                                </button>
                            </div>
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
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        placeholder="08xxxxxxxxxx"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Email
                                    </label>
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        placeholder="email@example.com"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Kode Pos
                                    </label>
                                    <input
                                        v-model="form.postalCode"
                                        type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    placeholder="Catatan tambahan untuk pengiriman"
                                ></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information for Digital Products -->
                    <div v-if="isAllDigital" class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2 mb-3">
                                <User class="w-5 h-5 text-green-600" />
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
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        placeholder="08xxxxxxxxxx"
                                    />
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Email
                                    </label>
                                    <input
                                        v-model="form.email"
                                        type="email"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        placeholder="email@example.com"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Shipping Methods from RajaOngkir -->
                    <div v-if="!isAllDigital" class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2">
                                <Truck class="w-5 h-5 text-green-600" />
                                <h2 class="text-lg font-semibold text-gray-900">Metode Pengiriman</h2>
                                <div v-if="isLoadingShipping" class="ml-2">
                                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-green-600"></div>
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
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600 mx-auto mb-2"></div>
                                <p class="text-sm text-gray-600">Memuat opsi pengiriman...</p>
                            </div>

                            <!-- Shipping Methods -->
                            <div v-else-if="shippingMethods.length > 0" class="relative shipping-dropdown">
                                <button
                                    @click="form.showShippingDropdown = !form.showShippingDropdown"
                                    class="w-full flex items-center justify-between p-3 border border-gray-300 rounded-lg bg-white hover:border-green-500 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors"
                                >
                                    <div class="flex items-center space-x-3">
                                        <component 
                                            :is="shippingMethods.find(m => m.id === form.shippingMethod)?.icon || Truck" 
                                            class="w-5 h-5 text-gray-600" 
                                        />
                                        <div class="text-left">
                                            <p class="font-medium text-gray-900">
                                                {{ shippingMethods.find(m => m.id === form.shippingMethod)?.name || 'Pilih metode pengiriman' }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                {{ shippingMethods.find(m => m.id === form.shippingMethod)?.description || '' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="font-semibold text-green-600">
                                            {{ formatPrice(shippingMethods.find(m => m.id === form.shippingMethod)?.price || 0) }}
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
                                        :class="{ 'bg-green-50': form.shippingMethod === method.id }"
                                    >
                                        <div class="flex items-center space-x-3">
                                            <component :is="method.icon || Truck" class="w-5 h-5 text-gray-600" />
                                            <div>
                                                <p class="font-medium text-gray-900">{{ method.name }}</p>
                                                <p class="text-sm text-gray-600">{{ method.description }}</p>
                                                <p v-if="method.note" class="text-xs text-gray-500">{{ method.note }}</p>
                                            </div>
                                        </div>
                                        <span class="font-semibold text-green-600">{{ formatPrice(method.price) }}</span>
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

                    <!-- Payment Method -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2">
                                <CreditCard class="w-5 h-5 text-green-600" />
                                <h2 class="text-lg font-semibold text-gray-900">Metode Pembayaran</h2>
                            </div>
                        </div>

                        <div class="p-4">
                            <div class="relative payment-dropdown">
                                <button
                                    @click="form.showPaymentDropdown = !form.showPaymentDropdown"
                                    class="w-full flex items-center justify-between p-3 border border-gray-300 rounded-lg bg-white hover:border-green-500 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors"
                                >
                                    <div class="flex items-center space-x-3">
                                        <component :is="paymentMethods.find(m => m.id === form.paymentMethod)?.icon || CreditCard" class="w-5 h-5 text-gray-600" />
                                        <div class="text-left">
                                            <p class="font-medium text-gray-900">
                                                {{ paymentMethods.find(m => m.id === form.paymentMethod)?.name || 'Pilih metode pembayaran' }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                {{ paymentMethods.find(m => m.id === form.paymentMethod)?.description || '' }}
                                            </p>
                                        </div>
                                    </div>
                                    <svg
                                        class="w-4 h-4 text-gray-500 transition-transform"
                                        :class="{ 'rotate-180': form.showPaymentDropdown }"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div
                                    v-if="form.showPaymentDropdown"
                                    class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto"
                                >
                                    <div
                                        v-for="method in paymentMethods"
                                        :key="method.id"
                                        @click="form.paymentMethod = method.id; form.showPaymentDropdown = false; onPaymentMethodChange()"
                                        class="flex items-center justify-between p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                                        :class="{ 'bg-green-50': form.paymentMethod === method.id }"
                                    >
                                        <div class="flex items-center space-x-3">
                                            <component :is="method.icon" class="w-5 h-5 text-gray-600" />
                                            <div>
                                                <p class="font-medium text-gray-900">{{ method.name }}</p>
                                                <p class="text-sm text-gray-600">{{ method.description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Account Selection (only show when bank transfer is selected) -->
                    <div v-if="form.paymentMethod === 'bank_transfer' && props.bankAccounts.length > 0" class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-4 py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-2">
                                <Banknote class="w-5 h-5 text-green-600" />
                                <h2 class="text-lg font-semibold text-gray-900">Pilih Rekening Bank</h2>
                            </div>
                        </div>

                        <div class="p-4">
                            <!-- Bank Account Dropdown -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Rekening Bank</label>
                                <div class="relative bank-dropdown">
                                    <button
                                        @click="toggleBankDropdown"
                                        class="w-full flex items-center justify-between p-3 border border-gray-300 rounded-lg bg-white hover:border-green-500 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors"
                                    >
                                        <div class="flex items-center space-x-3">
                                            <Banknote class="w-5 h-5 text-gray-600" />
                                            <div class="text-left">
                                                <p class="font-medium text-gray-900">
                                                    {{ selectedBankAccount ? selectedBankAccount.bank_name : 'Pilih rekening bank' }}
                                                </p>
                                                <p v-if="selectedBankAccount" class="text-sm text-gray-600">
                                                    {{ selectedBankAccount.account_name }}
                                                </p>
                                            </div>
                                        </div>
                                        <svg
                                            class="w-4 h-4 text-gray-500 transition-transform"
                                            :class="{ 'rotate-180': showBankDropdown }"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div
                                        v-if="showBankDropdown"
                                        class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto"
                                    >
                                        <div
                                            v-for="account in props.bankAccounts.filter(acc => acc.is_active)"
                                            :key="account.id"
                                            @click="selectBankAccount(account)"
                                            class="flex items-center justify-between p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                                            :class="{ 'bg-green-50': selectedBankAccount?.id === account.id }"
                                        >
                                            <div class="flex items-center space-x-3">
                                                <Banknote class="w-5 h-5 text-gray-600" />
                                                <div>
                                                    <p class="font-medium text-gray-900">{{ account.bank_name }}</p>
                                                    <p class="text-sm text-gray-600">{{ account.account_name }}</p>
                                                    <p class="text-xs text-gray-500">{{ account.account_number }}</p>
                                                </div>
                                            </div>
                                            <div
                                                v-if="selectedBankAccount?.id === account.id"
                                                class="w-4 h-4 bg-green-500 rounded-full flex items-center justify-center"
                                            >
                                                <svg class="w-2 h-2 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Selected Bank Account Details -->
                            <div v-if="selectedBankAccount" class="border border-gray-200 rounded-lg p-3 mb-3">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                            <Banknote class="w-4 h-4 text-gray-600" />
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ selectedBankAccount.bank_name }}</span>
                                    </div>
                                    <button
                                        @click="copyAccountNumber(selectedBankAccount.account_number)"
                                        class="text-green-600 hover:text-green-700 text-xs font-medium"
                                    >
                                        <Copy class="w-3 h-3 inline mr-1" />
                                        Salin
                                    </button>
                                </div>
                                
                                <div class="space-y-1">
                                    <div class="flex justify-between">
                                        <span class="text-xs text-gray-600">No. Rekening</span>
                                        <span class="text-xs font-medium">{{ selectedBankAccount.account_number }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-xs text-gray-600">Atas Nama</span>
                                        <span class="text-xs font-medium">{{ selectedBankAccount.account_name }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Voucher Diskon -->
                    <div class="bg-white rounded-lg border p-6 mb-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-medium text-gray-900">Voucher Diskon</h3>
                            </div>
                            <button
                                @click="goToVouchers"
                                class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2"
                            >
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Pilih Voucher
                            </button>
                        </div>

                        <!-- Applied Voucher -->
                        <div v-if="appliedVoucher" class="mt-4">
                            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-green-800">{{ appliedVoucher.name }}</div>
                                            <div class="text-sm text-green-600">{{ appliedVoucher.code }}</div>
                                            <div class="text-sm font-medium text-green-700">
                                                Diskon: {{ formatPrice(voucherDiscount) }}
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        @click="removeVoucher"
                                        class="text-green-600 hover:text-green-800 text-sm font-medium px-3 py-1 rounded-lg hover:bg-green-100 transition-colors"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal ({{ checkoutItems.length }} item)</span>
                                <span class="font-medium">{{ formatPrice(subtotal) }}</span>
                            </div>
                            <div v-if="!isAllDigital" class="flex justify-between">
                                <span class="text-gray-600">Ongkos Kirim</span>
                                <span class="font-medium text-green-600">{{ formatPrice(shippingCost) }}</span>
                            </div>
                            <div v-if="isAllDigital" class="flex justify-between">
                                <span class="text-gray-600">Pengiriman Digital</span>
                                <span class="font-medium text-green-600">Gratis</span>
                            </div>
                            <div v-if="voucherDiscount > 0" class="flex justify-between">
                                <span class="text-gray-600">Diskon Voucher</span>
                                <span class="font-medium text-red-600">-{{ formatPrice(voucherDiscount) }}</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between">
                                    <span class="text-lg font-semibold">Total</span>
                                    <span class="text-lg font-bold text-green-600">{{ formatPrice(total) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Security Info -->
                        <div class="bg-blue-50 rounded-lg p-4 mb-4">
                            <div class="flex items-center space-x-3 mb-2">
                                <Shield class="w-5 h-5 text-blue-600" />
                                <span class="font-medium text-gray-900">Pembayaran Aman</span>
                            </div>
                            <p class="text-sm text-gray-600">Transaksi dilindungi dengan enkripsi SSL</p>
                        </div>

                        <!-- Submit Button -->
                        <button
                            @click="submitOrder"
                            :disabled="isProcessing"
                            class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors flex items-center justify-center space-x-2"
                        >
                            <CheckCircle v-if="!isProcessing" class="w-5 h-5" />
                            <div v-else class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                            <span>{{ isProcessing ? 'Memproses Pesanan...' : 'Buat Pesanan' }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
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
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <AddressSelector
                        :addresses="props.addresses"
                        :selected-address-id="selectedAddress?.id"
                        @select="selectAddress"
                        @add-new="showAddressSelector = false"
                    />
                </div>
            </div>
        </div>
    </CheckoutLayout>
</template> 
