<script setup lang="ts">
import { ref, computed, watch, nextTick, onBeforeUnmount } from 'vue';
import { router } from '@inertiajs/vue3';
import { useShipping } from '../composables/useShipping';
import { Home, User, Phone, ChevronDown, X } from 'lucide-vue-next';

interface Address {
    id?: number;
    name: string;
    phone: string;
    address: string;
    province_id?: number;
    province_name?: string;
    city_id?: number;
    city_name?: string;
    postal_code: string;
    is_primary: boolean;
    district_id?: number;
    district_name?: string;
    subdistrict_id?: number;
    subdistrict_name?: string;
}

interface Props {
    isOpen: boolean;
    address?: Address | null;
    isEdit?: boolean;
    /** Alamat pertama selalu menjadi alamat utama */
    isFirst?: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{ (e: 'close'): void }>();

const {
    provinces,
    cities,
    districts,
    subdistricts,
    isLoading: isShippingLoading,
    error: shippingError,
    regionError,
    loadProvinces,
    loadCities,
    loadDistricts,
    loadSubdistricts,
} = useShipping();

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

type Region = { id: number | string; name: string; postal_code?: string } | null;

const emptyForm = () => ({
    name: '',
    phone: '',
    address: '',
    province: null as Region,
    city: null as Region,
    district: null as Region,
    subdistrict: null as Region,
    postal_code: '',
    is_primary: false,
});

const form = ref(emptyForm());
const errors = ref<Record<string, string>>({});
const isSubmitting = ref(false);
const isPopulating = ref(false);
const firstField = ref<HTMLInputElement | null>(null);

const sameId = (a: unknown, b: unknown) => a != null && b != null && String(a) === String(b);

// Isian wilayah berikutnya dikosongkan saat wilayah di atasnya berubah
const onProvinceChange = async () => {
    form.value.city = form.value.district = form.value.subdistrict = null;
    clearError('province_id');
    if (form.value.province) await loadCities(form.value.province.id as number);
};

const onCityChange = async () => {
    form.value.district = form.value.subdistrict = null;
    clearError('city_id');
    if (!form.value.city) return;
    if (form.value.city.postal_code) form.value.postal_code = form.value.city.postal_code;
    await loadDistricts(form.value.city.id as number);
};

const onDistrictChange = async () => {
    form.value.subdistrict = null;
    clearError('district_id');
    if (form.value.district) await loadSubdistricts(form.value.district.id as number);
};

const onSubdistrictChange = () => clearError('subdistrict_id');

const clearError = (key: string) => {
    if (errors.value[key]) {
        const next = { ...errors.value };
        delete next[key];
        errors.value = next;
    }
};

// Muat wilayah alamat yang diubah; kota, kecamatan, dan kelurahan dimuat bersamaan
const populate = async (address: Address) => {
    form.value.name = address.name || '';
    form.value.phone = address.phone || '';
    form.value.address = address.address || '';
    form.value.postal_code = address.postal_code || '';
    form.value.is_primary = !!address.is_primary;

    const province = provinces.value.find((p) => sameId(p.id, address.province_id));
    if (!province) return;
    form.value.province = province;

    await Promise.all([
        loadCities(province.id),
        address.city_id ? loadDistricts(address.city_id) : null,
        address.district_id ? loadSubdistricts(address.district_id) : null,
    ]);

    form.value.city = cities.value.find((c) => sameId(c.id, address.city_id)) || null;
    form.value.district = form.value.city ? districts.value.find((d) => sameId(d.id, address.district_id)) || null : null;
    form.value.subdistrict = form.value.district
        ? subdistricts.value.find((s) => sameId(s.id, address.subdistrict_id)) || null
        : null;
};

const onKeydown = (event: KeyboardEvent) => {
    if (event.key === 'Escape') handleClose();
};

watch(
    () => props.isOpen,
    async (open) => {
        if (typeof document !== 'undefined') {
            document.body.style.overflow = open ? 'hidden' : '';
            if (open) document.addEventListener('keydown', onKeydown);
            else document.removeEventListener('keydown', onKeydown);
        }
        if (!open) return;

        form.value = emptyForm();
        form.value.is_primary = !!props.isFirst;
        errors.value = {};
        nextTick(() => firstField.value?.focus());

        try {
            if (!provinces.value.length) await loadProvinces();
            if (props.isEdit && props.address) {
                isPopulating.value = true;
                await populate(props.address);
            }
        } finally {
            isPopulating.value = false;
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    if (typeof document !== 'undefined') {
        document.body.style.overflow = '';
        document.removeEventListener('keydown', onKeydown);
    }
});

const normalizedPhone = computed(() => form.value.phone.replace(/[\s\-().]/g, ''));

const validate = () => {
    const e: Record<string, string> = {};
    if (!form.value.name.trim()) e.name = 'Nama penerima wajib diisi.';
    if (!normalizedPhone.value) e.phone = 'Nomor HP wajib diisi.';
    else if (!/^(\+62|62|0)8[0-9]{7,12}$/.test(normalizedPhone.value)) e.phone = 'Nomor HP tidak valid. Contoh: 081234567890.';
    if (form.value.address.trim().length < 10) e.address = 'Sertakan nama jalan dan nomor rumah.';
    if (!form.value.province) e.province_id = 'Pilih provinsi.';
    if (!form.value.city) e.city_id = 'Pilih kota/kabupaten.';
    if (!form.value.district) e.district_id = 'Pilih kecamatan.';
    if (!form.value.subdistrict) e.subdistrict_id = 'Pilih kelurahan/desa.';
    if (!/^[0-9]{5}$/.test(form.value.postal_code.trim())) e.postal_code = 'Kode pos harus 5 angka.';
    errors.value = e;
    return Object.keys(e).length === 0;
};

// Pesan server untuk *_name ditampilkan di isian wilayah yang sama
const mapServerErrors = (serverErrors: Record<string, string>) => {
    const mapped: Record<string, string> = {};
    for (const [key, message] of Object.entries(serverErrors)) {
        mapped[key.replace(/_name$/, '_id').replace(/^city$/, 'city_id')] ??= message;
    }
    return mapped;
};

const focusFirstError = () =>
    nextTick(() => {
        const el = document.querySelector<HTMLElement>('#address-modal [aria-invalid="true"]');
        el?.focus();
    });

const handleSubmit = () => {
    if (isSubmitting.value) return;
    if (!validate()) {
        focusFirstError();
        return;
    }

    isSubmitting.value = true;
    const payload = {
        name: form.value.name.trim(),
        phone: normalizedPhone.value,
        address: form.value.address.trim(),
        province_id: form.value.province?.id,
        province_name: form.value.province?.name,
        city_id: form.value.city?.id,
        city_name: form.value.city?.name,
        city: form.value.city?.name,
        district_id: form.value.district?.id,
        district_name: form.value.district?.name,
        subdistrict_id: form.value.subdistrict?.id,
        subdistrict_name: form.value.subdistrict?.name,
        postal_code: form.value.postal_code.trim(),
        is_primary: form.value.is_primary,
    };
    const options = {
        preserveScroll: true,
        onSuccess: () => emit('close'),
        onError: (serverErrors: Record<string, string>) => {
            errors.value = mapServerErrors(serverErrors);
            focusFirstError();
        },
        onFinish: () => {
            isSubmitting.value = false;
        },
    };

    if (props.isEdit && props.address?.id) router.put(`/addresses/${props.address.id}`, payload, options);
    else router.post('/addresses', payload, options);
};

const handleClose = () => {
    if (isSubmitting.value) return;
    emit('close');
};

const inputClass = (key: string) => [
    'w-full h-11 border rounded-xl text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent disabled:bg-gray-50 disabled:text-gray-400',
    errors.value[key] ? 'border-red-400' : 'border-gray-300',
];

const selectPlaceholder = (label: string, parentChosen: boolean) =>
    isShippingLoading.value && parentChosen ? 'Memuat...' : `Pilih ${label}`;
</script>

<template>
    <div
        v-if="isOpen"
        class="fixed inset-0 z-[60] bg-black/50 flex items-end sm:items-center justify-center"
        @click.self="handleClose"
    >
        <div
            id="address-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="address-modal-title"
            class="bg-white w-full sm:max-w-lg sm:mx-4 rounded-t-3xl sm:rounded-2xl shadow-xl max-h-[92dvh] flex flex-col"
        >
            <div class="flex items-start justify-between gap-3 px-5 sm:px-6 pt-5 pb-4 border-b border-gray-100">
                <div>
                    <h2 id="address-modal-title" class="text-lg font-bold text-gray-900">
                        {{ props.isEdit ? 'Ubah Alamat' : 'Tambah Alamat' }}
                    </h2>
                    <p class="text-sm text-gray-600 mt-0.5">Alamat lengkap sampai kelurahan agar ongkir bisa dihitung.</p>
                </div>
                <button
                    type="button"
                    @click="handleClose"
                    aria-label="Tutup"
                    class="-mr-2 -mt-1 w-10 h-10 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 hover:text-gray-700"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <form id="address-form" @submit.prevent="handleSubmit" class="flex-1 overflow-y-auto px-5 sm:px-6 py-4 space-y-4" novalidate>
                <div v-if="regionError" role="alert" class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-3">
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
                <div v-else-if="shippingError" role="alert" class="bg-red-50 border border-red-200 rounded-xl p-3 text-sm text-red-700">
                    {{ shippingError }}
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="addr-name" class="block text-sm font-medium text-gray-700">Nama Penerima</label>
                        <div class="relative">
                            <User class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" aria-hidden="true" />
                            <input
                                ref="firstField"
                                id="addr-name"
                                v-model="form.name"
                                @input="clearError('name')"
                                type="text"
                                autocomplete="name"
                                placeholder="Nama penerima"
                                maxlength="100"
                                :class="[inputClass('name'), 'pl-10 pr-3']"
                                :aria-invalid="!!errors.name"
                                aria-describedby="addr-name-error"
                            />
                        </div>
                        <p v-if="errors.name" id="addr-name-error" class="text-sm text-red-600">{{ errors.name }}</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="addr-phone" class="block text-sm font-medium text-gray-700">Nomor HP</label>
                        <div class="relative">
                            <Phone class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" aria-hidden="true" />
                            <input
                                id="addr-phone"
                                v-model="form.phone"
                                @input="clearError('phone')"
                                type="tel"
                                inputmode="tel"
                                autocomplete="tel"
                                placeholder="08xxxxxxxxxx"
                                :class="[inputClass('phone'), 'pl-10 pr-3']"
                                :aria-invalid="!!errors.phone"
                                aria-describedby="addr-phone-error"
                            />
                        </div>
                        <p v-if="errors.phone" id="addr-phone-error" class="text-sm text-red-600">{{ errors.phone }}</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="addr-address" class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                    <div class="relative">
                        <Home class="absolute left-3 top-3.5 w-4 h-4 text-gray-400" aria-hidden="true" />
                        <textarea
                            id="addr-address"
                            v-model="form.address"
                            @input="clearError('address')"
                            rows="3"
                            maxlength="500"
                            autocomplete="street-address"
                            placeholder="Nama jalan, nomor rumah, RT/RW, patokan"
                            :class="[inputClass('address'), 'h-auto pl-10 pr-3 py-2.5 resize-none']"
                            :aria-invalid="!!errors.address"
                            aria-describedby="addr-address-error"
                        ></textarea>
                    </div>
                    <p v-if="errors.address" id="addr-address-error" class="text-sm text-red-600">{{ errors.address }}</p>
                </div>

                <p v-if="isPopulating" class="text-sm text-gray-500" role="status">Memuat wilayah alamat...</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="addr-province" class="block text-sm font-medium text-gray-700">Provinsi</label>
                        <div class="relative">
                            <select
                                id="addr-province"
                                v-model="form.province"
                                @change="onProvinceChange"
                                :disabled="isShippingLoading && !provinces.length"
                                :class="[inputClass('province_id'), 'pl-3 pr-10 appearance-none bg-white']"
                                :aria-invalid="!!errors.province_id"
                                aria-describedby="addr-province-error"
                            >
                                <option :value="null">{{ selectPlaceholder('provinsi', true) }}</option>
                                <option v-for="province in provinces" :key="province.id" :value="province">{{ province.name }}</option>
                            </select>
                            <ChevronDown class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" aria-hidden="true" />
                        </div>
                        <p v-if="errors.province_id" id="addr-province-error" class="text-sm text-red-600">{{ errors.province_id }}</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="addr-city" class="block text-sm font-medium text-gray-700">Kota/Kabupaten</label>
                        <div class="relative">
                            <select
                                id="addr-city"
                                v-model="form.city"
                                @change="onCityChange"
                                :disabled="!form.province || isShippingLoading"
                                :class="[inputClass('city_id'), 'pl-3 pr-10 appearance-none bg-white']"
                                :aria-invalid="!!errors.city_id"
                                aria-describedby="addr-city-error"
                            >
                                <option :value="null">{{ selectPlaceholder('kota/kabupaten', !!form.province) }}</option>
                                <option v-for="city in cities" :key="city.id" :value="city">{{ city.name }}</option>
                            </select>
                            <ChevronDown class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" aria-hidden="true" />
                        </div>
                        <p v-if="errors.city_id" id="addr-city-error" class="text-sm text-red-600">{{ errors.city_id }}</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="addr-district" class="block text-sm font-medium text-gray-700">Kecamatan</label>
                        <div class="relative">
                            <select
                                id="addr-district"
                                v-model="form.district"
                                @change="onDistrictChange"
                                :disabled="!form.city || isShippingLoading"
                                :class="[inputClass('district_id'), 'pl-3 pr-10 appearance-none bg-white']"
                                :aria-invalid="!!errors.district_id"
                                aria-describedby="addr-district-error"
                            >
                                <option :value="null">{{ selectPlaceholder('kecamatan', !!form.city) }}</option>
                                <option v-for="district in districts" :key="district.id" :value="district">{{ district.name }}</option>
                            </select>
                            <ChevronDown class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" aria-hidden="true" />
                        </div>
                        <p v-if="errors.district_id" id="addr-district-error" class="text-sm text-red-600">{{ errors.district_id }}</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="addr-subdistrict" class="block text-sm font-medium text-gray-700">Kelurahan/Desa</label>
                        <div class="relative">
                            <select
                                id="addr-subdistrict"
                                v-model="form.subdistrict"
                                @change="onSubdistrictChange"
                                :disabled="!form.district || isShippingLoading"
                                :class="[inputClass('subdistrict_id'), 'pl-3 pr-10 appearance-none bg-white']"
                                :aria-invalid="!!errors.subdistrict_id"
                                aria-describedby="addr-subdistrict-error"
                            >
                                <option :value="null">{{ selectPlaceholder('kelurahan/desa', !!form.district) }}</option>
                                <option v-for="subdistrict in subdistricts" :key="subdistrict.id" :value="subdistrict">{{ subdistrict.name }}</option>
                            </select>
                            <ChevronDown class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" aria-hidden="true" />
                        </div>
                        <p v-if="errors.subdistrict_id" id="addr-subdistrict-error" class="text-sm text-red-600">{{ errors.subdistrict_id }}</p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="addr-postal" class="block text-sm font-medium text-gray-700">Kode Pos</label>
                        <input
                            id="addr-postal"
                            v-model="form.postal_code"
                            @input="clearError('postal_code')"
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="5"
                            autocomplete="postal-code"
                            placeholder="5 angka"
                            :class="[inputClass('postal_code'), 'px-3']"
                            :aria-invalid="!!errors.postal_code"
                            aria-describedby="addr-postal-error"
                        />
                        <p v-if="errors.postal_code" id="addr-postal-error" class="text-sm text-red-600">{{ errors.postal_code }}</p>
                    </div>
                </div>

                <label
                    v-if="!(props.isEdit && props.address?.is_primary)"
                    for="addr-primary"
                    class="flex items-center gap-3 min-h-[44px] cursor-pointer"
                >
                    <input
                        id="addr-primary"
                        v-model="form.is_primary"
                        type="checkbox"
                        :disabled="props.isFirst"
                        class="w-5 h-5 text-red-600 border-gray-300 rounded focus:ring-red-500"
                    />
                    <span class="text-sm text-gray-700">
                        Jadikan alamat utama
                        <span v-if="props.isFirst" class="block text-gray-500">Alamat pertama otomatis menjadi alamat utama.</span>
                    </span>
                </label>
                <p v-else class="text-sm text-gray-600">Ini alamat utama Anda.</p>
            </form>

            <div class="flex items-center gap-3 px-5 sm:px-6 pt-3 pb-[max(1rem,env(safe-area-inset-bottom))] border-t border-gray-100">
                <button
                    type="button"
                    @click="handleClose"
                    class="flex-1 sm:flex-none h-11 px-5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    form="address-form"
                    :disabled="isSubmitting || isPopulating"
                    class="flex-1 sm:flex-none sm:ml-auto h-11 px-5 text-sm font-bold text-white bg-red-600 rounded-xl hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    {{ isSubmitting ? 'Menyimpan...' : props.isEdit ? 'Simpan Perubahan' : 'Simpan Alamat' }}
                </button>
            </div>
        </div>
    </div>
</template>
