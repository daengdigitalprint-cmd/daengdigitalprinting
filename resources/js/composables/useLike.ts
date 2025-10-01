import { router } from '@inertiajs/vue3';
import { showLoginRequiredForLike } from '@/lib/authHelpers';

export const useLike = () => {
    const toggleLike = async (productId: number) => {
        try {
            await router.post(`/products/${productId}/like`, {}, {
                preserveState: true,
                preserveScroll: true,
                onError: (errors) => {
                    if (errors.auth) {
                        showLoginRequiredForLike();
                    } else {
                        alert('Gagal menyukai produk');
                    }
                }
            });
            
            return { success: true };
        } catch (error) {
            console.error('Error toggling like:', error);
            return { success: false, error: 'Gagal menyukai produk' };
        }
    };

    return {
        toggleLike,
    };
}; 