<?php

declare(strict_types=1);

return [
    'default' => 'local',
    'cloud' => 'local',
    'disks' => [
        'local' => ['driver' => 'local', 'root' => dirname(__DIR__) . '/storage/app'],
        'public' => [
            'driver' => 'local',
            'root' => dirname(__DIR__) . '/public/uploads',
            'url' => env('APP_URL') . '/uploads',
            'visibility' => 'public',
        ],
    ],
];
