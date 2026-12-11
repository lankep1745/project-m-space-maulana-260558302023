import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', '"Inter"', ...defaultTheme.fontFamily.sans],
                mono: ['"Plus Jakarta Sans"', '"Inter"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    violet: '#7C3AED',
                    indigo: '#4F46E5',
                    orange: '#F97316',
                    amber: '#FBBF24',
                    canvas: '#F8F7FC',
                    dark: '#0F0E17',
                    'dark-card': '#181626',
                },
            },
        },
    },

    plugins: [forms],
};
