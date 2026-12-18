
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                jaitin: {
                    primary: '#d19f94',
                    dark: '#98676d',
                    hover: '#79555a',
                    light: '#f5e7e2',
                    cream: '#faf6f2',
                    white: '#fffdfb',
                    text: '#493936',
                    muted: '#927f7b',
                    border: '#eee1da',
                },
            },
            fontFamily: {
                sans: ['DM Sans', 'sans-serif'],
                display: ['Playfair Display', 'serif'],
            },
        },
    },

    plugins: [],
};
