<?php

declare(strict_types=1);

namespace App;

use App\Bootstrap\LogErrors;
use Nip\Application\Application as BaseApplication;
use Nip\Application\Bootstrap\Bootstrapers\HandleExceptions;

/**
 * The application code lives in src/, as in a Symfony application.
 */
class Application extends BaseApplication
{
    public function path()
    {
        return $this->basePath() . DIRECTORY_SEPARATOR . 'src';
    }

    public function langPath()
    {
        return $this->basePath() . DIRECTORY_SEPARATOR . 'translations';
    }

    protected function getDefaultBootstrappers()
    {
        $bootstrappers = [];
        foreach (parent::getDefaultBootstrappers() as $bootstrapper) {
            $bootstrappers[] = $bootstrapper;
            if ($bootstrapper === HandleExceptions::class) {
                $bootstrappers[] = LogErrors::class;
            }
        }

        return $bootstrappers;
    }
}
