const mix = require('laravel-mix');

mix.js('resources/js/app.js', 'theme/public/js/app.js');
mix.postCss("resources/css/app.css", "theme/public/css", [
        require("tailwindcss"),
    ])
