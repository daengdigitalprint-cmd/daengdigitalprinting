<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import AddressSelector from '@/components/AddressSelector.vue';
import { useShipping } from '@/composables/useShipping';
import { useCart } from '@/composables/useCart';
import { ArrowLeft, MapPin, CreditCard, Truck, ShoppingBag, Banknote, Ticket, Search, X, Percent, Clock, ChevronRight, Plus, Lock, Store, Shield } from 'lucide-vue-next';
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
    midtransAvailable?: boolean;
    /** Metode Midtrans yang dinyalakan admin (Admin > Pengaturan > Pembayaran) */
    midtransChannels?: string[];
    paymentTestMode?: boolean;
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
    midtransAvailable: true,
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
    regionError,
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
// true hanya bila pembeli sendiri memilih kurir; pilihan otomatis selalu yang termurah
const shippingPickedByUser = ref(false);
const isLoadingShipping = ref(false);
const shippingError = ref('');
// Ongkir ekspedisi (JNE, J&T, dll.) gagal dihitung, mis. kuota API habis
const expeditionUnavailable = ref(false);
const storeWhatsappLink = computed(() => {
    const number = (page.props as any).storeWhatsapp as string | null | undefined;
    if (!number) return '';
    const city = destinationCityName();
    const text = `Halo, saya mau pesan dan minta info ongkir ke ${city || 'alamat saya'}.`;
    return `https://wa.me/${number}?text=${encodeURIComponent(text)}`;
});

// Midtrans state
const isMidtransLoaded = ref(false);
const midtransError = ref('');

// Load Midtrans Snap.js. Dicoba sampai 3 kali (koneksi HP sering putus
// sesaat); yang dianggap siap hanya bila window.snap benar-benar ada.
let midtransLoading: Promise<boolean> | null = null;
const MIDTRANS_LOAD_ERROR = 'Sistem pembayaran otomatis gagal dimuat. Periksa koneksi internet Anda, lalu coba lagi.';

const injectSnapScript = () => new Promise<boolean>((resolve) => {
    document.querySelectorAll('script[data-midtrans-snap]').forEach((el) => el.remove());
    const script = document.createElement('script');
    script.src = props.midtransSnapUrl!;
    script.setAttribute('data-client-key', props.midtransClientKey!);
    script.setAttribute('data-midtrans-snap', '');
    const timer = setTimeout(() => resolve(!!window.snap), 20000);
    script.onload = () => { clearTimeout(timer); resolve(!!window.snap); };
    script.onerror = () => { clearTimeout(timer); resolve(false); };
    document.head.appendChild(script);
});

const loadMidtransSnap = (): Promise<boolean> => {
    if (window.snap) {
        isMidtransLoaded.value = true;
        midtransError.value = '';
        return Promise.resolve(true);
    }
    if (!props.midtransClientKey || !props.midtransSnapUrl) return Promise.resolve(false);
    if (midtransLoading) return midtransLoading;

    midtransError.value = '';
    midtransLoading = (async () => {
        for (let attempt = 0; attempt < 3; attempt++) {
            if (await injectSnapScript()) {
                isMidtransLoaded.value = true;
                midtransError.value = '';
                return true;
            }
            await new Promise((resolve) => setTimeout(resolve, 800 * (attempt + 1)));
        }
        isMidtransLoaded.value = false;
        midtransError.value = MIDTRANS_LOAD_ERROR;
        console.error('Failed to load Midtrans Snap.js');
        return false;
    })().finally(() => {
        midtransLoading = null;
    });
    return midtransLoading;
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
    if (!selectedAddress.value) {
        await restoreSavedRegions();
    }
    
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
const storeCourierCache = new Map<string, { at: number; methods: any[] }>();
const fetchStoreCourierMethods = async (weightKg: number, city = ''): Promise<any[]> => {
    // Subtotal ikut dikirim untuk syarat minimal belanja gratis ongkir
    const orderSubtotal = Math.round(subtotal.value);
    const cacheKey = `${weightKg}|${city}|${orderSubtotal}`;
    const cached = storeCourierCache.get(cacheKey);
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
            body: JSON.stringify({ weight: weightKg, city, subtotal: orderSubtotal }),
            credentials: 'same-origin'
        });
        if (!response.ok) return [];
        const data = await response.json();
        if (!data.success) return [];
        const methods = (Array.isArray(data.methods) ? data.methods : []).map((method: any) => ({ ...method, icon: Store }));
        storeCourierCache.set(cacheKey, { at: Date.now(), methods });
        return methods;
    } catch (error) {
        console.error('Error loading store couriers:', error);
        return [];
    }
};

const isRetryingRegion = ref(false);
const retryRegion = async () => {
    if (!regionError.value || isRetryingRegion.value) return;
    isRetryingRegion.value = true;
    try {
        await regionError.value.retry();
    } finally {
        isRetryingRegion.value = false;
    }
};

// Perkiraan hari tercepat dari teks estimasi ("1 - 2 hari" -> 1). Tanpa estimasi -> paling akhir.
const etaDays = (method: any): number => {
    const match = String(method?.etd || method?.description || '').match(/\d+/);
    return match ? Number(match[0]) : 99;
};

// Label di lembar kurir: satu "Termurah" dan satu "Tercepat"
const shippingBadges = computed<Record<string, string>>(() => {
    // "Ambil di toko" (gratis) tidak dibandingkan dengan kurir
    const methods = (shippingMethods.value as any[]).filter((m) => m.id !== 'pickup');
    if (methods.length < 2) return {};
    const cheapest = methods.reduce((best, m) => (Number(m.price) < Number(best.price) ? m : best));
    const withEta = methods.filter((m) => etaDays(m) < 99);
    const badges: Record<string, string> = { [cheapest.id]: 'Termurah' };
    if (withEta.length) {
        const fastest = withEta.reduce((best, m) =>
            etaDays(m) < etaDays(best) || (etaDays(m) === etaDays(best) && Number(m.price) < Number(best.price)) ? m : best);
        if (fastest.id !== cheapest.id) badges[fastest.id] = 'Tercepat';
    }
    return badges;
});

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
    expeditionUnavailable.value = false;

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

            if (!result.success) expeditionUnavailable.value = true;
            if (result.success && result.costs) {
                result.costs.forEach((cost: any) => {
                    // "1 - 2 days" -> "1 - 2 hari"
                    const eta = String(cost.estimation || cost.etd || '').replace(/\bdays?\b/gi, 'hari').trim();
                    // Satu kurir bisa punya beberapa layanan (JNE REG, JNE YES, ...)
                    const serviceKey = `${cost.courier_code || ''}_${cost.service || ''}`.toLowerCase().replace(/[^a-z0-9]+/g, '_');
                    results.push({
                        id: `apicoid_${serviceKey}`,
                        quote_id: cost.quote_id,
                        name: cost.description || cost.courier_name,
                        logo: cost.logo || undefined,
                        original_price: cost.normal_price || undefined,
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

            if (responses.every((result: any) => !result?.success)) expeditionUnavailable.value = true;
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

        const storeMethods = await fetchStoreCourierMethods(weightKg, destinationCityName());
        if (!isCurrent()) return;

        // Hanya tarif yang dihitung server (punya quote_id) yang bisa dipakai
        // Diurutkan dari yang termurah; bila harga sama, yang lebih cepat dulu
        const available = [...storeMethods, ...results]
            .filter(method => method.quote_id)
            .sort((a, b) => (Number(a.price) - Number(b.price)) || (etaDays(a) - etaDays(b)));
        shippingMethods.value = available;

        if (available.length === 0) {
            shippingError.value = NO_SHIPPING_MESSAGE;
        }

        // Pertahankan pilihan pembeli bila masih tersedia, selain itu pilih kurir
        // termurah. "Ambil di toko" tidak pernah dipilih otomatis: pembeli harus
        // memilihnya sendiri.
        if (!shippingPickedByUser.value || !available.some(method => method.id === form.value.shippingMethod)) {
            shippingPickedByUser.value = false;
            form.value.shippingMethod = (available.find(method => method.id !== 'pickup') ?? available[0])?.id || '';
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
            form.value.paymentMethod = parsedData.paymentMethod === 'bank_transfer' && props.bankAccounts.length > 0
                ? 'bank_transfer'
                : (props.midtransAvailable ? 'midtrans' : defaultPaymentMethod());
            form.value.shippingMethod = parsedData.shippingMethod || '';
            shippingPickedByUser.value = parsedData.shippingPickedByUser === true;
            form.value.province = parsedData.province || null;
            form.value.city = parsedData.city || null;
            form.value.district = parsedData.district || null;
            form.value.subdistrict = parsedData.subdistrict || null;
        } catch (error) {
            console.error('Error loading saved form data:', error);
        }
    }
};

// Metode awal: QRIS bila pembayaran otomatis tersedia, selain itu transfer manual
function defaultPaymentMethod(): 'midtrans' | 'bank_transfer' | '' {
    if (props.midtransAvailable) return 'midtrans';
    return props.bankAccounts.length > 0 ? 'bank_transfer' : '';
}

// Form data
// Semua metode Midtrans yang dikenal; ditampilkan hanya yang dinyalakan admin
const allMidtransPayments = [
    { id: 'qris', name: 'QRIS', logo: '/logo/qris.png', type: 'qris' },
    { id: 'bca', name: 'BCA', logo: '/logo/bca.png', type: 'bca_va' },
    { id: 'mandiri', name: 'Mandiri', logo: '/logo/mandiri.png', type: 'echannel' },
    { id: 'bni', name: 'BNI', logo: '/logo/BNI.png', type: 'bni_va' },
    { id: 'bri', name: 'BRI', logo: '/logo/BRI.png', type: 'bri_va' },
];
const midtransPayments = computed(() => {
    const enabled = props.midtransChannels;
    return enabled ? allMidtransPayments.filter((p) => enabled.includes(p.type)) : allMidtransPayments;
});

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
    paymentMethod: defaultPaymentMethod(),
    midtransType: props.midtransAvailable ? (midtransPayments.value[0]?.type ?? '') : '',
    shippingMethod: '',
    voucherCode: '',
    showShippingDropdown: false,
    showPaymentDropdown: false,
});

// Tanpa metode pembayaran yang sah, pesanan tidak bisa dibuat
const noPaymentAvailable = computed(() => !props.midtransAvailable && props.bankAccounts.length === 0);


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

// Alamat yang dipulihkan dari sesi (mis. setelah halaman dimuat ulang) hanya
// berisi pilihan wilayahnya; daftar kota/kecamatan/kelurahan perlu dimuat lagi
// agar pilihan tampil dan ongkir dihitung. Pilihan yang tak lagi ada dikosongkan.
const sameRegion = (list: any[], value: any) => !!value && typeof value === 'object' && list.some((item: any) => String(item.id) === String(value.id));
const restoreSavedRegions = async () => {
    const { province, city, district, subdistrict } = form.value;
    if (!sameRegion(provinces.value, province)) return;
    await selectProvince(province);
    if (!sameRegion(cities.value, city)) {
        form.value.city = null; form.value.district = null; form.value.subdistrict = null;
        return;
    }
    await selectCity(city);
    if (!sameRegion(districts.value, district)) {
        form.value.district = null; form.value.subdistrict = null;
        return;
    }
    await selectDistrict(district);
    if (!sameRegion(subdistricts.value, subdistrict)) {
        form.value.subdistrict = null;
        return;
    }
    await onSubdistrictChange();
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
            shippingPickedByUser: shippingPickedByUser.value,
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
// Provinsi toko (Sulawesi Selatan) di paling atas: sebagian besar pembeli dari sana
const provincesForSelect = computed(() => {
    const list = [...(provinces.value as any[])];
    const i = list.findIndex((p) => /sulawesi selatan/i.test(String(p?.name ?? '')));
    if (i > 0) list.unshift(...list.splice(i, 1));
    return list;
});

// Nama kota tujuan, untuk menawarkan "Ambil di toko" bila sekota dengan toko
const destinationCityName = (): string => {
    const city: any = form.value.city;
    return String(city?.name ?? city?.city_name ?? selectedAddress.value?.city_name ?? '');
};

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
    if (form.value.email.trim() && !emailPattern.test(form.value.email.trim())) errors.email = 'Format email tidak valid.';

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
            if (shippingMethods.value.length > 0) {
                document.getElementById('checkout-shipping')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                showShippingSheet.value = true;
            } else {
                alertError('Metode Pengiriman', 'Lengkapi alamat agar pilihan kurir muncul.');
            }
            return;
        }
    }

    // Validate bank account selection for bank transfer
    if (noPaymentAvailable.value) {
        alertError('Pembayaran Belum Tersedia', 'Toko belum bisa menerima pembayaran online. Silakan hubungi toko untuk memesan.');
        return;
    }
    if (form.value.paymentMethod === 'bank_transfer' && !selectedBankAccount.value) {
        showPaymentSheet.value = true;
        return;
    }

    // Midtrans harus siap SEBELUM pesanan dibuat; bila tidak, pesanan
    // akan tercipta tanpa bisa dibayar.
    if (form.value.paymentMethod === 'midtrans' && !window.snap) {
        isProcessing.value = true;
        const ready = await loadMidtransSnap();
        isProcessing.value = false;
        if (!ready) {
            alertError('Pembayaran Belum Siap', MIDTRANS_LOAD_ERROR + ' Atau pilih transfer bank manual.');
            return;
        }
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

// ===== Tampilan ringkas (ala Tokopedia) =====
// Kurir, pembayaran dan alamat dipilih lewat lembar bawah; halaman cukup
// menampilkan pilihan yang aktif dalam satu baris.
const showShippingSheet = ref(false);
const showPaymentSheet = ref(false);
const showAllItems = ref(false);
const ITEM_PREVIEW = 2;
const visibleItems = computed(() => (showAllItems.value ? checkoutItems.value : checkoutItems.value.slice(0, ITEM_PREVIEW)));
const selectedShipping = computed<any>(() => shippingMethods.value.find((method: any) => method.id === form.value.shippingMethod) || null);
const chooseShipping = (id: string) => {
    form.value.shippingMethod = id;
    shippingPickedByUser.value = true;
    showShippingSheet.value = false;
};

const paymentLabel = (payment: { name: string; type: string }) => (payment.type === 'qris' ? 'QRIS' : `${payment.name} Virtual Account`);
const selectedPayment = computed(() => {
    if (form.value.paymentMethod === 'bank_transfer' && selectedBankAccount.value) {
        return { name: `Transfer ${selectedBankAccount.value.bank_name}`, note: 'Dicek manual oleh toko', logo: getBankLogo(selectedBankAccount.value.bank_name) };
    }
    const payment = allMidtransPayments.find((p) => p.type === form.value.midtransType);
    if (form.value.paymentMethod === 'midtrans' && payment) {
        return { name: paymentLabel(payment), note: 'Dicek otomatis', logo: payment.logo };
    }
    return null;
});
const pickMidtrans = (type: string) => {
    selectMidtransType(type);
    showPaymentSheet.value = false;
};
const pickBank = (account: BankAccount) => {
    selectManualAccount(account);
    showPaymentSheet.value = false;
};

// Catatan disembunyikan sampai dibutuhkan (kecuali sudah ada isinya)
const showNotes = ref(false);
watch(() => form.value.notes, (notes) => {
    if (notes) showNotes.value = true;
}, { immediate: true });
const openNotes = async () => {
    showNotes.value = true;
    await nextTick();
    document.getElementById('checkout-notes')?.focus();
};

// Lembar bawah: kunci gulir halaman dan tutup dengan Esc
watch([showShippingSheet, showPaymentSheet, showAddressSelector, showVouchersModal], (open) => {
    document.body.style.overflow = open.some(Boolean) ? 'hidden' : '';
});
const onSheetKeydown = (event: KeyboardEvent) => {
    if (event.key !== 'Escape') return;
    if (showVouchersModal.value) {
        closeVouchersModal();
        return;
    }
    showShippingSheet.value = false;
    showPaymentSheet.value = false;
    showAddressSelector.value = false;
};
onMounted(() => document.addEventListener('keydown', onSheetKeydown));
onUnmounted(() => {
    document.removeEventListener('keydown', onSheetKeydown);
    document.body.style.overflow = '';
});

const goToVouchers = () => {
    voucherModalOpener = document.activeElement as HTMLElement | null;
    voucherModalError.value = '';
    showVouchersModal.value = true;
    nextTick(() => voucherCodeInputEl.value?.focus());
};
</script>

<template>
    <CheckoutLayout title="Checkout" :back-href="isDirectBuy ? '/products' : '/cart'" :back-label="backLabel" :on-back="goBack">
        <Head title="Checkout - Daeng Digital Printing">
            <meta name="robots" content="noindex, nofollow" />
        </Head>

        <div class="bg-gray-50">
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

            <!-- Di HP tombol kembali ada di header layout -->
            <div class="px-4 pt-4 pb-0 sm:py-8 max-w-7xl mx-auto">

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

                <div v-else class="lg:grid lg:grid-cols-12 lg:gap-8 lg:items-start space-y-3 lg:space-y-0">
                    <!-- Kolom kiri: alamat, pesanan + kurir, voucher, pembayaran (ringkas, ala Tokopedia) -->
                    <div class="lg:col-span-8 space-y-3 lg:space-y-4">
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

                    <!-- Alamat pengiriman -->
                    <section v-if="!isAllDigital" aria-labelledby="co-address-title" class="bg-white rounded-2xl border border-gray-100">
                        <div class="flex items-center justify-between px-4 pt-3">
                            <h2 id="co-address-title" class="text-xs font-bold uppercase tracking-wide text-gray-500">Alamat Pengiriman</h2>
                            <button
                                v-if="showManualAddressForm && selectedAddress"
                                type="button"
                                class="h-9 px-2 -mr-2 text-sm font-semibold text-gray-600 hover:text-red-600"
                                @click="showManualAddressForm = false"
                            >
                                Batal
                            </button>
                            <button
                                v-else-if="!selectedAddress && props.addresses && props.addresses.length > 0"
                                type="button"
                                class="h-9 px-2 -mr-2 text-sm font-semibold text-red-600"
                                @click="openAddressSelector"
                            >
                                Pilih alamat tersimpan
                            </button>
                        </div>

                        <!-- Alamat terpilih: satu kartu, ketuk untuk ganti -->
                        <button
                            v-if="selectedAddress && !showManualAddressForm"
                            type="button"
                            aria-haspopup="dialog"
                            class="w-full flex items-start gap-3 px-4 pt-2 pb-3 text-left rounded-b-2xl hover:bg-gray-50"
                            @click="openAddressSelector"
                        >
                            <MapPin class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" aria-hidden="true" />
                            <span class="flex-1 min-w-0">
                                <span class="flex items-center gap-2">
                                    <span class="text-sm font-bold text-gray-900 truncate">{{ selectedAddress.name }}</span>
                                    <span v-if="selectedAddress.is_primary" class="flex-shrink-0 text-[11px] font-semibold bg-red-50 text-red-700 px-1.5 py-0.5 rounded">Utama</span>
                                </span>
                                <span class="block text-sm text-gray-600">{{ selectedAddress.phone }}</span>
                                <span class="block text-sm text-gray-800 line-clamp-2">{{ selectedAddress.address }}</span>
                                <span class="block text-xs text-gray-500 mt-0.5">
                                    {{ selectedAddress.city_name }}{{ selectedAddress.province_name ? ', ' + selectedAddress.province_name : '' }} {{ selectedAddress.postal_code }}
                                </span>
                            </span>
                            <span class="flex items-center text-sm font-semibold text-red-600 flex-shrink-0">
                                Ganti <ChevronRight class="w-4 h-4" aria-hidden="true" />
                            </span>
                        </button>

                        <!-- Isian alamat (tamu / alamat baru) -->
                        <div v-show="showManualAddressForm || !selectedAddress" class="px-4 pt-2 pb-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label for="checkout-name" class="block text-sm font-medium text-gray-700 mb-1">Nama penerima *</label>
                                    <input
                                        id="checkout-name"
                                        v-model="form.name"
                                        :aria-invalid="!!fieldErrors.name"
                                        :aria-describedby="fieldErrors.name ? 'checkout-name-error' : undefined"
                                        autocomplete="name"
                                        type="text"
                                        :class="fieldErrors.name ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full h-11 px-3 border rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="Nama lengkap"
                                    />
                                    <p v-if="fieldErrors.name" id="checkout-name-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.name }}</p>
                                </div>
                                <div>
                                    <label for="checkout-phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP *</label>
                                    <input
                                        id="checkout-phone"
                                        v-model="form.phone"
                                        :aria-invalid="!!fieldErrors.phone"
                                        :aria-describedby="fieldErrors.phone ? 'checkout-phone-error' : undefined"
                                        autocomplete="tel" inputmode="tel"
                                        type="tel"
                                        :class="fieldErrors.phone ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full h-11 px-3 border rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="08xxxxxxxxxx"
                                    />
                                    <p v-if="fieldErrors.phone" id="checkout-phone-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.phone }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label for="checkout-email" class="block text-sm font-medium text-gray-700 mb-1">Email (opsional)</label>
                                    <input
                                        id="checkout-email"
                                        v-model="form.email"
                                        :aria-invalid="!!fieldErrors.email"
                                        :aria-describedby="fieldErrors.email ? 'checkout-email-error' : (isGuest ? 'checkout-email-hint' : undefined)"
                                        autocomplete="email" inputmode="email"
                                        type="email"
                                        :class="fieldErrors.email ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full h-11 px-3 border rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="email@contoh.com"
                                    />
                                    <p v-if="fieldErrors.email" id="checkout-email-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.email }}</p>
                                    <p v-else-if="isGuest" id="checkout-email-hint" class="text-xs text-gray-500 mt-1">Untuk menerima bukti pesanan. Pesanan juga bisa dilacak dengan nomor HP.</p>
                                </div>

                                <div v-if="regionError" role="alert" class="md:col-span-2 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-3">
                                    <p class="flex-1 text-sm text-red-700">{{ regionError.message }}</p>
                                    <button
                                        type="button"
                                        class="h-9 shrink-0 rounded-lg border border-red-300 bg-white px-3 text-sm font-semibold text-red-700 hover:bg-red-50 disabled:opacity-60"
                                        :disabled="isRetryingRegion"
                                        @click="retryRegion"
                                    >
                                        {{ isRetryingRegion ? 'Memuat...' : 'Coba lagi' }}
                                    </button>
                                </div>
                                <div>
                                    <label for="checkout-province" class="block text-sm font-medium text-gray-700 mb-1">Provinsi *</label>
                                    <select
                                        id="checkout-province"
                                        v-model="form.province"
                                        :aria-invalid="!!fieldErrors.province"
                                        :aria-describedby="fieldErrors.province ? 'checkout-province-error' : undefined"
                                        @change="onProvinceChange"
                                        :class="fieldErrors.province ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full h-11 px-3 border rounded-xl text-base bg-white focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        required
                                    >
                                        <option :value="null">Pilih provinsi</option>
                                        <option v-for="province in provincesForSelect" :key="province.id" :value="province">{{ province.name }}</option>
                                    </select>
                                    <p v-if="fieldErrors.province" id="checkout-province-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.province }}</p>
                                </div>
                                <div>
                                    <label for="checkout-city" class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten *</label>
                                    <select
                                        id="checkout-city"
                                        v-model="form.city"
                                        :aria-invalid="!!fieldErrors.city"
                                        :aria-describedby="fieldErrors.city ? 'checkout-city-error' : undefined"
                                        @change="onCityChange"
                                        :class="fieldErrors.city ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full h-11 px-3 border rounded-xl text-base bg-white focus:ring-2 focus:ring-red-500 focus:border-transparent disabled:bg-gray-50 disabled:text-gray-400"
                                        :disabled="!form.province || typeof form.province !== 'object'"
                                        required
                                    >
                                        <option :value="null">{{ form.province ? 'Pilih kota/kabupaten' : 'Pilih provinsi dulu' }}</option>
                                        <option v-for="city in cities" :key="city.id" :value="city">{{ city.name }}</option>
                                    </select>
                                    <p v-if="fieldErrors.city" id="checkout-city-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.city }}</p>
                                </div>
                                <div>
                                    <label for="checkout-district" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan *</label>
                                    <select
                                        id="checkout-district"
                                        v-model="form.district"
                                        @change="onDistrictChange"
                                        class="w-full h-11 px-3 border border-gray-300 rounded-xl text-base bg-white focus:ring-2 focus:ring-red-500 focus:border-transparent disabled:bg-gray-50 disabled:text-gray-400"
                                        :disabled="!form.city || typeof form.city !== 'object'"
                                        required
                                    >
                                        <option :value="null">{{ form.city ? 'Pilih kecamatan' : 'Pilih kota dulu' }}</option>
                                        <option v-for="district in districts" :key="district.id" :value="district">{{ district.name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="checkout-subdistrict" class="block text-sm font-medium text-gray-700 mb-1">Kelurahan {{ isVillageRequired ? '*' : '(opsional)' }}</label>
                                    <select
                                        id="checkout-subdistrict"
                                        v-model="form.subdistrict"
                                        @change="onSubdistrictChange"
                                        class="w-full h-11 px-3 border border-gray-300 rounded-xl text-base bg-white focus:ring-2 focus:ring-red-500 focus:border-transparent disabled:bg-gray-50 disabled:text-gray-400"
                                        :disabled="!form.district || typeof form.district !== 'object'"
                                    >
                                        <option :value="null">{{ form.district ? 'Pilih kelurahan' : 'Pilih kecamatan dulu' }}</option>
                                        <option v-for="subdistrict in subdistricts" :key="subdistrict.id" :value="subdistrict">{{ subdistrict.name }}</option>
                                    </select>
                                </div>
                                <div class="md:col-span-2">
                                    <label for="checkout-address" class="block text-sm font-medium text-gray-700 mb-1">Alamat lengkap *</label>
                                    <textarea
                                        id="checkout-address"
                                        v-model="form.address"
                                        :aria-invalid="!!fieldErrors.address"
                                        :aria-describedby="fieldErrors.address ? 'checkout-address-error' : undefined"
                                        autocomplete="street-address"
                                        rows="2"
                                        :class="fieldErrors.address ? 'border-red-500' : 'border-gray-300'"
                                        class="w-full px-3 py-2.5 border rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="Nama jalan, nomor rumah, RT/RW, patokan"
                                    ></textarea>
                                    <p v-if="fieldErrors.address" id="checkout-address-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.address }}</p>
                                </div>
                                <div>
                                    <label for="checkout-postal-code" class="block text-sm font-medium text-gray-700 mb-1">Kode pos</label>
                                    <input
                                        id="checkout-postal-code"
                                        v-model="form.postalCode"
                                        autocomplete="postal-code" inputmode="numeric" maxlength="5"
                                        type="text"
                                        class="w-full h-11 px-3 border border-gray-300 rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                        placeholder="90111"
                                    />
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Data kontak (semua produk digital) -->
                    <section v-if="isAllDigital" aria-labelledby="co-contact-title" class="bg-white rounded-2xl border border-gray-100 px-4 pt-3 pb-4">
                        <h2 id="co-contact-title" class="text-xs font-bold uppercase tracking-wide text-gray-500">Data Kontak</h2>
                        <p class="text-xs text-gray-500 mt-0.5 mb-3">Untuk konfirmasi pembayaran dan pengiriman file.</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label for="checkout-name" class="block text-sm font-medium text-gray-700 mb-1">Nama lengkap *</label>
                                <input id="checkout-name" v-model="form.name" autocomplete="name" type="text"
                                    :aria-invalid="!!fieldErrors.name" :aria-describedby="fieldErrors.name ? 'checkout-name-error' : undefined"
                                    :class="fieldErrors.name ? 'border-red-500' : 'border-gray-300'"
                                    class="w-full h-11 px-3 border rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="Nama lengkap" />
                                <p v-if="fieldErrors.name" id="checkout-name-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.name }}</p>
                            </div>
                            <div>
                                <label for="checkout-phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP *</label>
                                <input id="checkout-phone" v-model="form.phone" autocomplete="tel" inputmode="tel" type="tel"
                                    :aria-invalid="!!fieldErrors.phone" :aria-describedby="fieldErrors.phone ? 'checkout-phone-error' : undefined"
                                    :class="fieldErrors.phone ? 'border-red-500' : 'border-gray-300'"
                                    class="w-full h-11 px-3 border rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="08xxxxxxxxxx" />
                                <p v-if="fieldErrors.phone" id="checkout-phone-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.phone }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label for="checkout-email" class="block text-sm font-medium text-gray-700 mb-1">Email (opsional)</label>
                                <input id="checkout-email" v-model="form.email" autocomplete="email" inputmode="email" type="email"
                                    :aria-invalid="!!fieldErrors.email" :aria-describedby="fieldErrors.email ? 'checkout-email-error' : undefined"
                                    :class="fieldErrors.email ? 'border-red-500' : 'border-gray-300'"
                                    class="w-full h-11 px-3 border rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="email@contoh.com" />
                                <p v-if="fieldErrors.email" id="checkout-email-error" class="mt-1 text-sm text-red-600">{{ fieldErrors.email }}</p>
                            </div>
                        </div>
                    </section>

                    <!-- Pesanan + pengiriman + catatan dalam satu kartu -->
                    <section aria-labelledby="co-items-title" class="bg-white rounded-2xl border border-gray-100">
                        <h2 id="co-items-title" class="px-4 pt-3 text-xs font-bold uppercase tracking-wide text-gray-500">
                            Pesanan ({{ totalQuantity }} barang)
                        </h2>
                        <ul class="divide-y divide-gray-100">
                            <li v-for="item in visibleItems" :key="item.id" class="flex items-start gap-3 px-4 py-3">
                                <img
                                    :src="item.product.image_url || item.product.image"
                                    alt=""
                                    class="w-14 h-14 flex-shrink-0 object-cover rounded-lg border border-gray-100 bg-gray-50"
                                    @error="($event.target as HTMLImageElement).src = '/images/placeholder-product.svg'"
                                />
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm text-gray-900 leading-snug line-clamp-2">{{ item.product.name }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ item.quantity }} × {{ formatPrice(item.product.price) }}
                                        <span v-if="item.product.is_digital" class="ml-1 font-semibold text-red-700">· Digital</span>
                                    </p>
                                </div>
                                <p class="text-sm font-semibold text-gray-900 whitespace-nowrap">{{ formatPrice(item.product.price * item.quantity) }}</p>
                            </li>
                        </ul>
                        <button
                            v-if="checkoutItems.length > ITEM_PREVIEW"
                            type="button"
                            :aria-expanded="showAllItems"
                            class="w-full h-10 border-t border-gray-100 text-sm font-semibold text-red-600 hover:bg-gray-50"
                            @click="showAllItems = !showAllItems"
                        >
                            {{ showAllItems ? 'Tampilkan lebih sedikit' : `Lihat ${checkoutItems.length - ITEM_PREVIEW} produk lainnya` }}
                        </button>

                        <!-- Pengiriman -->
                        <div v-if="!isAllDigital" class="border-t border-gray-100 px-4 py-3">
                            <div v-if="shippingError" role="alert" class="mb-2 p-3 bg-red-50 border border-red-200 rounded-xl">
                                <p class="text-sm text-red-700">{{ shippingError }}</p>
                                <button
                                    v-if="selectedAddress && !showManualAddressForm && /kelurahan|kecamatan|kota/i.test(shippingError)"
                                    type="button"
                                    class="mt-2 h-9 px-3 rounded-lg bg-white border border-red-300 text-sm font-semibold text-red-700 hover:bg-red-50"
                                    @click="completeAddress"
                                >
                                    Lengkapi alamat
                                </button>
                            </div>

                            <div
                                v-if="!isLoadingShipping && (expeditionUnavailable || shippingError) && storeWhatsappLink"
                                :class="['mb-2 p-3 rounded-xl border', shippingError ? 'bg-white border-red-200' : 'bg-amber-50 border-amber-200']"
                            >
                                <p v-if="!shippingError" class="text-sm text-amber-900">
                                    Ongkir ekspedisi (JNE, J&amp;T, dll.) sedang tidak bisa dihitung. Untuk pengiriman ke luar area kurir toko, hubungi kami lewat WhatsApp.
                                </p>
                                <a
                                    :href="storeWhatsappLink"
                                    target="_blank"
                                    rel="noopener"
                                    :class="['inline-flex items-center h-9 px-3 rounded-lg bg-green-600 text-sm font-semibold text-white hover:bg-green-700', shippingError ? '' : 'mt-2']"
                                >
                                    Tanya ongkir via WhatsApp
                                </a>
                            </div>

                            <div v-if="isLoadingShipping" class="flex items-center gap-3 h-14 px-3 rounded-xl border border-gray-200" role="status">
                                <div class="animate-spin rounded-full h-5 w-5 border-2 border-gray-200 border-t-red-600" aria-hidden="true"></div>
                                <span class="text-sm text-gray-600">Menghitung ongkos kirim...</span>
                            </div>
                            <button
                                v-else-if="shippingMethods.length > 0"
                                id="checkout-shipping"
                                type="button"
                                aria-haspopup="dialog"
                                :class="[
                                    'w-full flex items-center gap-3 min-h-14 px-3 py-2 rounded-xl border text-left transition-colors',
                                    selectedShipping ? 'border-gray-200 hover:border-red-300' : 'border-red-300 bg-red-50/40 hover:border-red-400',
                                ]"
                                @click="showShippingSheet = true"
                            >
                                <Truck class="w-5 h-5 flex-shrink-0" :class="selectedShipping ? 'text-gray-600' : 'text-red-600'" aria-hidden="true" />
                                <span class="flex-1 min-w-0">
                                    <template v-if="selectedShipping">
                                        <span class="block text-sm font-semibold text-gray-900 truncate">{{ selectedShipping.name }}</span>
                                        <span v-if="selectedShipping.description" class="block text-xs text-gray-500 truncate">{{ selectedShipping.id === 'pickup' ? selectedShipping.description : `Estimasi ${selectedShipping.description}` }}</span>
                                    </template>
                                    <template v-else>
                                        <span class="block text-sm font-semibold text-red-700">Pilih pengiriman</span>
                                        <span class="block text-xs text-gray-500">{{ shippingMethods.length }} pilihan kurir tersedia</span>
                                    </template>
                                </span>
                                <span v-if="selectedShipping" class="text-sm font-semibold text-gray-900 whitespace-nowrap">{{ Number(selectedShipping.price) === 0 ? 'Gratis' : formatPrice(selectedShipping.price) }}</span>
                                <ChevronRight class="w-4 h-4 text-gray-400 flex-shrink-0" aria-hidden="true" />
                            </button>
                            <p v-else-if="!shippingError" class="flex items-center gap-2 text-sm text-gray-500">
                                <Truck class="w-4 h-4 flex-shrink-0" aria-hidden="true" />
                                Lengkapi alamat untuk melihat pilihan kurir dan ongkos kirim.
                            </p>
                        </div>

                        <!-- Catatan untuk penjual -->
                        <div class="border-t border-gray-100 px-4 py-2">
                            <button
                                v-if="!showNotes"
                                type="button"
                                class="flex items-center gap-1.5 h-10 text-sm font-semibold text-red-600"
                                @click="openNotes"
                            >
                                <Plus class="w-4 h-4" aria-hidden="true" /> Tambah catatan (ukuran, desain, dll.)
                            </button>
                            <div v-else class="py-1">
                                <label for="checkout-notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan untuk penjual</label>
                                <textarea
                                    id="checkout-notes"
                                    v-model="form.notes"
                                    rows="2"
                                    maxlength="500"
                                    class="w-full px-3 py-2.5 border border-gray-300 rounded-xl text-base focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                    placeholder="Mis. ukuran 3x1 m, file desain dikirim via WhatsApp"
                                ></textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Voucher: satu baris -->
                    <section aria-label="Voucher" class="bg-white rounded-2xl border border-gray-100">
                        <div v-if="appliedVoucher" class="flex items-center gap-3 pl-4 pr-2 py-2">
                            <Ticket class="w-5 h-5 text-green-600 flex-shrink-0" aria-hidden="true" />
                            <button type="button" aria-haspopup="dialog" class="flex-1 min-w-0 text-left py-1" @click="goToVouchers">
                                <span class="block text-sm font-semibold text-green-700">
                                    <template v-if="voucherDiscount > 0">Hemat {{ formatPrice(voucherDiscount) }}</template>
                                    <template v-else>Voucher dipakai</template>
                                </span>
                                <span class="block text-xs text-gray-500 truncate">{{ appliedVoucher.code }} · {{ appliedVoucher.name }}</span>
                                <span v-if="appliedVoucher.type === 'shipping' && !hasShippingSelected" class="block text-xs text-gray-500">Potongan ongkir dihitung setelah memilih pengiriman.</span>
                            </button>
                            <button
                                type="button"
                                aria-label="Hapus voucher"
                                class="w-10 h-10 flex items-center justify-center rounded-full text-gray-400 hover:text-red-600 hover:bg-red-50"
                                @click="removeVoucher"
                            >
                                <X class="w-5 h-5" aria-hidden="true" />
                            </button>
                        </div>
                        <button
                            v-else
                            type="button"
                            aria-haspopup="dialog"
                            class="w-full flex items-center gap-3 px-4 min-h-14 text-left rounded-2xl hover:bg-gray-50"
                            @click="goToVouchers"
                        >
                            <Ticket class="w-5 h-5 text-red-600 flex-shrink-0" aria-hidden="true" />
                            <span class="flex-1 min-w-0">
                                <span class="block text-sm font-semibold text-gray-900">Pakai voucher</span>
                                <span v-if="props.activeVouchers.length" class="block text-xs text-gray-500">{{ props.activeVouchers.length }} voucher tersedia</span>
                            </span>
                            <ChevronRight class="w-4 h-4 text-gray-400" aria-hidden="true" />
                        </button>
                        <p v-if="!appliedVoucher && voucherMessage" role="alert" class="px-4 pb-3 text-sm text-red-600">{{ voucherMessage }}</p>
                    </section>

                    <!-- Metode pembayaran: satu baris, pilihan lengkap di lembar bawah -->
                    <section aria-labelledby="co-payment-title" class="bg-white rounded-2xl border border-gray-100">
                        <h2 id="co-payment-title" class="px-4 pt-3 text-xs font-bold uppercase tracking-wide text-gray-500">Metode Pembayaran</h2>
                        <p v-if="paymentTestMode" role="note" class="mx-4 mt-3 rounded-xl border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900"><strong>MODE UJI COBA</strong> – pembayaran VA/QRIS di sini tidak sungguhan dan tidak akan diproses.</p>
                        <p v-if="noPaymentAvailable" role="alert" class="mx-4 my-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
                            Toko belum bisa menerima pembayaran online. Silakan hubungi toko untuk memesan.
                        </p>
                        <button
                            v-else
                            id="checkout-payment"
                            type="button"
                            aria-haspopup="dialog"
                            class="w-full flex items-center gap-3 px-4 py-3 text-left rounded-b-2xl hover:bg-gray-50"
                            @click="showPaymentSheet = true"
                        >
                            <span class="w-12 h-9 flex-shrink-0 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center px-1">
                                <img v-if="selectedPayment?.logo" :src="selectedPayment.logo" alt="" class="max-w-full max-h-full object-contain" />
                                <CreditCard v-else class="w-5 h-5 text-gray-400" aria-hidden="true" />
                            </span>
                            <span class="flex-1 min-w-0">
                                <span class="block text-sm font-semibold text-gray-900">{{ selectedPayment?.name || 'Pilih metode pembayaran' }}</span>
                                <span v-if="selectedPayment" class="block text-xs text-gray-500">{{ selectedPayment.note }}</span>
                            </span>
                            <span class="flex items-center text-sm font-semibold text-red-600 flex-shrink-0">
                                Ganti <ChevronRight class="w-4 h-4" aria-hidden="true" />
                            </span>
                        </button>
                        <div
                            v-if="form.paymentMethod === 'midtrans' && midtransError"
                            role="alert"
                            class="mx-4 mb-3 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-3"
                        >
                            <p class="flex-1 text-sm text-red-700">{{ midtransError }}</p>
                            <button
                                type="button"
                                class="h-9 shrink-0 rounded-lg border border-red-300 bg-white px-3 text-sm font-semibold text-red-700 hover:bg-red-50"
                                @click="loadMidtransSnap()"
                            >
                                Coba lagi
                            </button>
                        </div>
                        <!-- Rekening tujuan transfer manual -->
                        <div v-if="form.paymentMethod === 'bank_transfer' && selectedBankAccount" class="mx-4 mb-3 rounded-xl border border-green-100 bg-green-50 p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-900 tracking-wider break-all">{{ selectedBankAccount.account_number }}</p>
                                <p class="text-xs text-green-800">a.n. {{ selectedBankAccount.account_name }}</p>
                            </div>
                            <button
                                type="button"
                                :aria-label="`Salin nomor rekening ${selectedBankAccount.bank_name}`"
                                aria-live="polite"
                                class="flex-shrink-0 h-9 px-3 rounded-lg bg-white border border-green-200 text-sm font-semibold text-green-700 hover:bg-green-100"
                                @click="copyAccountNumber(selectedBankAccount.account_number)"
                            >
                                {{ copiedAccount === selectedBankAccount.account_number ? 'Tersalin ✓' : 'Salin' }}
                            </button>
                        </div>
                    </section>
                    </div> <!-- closes lg:col-span-8 -->

                    <!-- Kolom kanan: ringkasan -->
                    <div class="lg:col-span-4 space-y-3 lg:sticky lg:top-24 pb-24 lg:pb-0">
                        <section aria-labelledby="co-summary-title" class="bg-white rounded-2xl border border-gray-100 p-4">
                            <h2 id="co-summary-title" class="text-xs lg:text-sm font-bold uppercase tracking-wide text-gray-500 mb-3">Ringkasan Belanja</h2>

                            <dl class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <dt class="text-gray-600">Harga ({{ totalQuantity }} barang)</dt>
                                    <dd class="font-medium text-gray-900">{{ formatPrice(subtotal) }}</dd>
                                </div>
                                <div v-if="!isAllDigital" class="flex justify-between">
                                    <dt class="text-gray-600">Ongkos kirim</dt>
                                    <dd v-if="isLoadingShipping" class="text-gray-500">Menghitung...</dd>
                                    <dd v-else-if="!hasShippingSelected" class="text-gray-500">Pilih kurir</dd>
                                    <dd v-else class="font-medium text-gray-900">{{ formatPrice(shippingCost) }}</dd>
                                </div>
                                <div v-if="isAllDigital" class="flex justify-between">
                                    <dt class="text-gray-600">Pengiriman file</dt>
                                    <dd class="font-medium text-green-700">Gratis</dd>
                                </div>
                                <div v-if="voucherDiscount > 0" class="flex justify-between">
                                    <dt class="text-gray-600">Diskon voucher</dt>
                                    <dd class="font-medium text-green-700">-{{ formatPrice(voucherDiscount) }}</dd>
                                </div>
                                <div class="flex justify-between items-baseline border-t border-gray-100 pt-3 mt-1">
                                    <dt class="font-semibold text-gray-900">
                                        Total
                                        <span v-if="!isAllDigital && !hasShippingSelected" class="block text-xs font-normal text-gray-500">belum termasuk ongkir</span>
                                    </dt>
                                    <dd class="text-lg font-bold text-red-600">{{ formatPrice(total) }}</dd>
                                </div>
                            </dl>

                            <template v-if="!showMidtransEmbedded">
                                <!-- HP: satu baris menempel di bawah (sama dengan bilah keranjang) -->
                                <div class="fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 px-4 pt-2 pb-[calc(0.5rem+env(safe-area-inset-bottom))] shadow-[0_-4px_12px_rgba(0,0,0,0.06)] flex items-center gap-3 lg:block lg:static lg:mt-4 lg:border-none lg:p-0 lg:bg-transparent z-[45] lg:shadow-none">
                                    <div class="flex-1 min-w-0 lg:hidden" aria-live="polite">
                                        <p class="text-[11px] leading-tight text-gray-500">
                                            Total Pembayaran<template v-if="!isAllDigital && !hasShippingSelected">, belum ongkir</template>
                                        </p>
                                        <p class="text-lg font-bold leading-tight text-red-600">{{ formatPrice(total) }}</p>
                                    </div>
                                    <button
                                        @click="submitOrder()"
                                        :disabled="isProcessing || noPaymentAvailable"
                                        class="flex-shrink-0 h-12 lg:w-full bg-red-600 text-white px-6 rounded-xl font-bold hover:bg-red-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors flex items-center justify-center gap-2 text-base"
                                    >
                                        <div v-if="isProcessing" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" aria-hidden="true"></div>
                                        <span>{{ isProcessing ? 'Memproses...' : 'Buat Pesanan' }}</span>
                                    </button>
                                </div>
                                <p class="hidden lg:flex items-center justify-center gap-1.5 mt-3 text-xs text-gray-500">
                                    <Lock class="w-3.5 h-3.5 text-green-600" aria-hidden="true" /> Data dan pembayaran Anda terlindungi
                                </p>
                                <p class="mt-3 text-xs text-center text-gray-600">
                                    Dengan membuat pesanan, Anda menyetujui
                                    <a href="/syarat-ketentuan" target="_blank" class="text-red-700 underline">Syarat &amp; Ketentuan</a>
                                    dan
                                    <a href="/kebijakan-refund" target="_blank" class="text-red-700 underline">Kebijakan Refund</a>.
                                </p>
                            </template>
                            <template v-else>
                                <div class="p-2 bg-blue-50 border border-blue-100 rounded-xl my-4">
                                    <p class="text-xs text-blue-700 font-bold text-center">Silakan selesaikan pembayaran di bawah ini:</p>
                                </div>
                                <div id="snap-container" class="w-full min-h-[600px] bg-white rounded-2xl border border-gray-100 overflow-hidden">
                                    <!-- Midtrans Snap will be embedded here -->
                                </div>
                                <button
                                    @click="showMidtransEmbedded = false"
                                    class="w-full mt-4 h-11 text-sm font-bold text-gray-600 hover:text-gray-800 transition-colors border border-gray-200 rounded-xl"
                                >
                                    Ganti Metode Pembayaran
                                </button>
                            </template>
                        </section>
                    </div> <!-- closes lg:col-span-4 -->
                </div> <!-- closes v-else grid -->
            </div> <!-- closes px-4 max-w-7xl -->
        </div> <!-- closes bg-gray-50 -->

    <!-- Address Selector Modal -->
        <div v-if="showAddressSelector" class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-[70]" @click.self="showAddressSelector = false">
            <div role="dialog" aria-modal="true" aria-label="Pilih alamat" class="bg-white rounded-t-2xl sm:rounded-2xl max-w-md w-full sm:mx-4 max-h-[85vh] overflow-y-auto pb-[env(safe-area-inset-bottom)]">
                <div class="p-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Pilih Alamat</h3>
                        <button
                            type="button"
                            aria-label="Tutup"
                            @click="showAddressSelector = false"
                            class="w-10 h-10 -mr-2 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100"
                        >
                            <X class="w-5 h-5" aria-hidden="true" />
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

        <!-- Lembar pilihan pengiriman (HP: dari bawah, desktop: di tengah) -->
        <div
            v-if="showShippingSheet"
            class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center bg-black/50"
            @click.self="showShippingSheet = false"
        >
            <div role="dialog" aria-modal="true" aria-labelledby="sheet-shipping-title" class="w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl max-h-[85vh] flex flex-col pb-[env(safe-area-inset-bottom)]">
                <div class="flex items-center justify-between pl-4 pr-2 h-14 border-b border-gray-100 flex-shrink-0">
                    <h3 id="sheet-shipping-title" class="text-base font-bold text-gray-900">Pilih Pengiriman</h3>
                    <button type="button" aria-label="Tutup" class="w-10 h-10 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100" @click="showShippingSheet = false">
                        <X class="w-5 h-5" aria-hidden="true" />
                    </button>
                </div>
                <ul class="overflow-y-auto divide-y divide-gray-100" role="radiogroup" aria-labelledby="sheet-shipping-title">
                    <li v-for="method in shippingMethods" :key="method.id">
                        <button
                            type="button"
                            role="radio"
                            :aria-checked="form.shippingMethod === method.id"
                            :class="['w-full flex items-center gap-3 px-4 py-3 min-h-14 text-left hover:bg-gray-50', form.shippingMethod === method.id ? 'bg-red-50/60' : '']"
                            @click="chooseShipping(method.id)"
                        >
                            <img v-if="method.logo" :src="method.logo" alt="" class="w-10 h-10 flex-shrink-0 rounded-lg border border-gray-100 bg-white object-contain p-0.5" loading="lazy" />
                            <span class="flex-1 min-w-0">
                                <span class="flex items-center gap-2 text-sm font-semibold text-gray-900">
                                    {{ method.name }}
                                    <span
                                        v-if="shippingBadges[method.id]"
                                        :class="['rounded px-1.5 py-0.5 text-[11px] font-semibold leading-none', shippingBadges[method.id] === 'Termurah' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700']"
                                    >{{ shippingBadges[method.id] }}</span>
                                </span>
                                <span v-if="method.description" class="block text-xs text-gray-500">{{ method.id === 'pickup' ? method.description : `Estimasi ${method.description}` }}</span>
                                <span v-if="method.note" class="block text-xs text-gray-500">{{ method.note }}</span>
                            </span>
                            <span class="text-right whitespace-nowrap">
                                <span v-if="method.original_price" class="block text-xs text-gray-400 line-through">{{ formatPrice(method.original_price) }}</span>
                                <span :class="['text-sm font-semibold', method.free_shipping ? 'text-green-600' : 'text-gray-900']">{{ Number(method.price) === 0 ? 'Gratis' : formatPrice(method.price) }}</span>
                            </span>
                            <span
                                :class="['w-5 h-5 rounded-full border-2 flex-shrink-0 flex items-center justify-center', form.shippingMethod === method.id ? 'border-red-600' : 'border-gray-300']"
                                aria-hidden="true"
                            >
                                <span v-if="form.shippingMethod === method.id" class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Lembar pilihan pembayaran -->
        <div
            v-if="showPaymentSheet"
            class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center bg-black/50"
            @click.self="showPaymentSheet = false"
        >
            <div role="dialog" aria-modal="true" aria-labelledby="sheet-payment-title" class="w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl max-h-[85vh] flex flex-col pb-[env(safe-area-inset-bottom)]">
                <div class="flex items-center justify-between pl-4 pr-2 h-14 border-b border-gray-100 flex-shrink-0">
                    <h3 id="sheet-payment-title" class="text-base font-bold text-gray-900">Metode Pembayaran</h3>
                    <button type="button" aria-label="Tutup" class="w-10 h-10 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100" @click="showPaymentSheet = false">
                        <X class="w-5 h-5" aria-hidden="true" />
                    </button>
                </div>
                <div class="overflow-y-auto">
                    <template v-if="midtransAvailable">
                    <p v-if="paymentTestMode" role="note" class="mx-4 mt-3 rounded-xl border border-amber-300 bg-amber-50 p-3 text-sm text-amber-900"><strong>MODE UJI COBA</strong> – pembayaran VA/QRIS di sini tidak sungguhan dan tidak akan diproses.</p>
                    <p id="pay-auto-title" class="px-4 pt-3 pb-1 text-xs font-bold uppercase tracking-wide text-gray-500">Dicek otomatis</p>
                    <ul class="divide-y divide-gray-100" role="radiogroup" aria-labelledby="pay-auto-title">
                        <li v-for="payment in midtransPayments" :key="payment.id">
                            <button
                                type="button"
                                role="radio"
                                :aria-checked="form.paymentMethod === 'midtrans' && form.midtransType === payment.type"
                                class="w-full flex items-center gap-3 px-4 py-3 min-h-14 text-left hover:bg-gray-50"
                                @click="pickMidtrans(payment.type)"
                            >
                                <span class="w-12 h-9 flex-shrink-0 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center px-1">
                                    <img :src="payment.logo" alt="" class="max-w-full max-h-full object-contain" />
                                </span>
                                <span class="flex-1 min-w-0">
                                    <span class="block text-sm font-semibold text-gray-900">{{ paymentLabel(payment) }}</span>
                                    <span class="block text-xs text-gray-500">{{ payment.type === 'qris' ? 'Bayar dari e-wallet atau m-banking apa saja' : 'Terkonfirmasi otomatis dalam hitungan detik' }}</span>
                                </span>
                                <span
                                    :class="['w-5 h-5 rounded-full border-2 flex-shrink-0 flex items-center justify-center', form.paymentMethod === 'midtrans' && form.midtransType === payment.type ? 'border-red-600' : 'border-gray-300']"
                                    aria-hidden="true"
                                >
                                    <span v-if="form.paymentMethod === 'midtrans' && form.midtransType === payment.type" class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                                </span>
                            </button>
                        </li>
                    </ul>
                    </template>

                    <template v-if="activeBankAccounts.length > 0">
                        <p id="pay-manual-title" class="px-4 pt-4 pb-1 text-xs font-bold uppercase tracking-wide text-gray-500">Transfer manual</p>
                        <ul class="divide-y divide-gray-100" role="radiogroup" aria-labelledby="pay-manual-title">
                            <li v-for="account in activeBankAccounts" :key="account.id">
                                <button
                                    type="button"
                                    role="radio"
                                    :aria-checked="form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id"
                                    class="w-full flex items-center gap-3 px-4 py-3 min-h-14 text-left hover:bg-gray-50"
                                    @click="pickBank(account)"
                                >
                                    <span class="w-12 h-9 flex-shrink-0 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center px-1">
                                        <img v-if="getBankLogo(account.bank_name)" :src="getBankLogo(account.bank_name)!" alt="" class="max-w-full max-h-full object-contain" />
                                        <Banknote v-else class="w-5 h-5 text-gray-400" aria-hidden="true" />
                                    </span>
                                    <span class="flex-1 min-w-0">
                                        <span class="block text-sm font-semibold text-gray-900">Transfer {{ account.bank_name }}</span>
                                        <span class="block text-xs text-gray-500">Dicek manual oleh toko</span>
                                    </span>
                                    <span
                                        :class="['w-5 h-5 rounded-full border-2 flex-shrink-0 flex items-center justify-center', form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id ? 'border-red-600' : 'border-gray-300']"
                                        aria-hidden="true"
                                    >
                                        <span v-if="form.paymentMethod === 'bank_transfer' && selectedBankAccount?.id === account.id" class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                                    </span>
                                </button>
                            </li>
                        </ul>
                    </template>
                    <div class="h-3"></div>
                </div>
            </div>
        </div>

        <!-- Voucher Selection Modal -->
        <div v-if="showVouchersModal" class="fixed inset-0 z-[70] flex items-end sm:items-center justify-center bg-black/50 sm:p-4" @click.self="closeVouchersModal">
            <div
                role="dialog"
                aria-modal="true"
                aria-labelledby="voucher-modal-title"
                class="bg-white rounded-t-2xl sm:rounded-2xl w-full sm:max-w-2xl max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden shadow-2xl pb-[env(safe-area-inset-bottom)]"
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
