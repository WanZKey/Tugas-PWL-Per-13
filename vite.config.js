import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite'; // 1. IMPORT INI

export default defineConfig({
    plugins: [
        tailwindcss(), // 2. TARUH INI DI ATAS LARAVEL()
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});