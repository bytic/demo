<?php

declare(strict_types=1);

namespace App;

use App\Security\PostVoter;
use App\Security\Security;
use Nip\Container\ServiceProviders\Providers\AbstractServiceProvider;
use Nip\Container\ServiceProviders\Providers\BootableServiceProviderInterface;
use Nip\Records\Locator\ModelLocator;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManager;
use Symfony\Component\Security\Core\Authorization\AuthorizationChecker;
use Symfony\Component\Security\Core\Authorization\Voter\RoleVoter;
use Symfony\Component\Security\Csrf\CsrfTokenManager;
use Symfony\Component\Security\Csrf\TokenGenerator\UriSafeTokenGenerator;
use Symfony\Component\Security\Csrf\TokenStorage\NativeSessionTokenStorage;

final class AppServiceProvider extends AbstractServiceProvider implements BootableServiceProviderInterface
{
    public function provides(): array
    {
        return [Security::class, 'security.token_storage', 'security.authorization_checker', 'security.csrf.token_manager'];
    }

    /**
     * The ids are those of Symfony's SecurityBundle: AbstractController looks for them.
     */
    public function register(): void
    {
        $container = $this->getContainer();

        $container->share(Security::class, static fn () => new Security($container->get('auth.token_storage')));
        $container->share('security.token_storage', static function () use ($container) {
            $container->get(Security::class)->user();

            return $container->get('auth.token_storage');
        });
        $container->share('security.authorization_checker', static fn () => new AuthorizationChecker(
            $container->get('security.token_storage'),
            new AccessDecisionManager([new RoleVoter(), new PostVoter()])
        ));
        $container->share('security.csrf.token_manager', static fn () => new CsrfTokenManager(
            new UriSafeTokenGenerator(),
            new NativeSessionTokenStorage(),
            ''
        ));
    }

    public function boot(): void
    {
        // Lets the ORM find App\Models\Posts\Posts from the name "posts"
        ModelLocator::instance()->getConfiguration()->addNamespace('App\\Models');
    }
}
