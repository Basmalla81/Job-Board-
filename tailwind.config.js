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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', ...defaultTheme.fontFamily.serif],
                mono: ['IBM Plex Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                paper: '#F6F7F1',
                ink: '#17241E',
                forest: {
                    50: '#EEF5F0', 100: '#D7E9DC', 200: '#B2D3BC', 300: '#85B695',
                    400: '#5C9871', 500: '#3D7E56', 600: '#2F6B48', 700: '#25553A',
                    800: '#1E442F', 900: '#163325',
                },
                brick: {
                    50: '#FBEEEC', 100: '#F3D2CC', 500: '#B54A3A', 600: '#9C3C2E', 700: '#7C3024',
                },
            },
        },
    },

    plugins: [forms],
};
