import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/app.scss',
                'resources/scss/outings.scss',
                'resources/scss/recurrences.scss',
                'resources/js/app.js',
                'resources/js/beneficiaries.js',
                'resources/js/categories.js',
                'resources/js/comparisons.js',
                'resources/js/goals.js',
                'resources/js/graphs.js',
                'resources/js/groceries.js',
                'resources/js/helpers/filters.js',
                'resources/js/helpers/forms.js',
                'resources/js/import_paypal.js',
                'resources/js/outings.js',
                'resources/js/recurrences.js',
                'resources/js/labels.js',
                'resources/js/transactions.js'
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    css: {
        preprocessorOptions: {
            scss: {
                silenceDeprecations: ['mixed-decls', 'color-functions', 'global-builtin', 'import']
            },
        }
    },
});
