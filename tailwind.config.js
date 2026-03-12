/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                // Couleurs principales TechMatch
                'tech': {
                    'dark': '#0D1B2A',      // Fond principal (bleu nuit)
                    'darker': '#081420',     // Fond plus sombre
                    'card': '#1B2838',       // Fond des cartes
                    'border': '#2D3E50',     // Bordures
                },
                'novice': {
                    'primary': '#00D4FF',    // Cyan - Mode Novice
                    'secondary': '#00A3CC',  // Cyan foncé
                    'light': '#E0F7FF',      // Cyan très clair
                },
                'expert': {
                    'primary': '#8A2BE2',    // Violet - Mode Expert
                    'secondary': '#6B21A8',  // Violet foncé
                    'light': '#EDE9FE',      // Violet très clair
                },
                'success': '#10B981',        // Vert - Avantage/Validation
                'warning': '#F59E0B',        // Orange - Attention
                'danger': '#EF4444',         // Rouge - Erreur/Incompatible
            },
            fontFamily: {
                'sans': ['Inter', 'system-ui', 'sans-serif'],
                'display': ['Space Grotesk', 'Inter', 'sans-serif'],
            },
            boxShadow: {
                'card': '0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -2px rgba(0, 0, 0, 0.2)',
                'card-hover': '0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -4px rgba(0, 0, 0, 0.3)',
                'glow-cyan': '0 0 20px rgba(0, 212, 255, 0.3)',
                'glow-violet': '0 0 20px rgba(138, 43, 226, 0.3)',
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-out',
                'slide-up': 'slideUp 0.5s ease-out',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'gauge-fill': 'gaugeFill 1s ease-out forwards',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                gaugeFill: {
                    '0%': { width: '0%' },
                    '100%': { width: 'var(--gauge-width)' },
                },
            },
        },
    },
    plugins: [],
}
