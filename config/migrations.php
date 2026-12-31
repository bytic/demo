<?php

declare(strict_types=1);

return [
    'paths' => [
        'migrations' => dirname(__DIR__) . '/database/migrations',
        'seeds' => dirname(__DIR__) . '/database/seeds',
    ],
    'environments' => [
        'local' => [
            'adapter' => 'mysql',
            'host' => env('DB_HOST'),
            'name' => env('DB_DATABASE'),
            'user' => env('DB_USERNAME'),
            'pass' => env('DB_PASSWORD'),
            'port' => env('DB_PORT', 3306),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ],
    ],
];
