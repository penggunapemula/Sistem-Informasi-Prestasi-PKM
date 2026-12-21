import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

/**
 * Entri aset.
 * - app.css  : seluruh gaya (base, layout, komponen, halaman, dan gaya tiap modul) dalam satu bundel.
 * - app.js   : perilaku global kerangka aplikasi.
 * - <Modul>/Resources/js/*.js : skrip khusus modul, dimuat hanya oleh halaman yang memerlukannya.
 */
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'app/Modules/Chat/Resources/js/chat.js',
                'app/Modules/PKM/Resources/js/pkm.js',
                'app/Modules/Prestasi/Resources/js/prestasi.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
