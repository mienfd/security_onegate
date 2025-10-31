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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [
        forms,
        require('daisyui'),
    ],

    daisyui: {
        themes: [
            {
                inalumtheme: {
                    "primary": "#1E3A8A",      // biru navy
                    "secondary": "#2563EB",    // biru terang
                    "accent": "#F59E0B",       // kuning/oranye aksen
                    "neutral": "#1F2937",      // abu-abu gelap
                    "base-100": "#FFFFFF",     // putih (card background)
                    "base-200": "#F3F4F6",     // abu muda (background utama)
                    "base-300": "#E5E7EB",     // abu lebih gelap
                    "info": "#3B82F6",
                    "success": "#10B981",
                    "warning": "#FBBF24",
                    "error": "#EF4444",
                },
            },
            "light", 
            "dark"
        ],
    },
};