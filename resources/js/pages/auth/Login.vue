<script setup lang="ts">
import { nextTick, ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { AlertCircle, Eye, EyeOff } from 'lucide-vue-next';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const showPassword = ref(false);
const passwordInput = ref<HTMLInputElement | null>(null);
const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        preserveScroll: true,
        onError: async () => {
            form.reset('password');
            await nextTick();
            passwordInput.value?.focus();
        },
    });
};
</script>

<template>
    <Head title="Masuk" />
    <div class="min-h-screen flex items-center justify-center bg-white py-8 px-4">
        <div class="w-full max-w-md mx-auto">
            <!-- Logo & Judul -->
            <div class="flex flex-col items-center mb-6">
                <Link href="/"><img src="/logo.png" :alt="$page.props.name" class="h-16 mb-4" /></Link>
                <h1 class="text-2xl font-bold text-gray-900 mb-1">Masuk Akun</h1>
                <div class="text-sm text-gray-500 mb-4">
                    Belum punya akun?
                    <Link href="/register" class="text-red-600 font-medium hover:underline">Daftar</Link>
                </div>
            </div>

            <div v-if="status" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">
                {{ status }}
            </div>

            <div
                v-if="form.errors.email || form.errors.password"
                class="mb-4 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                role="alert"
                aria-live="assertive"
            >
                <AlertCircle class="mt-0.5 h-4 w-4 shrink-0" />
                <div>
                    <p>{{ form.errors.email || form.errors.password }}</p>
                    <Link v-if="canResetPassword !== false" href="/forgot-password" class="mt-1 inline-block font-medium underline">
                        Lupa password? Atur ulang di sini
                    </Link>
                </div>
            </div>

            <!-- Form Login -->
            <form @submit.prevent="submit" class="space-y-4" novalidate>
                <div>
                    <label for="login-email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input
                        id="login-email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="email"
                        autofocus
                        placeholder="Masukkan email"
                        :aria-invalid="!!form.errors.email"
                        class="w-full px-4 py-3 text-base border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-50"
                        :class="form.errors.email ? 'border-red-400' : 'border-gray-200'"
                        @input="form.clearErrors('email')"
                    >
                </div>
                <div>
                    <label for="login-password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input
                            id="login-password"
                            ref="passwordInput"
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            :aria-invalid="!!form.errors.password"
                            class="w-full px-4 py-3 text-base border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-50 pr-12"
                            :class="form.errors.password ? 'border-red-400' : 'border-gray-200'"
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
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm">
                        <input type="checkbox" v-model="form.remember" class="rounded border-gray-300 text-red-600 focus:ring-red-500" />
                        <span class="ml-2">Ingat login saya</span>
                    </label>
                    <Link href="/forgot-password" class="text-sm text-gray-500 hover:underline">Lupa Password?</Link>
                </div>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-red-600 text-white font-bold py-3 rounded-lg mt-2 hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="form.processing">Memproses...</span>
                    <span v-else>Masuk</span>
                </button>
            </form>
        </div>
    </div>
</template>
