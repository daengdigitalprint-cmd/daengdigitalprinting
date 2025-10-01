<template>
    <div class="min-h-screen bg-gray-50 py-8 px-4">
        <div class="max-w-md mx-auto">
            <h1 class="text-2xl font-bold text-gray-900 mb-8 text-center">
                Demo Popup Login Modern
            </h1>
            
            <div class="space-y-4">
                <button
                    @click="showCartLogin"
                    class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-green-700 transition-colors"
                >
                    Login untuk Keranjang
                </button>
                
                <button
                    @click="showDigitalLogin"
                    class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-700 transition-colors"
                >
                    Login untuk Produk Digital
                </button>
                
                <button
                    @click="showLikeLogin"
                    class="w-full bg-red-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-red-700 transition-colors"
                >
                    Login untuk Like
                </button>
                
                <button
                    @click="showGeneralLogin"
                    class="w-full bg-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-purple-700 transition-colors"
                >
                    Login Umum
                </button>
                
                <button
                    @click="showSuccessMessage"
                    class="w-full bg-emerald-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-emerald-700 transition-colors"
                >
                    Pesan Sukses
                </button>
                
                <button
                    @click="showErrorMessage"
                    class="w-full bg-rose-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-rose-700 transition-colors"
                >
                    Pesan Error
                </button>
            </div>
            
            <div class="mt-8 p-4 bg-white rounded-lg border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-2">Fitur Popup Login:</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Desain modern dengan warna hijau aplikasi</li>
                    <li>• Animasi smooth untuk mobile</li>
                    <li>• Responsive design untuk semua ukuran layar</li>
                    <li>• Dark mode support</li>
                    <li>• Backdrop blur effect</li>
                    <li>• Gradient button dengan hover effect</li>
                    <li>• Popup khusus untuk produk digital</li>
                </ul>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { 
    showLoginRequiredForCart, 
    showLoginRequiredForDigital,
    showLoginRequiredForLike, 
    showLoginRequired,
    showSuccessMessage,
    showErrorMessage
} from '@/lib/authHelpers';

const showCartLogin = () => {
    showLoginRequiredForCart();
};

const showDigitalLogin = () => {
    showLoginRequiredForDigital();
};

const showLikeLogin = () => {
    showLoginRequiredForLike();
};

const showGeneralLogin = () => {
    showLoginRequired('Silakan login terlebih dahulu untuk mengakses fitur ini');
};

const showSuccessMessage = () => {
    showSuccessMessage('Berhasil!', 'Operasi telah berhasil diselesaikan');
};

const showErrorMessage = () => {
    showErrorMessage('Error!', 'Terjadi kesalahan saat memproses permintaan');
};
</script>
