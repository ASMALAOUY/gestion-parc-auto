import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Public Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Bricolage Grotesque"', '"Public Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // « Bleu panneau » : la couleur d'identité de l'application.
                brand: {
                    50: '#eef4fd',
                    100: '#d9e7fa',
                    200: '#b7d0f4',
                    300: '#8ab1eb',
                    400: '#5a8edf',
                    500: '#3470cc',
                    600: '#2358af',
                    700: '#1b468e',
                    800: '#183a73',
                    900: '#142f5c',
                    950: '#0b1d3a',
                },
                // Fond des pages : gris froid, plus doux que le blanc des cartes.
                canvas: '#f2f4f8',
            },
            boxShadow: {
                card: '0 1px 2px rgb(15 27 45 / 0.04), 0 1px 1px rgb(15 27 45 / 0.03)',
            },
        },
    },

    plugins: [forms],
};
