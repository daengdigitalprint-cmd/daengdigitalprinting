<template>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-12 w-12 bg-red-600 rounded-lg flex items-center justify-center">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-bold text-gray-900">Admin Panel</h2>
                <p class="mt-2 text-sm text-gray-600">Masuk ke panel administrator</p>
            </div>

            <!-- Login Form -->
            <form @submit.prevent="submit" class="mt-8 space-y-6">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <!-- Email -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Administrator
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            class="w-full px-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                            placeholder="admin@toko.com"
                        >
                        <div v-if="errors.email" class="mt-1 text-sm text-red-600">
                            {{ errors.email }}
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                class="w-full px-3 py-3 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                placeholder="••••••••"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center"
                            >
                                <Eye v-if="!showPassword" class="h-5 w-5 text-gray-400" />
                                <EyeOff v-else class="h-5 w-5 text-gray-400" />
                            </button>
                        </div>
                        <div v-if="errors.password" class="mt-1 text-sm text-red-600">
                            {{ errors.password }}
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input
                                v-model="form.remember"
                                type="checkbox"
                                class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded"
                            >
                            <span class="ml-2 text-sm text-gray-700">Ingat saya</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="isSubmitting"
                        class="w-full bg-red-600 text-white py-3 px-4 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                    >
                        <span v-if="isSubmitting" class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                        <span v-else>Masuk ke Admin Panel</span>
                    </button>

                    <!-- Error Message -->
                    <div v-if="errorMessage" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-600">{{ errorMessage }}</p>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="text-center space-y-2">
                    <Link href="/login" class="text-sm text-red-600 hover:text-red-500">
                        ← Kembali ke Login Customer
                    </Link>
                    <div class="text-xs text-gray-500">
                        <p>Admin Panel - Toko Online</p>
                        <p>© 2024 All rights reserved</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';

const showPassword = ref(false);
const isSubmitting = ref(false);
const errorMessage = ref('');

const form = reactive({
    email: '',
    password: '',
    remember: false,
});

const errors = reactive({
    email: '',
    password: '',
});

const submit = () => {
    isSubmitting.value = true;
    errorMessage.value = '';
    
    // Reset errors
    errors.email = '';
    errors.password = '';

    // Basic validation
    if (!form.email) {
        errors.email = 'Email wajib diisi';
        isSubmitting.value = false;
        return;
    }

    if (!form.password) {
        errors.password = 'Password wajib diisi';
        isSubmitting.value = false;
        return;
    }

    // Submit to admin login endpoint
    router.post('/admin/login', {
        email: form.email,
        password: form.password,
        remember: form.remember,
    }, {
        onSuccess: () => {
            isSubmitting.value = false;
        },
        onError: (serverErrors) => {
            isSubmitting.value = false;
            errors.email = serverErrors.email ?? '';
            errors.password = serverErrors.password ?? '';
            errorMessage.value = serverErrors.email || serverErrors.password ? '' : 'Email atau password salah';
            form.password = '';
        }
    });
};
</script> 
