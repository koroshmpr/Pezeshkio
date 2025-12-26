/** @type {import('tailwindcss').Config} */
module.exports = {
    purge: [
        "./theme/**/*.php",
        "./resources/js/search.js",
        "./resources/js/dashboard.js",
        "./resources/js/header/mobileMenu.js"
    ],
    theme: {
        borderWidth: {
            DEFAULT: '1px',
            '0': '0',
            '1': '1px',
            '2': '2px',
            '3': '3px',
            '4': '4px',
            '6': '6px',
            '8': '8px',
        },
        container: {
            center: true,
            padding: {
                DEFAULT: '1rem',
                sm: '0.6rem',
                lg: '0.8rem',
                xl: '0.8rem',
                '2xl': '0.6rem',
            },
        },

        fontSize: {
            xs: "0.75rem",
            sm: "0.875rem",
            base: "1rem",
            lg: "1.125rem",
            xl: "1.25rem",
            "2xl": "1.5rem",
            "3xl": "1.875rem",
            "4xl": "2.25rem",
            "5xl": "3rem",
            "6xl": "4rem",
        },
        extend: {
            colors: {
                'white': '#ffffff',
                'primary': '#F8F9FA',
                'secondary': '#0E2F42',
                'warning': '#FACD0E',
                'error': 'rgb(220 38 38)',
                'cta': '#D10363'

            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
        require('tailwindcss-tables')(),
    ],
}

