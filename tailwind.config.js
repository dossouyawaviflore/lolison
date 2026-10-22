import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Montserrat', ...defaultTheme.fontFamily.sans],
                heading: ['Playfair Display', 'serif'],
            },
            colors: {
                primary: {
                    DEFAULT: '#0D1B2A',
                    light: '#13243A',
                },
                gold: {
                    DEFAULT: '#C9A227',
                    hover: '#E0BC4A',
                },
                dark: '#0D1B2A',
            },
        },
    },

    plugins: [forms],
};
