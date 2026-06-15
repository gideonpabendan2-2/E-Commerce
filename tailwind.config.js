/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.jsx",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#f0f4ff',
          100: '#e0e9ff',
          200: '#c7d9ff',
          300: '#a4c0ff',
          400: '#7b9eff',
          500: '#5b7cff',
          600: '#3f5fef',
          700: '#2d42d5',
          800: '#1f2fa3',
          900: '#0B2B70',
        },
        gold: {
          50: '#fffbf0',
          100: '#fff3e0',
          200: '#ffe4b5',
          300: '#ffd699',
          400: '#ffb84d',
          500: '#ff9800',
          600: '#f57c00',
          700: '#e65100',
          800: '#c41c00',
          900: '#855B00',
        },
        neutral: {
          50: '#f9f9fb',
          100: '#f3f3f7',
          200: '#e8e8f0',
          300: '#d9d9e8',
          400: '#bfbfd1',
          500: '#a5a5b8',
          600: '#8a8a9f',
          700: '#6d6d7f',
          800: '#545464',
          900: '#2e2e3e',
        },
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
        display: ['Outfit', 'sans-serif'],
      },
      backdropBlur: {
        xs: '2px',
      },
      animation: {
        'fade-in': 'fadeIn 0.3s ease-in-out',
        'slide-up': 'slideUp 0.4s ease-out',
        'pulse-soft': 'pulseSoft 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(10px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
        pulseSoft: {
          '0%, 100%': { opacity: '1' },
          '50%': { opacity: '0.8' },
        },
      },
    },
  },
  plugins: [],
};
