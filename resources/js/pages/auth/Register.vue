<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';

const showPassword = ref(false);
const showConfirmPassword = ref(false);
const isSubmitting = ref(false);
const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const submit = () => {
    isSubmitting.value = true;
    router.post('/register', form, {
        onFinish: () => {
            isSubmitting.value = false;
        }
    });
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-white py-8 px-4">
        <div class="w-full max-w-md mx-auto">
            <!-- Logo & Judul -->
            <div class="flex flex-col items-center mb-6">
                <img src="/logo.png" alt="Daeng Digital Printing" class="h-16 mb-4" />
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Daftar Akun</h2>
                <div class="text-sm text-gray-500 mb-4">
                    Sudah punya akun?
                    <Link href="/login" class="text-red-600 font-medium hover:underline">Masuk</Link>
                </div>
            </div>

            <!-- Form Register -->
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-50"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        placeholder="Masukkan email"
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-50"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <div class="relative">
                        <input
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            placeholder="Masukkan password"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-50 pr-12"
                        >
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <Eye v-if="!showPassword" class="w-5 h-5" />
                            <EyeOff v-else class="w-5 h-5" />
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <input
                            v-model="form.password_confirmation"
                            :type="showConfirmPassword ? 'text' : 'password'"
                            required
                            placeholder="Masukkan ulang password"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-50 pr-12"
                        >
                        <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <Eye v-if="!showConfirmPassword" class="w-5 h-5" />
                            <EyeOff v-else class="w-5 h-5" />
                        </button>
                    </div>
                </div>
                <div class="flex items-center">
                    <label class="flex items-center text-sm">
                        <input type="checkbox" v-model="form.terms" required class="rounded border-gray-300 text-red-600 focus:ring-red-500" />
                        <span class="ml-2">Saya setuju dengan <Link href="/terms" class="text-red-600 hover:underline">Syarat & Ketentuan</Link></span>
                    </label>
                </div>
                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="w-full bg-red-600 text-white font-bold py-3 rounded-lg mt-2 hover:bg-red-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="isSubmitting">Memproses...</span>
                    <span v-else>Daftar</span>
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center my-6">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="mx-4 text-gray-400 text-sm">Atau daftar dengan</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <!-- Social Register -->
            <div class="space-y-3">
                <button type="button" class="w-full flex items-center justify-center border border-gray-200 rounded-lg py-3 bg-white hover:bg-gray-50 transition">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5 mr-2" />
                    <span class="font-medium text-gray-700">Google</span>
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Logo placeholder jika tidak ada logo asli */
img[alt="Logo"] {
    object-fit: contain;
    max-width: 120px;
}
</style>
