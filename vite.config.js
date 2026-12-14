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

                // Business
                'resources/css/business/clients.css',
                'resources/css/business/vehicles.css',
                'resources/css/business/invoices.css',
                'resources/css/business/users.css',
                'resources/css/business/carrecords.css',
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
