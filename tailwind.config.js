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
                sans:    ['DM Sans', ...defaultTheme.fontFamily.sans],
                display: ['DM Serif Display', 'Georgia', 'serif'],
                mono:    ['JetBrains Mono', 'monospace'],
            },
            colors: {
                // Design system palette
                navy:  '#102542',
                coral: '#F87060',
                taupe: '#B3A394',
                light: '#F5F3F0',
                // Legacy aliases (backwards compat)
                deepblue:      '#102542',
                deepblueLight: '#B3A394',
                deepbeige:     '#F5F3F0',
                deepcoral:     '#F87060',
            },
            boxShadow: {
                'ds-sm': '0 1px 4px rgba(16,37,66,0.06)',
                'ds-md': '0 4px 16px rgba(16,37,66,0.10)',
                'ds-lg': '0 8px 32px rgba(16,37,66,0.14)',
            },
        },
    },

    plugins: [forms],
};
