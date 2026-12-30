<?php

return [
    'name' => 'ByTIC Demo',
    'url' => env('APP_URL', 'http://127.0.0.1:8000'),
    'env' => env('APP_ENV', 'prod'),
    'debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'timezone' => 'UTC',
    'locale' => ['default' => 'en', 'enabled' => 'en'],

    'providers' => [
        Nip\Inflector\InflectorServiceProvider::class,
        Nip\Cache\CacheServiceProvider::class,
        Nip\Config\ConfigServiceProvider::class,
        ByTIC\Assets\AssetsServiceProvider::class,
        ByTIC\EventDispatcher\EventServiceProvider::class,
        Nip\Locale\LocaleServiceProvider::class,
        Nip\I18n\TranslatorServiceProvider::class,
        Bytic\Session\SessionServiceProvider::class,
        Nip\FlashData\FlashServiceProvider::class,
        Nip\Staging\StagingServiceProvider::class,
        Nip\Mvc\MvcServiceProvider::class,
        Nip\Dispatcher\DispatcherServiceProvider::class,
        Nip\Router\RouterServiceProvider::class,
        Nip\Router\RoutesServiceProvider::class,
        Nip\Database\DatabaseServiceProvider::class,
        ByTIC\Migrations\MigrationsServiceProvider::class,
        Nip\Filesystem\FilesystemServiceProvider::class,
        ByTIC\Auth\AuthServiceProvider::class,
        Nip\Mail\MailServiceProvider::class,
        ByTIC\AdminBase\AdminBaseServiceProvider::class,
        App\AppServiceProvider::class,
    ],
];
