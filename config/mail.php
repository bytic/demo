<?php

declare(strict_types=1);

return [
    // "none" only writes to the log. bytic/mail has no such mailer: CommentNotificationSubscriber checks it.
    'default' => env('MAIL_MAILER', 'none'),
    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 1025),
            'encryption' => env('MAIL_ENCRYPTION'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
        ],
    ],
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'demo@example.com'),
        'name' => env('MAIL_FROM_NAME', 'ByTIC Demo'),
    ],
];
