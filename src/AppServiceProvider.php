<?php

declare(strict_types=1);

namespace App;

use Nip\Container\ServiceProviders\Providers\AbstractServiceProvider;
use Nip\Container\ServiceProviders\Providers\BootableServiceProviderInterface;
use Nip\Records\Locator\ModelLocator;

final class AppServiceProvider extends AbstractServiceProvider implements BootableServiceProviderInterface
{
    /**
     * @return string[]
     */
    public function provides(): array
    {
        return [];
    }

    public function register(): void
    {
    }

    public function boot(): void
    {
        // Lets the ORM find App\Models\Posts\Posts from the name "posts"
        ModelLocator::instance()->getConfiguration()->addNamespace('App\\Models');
    }
}
