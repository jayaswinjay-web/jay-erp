/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#0F4C81',
                    50: '#E8F0F8',
                    100: '#C5D9ED',
                    200: '#9BBDDF',
                    300: '#71A1D0',
                    400: '#4785C2',
                    500: '#0F4C81',
                    600: '#0D4373',
                    700: '#0B3A64',
                    800: '#093156',
                    900: '#072847',
                },
                slate: {
                    DEFAULT: '#1E293B',
                    50: '#F8FAFC',
                    100: '#F1F5F9',
                    200: '#E2E8F0',
                    300: '#CBD5E1',
                    400: '#94A3B8',
                    500: '#64748B',
                    600: '#475569',
                    700: '#334155',
                    800: '#1E293B',
                    900: '#0F172A',
                },
            },
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
            },
            fontSize: {
                'nav': ['13px', { lineHeight: '1.4' }],
                'body': ['14px', { lineHeight: '1.5' }],
                'section': ['16px', { lineHeight: '1.4', fontWeight: '600' }],
                'heading': ['22px', { lineHeight: '1.3', fontWeight: '600' }],
                'table-header': ['12px', { lineHeight: '1.4', fontWeight: '500', letterSpacing: '0.05em' }],
            },
            height: {
                'button': '36px',
                'row': '44px',
                'badge': '20px',
                'topbar': '64px',
                'page-header': '48px',
            },
            width: {
                'sidebar': '320px',
                'search': '320px',
            },
            borderRadius: {
                'input': '6px',
                'button': '6px',
                'badge': '6px',
                'card': '8px',
            },
        },
    },
    plugins: [],
};
