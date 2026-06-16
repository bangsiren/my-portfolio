const mix = require('laravel-mix');
mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts')
    .copy('node_modules/@fortawesome/fontawesome-free/css/all.min.css', 'public/css');