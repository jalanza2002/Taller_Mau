
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                // Authentication
                'resources/css/auth/login.css',

                // Layouts
                'resources/css/layouts/dashboard.css',

                // Business CSS
                'resources/css/business/clients.css',

                // Business JavaScript
                'resources/js/business/clients.js',
                'resources/js/business/vehicles.js',
                'resources/js/business/users.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
