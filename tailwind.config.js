import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class', // 🔹 Activation du mode sombre via classe

  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
  ],

  theme: {
    extend: {
      fontFamily: {
        sans: ['Figtree', ...defaultTheme.fontFamily.sans],
      },
      colors: {
        // 🔹 Mode clair
        lightBg: '#f5f5f5',        // fond général
        lightCard: '#ffffff',      // cartes
        lightText: '#1f2937',      // texte principal
        lightTextSecondary: '#4b5563', // texte secondaire
        primary: '#6366f1',        // couleur principale boutons
        // 🔹 Mode sombre
        darkBg: '#1f1f1f',          // fond général sombre
        darkCard: '#2c2c2c',        // cartes sombres
        darkText: '#f9fafb',        // texte principal clair
        darkTextSecondary: '#d1d5db', // texte secondaire
        darkPrimary: '#818cf8',      // couleur principale sombre
      },
    },
  },

  plugins: [forms],
};
