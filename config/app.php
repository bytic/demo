<?php

declare(strict_types=1);

use Nip\Framework\DefaultProviders;

return [
    'name' => 'ByTIC Demo',
    'url' => env('APP_URL', 'http://127.0.0.1:8000'),
    'env' => env('APP_ENV', 'prod'),
    'debug' => filter_var(env('APP_DEBUG', false), \FILTER_VALIDATE_BOOLEAN),
    'timezone' => 'UTC',
    'locale' => ['default' => 'en', 'enabled' => 'en'],

    // The providers of the installed bytic packages, then those of this application
    'providers' => DefaultProviders::with([
        ByTIC\AdminBase\AdminBaseServiceProvider::class,
        ByTIC\Common\CommonServiceProvider::class,
        ByTIC\Queue\QueueServiceProvider::class,
        ByTIC\Notifications\NotificationServiceProvider::class,
        Bytic\Scheduler\SchedulerServiceProvider::class,
        App\AppServiceProvider::class,
    ]),
];
