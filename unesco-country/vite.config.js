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
                'resources/css/filament/admin/theme.css'
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600, 700],
                    // Latin only: the site is en/fr, both inside Latin-1.
                    subsets: ['latin', 'latin-ext'],
                    // Preloading every variant pulled 80 files on first paint.
                    preload: [{ weight: 400 }, { weight: 600 }],
                }),
                // Display serif for headings and institutional pull-quotes.
                bunny('Playfair Display', {
                    weights: [400, 600, 700],
                    styles: ['normal', 'italic'],
                    subsets: ['latin', 'latin-ext'],
                    preload: [{ weight: 600 }, { weight: 400, style: 'italic' }],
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
