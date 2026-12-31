<?php

declare(strict_types=1);

use function Bytic\Phpqa\PhpCsFixer\config;
use function Bytic\Phpqa\PhpCsFixer\finder;

return config(
    finder([
        __DIR__ . '/src',
        __DIR__ . '/tests',
        __DIR__ . '/config',
        __DIR__ . '/database',
        __DIR__ . '/routes',
    ])->notPath('#/views/#')
)->setCacheFile(__DIR__ . '/storage/cache/.php-cs-fixer.cache');
