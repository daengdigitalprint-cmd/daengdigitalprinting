<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { alertError } from '@/lib/sweetalert';
import CheckoutLayout from '@/layouts/CheckoutLayout.vue';
import { 
    ArrowLeft, 
    CreditCard, 
    Banknote, 
    Smartphone, 
    Truck, 
    Shield, 
    CheckCircle,
    Clock,
    AlertCircle,
    Copy,
    ExternalLink
} from 'lucide-vue-next';

interface PaymentMethod {
    id: string;
    name: string;
    description: string;
    icon: any;
    type: 'bank_transfer' | 'ewallet' | 'cod' | 'credit_card';
    isAvailable: boolean;
    processingTime: string;
    fee: number;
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

interface CheckoutItem {
    id: string;
    quantity: number;
    product: {
        id: number;
        name: string;
        price: number;
        image: string;
        stock: number;
    };
}

interface Props {
    checkoutItems?: CheckoutItem[];
    orderNumber?: string;
    total?: number;
    bankAccounts?: BankAccount[];
}

const props = withDefaults(defineProps<Props>(), {
    checkoutItems: () => [],
    orderNumber: () => `TKK-${Date.now()}`,
    total: 0,
    bankAccounts: () => []
});

const selectedPaymentMethod = ref<string>('bank_transfer');
const isProcessing = ref(false);
const showBankDetails = ref(false);
const copiedAccount = ref<string>('');
const selectedBankAccount = ref<BankAccount | null>(null);
const showBankDropdown = ref(false);

// Payment methods
const paymentMethods = ref<PaymentMethod[]>([
    {
        id: 'bank_transfer',
        name: 'Transfer Bank',
        description: 'Transfer ke rekening Daeng Digital Printing',
        icon: Banknote,
        type: 'bank_transfer',
        isAvailable: true,
        processingTime: '1-2 jam',
        fee: 0
    },
    {
        id: 'ewallet',
        name: 'E-Wallet',
        description: 'DANA, OVO, GoPay, LinkAja',
        icon: Smartphone,
        type: 'ewallet',
        isAvailable: true,
        processingTime: 'Instan',
        fee: 0
    },
    {
        id: 'cod',
        name: 'Bayar di Tempat',
        description: 'Bayar saat barang diterima',
        icon: Truck,
        type: 'cod',
        isAvailable: true,
        processingTime: 'Sesuai pengiriman',
        fee: 5000
    },
    {
        id: 'credit_card',
        name: 'Kartu Kredit',
        description: 'Visa, Mastercard, JCB',
        icon: CreditCard,
        type: 'credit_card',
        isAvailable: false,
        processingTime: 'Instan',
        fee: 2500
    }
]);

// Bank accounts from props
const bankAccounts = ref<BankAccount[]>(props.bankAccounts || []);

// Order details from props
const orderDetails = computed(() => ({
    orderNumber: props.orderNumber,
    total: props.total,
    items: props.checkoutItems.map(item => ({
        name: item.product.name,
        quantity: item.quantity,
        price: item.product.price * item.quantity
    }))
}));

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const selectedMethod = computed(() => {
    return paymentMethods.value.find(method => method.id === selectedPaymentMethod.value);
});

const totalWithFee = computed(() => {
    const method = selectedMethod.value;
    return orderDetails.value.total + (method?.fee || 0);
});

const copyAccountNumber = async (accountNumber: string) => {
    try {
        await navigator.clipboard.writeText(accountNumber);
        copiedAccount.value = accountNumber;
        setTimeout(() => {
            copiedAccount.value = '';
        }, 2000);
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
            copiedAccount.value = accountNumber;
            setTimeout(() => {
                copiedAccount.value = '';
            }, 2000);
        } catch (fallbackError) {
            console.error('Fallback copy also failed:', fallbackError);
        }
    }
};

const selectPaymentMethod = (methodId: string) => {
    const method = paymentMethods.value.find(m => m.id === methodId);
    if (method && method.isAvailable) {
        selectedPaymentMethod.value = methodId;
        if (methodId === 'bank_transfer') {
            showBankDetails.value = true;
            // Auto-select first bank account if available
            const activeAccounts = bankAccounts.value.filter(acc => acc.is_active);
            if (activeAccounts.length > 0 && !selectedBankAccount.value) {
                selectedBankAccount.value = activeAccounts[0];
            }
        } else {
            showBankDetails.value = false;
            selectedBankAccount.value = null;
        }
    }
};

const selectBankAccount = (account: BankAccount) => {
    selectedBankAccount.value = account;
    showBankDropdown.value = false;
};

const toggleBankDropdown = () => {
    showBankDropdown.value = !showBankDropdown.value;
};

const proceedToPayment = async () => {
    if (!selectedPaymentMethod.value) {
        alertError('Pilih Pembayaran', 'Pilih metode pembayaran terlebih dahulu');
        return;
    }

    if (selectedPaymentMethod.value === 'bank_transfer' && !selectedBankAccount.value) {
        alertError('Pilih Rekening', 'Pilih rekening bank terlebih dahulu');
        return;
    }

    isProcessing.value = true;
    
    try {
        // Simulate payment processing
        await new Promise(resolve => setTimeout(resolve, 2000));
        
        // Redirect to payment confirmation with real data
        router.visit('/payment/confirmation', {
            method: 'get',
            data: { 
                method: selectedPaymentMethod.value,
                orderNumber: orderDetails.value.orderNumber,
                total: orderDetails.value.total,
                bankAccount: selectedBankAccount.value
            }
        });
    } catch (error) {
        console.error('Payment error:', error);
        alertError('Kesalahan Pembayaran', 'Terjadi kesalahan saat memproses pembayaran');
    } finally {
        isProcessing.value = false;
    }
};

const goBack = () => {
    router.visit('/checkout');
};

// Close dropdown when clicking outside
const closeDropdownOnOutsideClick = (event: Event) => {
    const target = event.target as Element;
    if (!target.closest('.bank-dropdown')) {
        showBankDropdown.value = false;
    }
};

// Add event listener on mount
onMounted(() => {
    document.addEventListener('click', closeDropdownOnOutsideClick);
});

onUnmounted(() => {
    document.removeEventListener('click', closeDropdownOnOutsideClick);
});
</script>

<template>
    <CheckoutLayout>
        <Head title="Pembayaran - Daeng Digital Printing" />

        <div class="px-3 py-4">
            <!-- Header -->
            <div class="mb-4">
                <button
                    @click="goBack"
                    class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-2"
                >
                    <ArrowLeft class="w-4 h-4 mr-2" />
                    Kembali ke Checkout
                </button>
                <h1 class="text-xl font-bold text-gray-900">Pembayaran</h1>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Ringkasan Pesanan</h2>
                
                <div class="space-y-2 mb-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-xs">No. Pesanan</span>
                        <span class="font-medium text-xs">{{ orderDetails.orderNumber }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-xs">Total Belanja</span>
                        <span class="font-medium text-xs">{{ formatPrice(orderDetails.total) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 text-xs">Biaya Layanan</span>
                        <span class="font-medium text-xs">{{ formatPrice(selectedMethod?.fee || 0) }}</span>
                    </div>
                    <div class="border-t border-gray-200 pt-2">
                        <div class="flex justify-between">
                            <span class="font-semibold text-sm">Total Pembayaran</span>
                            <span class="font-bold text-green-600 text-sm">{{ formatPrice(totalWithFee) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="border-t border-gray-200 pt-3">
                    <h3 class="text-xs font-medium text-gray-900 mb-2">Item Pesanan</h3>
                    <div class="space-y-2">
                        <div
                            v-for="item in orderDetails.items"
                            :key="item.name"
                            class="flex justify-between text-xs"
                        >
                            <span class="text-gray-600">{{ item.name }} ({{ item.quantity }})</span>
                            <span class="font-medium">{{ formatPrice(item.price) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Pilih Metode Pembayaran</h2>
                
                <div class="space-y-2">
                    <div
                        v-for="method in paymentMethods"
                        :key="method.id"
                        @click="selectPaymentMethod(method.id)"
                        :class="[
                            'p-3 border rounded-lg cursor-pointer transition-colors',
                            selectedPaymentMethod === method.id
                                ? 'border-green-500 bg-green-50'
                                : 'border-gray-200 hover:border-gray-300',
                            !method.isAvailable && 'opacity-50 cursor-not-allowed'
                        ]"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center">
                                    <component :is="method.icon" class="w-4 h-4 text-gray-600" />
                                </div>
                                <div>
                                    <h3 class="text-sm font-medium text-gray-900">{{ method.name }}</h3>
                                    <p class="text-xs text-gray-600">{{ method.description }}</p>
                                    <div class="flex items-center space-x-4 mt-1">
                                        <span class="text-xs text-gray-500">
                                            <Clock class="w-3 h-3 inline mr-1" />
                                            {{ method.processingTime }}
                                        </span>
                                        <span v-if="method.fee > 0" class="text-xs text-gray-500">
                                            Biaya: {{ formatPrice(method.fee) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div
                                    :class="[
                                        'w-4 h-4 rounded-full border-2',
                                        selectedPaymentMethod === method.id
                                            ? 'border-green-500 bg-green-500'
                                            : 'border-gray-300'
                                    ]"
                                >
                                    <CheckCircle
                                        v-if="selectedPaymentMethod === method.id"
                                        class="w-3 h-3 text-white"
                                    />
                                </div>
                                <AlertCircle
                                    v-if="!method.isAvailable"
                                    class="w-4 h-4 text-yellow-500"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bank Transfer Details -->
            <div
                v-if="selectedPaymentMethod === 'bank_transfer' && showBankDetails"
                class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4"
            >
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Transfer Bank</h2>
                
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
                                v-for="account in bankAccounts.filter(acc => acc.is_active)"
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
                    
                    <div
                        v-if="copiedAccount === selectedBankAccount.account_number"
                        class="mt-2 text-xs text-green-600 font-medium"
                    >
                        ✓ Nomor rekening berhasil disalin!
                    </div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <div class="flex items-start space-x-2">
                        <AlertCircle class="w-4 h-4 text-yellow-600 mt-0.5" />
                        <div>
                            <h4 class="text-xs font-medium text-yellow-800">Penting!</h4>
                            <p class="text-xs text-yellow-700 mt-1">
                                Pastikan transfer sesuai dengan total pembayaran dan simpan bukti transfer untuk konfirmasi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- E-Wallet Details -->
            <div
                v-if="selectedPaymentMethod === 'ewallet'"
                class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 mb-4"
            >
                <h2 class="text-sm font-semibold text-gray-900 mb-3">E-Wallet</h2>
                
                <div class="grid grid-cols-2 gap-3">
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <Smartphone class="w-6 h-6 text-blue-600" />
                        </div>
                        <span class="text-xs font-medium text-gray-900">DANA</span>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <Smartphone class="w-6 h-6 text-purple-600" />
                        </div>
                        <span class="text-xs font-medium text-gray-900">OVO</span>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <Smartphone class="w-6 h-6 text-green-600" />
                        </div>
                        <span class="text-xs font-medium text-gray-900">GoPay</span>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <Smartphone class="w-6 h-6 text-orange-600" />
                        </div>
                        <span class="text-xs font-medium text-gray-900">LinkAja</span>
                    </div>
                </div>
            </div>

            <!-- Security Info -->
            <div class="bg-blue-50 rounded-lg p-3 mb-4">
                <div class="flex items-center space-x-2 mb-1">
                    <Shield class="w-4 h-4 text-blue-600" />
                    <span class="font-medium text-gray-900 text-sm">Pembayaran Aman</span>
                </div>
                <p class="text-xs text-gray-600">Transaksi dilindungi dengan enkripsi SSL dan sistem keamanan terpercaya</p>
            </div>

            <!-- Action Button -->
            <div class="space-y-2">
                <button
                    @click="proceedToPayment"
                    :disabled="isProcessing || !selectedPaymentMethod"
                    class="w-full bg-green-600 text-white py-2 px-3 rounded-lg font-semibold hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors flex items-center justify-center space-x-2 text-sm"
                >
                    <CreditCard class="w-4 h-4" />
                    <span v-if="isProcessing">Memproses...</span>
                    <span v-else>Lanjutkan Pembayaran</span>
                </button>

                <button
                    @click="goBack"
                    class="w-full text-center text-gray-600 hover:text-gray-800 transition-colors text-xs"
                >
                    Kembali ke Checkout
                </button>
            </div>
        </div>
    </CheckoutLayout>
</template> 
