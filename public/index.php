<?php

use Nip\Application\Kernel;
use Nip\Framework\Application;

// Some bytic packages give deprecation notices on PHP 8.4 while they load, before Symfony's error handler can log them
error_reporting(\E_ALL & ~\E_DEPRECATED);

require_once dirname(__DIR__) . '/vendor/autoload_runtime.php';

return static function (array $context): Kernel {
    return new Kernel(new Application(dirname(__DIR__)));
};
