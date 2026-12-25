import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Space Grotesk', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                obsidian: {
                    950: '#05070D',
                    900: '#080C16',
                    850: '#0C1220',
                    800: '#11192C',
                    700: '#19233B',
                    600: '#243150',
                },
                moon: {
                    violet: '#7C3AED',
                    indigo: '#6366F1',
                    cyan: '#06B6D4',
                    emerald: '#10B981',
                    amber: '#F59E0B',
                    rose: '#F43F5E',
                },
            },
            boxShadow: {
                glow: '0 0 40px -10px rgba(124, 58, 237, 0.45)',
                'glow-cyan': '0 0 36px -10px rgba(6, 182, 212, 0.4)',
                card: '0 8px 30px rgba(0, 0, 0, 0.35)',
            },
            backgroundImage: {
                'moon-gradient': 'linear-gradient(135deg, #7C3AED 0%, #4F46E5 50%, #06B6D4 100%)',
                'moon-radial': 'radial-gradient(circle at 50% 0%, rgba(124, 58, 237, 0.18), transparent 60%)',
            },
        },
    },
    plugins: [],
};
