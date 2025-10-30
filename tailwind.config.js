import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    light: '#818CF8',
                    DEFAULT: '#4F46E5',
                    dark: '#3730A3',
                },
                secondary: '#64748B',
                accent: '#10B981',
            },
            boxShadow: {
                soft: '0 4px 12px rgba(0, 0, 0, 0.08)',
            },
        },
    },

    plugins: [forms],
}
