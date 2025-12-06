const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.{js,vue,jsx,tsx}',
        './resources/css/**/*.css',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Cairo', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                amber: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: 'var(--primary-light)',
                    500: 'var(--primary)',
                    600: 'var(--primary-hover)',
                    700: 'var(--primary-dark)',
                    800: '#9a3412',
                    900: '#7c2d12'
                },
                orange: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: 'var(--primary-light)',
                    500: 'var(--primary)',
                    600: 'var(--primary-hover)',
                    700: 'var(--primary-dark)',
                    800: '#9a3412',
                    900: '#7c2d12'
                },
                yellow: {
                    50: '#fefce8',
                    100: '#fef9c3',
                    200: '#fef08a',
                    300: '#fde047',
                    400: 'var(--secondary-light)',
                    500: 'var(--secondary)',
                    600: 'var(--secondary-hover)',
                    700: 'var(--secondary-dark)',
                    800: '#854d0e',
                    900: '#713f12'
                },
                primary: {
                    DEFAULT: 'var(--primary)',
                    50: '#EFF6FF',
                    100: '#DBEAFE',
                    200: '#BFDBFE',
                    300: '#93C5FD',
                    400: 'var(--primary-light)',
                    500: 'var(--primary)',
                    600: 'var(--primary-hover)',
                    700: 'var(--primary-dark)',
                    800: '#1E40AF',
                    900: '#1E3A8A'
                },
                gray: {
                    50: '#F8FAFC',
                    100: '#F1F5F9',
                    200: '#E2E8F0',
                    300: '#CBD5E1',
                    400: '#94A3B8',
                    500: '#64748B',
                    600: '#475569',
                    700: '#334155',
                    800: '#1E293B',
                    900: '#0F172A'
                },
                accent: {
                    DEFAULT: 'var(--secondary)',
                    50: '#FEF3C7',
                    100: '#FDE68A',
                    200: '#FCD34D',
                    300: 'var(--secondary-light)',
                    400: 'var(--secondary)',
                    500: 'var(--secondary-hover)',
                    600: 'var(--secondary-dark)',
                    700: '#92400E',
                    800: '#78350F',
                    900: '#451A03'
                },
                'auth-left': '#131B2D',
                'auth-right': '#202B3D'
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
            }
        },
    },

    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
        require('@tailwindcss/aspect-ratio'),
    ],
};
