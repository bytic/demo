const path = require('path');
const Encore = require('@symfony/webpack-encore');

if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'production');
}

// bytic/admin-base ships its theme as source files only
const theme = path.resolve(__dirname, 'vendor/bytic/admin-base/resources/themes/bootstrap5/assets');

Encore
    .setOutputPath('public/build/admin')
    .setPublicPath('/build/admin')
    .addEntry('app', [`${theme}/scripts/admin.js`, `${theme}/sass/admin.scss`, './assets/admin.css'])
    .cleanupOutputBeforeBuild()
    .disableSingleRuntimeChunk()
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = 3;
    })
    .enableSassLoader((options) => {
        options.sassOptions = { quietDeps: true, silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'legacy-js-api', 'if-function'] };
    })
    .autoProvidejQuery();

const config = Encore.getWebpackConfig();
// The theme lives in vendor/, its npm packages in node_modules/ of this project
config.resolve.modules = [path.resolve(__dirname, 'node_modules'), 'node_modules'];

module.exports = config;
