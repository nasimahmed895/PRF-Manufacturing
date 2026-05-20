import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            // Theme 1
            // colors: {
            //     primary: '#F8F6F2',
            //     forest: '#E7E2DA',
            //     emerald: '#8C7B6B',
            //     mint: '#1A1F1E',
            //     accent: '#B7A99A',
            // },

            // Theme 2
            // colors: {
            //     primary: '#F8F6F2',   // Warm luxury white
            //     forest: '#D9D4CC',    // Soft stone gray
            //     emerald: '#8C7B6B',   // Elegant bronze
            //     mint: '#1A1F1E',      // Rich dark text
            // },

            // Theme 2
            // colors: {
            //     primary: '#FFFFFF',
            //     forest: '#F3F4F6',
            //     emerald: '#6B7280',
            //     mint: '#111827',
            //     accent: '#D1D5DB',
            // },

            // Theme 3
            // colors: {
            //     primary: '#FAFAFA',
            //     forest: '#E5E7EB',
            //     emerald: '#4B5563',
            //     mint: '#0F172A',
            //     accent: '#A3A3A3',
            // },

            // Theme 4
            // colors: {
            //     primary: '#F7F7F2',
            //     forest: '#DDE5D7',
            //     emerald: '#5C7A5B',
            //     mint: '#1F2A1F',
            //     accent: '#A3B18A',
            // },

            // Theme 5
            // colors: {
            //     primary: '#F9F7F3',
            //     forest: '#E9E4DC',
            //     emerald: '#9F8C76',
            //     mint: '#141414',
            //     accent: '#C4B5A0',
            // },
            // Theme 6
            colors: {
                'primary': '#091413',
                'forest': '#215E61',
                'emerald': '#C9CAAC',
                'mint': '#F6F3EB',
            },

            fontFamily: {
                serif: ['Cormorant Garamond', 'Georgia', ...defaultTheme.fontFamily.serif],
                sans: ['DM Sans', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                glow: '0 0 40px rgba(64, 138, 113, 0.25)',
                'glow-sm': '0 0 24px rgba(64, 138, 113, 0.18)',
                'glow-lg': '0 0 64px rgba(64, 138, 113, 0.22)',
            },
            backgroundImage: {
                'hero-gradient':
                    'linear-gradient(160deg, rgba(9,20,19,0.92) 0%, rgba(9,20,19,0.55) 45%, rgba(40,90,72,0.45) 100%)',
                'forest-fade': 'linear-gradient(180deg, #091413 0%, #285A48 100%)',
                'mint-glow':
                    'radial-gradient(ellipse 80% 50% at 50% -20%, rgba(64,138,113,0.35), transparent)',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-12px)' },
                },
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(28px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '200% 0' },
                    '100%': { backgroundPosition: '-200% 0' },
                },
            },
            animation: {
                float: 'float 8s ease-in-out infinite',
                'fade-up': 'fade-up 0.9s ease forwards',
                shimmer: 'shimmer 2.5s ease infinite',
            },
            transitionDuration: {
                400: '400ms',
            },
        },
    },
    plugins: [],
};
