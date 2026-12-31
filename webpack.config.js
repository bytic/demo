const path = require('path');
const Encore = require('@symfony/webpack-encore');

if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'production');
}

// bytic/admin-base ships its theme as source files only
const theme = path.resolve(__dirname, 'vendor/bytic/admin-base/resources/themes/bootstrap5/assets');

// The site and the admin have their own look and their own Symfony UX packages, so each has its own build
function configure(name) {
    Encore.reset();
    Encore
        .setOutputPath(`public/build/${name}`)
        .setPublicPath(`/build/${name}`)
        .enableStimulusBridge(`./assets/${name}/controllers.json`)
        .cleanupOutputBeforeBuild()
        .disableSingleRuntimeChunk()
        .configureBabelPresetEnv((config) => {
            config.useBuiltIns = 'usage';
            config.corejs = 3;
        });
}

configure('site');
Encore.addEntry('app', './assets/site/app.js');
const site = Encore.getWebpackConfig();
site.name = 'site';

configure('admin');
Encore
    .addEntry('app', [`${theme}/scripts/admin.js`, `${theme}/sass/admin.scss`, './assets/admin/app.js'])
    .enableSassLoader((options) => {
        options.sassOptions = { quietDeps: true, silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'legacy-js-api', 'if-function'] };
    })
    .autoProvidejQuery();
const admin = Encore.getWebpackConfig();
admin.name = 'admin';
// The theme lives in vendor/, its npm packages in node_modules/ of this project
admin.resolve.modules = [path.resolve(__dirname, 'node_modules'), 'node_modules'];

module.exports = [site, admin];
