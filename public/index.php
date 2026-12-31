<?php

use Nip\Application\Kernel;
use Nip\Framework\Application;

require_once dirname(__DIR__) . '/vendor/autoload_runtime.php';

return static function (array $context): Kernel {
    return new Kernel(new Application(dirname(__DIR__)));
};
