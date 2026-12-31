<?php

declare(strict_types=1);

return [
    'modules' => ['admin', 'frontend'],
    'defaults' => ['module' => 'frontend', 'section' => 'main'],
    'sections' => [
        'main' => ['name' => 'Blog', 'folder' => 'main', 'subdomain' => '', 'visibleIn' => ['admin']],
    ],
];
