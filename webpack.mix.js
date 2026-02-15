const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

const VuetifyLoaderPlugin = require('vuetify-loader/lib/plugin');

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .sass('resources/js/assets/sass/style.vue.scss', 'public/css')
    .setPublicPath('public')
    // .copyDirectory('resources/js/assets','public/assets')

    // .options({
    //     loaderOptions: {
    //         postcss: {
    //             config: {
    //                 path: __dirname
    //             }
    //         },
    //         scss: {
    //             prependData: `@import "@/assets/sass/vendors/vue/vuetify/variables.scss";`
    //         }
    //     }
    // })
    .webpackConfig({
        output: {
            chunkFilename: 'js/[name].js' + (mix.inProduction() ? '?id=[chunkhash]' : ''),
        },
        resolve: {
            alias: {
                '@': path.resolve(__dirname, 'resources/js/'),
            },
        },
        plugins: [
            new VuetifyLoaderPlugin(),
        ]
    });

mix.babelConfig({
    plugins: ['@babel/plugin-syntax-dynamic-import'],
});

mix.autoload({
    'jquery': ['$', 'window.jQuery', 'jQuery'],
    'vue': ['Vue','window.Vue'],
    'moment': ['moment','window.moment'],
});
