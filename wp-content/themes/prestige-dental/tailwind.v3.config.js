/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./**/*.php'],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#1159AF',
          hover: '#0D4785',
          light: '#EBF4FF',
        },
        secondary: {
          DEFAULT: '#13612E',
          light: '#E8F5EC',
        },
        accent: {
          DEFAULT: '#F7630C',
          hover: '#D9520A',
        },
        surface: {
          DEFAULT: '#FFFFFF',
          alt: '#F5F5F5',
        },
        heading: '#1A1A1A',
        body: '#374151',
        muted: '#6B7280',
        faint: '#9CA3AF',
        border: '#E5E7EB',
      },
      fontFamily: {
        heading: ['-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', '"Helvetica Neue"', 'Arial', 'sans-serif'],
        body: ['Georgia', '"Times New Roman"', 'Times', 'serif'],
      },
    },
  },
  plugins: [],
}
