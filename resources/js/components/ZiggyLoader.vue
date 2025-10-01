<template>
    <div v-if="!routesLoaded" class="hidden">
        Loading routes...
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';

const routesLoaded = ref(false);

const loadZiggyRoutes = async () => {
    try {
        // Try to load from public directory first
        const response = await fetch('/ziggy.js');
        if (response.ok) {
            const ziggyContent = await response.text();
            // Extract routes from ziggy.js content
            const routesMatch = ziggyContent.match(/const Ziggy = ({.*?});/s);
            if (routesMatch) {
                const routesData = JSON.parse(routesMatch[1]);
                (window as any).Ziggy = routesData;
                
                // Import and set up route function globally
                try {
                    const { route } = await import('ziggy-js');
                    (window as any).route = route;
                    routesLoaded.value = true;
                    console.log('Ziggy routes loaded successfully from public directory');
                    return;
                } catch (importError) {
                    console.warn('Failed to import ziggy-js:', importError);
                }
            }
        }
    } catch (error) {
        console.warn('Failed to load Ziggy routes from public directory:', error);
    }

    try {
        // Fallback: try to load from build assets
        const response = await fetch('/build/assets/ziggy.js');
        if (response.ok) {
            const ziggyContent = await response.text();
            const routesMatch = ziggyContent.match(/const Ziggy = ({.*?});/s);
            if (routesMatch) {
                const routesData = JSON.parse(routesMatch[1]);
                (window as any).Ziggy = routesData;
                
                try {
                    const { route } = await import('ziggy-js');
                    (window as any).route = route;
                    routesLoaded.value = true;
                    console.log('Ziggy routes loaded successfully from build assets');
                    return;
                } catch (importError) {
                    console.warn('Failed to import ziggy-js:', importError);
                }
            }
        }
    } catch (error) {
        console.warn('Failed to load Ziggy routes from build assets:', error);
    }

    // Final fallback: create empty routes object and dummy route function
    (window as any).Ziggy = {
        url: window.location.origin,
        port: null,
        defaults: {},
        routes: {}
    };
    
    // Create dummy route function
    (window as any).route = (name: string) => {
        console.warn(`Route '${name}' not found, using fallback`);
        return `#${name}`;
    };
    
    routesLoaded.value = true;
    console.warn('Ziggy routes not found, using fallback routes object and dummy route function');
};

onMounted(() => {
    loadZiggyRoutes();
});
</script>
