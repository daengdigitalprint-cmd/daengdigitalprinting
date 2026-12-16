import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.ts'
            ],
            // Entry SSR: `npm run build:ssr` -> bootstrap/ssr/ssr.js,
            // jalankan di server dengan `php artisan inertia:start-ssr`.
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),
        tailwindcss(),
        vue({
            template: {
                // Biarkan URL absolut seperti src="/logo.png" apa adanya
                // (disajikan langsung dari public/), bukan di-import oleh Vite.
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: undefined,
            },
        },
    },
    // Bundel SSR berdiri sendiri: semua dependensi dimasukkan ke
    // bootstrap/ssr/ssr.js, jadi server tidak perlu node_modules.
    ssr: {
        noExternal: true,
    },
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    // publicDir sengaja tidak diset: laravel-vite-plugin mematikannya agar isi
    // public/ (index.php, storage, dll.) tidak tersalin ke public/build.
});
