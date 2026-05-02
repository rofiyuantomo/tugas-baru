import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#fef7ee',
          100: '#fdedd3',
          200: '#fad7a5',
          300: '#f6bc6d',
          400: '#f19a33',
          500: '#ee7f12',
          600: '#df6508',
          700: '#b94c09',
          800: '#933c0e',
          900: '#77330f',
          950: '#401805',
        },
      },
    },
  },
  plugins: [
    forms,
  ],
}
