const defaultTheme = require('tailwindcss/defaultTheme');

module.exports = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['Vazir', ...defaultTheme.fontFamily.sans],
                serif: ['Vazir', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    variants: ['responsive', 'group-hover', 'disabled', 'hover', 'focus', 'active'],
    purge: {
        content: [
            './app/**/*.php',
            './resources/**/*.html',
            './resources/**/*.php',
        ],
        options: {
            defaultExtractor: (content) => content.match(/[\w-/.:]+(?<!:)/g) || [],
            whitelistPatterns: [/-active$/, /-enter$/, /-leave-to$/, /show$/],
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
};
