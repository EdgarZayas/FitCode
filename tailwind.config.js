import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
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
            // AGREGA ESTO: Tu paleta de colores personalizada
            colors: {
                gym: {
                    red: '#ff0000',      // Rojo intenso
                    dark: '#2c2f36',     // Fondo de la tarjeta
                    gray: '#85888f',     // Texto secundario / bordes
                    white: '#ffffff',    // Texto blanco
                    black: '#1a1c20',    // Fondo de la página (un poco más oscuro que la tarjeta para contraste)
                }
            }
        },
    },

    plugins: [require('@tailwindcss/forms')],
};