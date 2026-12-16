<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { CheckCircle2, AlertTriangle, XCircle, FlaskConical, Copy, Check, Loader2, PlugZap, Banknote, ExternalLink } from 'lucide-vue-next';
import { alertSuccess } from '@/lib/sweetalert';

type MidtransState = 'live' | 'test' | 'sandbox' | 'hidden' | 'off';

const props = defineProps<{
    status: {
        midtrans: MidtransState;
        channels: string[];
        manual_accounts: number;
        placeholder_accounts: number;
    };
    form: {
        merchant_id: string;
        client_key: string;
        is_production: boolean;
        sandbox_on_live: boolean;
        channels: string[];
    };
    serverKeyHint: string | null;
    channelOptions: { value: string; label: string }[];
    notificationUrl: string;
    finishUrl: string;
    isLiveSite: boolean;
}>();

const form = useForm({
    merchant_id: props.form.merchant_id,
    client_key: props.form.client_key,
    server_key: '',
    is_production: props.form.is_production,
    sandbox_on_live: props.form.sandbox_on_live,
    channels: [...props.form.channels],
});

const statusInfo = computed(() => {
    switch (props.status.midtrans) {
        case 'live':
            return { tone: 'green', icon: CheckCircle2, title: 'VA & QRIS aktif (production)', text: 'Pembeli bisa membayar otomatis dengan metode yang dicentang di bawah. Pembayaran terkonfirmasi sendiri lewat notifikasi Midtrans.' };
        case 'test':
            return { tone: 'amber', icon: FlaskConical, title: 'Mode uji coba menyala', text: 'Pembeli melihat VA/QRIS sandbox bertanda "MODE UJI COBA". Pembayaran ini tidak sungguhan: matikan setelah selesai menguji.' };
        case 'sandbox':
            return { tone: 'blue', icon: FlaskConical, title: 'Sandbox (situs pengujian)', text: 'Kunci sandbox aktif di situs pengujian ini. Di situs live, kunci sandbox otomatis disembunyikan.' };
        case 'hidden':
            return { tone: 'red', icon: XCircle, title: 'VA & QRIS disembunyikan dari pembeli', text: 'Kunci yang tersimpan adalah kunci sandbox, jadi tidak ditawarkan di situs live. Isi kunci production dan centang "Mode Production", atau nyalakan mode uji coba untuk mencoba.' };
        default:
            return { tone: 'red', icon: XCircle, title: 'VA & QRIS belum aktif', text: 'Kunci Midtrans belum diisi atau tidak ada metode yang dicentang.' };
    }
});

const toneClass: Record<string, string> = {
    green: 'border-green-200 bg-green-50 text-green-800',
    amber: 'border-amber-300 bg-amber-50 text-amber-900',
    blue: 'border-blue-200 bg-blue-50 text-blue-800',
    red: 'border-red-200 bg-red-50 text-red-800',
};

// Peringatan langsung saat kunci tidak cocok dengan mode
const keyModeWarning = computed(() => {
    const key = form.client_key.trim();
    if (!key) return '';
    const sandboxKey = key.startsWith('SB-');
    if (form.is_production && sandboxKey) return 'Client Key ini kunci sandbox (SB-...), padahal "Mode Production" dicentang.';
    if (!form.is_production && !sandboxKey) return 'Client Key ini kunci production, padahal "Mode Production" tidak dicentang.';
    return '';
});

const toggleChannel = (value: string) => {
    form.channels = form.channels.includes(value) ? form.channels.filter((c) => c !== value) : [...form.channels, value];
};

const submit = () => {
    form.post('/admin/settings/payments', {
        preserveScroll: true,
        onSuccess: () => {
            form.server_key = '';
            form.defaults();
            testResult.value = null;
            alertSuccess('Tersimpan', 'Pengaturan pembayaran sudah diperbarui.');
        },
    });
};

// Uji koneksi memakai kunci yang sudah TERSIMPAN
const testing = ref(false);
const testResult = ref<{ ok: boolean; message: string } | null>(null);
const testConnection = async () => {
    testing.value = true;
    testResult.value = null;
    try {
        const token = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement | null)?.content ?? '';
        const response = await fetch('/admin/settings/payments/test', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        testResult.value = response.ok
            ? await response.json()
            : { ok: false, message: response.status === 429 ? 'Terlalu sering mencoba. Tunggu satu menit.' : `Gagal menguji (HTTP ${response.status}).` };
    } catch {
        testResult.value = { ok: false, message: 'Gagal menghubungi server. Periksa koneksi internet Anda.' };
    } finally {
        testing.value = false;
    }
};

const copied = ref('');
const copy = async (text: string) => {
    try {
        await navigator.clipboard.writeText(text);
        copied.value = text;
        setTimeout(() => (copied.value = ''), 2000);
    } catch {
        window.prompt('Salin URL ini:', text);
    }
};

const inputClass = 'w-full rounded-lg border border-gray-300 px-3 py-2 font-mono text-sm focus:border-green-500 focus:ring-2 focus:ring-green-500';
</script>

<template>
    <Head title="Pengaturan Pembayaran" />
    <AdminLayout>
        <div class="mx-auto max-w-4xl space-y-6 p-4 md:p-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Pengaturan Pembayaran</h1>
                <p class="text-sm text-gray-600">Atur pembayaran otomatis Virtual Account & QRIS (Midtrans) dan lihat status transfer manual.</p>
            </div>

            <!-- Status -->
            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border p-4" :class="toneClass[statusInfo.tone]">
                    <div class="mb-1 flex items-center gap-2 font-semibold">
                        <component :is="statusInfo.icon" class="h-5 w-5 shrink-0" />
                        {{ statusInfo.title }}
                    </div>
                    <p class="text-sm">{{ statusInfo.text }}</p>
                </div>
                <div class="rounded-xl border p-4" :class="status.manual_accounts ? toneClass.green : toneClass.red">
                    <div class="mb-1 flex items-center gap-2 font-semibold">
                        <Banknote class="h-5 w-5 shrink-0" />
                        Transfer manual:
                        {{ status.manual_accounts ? `${status.manual_accounts} rekening aktif` : 'belum aktif' }}
                    </div>
                    <p class="text-sm">
                        <template v-if="status.manual_accounts">Pembeli bisa memilih transfer bank ke rekening Anda.</template>
                        <template v-else>
                            Belum ada rekening asli. {{ status.placeholder_accounts ? `${status.placeholder_accounts} rekening contoh dari template disembunyikan dari pembeli.` : '' }}
                        </template>
                        <Link href="/admin/bank-accounts" class="ml-1 font-semibold underline">Kelola rekening</Link>
                    </p>
                </div>
            </div>

            <form class="space-y-6" @submit.prevent="submit">
                <!-- Kunci Midtrans -->
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="mb-1 text-lg font-semibold text-gray-900">Kunci Midtrans</h2>
                    <p class="mb-5 text-sm text-gray-600">
                        Ambil di dashboard Midtrans:
                        <strong>Settings → Access Keys</strong>. Kunci sandbox diawali <code class="rounded bg-gray-100 px-1">SB-</code>,
                        kunci production tidak.
                        <a href="https://dashboard.midtrans.com/settings/config_info" target="_blank" rel="noopener" class="inline-flex items-center gap-1 font-medium text-green-700 underline">
                            Buka dashboard <ExternalLink class="h-3 w-3" />
                        </a>
                    </p>

                    <label class="mb-5 flex cursor-pointer items-start gap-3 rounded-lg border p-3" :class="form.is_production ? 'border-green-300 bg-green-50' : 'border-gray-200'">
                        <input v-model="form.is_production" type="checkbox" class="mt-1 h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500" />
                        <span>
                            <span class="block font-medium text-gray-900">Mode Production (pembayaran sungguhan)</span>
                            <span class="block text-sm text-gray-600">Centang bila memakai kunci production. Biarkan kosong untuk kunci sandbox (uji coba).</span>
                        </span>
                    </label>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="merchant_id" class="mb-1 block text-sm font-medium text-gray-700">Merchant ID</label>
                            <input id="merchant_id" v-model="form.merchant_id" type="text" autocomplete="off" placeholder="G123456789" :class="[inputClass, form.errors.merchant_id && 'border-red-500']" />
                            <p v-if="form.errors.merchant_id" class="mt-1 text-sm text-red-600">{{ form.errors.merchant_id }}</p>
                        </div>
                        <div>
                            <label for="client_key" class="mb-1 block text-sm font-medium text-gray-700">Client Key</label>
                            <input
                                id="client_key"
                                v-model="form.client_key"
                                type="text"
                                autocomplete="off"
                                :placeholder="form.is_production ? 'Mid-client-...' : 'SB-Mid-client-...'"
                                :class="[inputClass, form.errors.client_key && 'border-red-500']"
                            />
                            <p v-if="form.errors.client_key" class="mt-1 text-sm text-red-600">{{ form.errors.client_key }}</p>
                        </div>
                        <div>
                            <label for="server_key" class="mb-1 block text-sm font-medium text-gray-700">Server Key</label>
                            <input
                                id="server_key"
                                v-model="form.server_key"
                                type="password"
                                autocomplete="new-password"
                                :placeholder="serverKeyHint ? 'Kosongkan bila tidak diganti' : form.is_production ? 'Mid-server-...' : 'SB-Mid-server-...'"
                                :class="[inputClass, form.errors.server_key && 'border-red-500']"
                            />
                            <p v-if="serverKeyHint" class="mt-1 text-xs text-gray-500">Tersimpan: <span class="font-mono">{{ serverKeyHint }}</span></p>
                            <p v-if="form.errors.server_key" class="mt-1 text-sm text-red-600">{{ form.errors.server_key }}</p>
                        </div>
                    </div>

                    <p v-if="keyModeWarning" class="mt-3 flex items-start gap-2 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">
                        <AlertTriangle class="mt-0.5 h-4 w-4 shrink-0" /> {{ keyModeWarning }}
                    </p>

                    <label
                        v-if="isLiveSite && !form.is_production"
                        class="mt-5 flex cursor-pointer items-start gap-3 rounded-lg border border-amber-300 bg-amber-50 p-3"
                    >
                        <input v-model="form.sandbox_on_live" type="checkbox" class="mt-1 h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500" />
                        <span>
                            <span class="block font-medium text-amber-900">Mode uji coba di situs live</span>
                            <span class="block text-sm text-amber-800">
                                Tampilkan VA/QRIS sandbox di checkout untuk mencoba alur pembayaran. Pembeli melihat label "MODE UJI COBA" dan
                                pembayarannya tidak sungguhan. Matikan setelah selesai menguji.
                            </span>
                        </span>
                    </label>
                </section>

                <!-- Metode -->
                <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="mb-1 text-lg font-semibold text-gray-900">Metode yang Ditawarkan ke Pembeli</h2>
                    <p class="mb-4 text-sm text-gray-600">
                        Centang metode yang sudah aktif di akun Midtrans Anda (dashboard Midtrans → <strong>Settings → Payment</strong>). Metode yang
                        tidak dicentang tidak muncul di checkout.
                    </p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label
                            v-for="option in channelOptions"
                            :key="option.value"
                            class="flex cursor-pointer items-center gap-3 rounded-lg border p-3 transition-colors"
                            :class="form.channels.includes(option.value) ? 'border-green-400 bg-green-50' : 'border-gray-200 hover:bg-gray-50'"
                        >
                            <input
                                type="checkbox"
                                :checked="form.channels.includes(option.value)"
                                class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500"
                                @change="toggleChannel(option.value)"
                            />
                            <span class="font-medium text-gray-900">{{ option.label }}</span>
                        </label>
                    </div>
                    <p v-if="form.errors.channels" class="mt-2 text-sm text-red-600">{{ form.errors.channels }}</p>
                </section>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-gray-500"><span v-if="form.isDirty">Ada perubahan yang belum disimpan.</span></p>
                    <button
                        type="submit"
                        :disabled="form.processing || !form.isDirty"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-5 py-2.5 font-semibold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <Loader2 v-if="form.processing" class="h-4 w-4 animate-spin" />
                        Simpan Pengaturan
                    </button>
                </div>
            </form>

            <!-- Uji koneksi -->
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:p-6">
                <h2 class="mb-1 text-lg font-semibold text-gray-900">Uji Koneksi</h2>
                <p class="mb-4 text-sm text-gray-600">Cek apakah Server Key yang <strong>sudah tersimpan</strong> diterima Midtrans. Simpan perubahan dulu sebelum menguji.</p>
                <button
                    type="button"
                    :disabled="testing || form.isDirty"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-800 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
                    @click="testConnection"
                >
                    <Loader2 v-if="testing" class="h-4 w-4 animate-spin" />
                    <PlugZap v-else class="h-4 w-4" />
                    Uji Koneksi Midtrans
                </button>
                <p
                    v-if="testResult"
                    class="mt-3 flex items-start gap-2 rounded-lg p-3 text-sm"
                    :class="testResult.ok ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800'"
                    role="status"
                >
                    <CheckCircle2 v-if="testResult.ok" class="mt-0.5 h-4 w-4 shrink-0" />
                    <XCircle v-else class="mt-0.5 h-4 w-4 shrink-0" />
                    {{ testResult.message }}
                </p>
            </section>

            <!-- URL untuk dashboard Midtrans -->
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm md:p-6">
                <h2 class="mb-1 text-lg font-semibold text-gray-900">URL untuk Dashboard Midtrans</h2>
                <p class="mb-4 text-sm text-gray-600">
                    Isi di dashboard Midtrans → <strong>Settings → Payment → Notification URL</strong> (untuk mode sandbox dan production masing-masing),
                    agar status pesanan berubah otomatis menjadi lunas.
                </p>
                <div class="space-y-3">
                    <div v-for="item in [{ label: 'Payment Notification URL', url: notificationUrl }, { label: 'Finish Redirect URL', url: finishUrl }]" :key="item.label">
                        <p class="mb-1 text-sm font-medium text-gray-700">{{ item.label }}</p>
                        <div class="flex items-stretch gap-2">
                            <code class="flex-1 overflow-x-auto rounded-lg bg-gray-100 px-3 py-2 text-sm whitespace-nowrap">{{ item.url }}</code>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1 rounded-lg border border-gray-300 px-3 text-sm hover:bg-gray-50"
                                :aria-label="`Salin ${item.label}`"
                                @click="copy(item.url)"
                            >
                                <Check v-if="copied === item.url" class="h-4 w-4 text-green-600" />
                                <Copy v-else class="h-4 w-4" />
                                {{ copied === item.url ? 'Tersalin' : 'Salin' }}
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </AdminLayout>
</template>
