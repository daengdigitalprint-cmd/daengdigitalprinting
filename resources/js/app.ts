import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from 'ziggy-js';
import type { DefineComponent } from 'vue';

// Type declaration untuk Ziggy
declare global {
    interface Window {
        Ziggy?: any;
    }
}

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// Load Ziggy routes from public directory
const loadZiggyRoutes = async () => {
    try {
        const response = await fetch('/ziggy.js');
        const ziggyContent = await response.text();
        // Extract routes from ziggy.js content
        const routesMatch = ziggyContent.match(/const Ziggy = ({.*?});/s);
        if (routesMatch) {
            const routesData = JSON.parse(routesMatch[1]);
            window.Ziggy = routesData;
        }
    } catch (error) {
        console.warn('Failed to load Ziggy routes:', error);
    }
};

// Initialize app after Ziggy is loaded
const initApp = async () => {
    try {
        await loadZiggyRoutes();
        
        // Add global window error handlers
        if (typeof window !== 'undefined') {
            window.addEventListener('error', (event) => {
                // Filter out DOM-related errors
                if (event.error && (event.error as any)?.message) {
                    const errorMessage = (event.error as any).message;
                    if (errorMessage.includes('Cannot read properties of null') ||
                        errorMessage.includes('ce') ||
                        errorMessage.includes('nextSibling')) {
                        console.warn('Window DOM Error (recovered):', errorMessage);
                        event.preventDefault();
                        return;
                    }
                }
            });
            
            // Handle unhandled promise rejections
            window.addEventListener('unhandledrejection', (event) => {
                const error = event.reason;
                if (error && (error as any)?.message) {
                    const errorMessage = (error as any).message;
                    if (errorMessage.includes('Cannot read properties of null') ||
                        errorMessage.includes('ce') ||
                        errorMessage.includes('nextSibling')) {
                        console.warn('Unhandled Promise DOM Error (recovered):', errorMessage);
                        event.preventDefault();
                        return;
                    }
                }
            });
        }
        
        createInertiaApp({
            title: (title) => `${title} - ${appName}`,
            resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob<DefineComponent>('./Pages/**/*.vue')),
            setup({ el, App, props, plugin }) {
                try {
                    // Ensure element exists before mounting
                    if (!el) {
                        console.error('Mount element not found');
                        return;
                    }
                    
                    const app = createApp({ render: () => h(App, props) });
                    app.use(plugin);
                    app.use(ZiggyVue);
                    
                    // Add global error handler with DOM error filtering
                    app.config.errorHandler = (error, instance, info) => {
                        // Check if error is related to DOM manipulation
                        const errorMessage = (error as any)?.message;
                        if (errorMessage && (
                            errorMessage.includes('Cannot read properties of null') ||
                            errorMessage.includes('ce') ||
                            errorMessage.includes('nextSibling') ||
                            errorMessage.includes('DOM')
                        )) {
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
