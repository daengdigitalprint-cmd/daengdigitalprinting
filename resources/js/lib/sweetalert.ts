import Swal from 'sweetalert2';

export const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
});

export const alertSuccess = (title: string, text?: string) => {
    return Swal.fire({
        icon: 'success',
        title,
        text,
        confirmButtonColor: '#991b1b', // brand red
    });
};

export const alertError = (title: string, text?: string) => {
    return Swal.fire({
        icon: 'error',
        title,
        text,
        confirmButtonColor: '#991b1b', // brand red
    });
};

export const alertConfirm = (title: string, text: string, confirmButtonText: string = 'Ya, Lanjutkan') => {
    return Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#991b1b', // brand red
        cancelButtonColor: '#6b7280',
        confirmButtonText,
        cancelButtonText: 'Batal'
    });
};

export default Swal;
