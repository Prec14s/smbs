/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      fontFamily: {
        display: ['"Fraunces"', 'ui-serif', 'Georgia', 'serif'],
        body: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      colors: {
        sage: {
          50: '#F6F7F3',
          100: '#EEF1EC',
          200: '#E2E7DE',
          300: '#C7D1C3',
        },
        forest: {
          50: '#E9F3EC',
          400: '#3F5C4A',
          500: '#2F6F4E',
          600: '#1F5C43',
          700: '#164A35',
          900: '#14301F',
        },
        ink: {
          DEFAULT: '#22291F',
          muted: '#5B6459',
          soft: '#7C8B80',
        },
      },
      boxShadow: {
        card: '0 1px 2px rgba(20, 30, 22, 0.04), 0 4px 16px -4px rgba(20, 30, 22, 0.08)',
        'card-hover': '0 2px 8px rgba(20, 30, 22, 0.06), 0 12px 28px -8px rgba(20, 30, 22, 0.12)',
      },
    },
  },
  plugins: [],
}
