import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import daisyui from 'daisyui';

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
            },
            colors: {
                primary: {
                    50: '#eef2ff',
                    100: '#e0e7ff',
                    200: '#c7d2fe',
                    300: '#a5b4fc',
                    400: '#818cf8',
                    500: '#6366f1',
                    600: '#4f46e5',
                    700: '#4338ca',
                    800: '#3730a3',
                    900: '#312e81',
                },
                secondary: {
                    50: '#ecfdf5',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                },
                accent: {
                    50: '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#f59e0b',
                    400: '#d97706',
                    500: '#b45309',
                },
                surface: {
                    DEFAULT: '#ffffff',
                    dark: '#0b0b0e',
                },
            },
            boxShadow: {
                soft: '0 1px 2px rgba(0,0,0,0.08), 0 2px 8px rgba(0,0,0,0.06)',
                glass: '0 8px 32px rgba(2, 8, 23, 0.25)',
            },
            backdropBlur: {
                xs: '2px',
            },
            borderRadius: {
                sm: '6px',
                md: '12px',
                lg: '16px',
                xl: '24px',
            },
        },
    },

    plugins: [forms, daisyui],
    daisyui: {
        themes: [
            {
                marketplaceLight: {
                    primary: '#6366F1',
                    secondary: '#10B981',
                    accent: '#F59E0B',
                    neutral: '#111827',
                    'base-100': '#F8FAFC',
                    'base-200': '#FFFFFF',
                    'base-content': '#1E293B',
                    info: '#3b82f6',
                    success: '#22c55e',
                    warning: '#f59e0b',
                    error: '#ef4444',
                },
            },
            {
                marketplaceDark: {
                    primary: '#818CF8',
                    secondary: '#34D399',
                    accent: '#FCD34D',
                    neutral: '#1F2937',
                    'base-100': '#0F172A',
                    'base-200': '#1E293B',
                    'base-content': '#F1F5F9',
                    info: '#60a5fa',
                    success: '#34d399',
                    warning: '#fbbf24',
                    error: '#f87171',
                },
            },
        ],
    },
};
