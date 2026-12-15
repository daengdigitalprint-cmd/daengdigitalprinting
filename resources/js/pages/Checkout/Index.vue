<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import AddressSelector from '@/components/AddressSelector.vue';
import { useShipping } from '@/composables/useShipping';
import { useCart } from '@/composables/useCart';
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
        /** null untuk produk digital */
        stock: number | null;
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
    itemNotices?: string[];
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
    itemNotices: () => [],
});

// Tamu = server bilang tamu ATAU tidak ada user login di props bersama. Prop
// isGuest saja tidak cukup: bila hilang (default false), data tamu tidak
// terkirim dan server menolak pesanan ("guest name field is required").
const page = usePage();
// Setelah pesanan dibuat, server hanya menghapus produk yang dipesan; muat
// ulang keranjang agar badge tetap menghitung produk yang tidak dipilih.
const { loadCart } = useCart();
const refreshCartAfterOrder = () => {
    loadCart().catch(() => { /* badge dimuat ulang di halaman berikutnya */ });
};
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
    };
    script.onerror = () => {
        midtransError.value = 'Gagal memuat Midtrans. Silakan refresh halaman.';
        console.error('Failed to load Midtrans Snap.js');
    };
    document.head.appendChild(script);
};

// Pesan perubahan item (dikeluarkan / jumlah disesuaikan) dari server
const itemNotices = ref<string[]>([...(props.itemNotices || [])]);

/**
 * Item yang tersimpan di browser (dari keranjang / halaman voucher) hanya
 * berisi pilihan pembeli. Harga, stok, dan berat selalu diambil ulang dari
 * server supaya yang tampil sama dengan yang ditagih.
 */
const refreshCheckoutItems = async (saved: any[]) => {
    const csrfInfo = await getCSRFTokenInfo();
    const headers: Record<string, string> = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        [csrfInfo.header]: csrfInfo.value,
    };
    const guestSession = document.cookie.match(/(?:^|;\s*)guest_session_id=([A-Za-z0-9]{16,64})(?:;|$)/)?.[1];
    if (guestSession) headers['X-Session-Id'] = guestSession;

    const response = await fetch('/checkout/items', {
        method: 'POST',
        headers,
        credentials: 'same-origin',
        body: JSON.stringify({
            items: saved.map((item: any) => ({ id: item.id, product_id: item.product?.id, quantity: item.quantity })),
        }),
    });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    return response.json() as Promise<{ items: CheckoutItem[]; notices: string[] }>;
};

const saveCheckoutSelection = () => {
    try {
        localStorage.setItem('checkoutItems', JSON.stringify(checkoutItems.value));
    } catch {
        // penyimpanan penuh / diblokir: abaikan
    }
};

onMounted(async () => {
    if (checkoutItems.value.length === 0) {
        let saved: any[] = [];
        try {
            saved = JSON.parse(localStorage.getItem('checkoutItems') || '[]');
        } catch {
            saved = [];
        }

        if (Array.isArray(saved) && saved.length > 0) {
            try {
                const fresh = await refreshCheckoutItems(saved);
                checkoutItems.value = fresh.items;
                itemNotices.value = fresh.notices;
            } catch (error) {
                console.error('Error refreshing checkout items:', error);
                alertError('Gagal Memuat Pesanan', 'Data produk tidak bisa dimuat. Silakan kembali ke keranjang dan coba lagi.');
            }
        }
    }

    // Tidak ada item yang bisa dipesan: kembali ke keranjang
    if (checkoutItems.value.length === 0) {
        if (itemNotices.value.length) {
            await alertError('Tidak Ada Produk', itemNotices.value.join(' '));
        }
        router.visit('/cart');
        return;
    }

    // Simpan pilihan terbaru (dipakai halaman voucher)
    saveCheckoutSelection();
    
    // Load Midtrans Snap.js
    loadMidtransSnap();
    
    // Load shipping provider info first
    try {
        await getShippingProvider();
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
            // selectAddress juga menghitung ongkir
            await selectAddress(primaryAddress);
        }
    }
    
    // Fallback: just set the basic address data without RajaOngkir mapping
    if (!selectedAddress.value && props.addresses && props.addresses.length > 0) {
        selectedAddress.value = props.addresses[0];
        if (props.addresses[0].city_id) {
            // selectAddress juga menghitung ongkir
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

// Berat default (gram) untuk produk tanpa berat; sama dengan
// OrderController::DEFAULT_WEIGHT_GRAMS di server.
const DEFAULT_WEIGHT_GRAMS = 500;

const totalWeightGrams = computed(() => checkoutItems.value.reduce((weight: number, item: CheckoutItem) => {
    if (item.product.is_digital) return weight;
    return weight + (Number(item.product.weight) || DEFAULT_WEIGHT_GRAMS) * item.quantity;
}, 0));

const NO_SHIPPING_MESSAGE = 'Ongkir belum bisa dihitung untuk alamat ini. Silakan coba lagi beberapa saat lagi atau hubungi kami lewat WhatsApp.';

// Tarif kurir toko (dihitung server, diberi quote_id). Hasilnya hanya
// bergantung pada berat, jadi diingat sebentar (quote_id berlaku 6 jam)
// alih-alih diambil ulang setiap kali ongkir dihitung.
const STORE_COURIER_CACHE_MS = 30 * 60 * 1000;
const storeCourierCache = new Map<number, { at: number; methods: any[] }>();
const fetchStoreCourierMethods = async (weightKg: number): Promise<any[]> => {
    const cached = storeCourierCache.get(weightKg);
    if (cached && Date.now() - cached.at < STORE_COURIER_CACHE_MS) return cached.methods;
    try {
        const csrfInfo = await getCSRFTokenInfo();
        const response = await fetch('/api/store-couriers/shipping-methods', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                [csrfInfo.header]: csrfInfo.value,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ weight: weightKg }),
            credentials: 'same-origin'
        });
        if (!response.ok) return [];
        const data = await response.json();
        if (!data.success) return [];
        const methods = (Array.isArray(data.methods) ? data.methods : []).map((method: any) => ({ ...method, icon: Store }));
        storeCourierCache.set(weightKg, { at: Date.now(), methods });
        return methods;
    } catch (error) {
        console.error('Error loading store couriers:', error);
        return [];
    }
};

// Setiap panggilan diberi nomor urut; hasil panggilan yang sudah usang
// (alamat diganti lagi sebelum selesai) diabaikan agar tidak menimpa hasil terbaru.
let shippingRequestSeq = 0;

// Load shipping methods based on selected address
const loadShippingMethods = async (address: Address) => {
    const seq = ++shippingRequestSeq;
    const isCurrent = () => seq === shippingRequestSeq;

    // Produk digital tidak butuh ongkir
    if (isAllDigital.value) {
        shippingMethods.value = [];
        isLoadingShipping.value = false;
        shippingError.value = '';
        return;
    }

    isLoadingShipping.value = true;
    shippingError.value = '';

    try {
        const weightGrams = totalWeightGrams.value;
        const weightKg = weightGrams / 1000;
        const results: any[] = [];

        if (shippingProvider.value === 'api_co_id') {
            if (!configOriginVillageCode.value) {
                shippingMethods.value = [];
                shippingError.value = 'Alamat asal pengiriman toko belum diatur. Silakan hubungi kami lewat WhatsApp.';
                return;
            }
            if (!selectedDestinationVillage.value?.code) {
                shippingMethods.value = [];
                shippingError.value = 'Pilih kelurahan/desa untuk menghitung ongkir.';
                return;
            }

            const result = await calculateShippingApiCoId(
                configOriginVillageCode.value,
                selectedDestinationVillage.value.code,
                Math.max(0.1, weightKg)
            );
            if (!isCurrent()) return;

            if (result.success && result.costs) {
                result.costs.forEach((cost: any) => {
                    // "1 - 2 days" -> "1 - 2 hari"
                    const eta = String(cost.estimation || cost.etd || '').replace(/\bdays?\b/gi, 'hari').trim();
                    results.push({
                        id: `apicoid_${(cost.courier_code || cost.service || '').toLowerCase().replace(/\s+/g, '_')}`,
                        quote_id: cost.quote_id,
                        name: cost.courier_name || cost.description,
                        description: eta,
                        price: cost.cost || cost.price,
                        courier: (cost.courier_code || '').toLowerCase(),
                        service: cost.courier_code || cost.service,
                        etd: eta,
                        note: '',
                        icon: Truck,
                    });
                });
            }
        } else {
            if (!address || !address.city_id) {
                shippingMethods.value = [];
                shippingError.value = 'Pilih kota/kabupaten dan kecamatan untuk menghitung ongkir.';
                return;
            }

            const originCityId = props.originCityId ?? 6742;
            const destinationId = address.subdistrict_id || address.district_id || address.city_id;
            const couriers = ['jne', 'jnt', 'pos', 'tiki'];

            // Semua kurir dihitung bersamaan (sebelumnya satu per satu, dan
            // diulang sekali lagi bila gagal)
            const responses = await Promise.all(couriers.map(courier =>
                calculateShipping(originCityId, destinationId, weightGrams, courier).catch(() => null)
            ));
            if (!isCurrent()) return;

            responses.forEach((result: any, index: number) => {
                if (!result?.success || !result.costs) return;
                result.costs.forEach((cost: any) => {
                    results.push({
                        id: `${couriers[index]}_${String(cost.service).toLowerCase().replace(/\s+/g, '_')}`,
                        quote_id: cost.quote_id,
                        name: `${result.courier} ${cost.service}`,
                        description: cost.etd ? `${cost.etd} hari kerja` : '',
                        price: cost.cost,
                        courier: couriers[index],
                        service: cost.service,
                        etd: cost.etd,
                        note: cost.note,
                        icon: Truck,
                    });
                });
            });
        }

        const storeMethods = await fetchStoreCourierMethods(weightKg);
        if (!isCurrent()) return;

        // Hanya tarif yang dihitung server (punya quote_id) yang bisa dipakai
        const available = [...storeMethods, ...results].filter(method => method.quote_id);
        shippingMethods.value = available;

        if (available.length === 0) {
            shippingError.value = NO_SHIPPING_MESSAGE;
        }

        // Pertahankan pilihan pembeli bila masih tersedia, selain itu pilih yang pertama
        if (!available.some(method => method.id === form.value.shippingMethod)) {
            form.value.shippingMethod = available[0]?.id || '';
        }
    } catch (error) {
        console.error('Error loading shipping methods:', error);
        if (isCurrent()) {
            shippingError.value = NO_SHIPPING_MESSAGE;
            shippingMethods.value = [];
        }
    } finally {
        if (isCurrent()) {
            isLoadingShipping.value = false;
        }
    }
};

// Load saved form data
const loadFormData = () => {
    // sessionStorage: data diri tidak tertinggal di perangkat setelah tab ditutup
    localStorage.removeItem('checkoutFormData');
    const savedFormData = sessionStorage.getItem('checkoutFormData');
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
            // Transfer manual hanya bila toko punya rekening yang bisa dipilih
            form.value.paymentMethod = parsedData.paymentMethod === 'bank_transfer' && props.bankAccounts.length > 0 ? 'bank_transfer' : 'midtrans';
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
    { id: 'bca', name: 'BCA', logo: '/logo/bca.png', type: 'bca_va' },
    { id: 'mandiri', name: 'Mandiri', logo: '/logo/mandiri.png', type: 'echannel' },
    { id: 'bni', name: 'BNI', logo: '/logo/BNI.png', type: 'bni_va' },
    { id: 'bri', name: 'BRI', logo: '/logo/BRI.png', type: 'bri_va' },
    { id: 'qris', name: 'QRIS', logo: '/logo/qris.png', type: 'qris' },
];

const getBankLogo = (bankName: string) => {
    const name = bankName.toLowerCase();
    if (name.includes('bca')) return '/logo/bca.png';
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
                // Ongkir dihitung ulang oleh watcher alamat di bawah
                selectedDestinationVillage.value = {
                    code: villageCode,
                    name: form.value.subdistrict.name
                };
            }
        }
    }
};

// Bank account methods
const copiedAccount = ref<string | null>(null);
let copiedTimer: ReturnType<typeof setTimeout> | undefined;
const markCopied = (accountNumber: string) => {
    copiedAccount.value = accountNumber;
    clearTimeout(copiedTimer);
    copiedTimer = setTimeout(() => { copiedAccount.value = null; }, 2000);
};
const copyAccountNumber = async (accountNumber: string) => {
    try {
        await navigator.clipboard.writeText(accountNumber);
        markCopied(accountNumber);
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
            markCopied(accountNumber);
        } catch (fallbackError) {
            console.error('Fallback copy also failed:', fallbackError);
            alertError('Gagal Menyalin', 'Salin nomor rekening secara manual.');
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
        sessionStorage.setItem('checkoutFormData', JSON.stringify(formData));
    } catch (error) {
        console.error('Error saving form data:', error);
    }
};

// Watch for form changes and auto-save
watch(form, saveFormData, { deep: true });

// Hitung ulang ongkir saat alamat berubah. Sebelumnya ada tiga watcher
// (kota, kecamatan, kelurahan) yang masing-masing memanggil API ongkir, dan
// watcher kelurahan mengirim alamat tanpa city_id sehingga pilihan kurir bisa
// terhapus. Sekarang satu watcher dengan jeda singkat dan alamat lengkap.
let shippingReloadTimer: ReturnType<typeof setTimeout> | undefined;
// Saat alamat tersimpan sedang diisikan ke form, ongkir sudah dihitung oleh
// selectAddress; watcher tidak perlu menghitung ulang setiap wilayah terisi
// (sebelumnya ongkir dihitung 4 kali per pilihan alamat).
let savedAddressFills = 0;
let addressFillSeq = 0;

const objectId = (value: any) => (value && typeof value === 'object' ? value.id : null);

// Alamat tujuan dari isian form saat ini (untuk menghitung ongkir)
const shippingAddressFromForm = () => ({
    city_id: objectId(form.value.city) ?? selectedAddress.value?.city_id,
    district_id: objectId(form.value.district) ?? selectedAddress.value?.district_id,
    subdistrict_id: objectId(form.value.subdistrict) ?? selectedAddress.value?.subdistrict_id,
    province_id: objectId(form.value.province) ?? selectedAddress.value?.province_id,
} as any);

watch(
    () => JSON.stringify([
        objectId(form.value.city),
        objectId(form.value.district),
        objectId(form.value.subdistrict),
        selectedDestinationVillage.value?.code ?? null,
    ]),
    (current, previous) => {
        if (current === previous || savedAddressFills > 0 || isAllDigital.value || !objectId(form.value.city)) return;
        clearTimeout(shippingReloadTimer);
        shippingReloadTimer = setTimeout(() => loadShippingMethods(shippingAddressFromForm()), 300);
    }
);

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

const totalQuantity = computed(() => checkoutItems.value.reduce((sum: number, item: CheckoutItem) => sum + item.quantity, 0));

const hasShippingSelected = computed(() => shippingMethods.value.some((method: any) => method.id === form.value.shippingMethod));

// api.co.id menghitung ongkir per desa/kelurahan, jadi kelurahan wajib dipilih
const isVillageRequired = computed(() => shippingProvider.value === 'api_co_id');

const handleOutsideClick = (e: MouseEvent) => {
    const shippingDropdown = document.querySelector('.shipping-dropdown');
    const paymentDropdown = document.querySelector('.payment-dropdown');

    if (shippingDropdown && !shippingDropdown.contains(e.target as Node)) {
        form.value.showShippingDropdown = false;
    }

    if (paymentDropdown && !paymentDropdown.contains(e.target as Node)) {
        form.value.showPaymentDropdown = false;
    }
};

onUnmounted(() => {
    document.removeEventListener('click', handleOutsideClick);
    clearTimeout(shippingReloadTimer);
});

const total = computed(() => {
    return Math.max(0, subtotal.value + shippingCost.value - voucherDiscount.value);
});

// Voucher gratis ongkir: potongan mengikuti ongkir yang sedang dipilih
// (sebelumnya terkunci pada ongkir saat voucher dipasang)
watch(shippingCost, (cost) => {
    if (isVoucherValid.value && appliedVoucher.value?.type === 'shipping') {
        voucherDiscount.value = cost;
    }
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
const applyVoucher = async (isRetry: boolean = false): Promise<boolean> => {
    if (!form.value.voucherCode.trim()) {
        voucherMessage.value = 'Masukkan kode voucher';
        isVoucherValid.value = false;
        voucherDiscount.value = 0;
        return false;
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
                subtotal: subtotal.value,
                all_digital: isAllDigital.value,
            }),
            credentials: 'same-origin'
        });

        if (response.status === 419 && !isRetry) {
            await fetch('/cart/count', { credentials: 'same-origin' });
            return await applyVoucher(true);
        }

        const data = await response.json().catch(() => ({}));
        if (!response.ok && !data.message) {
            data.message = response.status === 422 ? 'Kode voucher tidak valid.' : 'Voucher belum bisa diperiksa. Coba lagi.';
        }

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
            return true;
        } else {
            voucherMessage.value = data.message || 'Voucher tidak bisa dipakai.';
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
    return false;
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

// Voucher yang belum memenuhi minimal belanja tetap tampil (redup) beserta
// kekurangannya. Gratis ongkir disembunyikan bila semua produk digital.
const filteredVouchers = computed(() => {
    let vouchers = props.activeVouchers.filter(voucher =>
        voucher.status === 'active' &&
        voucher.used_count < voucher.usage_limit &&
        !(isAllDigital.value && voucher.type === 'shipping')
    );

    if (voucherSearchQuery.value) {
        const query = voucherSearchQuery.value.toLowerCase();
        vouchers = vouchers.filter(voucher =>
            (voucher.code || '').toLowerCase().includes(query) ||
            (voucher.name || '').toLowerCase().includes(query) ||
            (voucher.description || '').toLowerCase().includes(query)
        );
    }

    // Yang bisa dipakai lebih dulu
    return [...vouchers].sort((a, b) => Number(voucherShortfall(a) > 0) - Number(voucherShortfall(b) > 0));
});

const voucherShortfall = (voucher: any) => Math.max(0, (voucher.min_purchase || 0) - subtotal.value);
const usableVoucherCount = computed(() => filteredVouchers.value.filter(v => voucherShortfall(v) === 0).length);

const voucherTerms = (voucher: any) => {
    const parts = [voucher.min_purchase > 0 ? `Min. belanja ${formatPrice(voucher.min_purchase)}` : 'Tanpa minimal belanja'];
    if (voucher.type === 'percentage' && voucher.max_discount) parts.push(`maks. potongan ${formatPrice(voucher.max_discount)}`);
    return parts.join(' · ');
};

const formatVoucherDate = (date: string) => {
    // Tanggal 'YYYY-MM-DD' dibaca sebagai tanggal lokal (bukan UTC)
    const [y, m, d] = String(date).split('-').map(Number);
    if (!y || !m || !d) return date;
    return new Date(y, m - 1, d).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
};

// ----- Jendela pilih voucher -----
const voucherCodeInput = ref('');
const voucherModalError = ref('');
const voucherCodeInputEl = ref<HTMLInputElement | null>(null);
let voucherModalOpener: HTMLElement | null = null;

const closeVouchersModal = () => {
    showVouchersModal.value = false;
    voucherModalError.value = '';
    nextTick(() => voucherModalOpener?.focus());
};

const applyCodeFromModal = async () => {
    const code = voucherCodeInput.value.trim().toUpperCase();
    if (!code) return;
    form.value.voucherCode = code;
    voucherModalError.value = '';
    if (await applyVoucher()) {
        voucherCodeInput.value = '';
        closeVouchersModal();
    } else {
        voucherModalError.value = voucherMessage.value || 'Voucher tidak bisa dipakai.';
    }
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

const selectVoucherFromModal = async (voucher: any) => {
    if (voucherShortfall(voucher) > 0 || isVoucherValidating.value) return;
    form.value.voucherCode = voucher.code;
    voucherModalError.value = '';
    if (await applyVoucher()) {
        closeVouchersModal();
    } else {
        // Tetap di jendela agar pembeli tahu alasannya
        voucherModalError.value = voucherMessage.value || 'Voucher tidak bisa dipakai.';
    }
};





onMounted(async () => {
    // Add click outside listener (dilepas di onUnmounted)
    document.addEventListener('click', handleOutsideClick);
    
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
});

const selectAddress = async (address: Address) => {
    selectedAddress.value = address;
    showManualAddressForm.value = false;
    form.value.name = address.name;
    form.value.phone = address.phone;
    form.value.address = address.address;
    form.value.postalCode = address.postal_code;

    clearTimeout(shippingReloadTimer);
    // Pilihan alamat yang lebih baru membatalkan pengisian wilayah yang lama
    const fillSeq = ++addressFillSeq;
    savedAddressFills++;
    try {
        let shippingTask: Promise<void> = Promise.resolve();
        // Only load shipping methods if not all products are digital
        if (!isAllDigital.value) {
            // Alamat yang dibuat lewat modal api.co.id menyimpan kode kelurahan
            // (10 digit) di subdistrict_id: pakai langsung tanpa mencari ulang.
            const savedVillageCode = address.subdistrict_id ? String(address.subdistrict_id) : '';
            if (shippingProvider.value === 'api_co_id' && /^\d{10}$/.test(savedVillageCode)) {
                selectedDestinationVillage.value = { code: savedVillageCode, name: address.subdistrict_name || '' };
                villageSearchQuery.value = address.subdistrict_name || '';
                villageSearchResults.value = [];
                showVillageDropdown.value = false;
            } else if (shippingProvider.value === 'api_co_id' && address.subdistrict_name) {
                // Alamat lama: cari kelurahan berdasarkan nama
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
                        }
                    }
                } catch (err) {
                    console.error('Error auto-searching village:', err);
                } finally {
                    isSearchingVillages.value = false;
                }
            }
            // Ongkir langsung dihitung sekali; dropdown wilayah dimuat bersamaan
            shippingTask = loadShippingMethods(address);
        }

        // Isi wilayah sebagai teks dulu (cadangan), lalu cocokkan dengan daftar
        form.value.province = address.province_name || '';
        form.value.city = address.city_name || '';
        form.value.district = address.district_name || '';
        form.value.subdistrict = address.subdistrict_name || '';

        await Promise.all([shippingTask, fillRegionFromAddress(address, () => fillSeq === addressFillSeq)]);
    } finally {
        // Biarkan watcher wilayah memproses perubahan di atas (dan mengabaikannya)
        await nextTick();
        savedAddressFills--;
    }
};

// Daftar kota, kecamatan dan kelurahan dimuat bersamaan (kodenya sudah ada di
// alamat tersimpan), bukan berurutan satu per satu.
const fillRegionFromAddress = async (address: Address, isCurrent: () => boolean = () => true) => {
    if (!address.province_id || !address.province_name) return;
    const provinceObj = provinces.value.find((p: any) => String(p.id) === String(address.province_id));
    if (!provinceObj || !isCurrent()) return;
    form.value.province = provinceObj;

    const hasCity = !!(address.city_id && address.city_name);
    const hasDistrict = hasCity && !!(address.district_id && address.district_name);
    const hasSubdistrict = hasDistrict && !!(address.subdistrict_id && address.subdistrict_name);
    try {
        await Promise.all([
            hasCity ? loadCities(provinceObj.id) : null,
            hasDistrict ? loadDistricts(address.city_id!) : null,
            hasSubdistrict ? loadSubdistricts(address.district_id!) : null,
        ]);
    } catch (error) {
        console.error('Error loading regions for saved address:', error);
    }
    if (!isCurrent()) return;

    const cityObj = hasCity ? cities.value.find((c: any) => String(c.id) === String(address.city_id)) : null;
    if (!cityObj) return;
    form.value.city = cityObj;
    const districtObj = hasDistrict ? districts.value.find((d: any) => String(d.id) === String(address.district_id)) : null;
    if (!districtObj) return;
    form.value.district = districtObj;
    const subdistrictObj = hasSubdistrict ? subdistricts.value.find((sd: any) => String(sd.id) === String(address.subdistrict_id)) : null;
    if (subdistrictObj) form.value.subdistrict = subdistrictObj;
};

// Alamat tersimpan tanpa kelurahan/kecamatan: buka form wilayah
const completeAddress = async () => {
    showManualAddressForm.value = true;
    await nextTick();
    document.getElementById('checkout-province')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
};

const openAddressSelector = () => {
    showAddressSelector.value = true;
};

const submitOrder = async () => {
    fieldErrors.value = {};
    const errors: Record<string, string> = {};
    const phonePattern = /^\+?[0-9][0-9 \-]{7,18}$/;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!form.value.name.trim()) errors.name = 'Nama lengkap wajib diisi.';
    if (!form.value.phone.trim()) errors.phone = 'Nomor telepon wajib diisi.';
    else if (!phonePattern.test(form.value.phone.trim())) errors.phone = 'Nomor telepon tidak valid, contoh 081234567890.';
    if (isGuest.value && !form.value.email.trim()) errors.email = 'Email wajib diisi untuk pelacakan pesanan.';
    else if (form.value.email.trim() && !emailPattern.test(form.value.email.trim())) errors.email = 'Format email tidak valid.';

    if (!isAllDigital.value) {
        if (!form.value.address.trim()) errors.address = 'Alamat lengkap wajib diisi.';
        if (!form.value.province) errors.province = 'Pilih provinsi.';
        else if (!form.value.city) errors.city = 'Pilih kota/kabupaten.';
    }

    if (Object.keys(errors).length) {
        showFieldErrors(errors);
        return;
    }

    if (!isAllDigital.value) {
        if (isLoadingShipping.value) {
            alertError('Metode Pengiriman', 'Ongkos kirim sedang dihitung, tunggu sebentar.');
            return;
        }

        const chosenShipping = shippingMethods.value.find((method: any) => method.id === form.value.shippingMethod);
        if (!chosenShipping?.quote_id) {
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
        const regionName = (value: any) => (value && typeof value === 'object' ? value.name : value) || '';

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
                province: !isAllDigital.value ? regionName(form.value.province) : 'Produk Digital',
                city: !isAllDigital.value ? regionName(form.value.city) : 'Produk Digital',
                // Kecamatan & kelurahan ikut disimpan (sebelumnya hilang)
                district: !isAllDigital.value ? regionName(form.value.district) : '',
                subdistrict: !isAllDigital.value ? (regionName(form.value.subdistrict) || selectedDestinationVillage.value?.name || '') : '',
                postal_code: form.value.postalCode || '',
                notes: form.value.notes || ''
            },
            shipping_method: !isAllDigital.value ? {
                id: form.value.shippingMethod,
                quote_id: selectedShipping?.quote_id,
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
        // Keranjang & isian form hanya dihapus bila server menerima pesanan.
        // Tombol tetap terkunci sampai server menjawab (cegah pesanan ganda).
        router.post('/orders', orderData, {
            onSuccess: () => {
                refreshCartAfterOrder();
                clearLocalStorage();
            },
            onError: (errors: Record<string, string>) => {
                if (!errors.order && applyServerErrors(errors)) return;
                const message = errors.order || Object.values(errors)[0] || 'Terjadi kesalahan saat memproses pesanan';
                alertError('Pesanan Gagal', message);
                // Ongkir kedaluwarsa / isi berubah: hitung ulang tarif
                if (/pengiriman/i.test(message)) {
                    loadShippingMethods(shippingAddressFromForm());
                }
            },
            onFinish: () => {
                isProcessing.value = false;
            },
        });
        return;
    } catch (error) {
        console.error('Error submitting order:', error);
        alertError('Kesalahan Pesanan', 'Terjadi kesalahan saat memproses pesanan');
    }
    isProcessing.value = false;
};

// Handle Midtrans payment flow
const handleMidtransPayment = async (orderData: any) => {
    let orderCreatedId: number | null = null;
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
            if (createResponse.status === 422 && applyServerErrors(errorData?.errors)) return;
            throw new Error(errorData?.message || 'Gagal membuat pesanan');
        }

        const createResult = await createResponse.json();

        if (!createResult.success || !createResult.order_id) {
            throw new Error(createResult.message || 'Gagal membuat pesanan');
        }

        // Pesanan sudah dibuat (stok dipotong, keranjang dikosongkan di server).
        // Mulai sini, kegagalan apa pun diarahkan ke halaman pesanan agar
        // pembeli membayar dari sana, bukan membuat pesanan baru.
        orderCreatedId = createResult.order_id;
        refreshCartAfterOrder();
        clearLocalStorage();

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

        const snapCallbacks = {
            onSuccess: (result: any) => {
                router.visit(`/orders/${createResult.order_id}/confirmation`);
            },
            onPending: (result: any) => {
                router.visit(`/orders/${createResult.order_id}/confirmation`);
            },
            onError: (result: any) => {
                console.error('Midtrans Payment Error:', result);
                alertError('Pembayaran Gagal', 'Silakan coba lagi dari halaman pesanan Anda.');
                router.visit(`/orders/${createResult.order_id}`);
            },
            onClose: () => {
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
        if (orderCreatedId) {
            await alertError('Pesanan Sudah Dibuat', 'Halaman pembayaran belum bisa dibuka. Lanjutkan pembayaran dari halaman pesanan Anda.');
            router.visit(`/orders/${orderCreatedId}`);
            return;
        }
        alertError('Kesalahan Pembayaran', error.message || 'Terjadi kesalahan saat memproses pembayaran');
        if (/pengiriman/i.test(error.message || '')) {
            loadShippingMethods(shippingAddressFromForm());
        }
    } finally {
        isProcessing.value = false;
    }
};

// Helper to clear localStorage
const clearLocalStorage = () => {
    try {
        sessionStorage.removeItem('checkoutFormData');
        localStorage.removeItem('checkoutFormData');
        localStorage.removeItem('checkoutItems');
        localStorage.removeItem('checkout_items');
        localStorage.removeItem('selectedVoucher');
    } catch (error) {
        console.error('Error clearing localStorage:', error);
    }
};

// Kesalahan isian ditampilkan di bawah kolomnya; kolom pertama difokuskan.
// Bila kolom sedang tersembunyi (mis. alamat tersimpan dipilih), pakai popup.
const fieldErrors = ref<Record<string, string>>({});
const FIELD_ORDER = ['name', 'phone', 'email', 'province', 'city', 'address'];
const showFieldErrors = async (errors: Record<string, string>) => {
    fieldErrors.value = errors;
    const first = FIELD_ORDER.find((key) => errors[key]);
    if (!first) return;
    await nextTick();
    const el = document.getElementById(`checkout-${first}`);
    if (el && el.offsetParent !== null) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        (el as HTMLElement).focus({ preventScroll: true });
    } else {
        alertError('Data Belum Lengkap', errors[first]);
    }
};
// Kesalahan hilang begitu kolomnya diubah
watch(() => [form.value.name, form.value.phone, form.value.email, form.value.address, form.value.province, form.value.city], (now, before) => {
    if (!Object.keys(fieldErrors.value).length) return;
    const keys = ['name', 'phone', 'email', 'address', 'province', 'city'];
    const next = { ...fieldErrors.value };
    keys.forEach((key, i) => { if (now[i] !== before?.[i]) delete next[key]; });
    fieldErrors.value = next;
});
// Kesalahan validasi dari server (nama kolom server -> kolom form)
const SERVER_FIELD_MAP: Record<string, string> = {
    'shipping_address.name': 'name', guest_name: 'name',
    'shipping_address.phone': 'phone', guest_phone: 'phone',
    'shipping_address.email': 'email', guest_email: 'email',
    'shipping_address.address': 'address',
};
const applyServerErrors = (errors: Record<string, any> | null | undefined) => {
    if (!errors) return false;
    const mapped: Record<string, string> = {};
    for (const [key, value] of Object.entries(errors)) {
        const field = SERVER_FIELD_MAP[key];
        if (field && !mapped[field]) mapped[field] = Array.isArray(value) ? value[0] : String(value);
    }
    if (!Object.keys(mapped).length) return false;
    showFieldErrors(mapped);
    return true;
};

// Beli langsung (produk digital) tidak lewat keranjang
const isDirectBuy = computed(() => checkoutItems.value.length > 0 && checkoutItems.value.every((item: CheckoutItem) => String(item.id).startsWith('direct_')));
const backLabel = computed(() => (isDirectBuy.value ? 'Kembali ke Produk' : 'Kembali ke Keranjang'));

const goBack = () => {
    // Isian form (sessionStorage) sengaja TIDAK dihapus agar tidak perlu
    // diketik ulang; pilihan item & voucher dihapus.
    try {
        localStorage.removeItem('checkoutItems');
        localStorage.removeItem('checkout_items');
        localStorage.removeItem('selectedVoucher');
    } catch {
        // penyimpanan diblokir: abaikan
    }

    if (isDirectBuy.value) {
        const product: any = checkoutItems.value[0]?.product;
        if (product?.slug) {
            router.visit(product.is_digital ? `/digital-products/${product.slug}` : `/products/${product.slug}`);
            return;
        }
    }
    router.visit('/cart');
};

const goToVouchers = () => {
    voucherModalOpener = document.activeElement as HTMLElement | null;
    voucherModalError.value = '';
    showVouchersModal.value = true;
    nextTick(() => voucherCodeInputEl.value?.focus());
};
</script>

<template>
    <CheckoutLayout>
        <Head title="Checkout - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="bg-gray-50">
            <!-- Top Promotional Banner (Consistent with Cart) -->
            <div class="bg-red-700 lg:hidden">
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
                                {{ backLabel }}
                            </button>
                            <div class="w-px h-6 bg-gray-300"></div>
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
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
                        {{ backLabel }}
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
                    <!-- Perubahan item sejak dimasukkan ke keranjang -->
                    <div v-if="itemNotices.length" role="status" class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                        <Clock class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" aria-hidden="true" />
                        <div>
                            <p class="font-semibold">Pesanan Anda diperbarui</p>
                            <ul class="mt-1 list-disc pl-4 space-y-0.5">
                                <li v-for="notice in itemNotices" :key="notice">{{ notice }}</li>
                            </ul>
                        </div>
                    </div>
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
                                        <span v-if="selectedAddress.is_primary" class="bg-red-100 text-red-800 text-xs font-black px-2 py-0.5 rounded uppercase tracking-wider">Utama</span>
                                    </div>
                                    <p class="text-sm font-bold text-gray-500 mb-1.5">{{ selectedAddress.phone }}</p>
                                    <p class="text-sm text-gray-800 leading-relaxed font-medium">{{ selectedAddress.address }}</p>
                                    <p class="text-xs font-bold text-gray-400 mt-1 uppercase tracking-widest">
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
                                    <label for="checkout-name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Lengkap *
                                    </label>
                                    <input
                                        id="checkout-name"
                                        v-model="form.name"
                                        :aria-invalid="!!fieldErrors.name"
                                        :aria-describedby="fieldErrors.name ? 'checkout-name-error' : undefined"
                                        autocomplete="name"
                                        type="text"
                                        :class="fieldErrors.name ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="Masukkan nama lengkap"
                                    />
                                    <p v-if="fieldErrors.name" id="checkout-name-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.name }}</p>
                                </div>

                                <div>
                                    <label for="checkout-phone" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nomor Telepon *
                                    </label>
                                    <input
                                        id="checkout-phone"
                                        v-model="form.phone"
                                        :aria-invalid="!!fieldErrors.phone"
                                        :aria-describedby="fieldErrors.phone ? 'checkout-phone-error' : undefined"
                                        autocomplete="tel" inputmode="tel"
                                        type="tel"
                                        :class="fieldErrors.phone ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="08xxxxxxxxxx"
                                    />
                                    <p v-if="fieldErrors.phone" id="checkout-phone-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.phone }}</p>
                                </div>

                                <div>
                                    <label for="checkout-email" class="block text-sm font-medium text-gray-700 mb-1">
                                        Email {{ isGuest ? '*' : '' }}
                                    </label>
                                    <input
                                        id="checkout-email"
                                        v-model="form.email"
                                        :aria-invalid="!!fieldErrors.email"
                                        :aria-describedby="fieldErrors.email ? 'checkout-email-error' : undefined"
                                        autocomplete="email"
                                        type="email"
                                        :class="fieldErrors.email ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="email@example.com"
                                    />
                                    <p v-if="fieldErrors.email" id="checkout-email-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.email }}</p>
                                    <p v-if="isGuest" class="text-xs text-gray-500 mt-1">Diperlukan untuk pelacakan pesanan</p>
                                </div>

                                <div>
                                    <label for="checkout-postal-code" class="block text-sm font-medium text-gray-700 mb-1">
                                        Kode Pos
                                    </label>
                                    <input
                                        id="checkout-postal-code"
                                        v-model="form.postalCode"
                                        autocomplete="postal-code" inputmode="numeric"
                                        type="text"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="12345"
                                    />
                                </div>
                            </div>

                            <div>
                                <label for="checkout-province" class="block text-sm font-medium text-gray-700 mb-1">
                                    Provinsi *
                                </label>
                                <select
                                    id="checkout-province"
                                    v-model="form.province"
                                    :aria-invalid="!!fieldErrors.province"
                                    :aria-describedby="fieldErrors.province ? 'checkout-province-error' : undefined"
                                    @change="onProvinceChange"
                                    :class="fieldErrors.province ? 'border-red-500' : 'border-gray-300'"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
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
                                <p v-if="fieldErrors.province" id="checkout-province-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.province }}</p>
                            </div>

                            <div>
                                <label for="checkout-city" class="block text-sm font-medium text-gray-700 mb-1">
                                    Kota/Kabupaten *
                                </label>
                                <select
                                    id="checkout-city"
                                    v-model="form.city"
                                    :aria-invalid="!!fieldErrors.city"
                                    :aria-describedby="fieldErrors.city ? 'checkout-city-error' : undefined"
                                    @change="onCityChange"
                                    :class="fieldErrors.city ? 'border-red-500' : 'border-gray-300'"
                                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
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
                                <p v-if="fieldErrors.city" id="checkout-city-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.city }}</p>
                            </div>

                            <div>
                                <label for="checkout-district" class="block text-sm font-medium text-gray-700 mb-1">
                                    Kecamatan *
                                </label>
                                <select
                                    id="checkout-district"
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
                                <label for="checkout-subdistrict" class="block text-sm font-medium text-gray-700 mb-1">
                                    Kelurahan {{ isVillageRequired ? '*' : '(Opsional)' }}
                                </label>
                                <select
                                    id="checkout-subdistrict"
                                    v-model="form.subdistrict"
                                    @change="onSubdistrictChange"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    :disabled="!form.district || typeof form.district !== 'object'"
                                >
                                    <option value="">{{ isVillageRequired ? 'Pilih Kelurahan' : 'Pilih Kelurahan (Opsional)' }}</option>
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
                                <label for="checkout-address" class="block text-sm font-medium text-gray-700 mb-1">
                                    Alamat Lengkap *
                                </label>
                                <textarea
                                    id="checkout-address"
                                    v-model="form.address"
                                        :aria-invalid="!!fieldErrors.address"
                                        :aria-describedby="fieldErrors.address ? 'checkout-address-error' : undefined"
                                    autocomplete="street-address"
                                    rows="3"
                                    :class="fieldErrors.address ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    placeholder="Jl. Contoh No. 123, RT/RW 001/002"
                                ></textarea>
                                    <p v-if="fieldErrors.address" id="checkout-address-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.address }}</p>
                            </div>

                            <div>
                                <label for="checkout-notes" class="block text-sm font-medium text-gray-700 mb-1">
                                    Catatan (Opsional)
                                </label>
                                <textarea
                                    id="checkout-notes"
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
                                        autocomplete="name"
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
                                        autocomplete="tel" inputmode="tel"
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
                                        autocomplete="email"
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
                                <button
                                    v-if="selectedAddress && !showManualAddressForm && /kelurahan|kecamatan|kota/i.test(shippingError)"
                                    type="button"
                                    class="mt-2 h-9 px-3 rounded-lg bg-white border border-red-300 text-sm font-semibold text-red-700 hover:bg-red-50"
                                    @click="completeAddress"
                                >
                                    Lengkapi alamat
                                </button>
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
                                <p class="text-gray-600">Lengkapi alamat pengiriman untuk melihat pilihan kurir dan ongkos kirim.</p>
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
                                    type="button"
                                    aria-haspopup="dialog"
                                    @click="goToVouchers"
                                    class="text-red-700 hover:text-red-800 text-sm font-semibold border border-red-200 bg-red-50 px-3 py-1.5 rounded-xl transition-all active:scale-95"
                                >
                                    {{ appliedVoucher ? 'Ganti Voucher' : 'Pilih Voucher' }}
                                </button>
                            </div>
                        </div>

                        <!-- Pesan voucher gagal (mis. minimal belanja, kuota habis) -->
                        <p v-if="!appliedVoucher && voucherMessage" role="alert" class="px-4 py-3 text-sm text-red-600">{{ voucherMessage }}</p>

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
                                            <div class="text-xs font-black text-red-600 uppercase tracking-widest">{{ appliedVoucher.code }}</div>
                                            <div class="text-xs font-black text-red-700 uppercase tracking-wider">
                                                Diskon: {{ formatPrice(voucherDiscount) }}
                                            </div>
                                            <div v-if="appliedVoucher.type === 'shipping' && !hasShippingSelected" class="text-sm text-gray-600 mt-0.5">
                                                Potongan ongkir dihitung setelah Anda memilih pengiriman.
                                            </div>
                                        </div>
                                    </div>
                                    <button
                                        @click="removeVoucher"
                                        class="text-red-600 hover:text-red-800 text-xs font-black uppercase tracking-widest px-3 py-1.5 rounded-xl border border-red-100 hover:bg-red-50 transition-colors"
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
                                    <h3 class="text-sm font-bold text-gray-900 flex items-center">
                                        <Clock class="w-4 h-4 mr-2 text-blue-600" />
                                        Verifikasi Otomatis (Instan)
                                    </h3>
                                    <span class="px-2 py-0.5 bg-blue-100 text-xs font-bold text-blue-600 rounded">REKOMENDASI</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Pembayaran otomatis">
                                    <div 
                                        v-for="payment in midtransPayments" 
                                        :key="payment.id"
                                        role="radio"
                                        tabindex="0"
                                        :aria-checked="form.paymentMethod === 'midtrans' && form.midtransType === payment.type"
                                        @click="selectMidtransType(payment.type)"
                                        @keydown.enter.prevent="selectMidtransType(payment.type)"
                                        @keydown.space.prevent="selectMidtransType(payment.type)"
                                        class="relative border-2 rounded-xl cursor-pointer transition-all duration-300 overflow-hidden group"
                                        :class="form.paymentMethod === 'midtrans' && form.midtransType === payment.type ? 'border-red-600 bg-red-50/20' : 'border-gray-100 bg-white hover:border-gray-300'"
                                    >
                                        <div class="p-3 flex items-center">
                                            <div class="w-12 h-10 rounded-lg bg-gray-50 flex items-center justify-center mr-3 group-hover:scale-110 transition-transform px-1">
                                                <img :src="payment.logo" :alt="payment.name" class="max-w-full max-h-full object-contain" />
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-bold text-gray-900 leading-tight">{{ payment.name }} (Otomatis)</p>
                                                <p class="text-xs text-gray-500">Konfirmasi dalam hitungan detik</p>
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
                                    <h3 class="text-sm font-bold text-gray-900 flex items-center">
                                        <Banknote class="w-4 h-4 mr-2 text-green-600" />
                                        Transfer Bank (Manual)
                                    </h3>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Transfer bank manual">
                                    <div 
                                        v-for="account in activeBankAccounts"
                                        :key="account.id"
                                        role="radio"
                                        tabindex="0"
                                        :aria-checked="form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id"
                                        @click="selectManualAccount(account)"
                                        @keydown.enter.self.prevent="selectManualAccount(account)"
                                        @keydown.space.self.prevent="selectManualAccount(account)"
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
                                                <p class="text-xs text-gray-500">Kirim bukti transfer lewat WhatsApp</p>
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
                                                   <p class="text-xs text-green-700 italic">a.n {{ account.account_name }}</p>
                                               </div>
                                               <button type="button" :aria-label="`Salin nomor rekening ${account.bank_name}`" @click.stop="copyAccountNumber(account.account_number)" aria-live="polite" class="ml-2 flex-shrink-0 text-xs font-bold text-green-700 bg-green-50 px-2 py-1 rounded hover:bg-green-100 transition-colors">{{ copiedAccount === account.account_number ? 'Tersalin ✓' : 'Salin' }}</button>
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
                                    <span class="text-gray-600">Subtotal ({{ totalQuantity }} barang)</span>
                                    <span class="font-medium">{{ formatPrice(subtotal) }}</span>
                                </div>
                                <div v-if="!isAllDigital" class="flex justify-between">
                                    <span class="text-gray-600">Ongkos Kirim</span>
                                    <span v-if="isLoadingShipping" class="text-sm text-gray-500">Menghitung...</span>
                                    <span v-else-if="!hasShippingSelected" class="text-sm text-gray-500">Pilih kurir</span>
                                    <span v-else class="font-medium text-red-600">{{ formatPrice(shippingCost) }}</span>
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
                                        <span class="text-lg font-semibold">Total <span v-if="!isAllDigital && !hasShippingSelected" class="text-xs font-normal text-gray-500">(belum termasuk ongkir)</span></span>
                                        <span class="text-xl font-bold text-red-600">{{ formatPrice(total) }}</span>
                                    </div>
                                </div>
                            </div>

                            <template v-if="!showMidtransEmbedded">
                                <div class="fixed bottom-[calc(3.5rem+env(safe-area-inset-bottom))] left-0 right-0 bg-white border-t border-gray-200 p-3 lg:static lg:border-none lg:p-0 lg:bg-transparent z-[45] lg:shadow-none">
                                    <div class="flex items-center justify-between lg:hidden mb-2">
                                        <span class="text-gray-500 text-sm font-medium">
                                            Total Pembayaran
                                            <span v-if="!isAllDigital && !hasShippingSelected" class="block text-xs text-gray-500">belum termasuk ongkir</span>
                                        </span>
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
        <div v-if="showVouchersModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-[60] p-4 sm:p-0" @click.self="closeVouchersModal">
            <div
                role="dialog"
                aria-modal="true"
                aria-labelledby="voucher-modal-title"
                class="bg-white rounded-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden shadow-2xl"
                @keydown.esc="closeVouchersModal"
            >
                <div class="p-4 sm:p-6 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <Ticket class="w-5 h-5 text-red-600" aria-hidden="true" />
                        </div>
                        <div>
                            <h3 id="voucher-modal-title" class="text-lg font-bold text-gray-900">Pilih Voucher</h3>
                            <p class="text-sm text-gray-500">{{ usableVoucherCount }} dari {{ filteredVouchers.length }} voucher bisa dipakai</p>
                        </div>
                    </div>
                    <button type="button" aria-label="Tutup" @click="closeVouchersModal" class="text-gray-400 hover:text-gray-600 hover:bg-gray-200 p-2 rounded-full transition-colors">
                        <X class="w-6 h-6" aria-hidden="true" />
                    </button>
                </div>

                <!-- Ketik kode voucher -->
                <form class="px-4 sm:px-6 pt-4 bg-white" @submit.prevent="applyCodeFromModal">
                    <label for="voucher-code-input" class="block text-sm font-medium text-gray-700 mb-1">Punya kode voucher?</label>
                    <div class="flex gap-2">
                        <input
                            id="voucher-code-input"
                            ref="voucherCodeInputEl"
                            v-model="voucherCodeInput"
                            type="text"
                            autocomplete="off"
                            autocapitalize="characters"
                            maxlength="50"
                            placeholder="Masukkan kode"
                            :aria-invalid="!!voucherModalError"
                            :aria-describedby="voucherModalError ? 'voucher-modal-error' : undefined"
                            class="flex-1 min-w-0 px-3 py-2.5 border border-gray-300 rounded-xl uppercase focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        />
                        <button
                            type="submit"
                            :disabled="!voucherCodeInput.trim() || isVoucherValidating"
                            class="px-4 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            Pakai
                        </button>
                    </div>
                    <p v-if="voucherModalError" id="voucher-modal-error" role="alert" class="mt-2 text-sm text-red-600">{{ voucherModalError }}</p>
                </form>

                <div class="px-4 sm:px-6 py-4 bg-white border-b border-gray-100">
                    <div class="relative">
                        <label for="voucher-search-input" class="sr-only">Cari voucher</label>
                        <Search class="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" aria-hidden="true" />
                        <input
                            id="voucher-search-input"
                            v-model="voucherSearchQuery"
                            type="search"
                            placeholder="Cari voucher di daftar..."
                            class="w-full pl-12 pr-12 py-3 bg-gray-50 border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all"
                        />
                        <button
                            v-if="voucherSearchQuery"
                            type="button"
                            aria-label="Hapus pencarian"
                            @click="clearVoucherSearch"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600"
                        >
                            <X class="w-5 h-5" aria-hidden="true" />
                        </button>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto p-4 sm:p-6 bg-gray-50">
                    <ul v-if="filteredVouchers.length > 0" class="space-y-4">
                        <li v-for="voucher in filteredVouchers" :key="voucher.id">
                            <button
                                type="button"
                                :disabled="voucherShortfall(voucher) > 0 || isVoucherValidating"
                                :aria-describedby="`voucher-terms-${voucher.id}`"
                                @click="selectVoucherFromModal(voucher)"
                                class="w-full text-left group relative bg-white border border-gray-200 rounded-2xl p-4 sm:p-5 transition-all overflow-hidden flex flex-col sm:flex-row sm:items-center justify-between gap-4 enabled:hover:border-red-500 enabled:hover:shadow-md disabled:cursor-not-allowed disabled:bg-gray-50"
                                :class="{ 'border-red-500 ring-1 ring-red-500': appliedVoucher?.code === voucher.code }"
                            >
                                <span class="flex items-start space-x-4" :class="{ 'opacity-60': voucherShortfall(voucher) > 0 }">
                                    <span class="flex-shrink-0 w-12 h-12 rounded-xl bg-red-50 border border-red-100 flex items-center justify-center">
                                        <Percent v-if="voucher.type === 'percentage'" class="w-6 h-6 text-red-600" aria-hidden="true" />
                                        <Banknote v-else-if="voucher.type === 'fixed'" class="w-6 h-6 text-red-600" aria-hidden="true" />
                                        <Truck v-else class="w-6 h-6 text-red-600" aria-hidden="true" />
                                    </span>
                                    <span class="flex-1 min-w-0 block">
                                        <span class="block font-bold text-gray-900 text-base">{{ voucher.code }}</span>
                                        <span class="block font-medium text-gray-800 text-sm mt-0.5">{{ voucher.name }}</span>
                                        <span v-if="voucher.description" class="block text-sm text-gray-500 line-clamp-2 mt-1">{{ voucher.description }}</span>
                                        <span :id="`voucher-terms-${voucher.id}`" class="block mt-2 text-sm text-gray-600 space-y-0.5">
                                            <span class="block">{{ voucherTerms(voucher) }}</span>
                                            <span class="block">Berlaku sampai {{ formatVoucherDate(voucher.end_date) }}</span>
                                            <span v-if="voucherShortfall(voucher) > 0" class="block font-semibold text-amber-700">
                                                Belanja {{ formatPrice(voucherShortfall(voucher)) }} lagi untuk memakai voucher ini
                                            </span>
                                        </span>
                                    </span>
                                </span>

                                <span class="flex items-center justify-between sm:flex-col sm:items-end sm:text-right border-t border-dashed sm:border-0 pt-3 sm:pt-0 border-gray-200">
                                    <span class="text-lg sm:text-xl font-black text-red-600 mb-0 sm:mb-2">{{ getVoucherValue(voucher) }}</span>
                                    <span
                                        aria-hidden="true"
                                        class="px-4 py-1.5 rounded-lg font-bold text-sm border"
                                        :class="voucherShortfall(voucher) > 0 ? 'bg-gray-100 text-gray-500 border-gray-200' : 'bg-red-50 text-red-700 border-red-200 group-hover:bg-red-600 group-hover:text-white group-hover:border-red-600'"
                                    >
                                        {{ appliedVoucher?.code === voucher.code ? 'Dipakai' : 'Gunakan' }}
                                    </span>
                                </span>
                            </button>
                        </li>
                    </ul>

                    <!-- Empty State -->
                    <div v-else class="bg-white rounded-2xl p-10 text-center border border-gray-100 shadow-sm h-full flex flex-col justify-center items-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-5">
                            <Ticket class="w-10 h-10 text-gray-300" />
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">
                            {{ voucherSearchQuery ? 'Voucher tidak ditemukan' : 'Belum ada voucher tersedia' }}
                        </h3>
                        <p class="text-sm text-gray-500 max-w-sm mx-auto">
                            {{ voucherSearchQuery ? 'Coba periksa kembali kata kunci pencarian Anda, atau ketik kodenya di kolom di atas.' : 'Saat ini belum ada voucher. Punya kode? Ketik di kolom di atas.' }}
                        </p>
                        <button 
                            v-if="voucherSearchQuery"
                            type="button"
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
