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
            colors: {
                neo: {
                    bg: '#F7F2E9',
                    yellow: '#FFE600',
                    green: '#00F5D4',
                    pink: '#FF99F5',
                    purple: '#A682FF',
                    black: '#000000',
                }
            },
            boxShadow: {
                'neo': '4px 4px 0px 0px rgba(0,0,0,1)',
                'neo-lg': '8px 8px 0px 0px rgba(0,0,0,1)',
                'neo-xl': '12px 12px 0px 0px rgba(0,0,0,1)',
            },
            borderWidth: {
                '3': '3px',
                '4': '4px',
            }
        },
    },

    plugins: [forms],
};
