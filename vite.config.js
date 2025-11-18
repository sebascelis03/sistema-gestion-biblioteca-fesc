import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    // Forzamos a Vite a usar la configuración de PostCSS, apuntando al archivo .cjs
    css: {
        postcss: './postcss.config.cjs',
    }
});