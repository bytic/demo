<?php

use Nip\Framework\Application;

// Used by the console (vendor/bin/bytic). Web requests start in public/index.php.
$app = new Application(dirname(__DIR__));
$app->initContainer();
$app->share('app', $app);

return $app;
