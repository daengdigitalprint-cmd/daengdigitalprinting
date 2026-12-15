<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { AlertCircle, Eye, EyeOff } from 'lucide-vue-next';
import InputError from '@/components/InputError.vue';

const showPassword = ref(false);
const showConfirmPassword = ref(false);
const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const hasErrors = computed(() => Object.keys(form.errors).length > 0);

const submit = () => {
    form.post('/register', {
        preserveScroll: true,
        onError: () => form.reset('password', 'password_confirmation'),
    });
};

const inputClass = (field: keyof typeof form.errors) => [
    'w-full px-4 py-3 text-base border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-50',
    form.errors[field] ? 'border-red-400' : 'border-gray-200',
];
</script>

<template>
    <Head title="Daftar" />
    <div class="min-h-screen flex items-center justify-center bg-white py-8 px-4">
        <div class="w-full max-w-md mx-auto">
            <!-- Logo & Judul -->
            <div class="flex flex-col items-center mb-6">
                <Link href="/"><img src="/logo.png" :alt="$page.props.name" class="h-16 mb-4" /></Link>
                <h1 class="text-2xl font-bold text-gray-900 mb-1">Daftar Akun</h1>
                <div class="text-sm text-gray-500 mb-4">
                    Sudah punya akun?
                    <Link href="/login" class="text-red-600 font-medium hover:underline">Masuk</Link>
                </div>
            </div>

            <div
                v-if="hasErrors"
                class="mb-4 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                role="alert"
                aria-live="assertive"
            >
                <AlertCircle class="mt-0.5 h-4 w-4 shrink-0" />
                <p>Pendaftaran belum berhasil. Periksa isian yang ditandai merah.</p>
            </div>

            <!-- Form Register -->
            <form @submit.prevent="submit" class="space-y-4" novalidate>
                <div>
                    <label for="reg-name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input
                        id="reg-name"
                        v-model="form.name"
                        type="text"
                        required
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        :aria-invalid="!!form.errors.name"
                        :class="inputClass('name')"
                        @input="form.clearErrors('name')"
                    >
                    <InputError :message="form.errors.name" class="mt-1" />
                </div>
                <div>
                    <label for="reg-email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input
                        id="reg-email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="Masukkan email"
                        :aria-invalid="!!form.errors.email"
                        :class="inputClass('email')"
                        @input="form.clearErrors('email')"
                    >
                    <InputError :message="form.errors.email" class="mt-1" />
                </div>
                <div>
                    <label for="reg-password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input
                            id="reg-password"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            :aria-invalid="!!form.errors.password"
                            :class="[inputClass('password'), 'pr-12']"
                            @input="form.clearErrors('password')"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-1 top-1/2 -translate-y-1/2 p-2 text-gray-400"
                            :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                        >
                            <Eye v-if="!showPassword" class="w-5 h-5" />
                            <EyeOff v-else class="w-5 h-5" />
                        </button>
                    </div>
                    <InputError :message="form.errors.password" class="mt-1" />
                </div>
                <div>
                    <label for="reg-password-confirm" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <input
                            id="reg-password-confirm"
                            v-model="form.password_confirmation"
                            :type="showConfirmPassword ? 'text' : 'password'"
                            required
                            autocomplete="new-password"
                            placeholder="Masukkan ulang password"
                            :class="[inputClass('password_confirmation'), 'pr-12']"
                        >
                        <button
                            type="button"
                            @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute right-1 top-1/2 -translate-y-1/2 p-2 text-gray-400"
                            :aria-label="showConfirmPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                        >
                            <Eye v-if="!showConfirmPassword" class="w-5 h-5" />
                            <EyeOff v-else class="w-5 h-5" />
                        </button>
                    </div>
                </div>
                <div>
                    <label class="flex items-start text-sm">
                        <input type="checkbox" v-model="form.terms" class="mt-0.5 rounded border-gray-300 text-red-600 focus:ring-red-500" />
                        <span class="ml-2">Saya setuju dengan <Link href="/terms" class="text-red-600 hover:underline">Syarat & Ketentuan</Link></span>
                    </label>
                    <InputError :message="form.errors.terms" class="mt-1" />
                </div>
                <button
                    type="submit"
                    :disabled="form.processing || !form.terms"
                    class="w-full bg-red-600 text-white font-bold py-3 rounded-lg mt-2 hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="form.processing">Memproses...</span>
                    <span v-else>Daftar</span>
                </button>
            </form>
        </div>
    </div>
</template>
