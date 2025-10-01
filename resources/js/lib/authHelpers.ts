import Swal from 'sweetalert2';
import { router } from '@inertiajs/vue3';

export const showLoginRequired = (message: string = 'Silakan login terlebih dahulu untuk melanjutkan') => {
    return Swal.fire({
        title: 'Login Diperlukan',
        text: message,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Login Sekarang',
        cancelButtonText: 'Nanti Saja',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#dc2626',
        reverseButtons: true,
        width: window.innerWidth < 768 ? '90vw' : '28rem',
        customClass: {
            popup: 'swal2-popup swal2-compact',
            title: 'swal2-title',
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        },
        buttonsStyling: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            router.visit('/login');
        }
    });
};

export const showLoginRequiredForCart = () => {
    return Swal.fire({
        title: 'Login Diperlukan',
        html: `
            <div class="text-left">
                <p class="mb-3 text-gray-900">Silakan login terlebih dahulu untuk menambahkan produk ke keranjang</p>
                <div class="bg-red-50 border-l-4 border-red-400 p-3 rounded">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-gray-900">
                                <strong>Alternatif:</strong> Jika Anda ingin melakukan pemesanan langsung tanpa login, 
                                klik icon WhatsApp pada halaman produk untuk menghubungi kami.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Login Sekarang',
        cancelButtonText: 'Nanti Saja',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#dc2626',
        reverseButtons: true,
        width: window.innerWidth < 768 ? '95vw' : '32rem',
        customClass: {
            popup: 'swal2-popup swal2-compact',
            title: 'swal2-title',
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        },
        buttonsStyling: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            router.visit('/login');
        }
    });
};

export const showLoginRequiredForDigital = () => {
    return Swal.fire({
        title: 'Login Diperlukan',
        text: 'Silakan login terlebih dahulu untuk membeli produk digital',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Login Sekarang',
        cancelButtonText: 'Nanti Saja',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#dc2626',
        reverseButtons: true,
        width: window.innerWidth < 768 ? '90vw' : '28rem',
        customClass: {
            popup: 'swal2-popup swal2-compact',
            title: 'swal2-title',
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        },
        buttonsStyling: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            router.visit('/login');
        }
    });
};

export const showLoginRequiredForLike = () => {
    return Swal.fire({
        title: 'Login Diperlukan',
        text: 'Silakan login terlebih dahulu untuk menyukai produk',
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Login Sekarang',
        cancelButtonText: 'Nanti Saja',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#dc2626',
        reverseButtons: true,
        width: window.innerWidth < 768 ? '90vw' : '28rem',
        customClass: {
            popup: 'swal2-popup swal2-compact',
            title: 'swal2-title',
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        },
        buttonsStyling: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            router.visit('/login');
        }
    });
};

export const showSuccessMessage = (title: string, message: string) => {
    return Swal.fire({
        title,
        text: message,
        icon: 'success',
        confirmButtonText: 'OK',
        confirmButtonColor: '#dc2626',
        width: window.innerWidth < 768 ? '90vw' : '30rem',
        customClass: {
            popup: 'swal2-popup swal2-compact',
            title: 'swal2-title',
            confirmButton: 'swal2-confirm'
        },
        buttonsStyling: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        }
    });
};

export const showErrorMessage = (title: string, message: string) => {
    return Swal.fire({
        title,
        text: message,
        icon: 'error',
        confirmButtonText: 'OK',
        confirmButtonColor: '#dc2626',
        width: window.innerWidth < 768 ? '90vw' : '30rem',
        customClass: {
            popup: 'swal2-popup swal2-compact',
            title: 'swal2-title',
            confirmButton: 'swal2-confirm'
        },
        buttonsStyling: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown animate__faster'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp animate__faster'
        }
    });
};
