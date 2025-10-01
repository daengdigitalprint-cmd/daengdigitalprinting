<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ShoppingCart,
    Heart,
    Star,
    Package,
    User,
    Tag
} from 'lucide-vue-next';

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-gray-900">Toko Online</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <Link href="/" class="text-gray-600 hover:text-gray-900">Beranda</Link>
                        <Link href="/products" class="text-gray-600 hover:text-gray-900">Produk</Link>
                        <Link href="/cart" class="text-gray-600 hover:text-gray-900">Keranjang</Link>
                        <Link href="/account" class="text-gray-600 hover:text-gray-900">Akun</Link>
                        <button @click="logout" class="text-gray-600 hover:text-gray-900">Logout</button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600">Selamat datang di Toko Online</p>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100">
                            <ShoppingCart class="w-6 h-6 text-blue-600" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Pesanan</p>
                            <p class="text-2xl font-bold text-gray-900">0</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100">
                            <Heart class="w-6 h-6 text-green-600" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Wishlist</p>
                            <p class="text-2xl font-bold text-gray-900">0</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100">
                            <Star class="w-6 h-6 text-purple-600" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Review</p>
                            <p class="text-2xl font-bold text-gray-900">0</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
                <Link href="/products" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <Package class="w-8 h-8 text-green-600" />
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Lihat Produk</h3>
                            <p class="text-sm text-gray-600">Jelajahi semua produk</p>
                        </div>
                    </div>
                </Link>

                <Link href="/cart" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <ShoppingCart class="w-8 h-8 text-blue-600" />
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Keranjang</h3>
                            <p class="text-sm text-gray-600">Lihat keranjang belanja</p>
                        </div>
                    </div>
                </Link>

                <Link href="/account" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <User class="w-8 h-8 text-purple-600" />
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Akun</h3>
                            <p class="text-sm text-gray-600">Kelola profil Anda</p>
                        </div>
                    </div>
                </Link>

                <Link href="/promo" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <Tag class="w-8 h-8 text-orange-600" />
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Promo</h3>
                            <p class="text-sm text-gray-600">Lihat penawaran khusus</p>
                        </div>
                    </div>
                </Link>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h3>
                </div>
                <div class="p-6">
                    <div class="text-center text-gray-500">
                        <p>Belum ada aktivitas terbaru</p>
                        <p class="text-sm mt-2">Mulai berbelanja untuk melihat aktivitas Anda di sini</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
