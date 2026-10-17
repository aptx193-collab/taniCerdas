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
            colors: {
                tua: '#0E3B2B',
                daun: { DEFAULT: '#2F6B45', muda: '#4C9A52' },
                padi: '#E3B04B',
                kertas: '#F4F1EA',
                ink: '#15241B',
                muted: '#5E6B62',
                garis: '#DDD7C8',
                lembut: '#E9E4D6',
                langit: { DEFAULT: '#1D6FA5', muda: '#38A3D1' },
                cabai: '#C2432B',
                terong: '#7B5BD6',
                alat: '#14A38B',
                air: '#2B5FAE',
            },
            fontFamily: {
                sans: ['"Instrument Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Instrument Serif"', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};