import { router, usePage } from '@inertiajs/vue3';
import { showLoginRequiredForLike } from '@/lib/authHelpers';
import { alertError } from '@/lib/sweetalert';

export const useLike = () => {
    const page = usePage();

    /**
     * Menyukai / batal menyukai produk. Hasil success hanya true bila server
     * benar-benar menyimpan perubahan, jadi tampilan hati tidak ikut berubah
     * saat permintaan gagal.
     */
    const toggleLike = (productId: number): Promise<{ success: boolean }> => {
        if (!(page.props as any).auth?.user) {
            showLoginRequiredForLike();
            return Promise.resolve({ success: false });
        }

        return new Promise((resolve) => {
            let settled = false;
            const finish = (success: boolean) => {
                if (settled) return;
                settled = true;
                resolve({ success });
            };

            router.post(`/products/${productId}/like`, {}, {
                preserveState: true,
                preserveScroll: true,
                onSuccess: () => finish(true),
                onError: () => {
                    alertError('Gagal', 'Favorit belum tersimpan. Coba lagi.');
                    finish(false);
                },
                // Respons non-Inertia (mis. 429 / 500) tidak memanggil onSuccess
                onFinish: () => finish(false),
            });
        });
    };

    return {
        toggleLike,
    };
};
