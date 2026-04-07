/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                'brand-orange': '#FF8C00', 
                'brand-black': '#000000', 
                'brand-dark-gray': '#111111', 
                'brand-light-gray': '#D1D5DB', 
                'brand-white': '#FFFFFF', 
            },
            fontFamily: {
                'sans': ['Figtree', 'Inter', 'ui-sans-serif', 'system-ui'], 
            },
            boxShadow: {
                'orange-glow': '0 0 15px rgba(255, 165, 0, 0.4)', 
                'orange-button-glow': '0 0 10px rgba(255, 165, 0, 0.6)', 
            }
        },
    },
    plugins: [],
};