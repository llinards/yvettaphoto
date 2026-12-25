import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import {google} from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
  plugins: [
    tailwindcss(),
    laravel({
      input: ['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/site.css', 'resources/js/site.js', 'resources/css/admin.css', 'resources/js/admin.js'],
      refresh: true,
      fonts: [
        google('Montserrat', {
          weights: [200, 300, 400],
          subsets: ['latin', 'latin-ext'],
          preload: [{weight: 200}, {weight: 400}],
          fallbacks: ['ui-sans-serif', 'system-ui', 'sans-serif'],
        }),
      ],
    }),
  ],
});
