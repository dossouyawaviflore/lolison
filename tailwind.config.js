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
                    DEFAULT: '#101310',
                    light: '#1b211b',
                },
                brand: {
                    DEFAULT: '#079b3a',
                    dark: '#057b2d',
                    soft: '#e8f6eb',
                },
                gold: {
                    DEFAULT: '#079b3a',
                    hover: '#057b2d',
                },
                muted: '#667067',
                surface: '#f5f8f5',
                line: '#e1e7e2',
                dark: '#101310',
            },
        },
    },

    plugins: [forms],
};
