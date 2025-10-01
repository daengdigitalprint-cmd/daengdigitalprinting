import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { showLoginRequiredForCart } from '@/lib/authHelpers';
import { safeGetAttribute, waitForElement } from '@/lib/domUtils';

interface CartItem {
    id: number; // Cart item ID
    product_id: number;
    quantity: number;
    product: {
        id: number;
        name: string;
        price: number;
        image: string;
        stock: number;
        weight?: number;
    };
    created_at?: string;
    updated_at?: string;
}

interface CartState {
    items: CartItem[];
    isLoading: boolean;
    error: string | null;
}

// Reactive state
const cart = ref<CartState>({
    items: [],
    isLoading: false,
    error: null
});

// Cart count for layout components
const cartCount = ref(0);

// Auth status for layout components
const isAuthenticated = ref(false);

// Computed properties
const totalItems = computed(() => {
    return cart.value.items.reduce((sum, item) => sum + item.quantity, 0);
});

const subtotal = computed(() => {
    return cart.value.items.reduce((sum, item) => {
        return sum + (item.product.price * item.quantity);
    }, 0);
});

const isEmpty = computed(() => {
    return cart.value.items.length === 0;
});

// Safe CSRF token retrieval
const getCSRFToken = async (): Promise<string> => {
    try {
        // Wait for meta tag to be available
        const metaTag = await waitForElement('meta[name="csrf-token"]');
        if (metaTag) {
            return safeGetAttribute(metaTag, 'content') || '';
        }
        
        // Fallback: try to get from cookie
        const token = document.cookie
            .split('; ')
            .find(row => row.startsWith('XSRF-TOKEN='))
            ?.split('=')[1];
            
        return token ? decodeURIComponent(token) : '';
    } catch (error) {
        console.warn('Could not get CSRF token:', error);
        return '';
    }
};

// Methods
const addToCart = async (productId: number, quantity: number = 1) => {
    cart.value.isLoading = true;
    cart.value.error = null;

    try {
        console.log('Starting addToCart for product:', productId, 'quantity:', quantity);
        
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);
        
        const csrfToken = await getCSRFToken();
        console.log('CSRF Token:', csrfToken ? 'Found' : 'Not found');
        
        const requestBody = {
            product_id: productId,
            quantity: quantity
        };
        console.log('Request body:', requestBody);
        
        const response = await fetch('/cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(requestBody),
            signal: controller.signal,
            credentials: 'same-origin'
        });
        
        console.log('Response status:', response.status);
        console.log('Response headers:', Object.fromEntries(response.headers.entries()));
        
        clearTimeout(timeoutId);
        
        if (response.status === 401) {
            console.log('Response 401 - User not authenticated');
            isAuthenticated.value = false;
            showLoginRequiredForCart();
            return { success: false, message: 'Silakan login terlebih dahulu untuk menambahkan produk ke keranjang' };
        }
        
        if (response.status === 419) {
            console.log('Response 419 - CSRF token mismatch');
            return { success: false, message: 'CSRF token expired, silakan refresh halaman' };
        }
        
        if (!response.ok) {
            console.log('Response not OK:', response.status);
            const errorText = await response.text();
            console.log('Error response body:', errorText);
            throw new Error(`HTTP error! status: ${response.status}, body: ${errorText}`);
        }

        const data = await response.json();
        console.log('Response data:', data);

        if (response.ok) {
            await loadCart();
            isAuthenticated.value = true;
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
            
            // Handle network errors or other issues
            if (error instanceof TypeError && error.message.includes('fetch')) {
                return { success: false, message: 'Gagal terhubung ke server' };
            }
            
            return { success: false, message: 'Terjadi kesalahan saat menambahkan produk' };
        }
    } finally {
        cart.value.isLoading = false;
    }
};

const updateQuantity = async (cartId: number, quantity: number) => {
    cart.value.isLoading = true;
    cart.value.error = null;

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);
        
        const csrfToken = await getCSRFToken();
        
        const response = await fetch(`/cart/${cartId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ quantity }),
            signal: controller.signal
        });
        
        clearTimeout(timeoutId);
        
        if (response.status === 401) {
            isAuthenticated.value = false;
            showLoginRequiredForCart();
            return { success: false, message: 'Silakan login terlebih dahulu' };
        }
        
        if (response.status === 419) {
            // CSRF token expired, redirect to login
            isAuthenticated.value = false;
            showLoginRequiredForCart();
            return { success: false, message: 'Session expired, silakan login ulang' };
        }
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (response.ok) {
            await loadCart();
            isAuthenticated.value = true;
            return { success: true, message: data.message };
        } else {
            cart.value.error = data.message || 'Gagal mengupdate jumlah produk';
            return { success: false, message: data.message };
        }
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            cart.value.error = 'Request timeout - gagal mengupdate produk';
            return { success: false, message: 'Request timeout - gagal mengupdate produk' };
        } else {
            cart.value.error = 'Terjadi kesalahan saat mengupdate produk';
            console.error('Error updating cart:', error);
            
            // Handle network errors or other issues
            if (error instanceof TypeError && error.message.includes('fetch')) {
                return { success: false, message: 'Gagal terhubung ke server' };
            }
            
            return { success: false, message: 'Terjadi kesalahan saat mengupdate produk' };
        }
    } finally {
        cart.value.isLoading = false;
    }
};

const removeFromCart = async (cartId: number) => {
    cart.value.isLoading = true;
    cart.value.error = null;

    try {
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000);
        
        const csrfToken = await getCSRFToken();
        
        const response = await fetch(`/cart/${cartId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            signal: controller.signal
        });
        
        clearTimeout(timeoutId);
        
        if (response.status === 401) {
            isAuthenticated.value = false;
            showLoginRequiredForCart();
            return { success: false, message: 'Silakan login terlebih dahulu' };
        }
        
        if (response.status === 419) {
            // CSRF token expired, redirect to login
            isAuthenticated.value = false;
            showLoginRequiredForCart();
            return { success: false, message: 'Session expired, silakan login ulang' };
        }
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (response.ok) {
            await loadCart();
            isAuthenticated.value = true;
            return { success: true, message: data.message };
        } else {
            cart.value.error = data.message || 'Gagal menghapus produk dari keranjang';
            return { success: false, message: data.message };
        }
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            cart.value.error = 'Request timeout - gagal menghapus produk';
            return { success: false, message: 'Request timeout - gagal menghapus produk' };
        } else {
            cart.value.error = 'Terjadi kesalahan saat menghapus produk';
            console.error('Error removing from cart:', error);
            
            // Handle network errors or other issues
            if (error instanceof TypeError && error.message.includes('fetch')) {
                return { success: false, message: 'Gagal terhubung ke server' };
            }
            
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
        // Check if user is authenticated by checking for auth cookie or session
        const hasAuthCookie = document.cookie.includes('laravel_session') || document.cookie.includes('XSRF-TOKEN');
        
        if (!hasAuthCookie) {
            // User not authenticated, set cart as empty
            cart.value.items = [];
            cartCount.value = 0;
            isAuthenticated.value = false;
            return;
        }

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout
        
        const response = await fetch('/cart', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: controller.signal
        });
        
        clearTimeout(timeoutId);
        
        if (response.status === 401) {
            // User not authenticated, set cart as empty
            cart.value.items = [];
            cartCount.value = 0;
            isAuthenticated.value = false;
            return;
        }
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();

        if (response.ok) {
            cart.value.items = data.cartItems || [];
            // Update cart count
            cartCount.value = totalItems.value;
            isAuthenticated.value = true;
        } else {
            cart.value.error = data.message || 'Gagal memuat keranjang';
        }
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            cart.value.error = 'Request timeout - gagal memuat keranjang';
        } else {
            cart.value.error = 'Terjadi kesalahan saat memuat keranjang';
            console.error('Error loading cart:', error);
            
            // Handle JSON parse error (when server returns HTML instead of JSON)
            if (error instanceof SyntaxError && error.message.includes('Unexpected token')) {
                cart.value.items = [];
                cartCount.value = 0;
                isAuthenticated.value = false;
                cart.value.error = null; // Clear error for unauthenticated users
            }
        }
    } finally {
        cart.value.isLoading = false;
    }
};

const clearCart = () => {
    cart.value.items = [];
    cart.value.error = null;
    cartCount.value = 0;
};

const getCartCount = async () => {
    try {
        // Check if user is authenticated by checking for auth cookie or session
        const hasAuthCookie = document.cookie.includes('laravel_session') || document.cookie.includes('XSRF-TOKEN');
        
        if (!hasAuthCookie) {
            // User not authenticated, set cart count as 0
            cartCount.value = 0;
            isAuthenticated.value = false;
            return 0;
        }

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout
        
        const response = await fetch('/cart/count', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            signal: controller.signal
        });
        
        clearTimeout(timeoutId);
        
        if (response.status === 401) {
            // User not authenticated, set cart count as 0
            cartCount.value = 0;
            isAuthenticated.value = false;
            return 0;
        }
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        const count = data.count || 0;
        cartCount.value = count;
        isAuthenticated.value = true;
        return count;
    } catch (error) {
        if (error instanceof Error && error.name === 'AbortError') {
            console.error('Request timeout getting cart count');
        } else {
            console.error('Error getting cart count:', error);
            
            // Handle JSON parse error (when server returns HTML instead of JSON)
            if (error instanceof SyntaxError && error.message.includes('Unexpected token')) {
                cartCount.value = 0;
                isAuthenticated.value = false;
                return 0;
            }
        }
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

    // Store cart items in localStorage for checkout
    try {
        localStorage.setItem('checkoutItems', JSON.stringify(cart.value.items));
        localStorage.setItem('checkout_items', JSON.stringify(cart.value.items)); // Backup key
    } catch (error) {
        console.error('Error saving cart items to localStorage:', error);
        // Continue anyway, checkout might still work
    }

    router.visit('/checkout');
};

const formatPrice = (price: number) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price);
};

// Initialize cart on mount
const initializeCart = async () => {
    try {
        await loadCart();
    } catch (error) {
        console.error('Error initializing cart:', error);
        // Set default values on error
        cart.value.items = [];
        cartCount.value = 0;
        isAuthenticated.value = false;
    }
};

// Export composable
export function useCart() {
    return {
        // State
        cart: cart.value,
        items: computed(() => cart.value.items),
        isLoading: computed(() => cart.value.isLoading),
        error: computed(() => cart.value.error),
        cartCount: computed(() => cartCount.value),
        isAuthenticated: computed(() => isAuthenticated.value),

        // Computed
        totalItems,
        subtotal,
        isEmpty,

        // Methods
        addToCart,
        updateQuantity,
        removeFromCart,
        loadCart,
        clearCart,
        getCartCount,
        setAuthStatus,
        goToCheckout,
        formatPrice,
        initializeCart
    };
}

// Export individual functions for direct use
export { clearCart, formatPrice, addToCart, cartCount, setAuthStatus }; 