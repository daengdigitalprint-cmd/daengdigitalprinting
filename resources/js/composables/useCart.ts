import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import {
    getCSRFTokenInfo,
} from '@/lib/domUtils';

export type CartItemStatus = 'available' | 'inactive' | 'out_of_stock' | 'exceeds_stock';

export interface CartItem {
    id: number;
    product_id: number;
    quantity: number;
    /** Dari server: apakah item ini bisa dibeli sekarang */
    status?: CartItemStatus;
    max_quantity?: number;
    product: {
        id: number;
        name: string;
        slug?: string;
        price: number;
        original_price?: number | null;
        image: string;
        image_url?: string;
        /** null untuk produk digital */
        stock: number | null;
        made_to_order?: boolean;
        weight?: number;
        is_active?: boolean;
        is_digital?: boolean;
    };
    created_at?: string;
    updated_at?: string;
}

interface CartState {
    items: CartItem[];
    isLoading: boolean;
    error: string | null;
}

const cart = ref<CartState>({
    items: [],
    isLoading: false,
    error: null
});

const cartCount = ref(0);
const isAuthenticated = ref(false);

// Jumlah PRODUK di keranjang (bukan lembar/pcs): 100 lembar brosur dihitung 1
const totalItems = computed(() => cart.value.items.length);

const subtotal = computed(() => {
    return cart.value.items.reduce((sum: number, item: CartItem) => {
        return sum + (item.product.price * item.quantity);
    }, 0);
});

const isEmpty = computed(() => {
    return cart.value.items.length === 0;
});

function getGuestSessionId(): string {
    const match = document.cookie.match(/(?:^|;\s*)guest_session_id=([A-Za-z0-9]{16,64})(?:;|$)/);
    if (match) return match[1];

    const array = new Uint8Array(16);
    crypto.getRandomValues(array);
    const sessionId = Array.from(array, b => b.toString(16).padStart(2, '0')).join('');
    document.cookie = `guest_session_id=${sessionId};path=/;max-age=${60 * 60 * 24 * 30};samesite=lax`;
    return sessionId;
}

function getSessionHeaders(): Record<string, string> {
    const headers: Record<string, string> = {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    };
    if (!isAuthenticated.value) {
        headers['X-Session-Id'] = getGuestSessionId();
    }
    return headers;
}

const addToCart = async (productId: number, quantity: number = 1, isRetry: boolean = false) => {
    cart.value.isLoading = true;
    cart.value.error = null;

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);

        const csrfInfo = await getCSRFTokenInfo();

        const response = await fetch('/cart', {
            method: 'POST',
            headers: {
                ...getSessionHeaders(),
                [csrfInfo.header]: csrfInfo.value,
            },
            body: JSON.stringify({ product_id: productId, quantity }),
            signal: controller.signal,
            credentials: 'same-origin'
        });

        clearTimeout(timeoutId);

        if (response.status === 419 && !isRetry) {
            try {
                await fetch('/cart/count', { credentials: 'same-origin' });
                return await addToCart(productId, quantity, true);
            } catch (refreshError) {
                return { success: false, message: 'Sesi anda telah berakhir, silakan refresh halaman' };
            }
        }

        if (response.status === 419 && isRetry) {
            return { success: false, message: 'Sesi anda telah berakhir, silakan refresh halaman' };
        }

        if (!response.ok) {
            // Pesan validasi dari server (mis. stok tidak cukup) ditampilkan apa adanya
            const errorData = await response.json().catch(() => ({}));
            if (errorData?.message && response.status < 500) {
                cart.value.error = errorData.message;
                return { success: false, message: errorData.message as string };
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (response.ok) {
            isAuthenticated.value = data.authenticated ?? isAuthenticated.value;
            await loadCart();
            return { success: true, message: data.message };
        } else {
            cart.value.error = data.message || 'Gagal menambahkan produk ke keranjang';
            return { success: false, message: data.message };
        }
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            cart.value.error = 'Request timeout - gagal menambahkan produk';
            return { success: false, message: 'Request timeout - gagal menambahkan produk' };
        } else {
            cart.value.error = 'Terjadi kesalahan saat menambahkan produk';
            console.error('Error adding to cart:', error);
            return { success: false, message: 'Terjadi kesalahan saat menambahkan produk' };
        }
    } finally {
        cart.value.isLoading = false;
    }
};

const updateQuantity = async (cartId: number, quantity: number, isRetry: boolean = false) => {
    cart.value.isLoading = true;
    cart.value.error = null;

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);

        const csrfInfo = await getCSRFTokenInfo();

        const response = await fetch(`/cart/${cartId}`, {
            method: 'PUT',
            headers: {
                ...getSessionHeaders(),
                [csrfInfo.header]: csrfInfo.value,
            },
            body: JSON.stringify({ quantity }),
            signal: controller.signal,
            credentials: 'same-origin'
        });

        clearTimeout(timeoutId);

        if (response.status === 419 && !isRetry) {
            try {
                await fetch('/cart/count', { credentials: 'same-origin' });
                return await updateQuantity(cartId, quantity, true);
            } catch (e) {
                return { success: false, message: 'Session expired, silakan refresh halaman' };
            }
        }

        if (!response.ok) {
            // Pesan validasi dari server (mis. stok tidak cukup) ditampilkan apa adanya
            const errorData = await response.json().catch(() => ({}));
            if (errorData?.message && response.status < 500) {
                cart.value.error = errorData.message;
                return { success: false, message: errorData.message as string };
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (response.ok) {
            isAuthenticated.value = data.authenticated ?? isAuthenticated.value;
            await loadCart();
            return { success: true, message: data.message };
        } else {
            cart.value.error = data.message || 'Gagal mengupdate jumlah produk';
            return { success: false, message: data.message };
        }
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            return { success: false, message: 'Request timeout - gagal mengupdate produk' };
        } else {
            console.error('Error updating cart:', error);
            return { success: false, message: 'Terjadi kesalahan saat mengupdate produk' };
        }
    } finally {
        cart.value.isLoading = false;
    }
};

const removeFromCart = async (cartId: number, isRetry: boolean = false) => {
    cart.value.isLoading = true;
    cart.value.error = null;

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);

        const csrfInfo = await getCSRFTokenInfo();

        const response = await fetch(`/cart/${cartId}`, {
            method: 'DELETE',
            headers: {
                ...getSessionHeaders(),
                [csrfInfo.header]: csrfInfo.value,
            },
            signal: controller.signal,
            credentials: 'same-origin'
        });

        clearTimeout(timeoutId);

        if (response.status === 419 && !isRetry) {
            try {
                await fetch('/cart/count', { credentials: 'same-origin' });
                return await removeFromCart(cartId, true);
            } catch (e) {
                return { success: false, message: 'Session expired, silakan refresh halaman' };
            }
        }

        if (!response.ok) {
            // Pesan validasi dari server (mis. stok tidak cukup) ditampilkan apa adanya
            const errorData = await response.json().catch(() => ({}));
            if (errorData?.message && response.status < 500) {
                cart.value.error = errorData.message;
                return { success: false, message: errorData.message as string };
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (response.ok) {
            isAuthenticated.value = data.authenticated ?? isAuthenticated.value;
            await loadCart();
            return { success: true, message: data.message };
        } else {
            cart.value.error = data.message || 'Gagal menghapus produk dari keranjang';
            return { success: false, message: data.message };
        }
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            return { success: false, message: 'Request timeout - gagal menghapus produk' };
        } else {
            console.error('Error removing from cart:', error);
            return { success: false, message: 'Terjadi kesalahan saat menghapus produk' };
        }
    } finally {
        cart.value.isLoading = false;
    }
};

const loadCart = async () => {
    cart.value.isLoading = true;
    cart.value.error = null;

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);

        const headers: Record<string, string> = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        };
        if (!isAuthenticated.value) {
            const sessionId = document.cookie.match(/(?:^|;\s*)guest_session_id=([A-Za-z0-9]{16,64})(?:;|$)/)?.[1];
            if (sessionId) {
                headers['X-Session-Id'] = sessionId;
            }
        }

        const response = await fetch('/cart', {
            headers,
            signal: controller.signal
        });

        clearTimeout(timeoutId);

        if (!response.ok) {
            cart.value.items = [];
            cartCount.value = 0;
            return;
        }

        const data = await response.json();
        cart.value.items = data.cartItems || [];
        cartCount.value = totalItems.value;
        isAuthenticated.value = data.authenticated ?? false;
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            cart.value.error = 'Request timeout - gagal memuat keranjang';
        } else {
            console.error('Error loading cart:', error);
            cart.value.items = [];
            cartCount.value = 0;
            cart.value.error = null;
        }
    } finally {
        cart.value.isLoading = false;
    }
};

/**
 * Isi state keranjang dari data yang sudah dikirim server (props halaman),
 * supaya halaman keranjang tidak perlu fetch ulang dan tidak sempat kosong.
 * Panggil hanya di sisi browser (onMounted): state modul ini dipakai bersama
 * dan tidak boleh diisi saat SSR.
 */
const hydrateCart = (items: CartItem[], authenticated?: boolean) => {
    cart.value.items = items || [];
    cart.value.error = null;
    cartCount.value = totalItems.value;
    if (typeof authenticated === 'boolean') {
        isAuthenticated.value = authenticated;
    }
};

const clearCart = () => {
    cart.value.items = [];
    cart.value.error = null;
    cartCount.value = 0;
};

const getCartCount = async () => {
    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);

        const headers: Record<string, string> = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        };
        const sessionId = document.cookie.match(/(?:^|;\s*)guest_session_id=([A-Za-z0-9]{16,64})(?:;|$)/)?.[1];
        if (sessionId) {
            headers['X-Session-Id'] = sessionId;
        }

        const response = await fetch('/cart/count', {
            headers,
            signal: controller.signal
        });

        clearTimeout(timeoutId);

        if (!response.ok) {
            cartCount.value = 0;
            return 0;
        }

        const data = await response.json();
        cartCount.value = data.count || 0;
        isAuthenticated.value = data.authenticated ?? false;
        return cartCount.value;
    } catch (error) {
        console.error('Error getting cart count:', error);
        cartCount.value = 0;
        return 0;
    }
};

const setAuthStatus = (status: boolean) => {
    isAuthenticated.value = status;
};

const goToCheckout = () => {
    if (cart.value.items.length === 0) {
        cart.value.error = 'Keranjang kosong';
        return;
    }

    try {
        localStorage.setItem('checkoutItems', JSON.stringify(cart.value.items));
        localStorage.setItem('checkout_items', JSON.stringify(cart.value.items));
    } catch (error) {
        console.error('Error saving cart items to localStorage:', error);
    }

    const itemIds = cart.value.items.map((item: CartItem) => item.id);
    router.visit('/checkout', {
        data: { items: itemIds },
        method: 'get',
    });
};

const mergeGuestCart = async () => {
    try {
        const csrfInfo = await getCSRFTokenInfo();
        const response = await fetch('/cart/merge', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                [csrfInfo.header]: csrfInfo.value,
            },
            credentials: 'same-origin'
        });

        if (response.ok) {
            const data = await response.json();
            isAuthenticated.value = true;
            cartCount.value = data.count || 0;
            await loadCart();
        }
    } catch (error) {
        console.error('Error merging guest cart:', error);
    }
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

const initializeCart = async () => {
    try {
        await loadCart();
    } catch (error) {
        console.error('Error initializing cart:', error);
        cart.value.items = [];
        cartCount.value = 0;
        isAuthenticated.value = false;
    }
};

export function useCart() {
    return {
        cart: cart.value,
        items: computed(() => cart.value.items),
        isLoading: computed(() => cart.value.isLoading),
        error: computed(() => cart.value.error),
        cartCount: computed(() => cartCount.value),
        isAuthenticated: computed(() => isAuthenticated.value),
        totalItems,
        subtotal,
        isEmpty,
        addToCart,
        updateQuantity,
        removeFromCart,
        loadCart,
        clearCart,
        getCartCount,
        setAuthStatus,
        goToCheckout,
        mergeGuestCart,
        formatPrice,
        initializeCart,
        hydrateCart
    };
}

export { clearCart, formatPrice, addToCart, cartCount, setAuthStatus, mergeGuestCart };
