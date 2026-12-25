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
                gold: {
                    50: '#FFFBEB',
                    100: '#FEF3C7',
                    200: '#FDE68A',
                    300: '#FCD34D',
                    400: '#FBBF24',
                    500: '#D4AF37',
                    600: '#B8891B',
                    700: '#926B12',
                },
                obsidian: {
                    950: 'rgb(var(--c-bg-deep) / <alpha-value>)',
                    900: 'rgb(var(--c-bg-soft) / <alpha-value>)',
                    850: 'rgb(var(--c-surface) / <alpha-value>)',
                    800: 'rgb(var(--c-surface-alt) / <alpha-value>)',
                    700: 'rgb(var(--c-surface-hover) / <alpha-value>)',
                    600: 'rgb(var(--c-border-strong) / <alpha-value>)',
                },
                moon: {
                    violet: '#0EA5E9',   // Light-blue primary accent
                    indigo: '#38BDF8',   // Bright sky accent
                    cyan: '#0284C7',     // Crisp ocean sky
                    gold: '#D4AF37',     // Metallic gold sub-accent
                    emerald: '#10B981',
                    amber: '#F59E0B',
                    rose: '#F43F5E',
                },
            },
            boxShadow: {
                glow: '0 10px 32px -10px rgba(14, 165, 233, 0.42)',
                'glow-gold': '0 10px 30px -10px rgba(212, 175, 55, 0.45)',
                'glow-cyan': '0 8px 28px -8px rgba(56, 189, 248, 0.45)',
                card: 'var(--shadow-card)',
                'card-hover': 'var(--shadow-card-hover)',
            },
            backgroundImage: {
                'moon-gradient': 'linear-gradient(135deg, #0EA5E9 0%, #38BDF8 55%, #0284C7 100%)',
                'gold-gradient': 'linear-gradient(135deg, #EAB308 0%, #D4AF37 50%, #B8891B 100%)',
                'sky-gold-gradient': 'linear-gradient(135deg, #0EA5E9 0%, #38BDF8 55%, #D4AF37 100%)',
            },
        },
    },
    plugins: [],
};
