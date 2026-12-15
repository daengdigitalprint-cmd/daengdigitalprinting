import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from 'ziggy-js';
import type { DefineComponent } from 'vue';

// Type declaration untuk Ziggy
declare global {
    interface Window {
        Ziggy?: any;
    }
}

const appName = import.meta.env.VITE_APP_NAME || 'Daeng Digital Printing';

// Hanya error patch DOM Vue yang diketahui (mis. "Cannot read properties of null
// (reading 'nextSibling')") yang diredam. Sebelumnya filter includes('ce') ikut
// menelan hampir semua error lain (mis. "reference", "instance"), sehingga bug
// di frontend tidak terlihat.
const isKnownVuePatchError = (message: string): boolean =>
    /Cannot read properties of null \(reading '(ce|nextSibling|parentNode|insertBefore|emitsOptions|subTree)'\)/.test(message);

// File halaman (chunk JS/CSS) yang gagal diunduh ditangani penjaga di
// resources/views/app.blade.php (muat ulang sekali, lalu pesan "Muat ulang").
const handleChunkLoadError = (error: unknown) => {
    console.error('Gagal memuat file halaman:', error);
    (window as any).__onAssetLoadFailed?.();
};
const isChunkLoadError = (error: unknown): boolean =>
    /Failed to fetch dynamically imported module|Importing a module script failed|error loading dynamically imported module|Unable to preload CSS/i
        .test(String((error as any)?.message ?? error));

if (typeof window !== 'undefined') {
    // Vite memicu event ini saat preload JS/CSS gagal
    window.addEventListener('vite:preloadError', (event: any) => {
        event.preventDefault();
        handleChunkLoadError(event.payload);
    });
}

// Initialize app (rute Ziggy dari props server, lihat setup di bawah)
const initApp = async () => {
    try {
        // Add global window error handlers
        if (typeof window !== 'undefined') {
            window.addEventListener('error', (event) => {
                // Filter out DOM-related errors
                if (event.error && (event.error as any)?.message) {
                    const errorMessage = (event.error as any).message;
                    if (isKnownVuePatchError(errorMessage)) {
                        console.warn('Window DOM Error (recovered):', errorMessage);
                        event.preventDefault();
                        return;
                    }
                }
            });

            // Handle unhandled promise rejections
            window.addEventListener('unhandledrejection', (event) => {
                const error = event.reason;
                if (isChunkLoadError(error)) {
                    event.preventDefault();
                    handleChunkLoadError(error);
                    return;
                }
                if (error && (error as any)?.message) {
                    const errorMessage = (error as any).message;
                    if (isKnownVuePatchError(errorMessage)) {
                        console.warn('Unhandled Promise DOM Error (recovered):', errorMessage);
                        event.preventDefault();
                        return;
                    }
                }
            });
        }

        createInertiaApp({
            // Judul halaman sudah memuat nama toko (lihat SEO.vue), jadi jangan ditambah lagi
            title: (title) => title || appName,
            resolve: (name) => resolvePageComponent(`./pages/${name}.vue`, import.meta.glob<DefineComponent>('./pages/**/*.vue'))
                .catch((error) => {
                    if (isChunkLoadError(error)) handleChunkLoadError(error);
                    throw error;
                }),
            setup({ el, App, props, plugin }) {
                try {
                    // Ensure element exists before mounting
                    if (!el) {
                        console.error('Mount element not found');
                        return;
                    }

                    const app = createApp({ render: () => h(App, props) });
                    app.use(plugin);
                    // Rute Ziggy diambil dari props server (bukan file ziggy.js statis yang
                    // memuat semua rute termasuk admin). Objek yang sama di-update di setiap
                    // navigasi, karena halaman publik hanya menerima rute publik sedangkan
                    // halaman admin menerima semua rute.
                    const ziggyConfig: any = { ...((props.initialPage.props as any).ziggy ?? {}) };
                    window.Ziggy = ziggyConfig;
                    router.on('navigate', (event) => {
                        const next = (event.detail.page.props as any).ziggy;
                        if (next) Object.assign(ziggyConfig, next);
                    });
                    app.use(ZiggyVue, ziggyConfig);

                    // Add global error handler with DOM error filtering
                    app.config.errorHandler = (error, instance, info) => {
                        // Check if error is related to DOM manipulation
                        const errorMessage = (error as any)?.message;
                        if (errorMessage && isKnownVuePatchError(errorMessage)) {
                            console.warn('Vue DOM Error (recovered):', errorMessage);
                            // Don't log full error for DOM-related issues
                            return;
                        }

                        console.error('Vue Error:', error);
                        console.error('Component:', instance);
                        console.error('Info:', info);
                    };

                    app.mount(el);
                } catch (error) {
                    console.error('Error in app setup:', error);
                }
            },
        });
    } catch (error) {
        console.error('Error initializing app:', error);
    }
};

initApp();

export default {};

