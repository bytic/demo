<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Matcher\RequestMatcherInterface;

/**
 * Lets Symfony UX Live Components answer in the bytic kernel.
 *
 * The route of the components has no "_controller", because the bundle adds it during this event. bytic/application
 * takes such routes for bytic ones and matches them later, so this subscriber matches them in time.
 *
 * The bytic middleware does not run for these requests: there is no session, so a component cannot ask for the user.
 */
final class LiveComponentRouteSubscriber implements EventSubscriberInterface
{
    public function __construct(
        #[Autowire(service: 'router.default')]
        private readonly RequestMatcherInterface $router,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        // After the router listener (32), before the listener of the bundle (0)
        return [KernelEvents::REQUEST => ['onKernelRequest', 31]];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        if ($request->attributes->has('_controller') || !str_starts_with($request->getPathInfo(), '/_components/')) {
            return;
        }

        $parameters = $this->router->matchRequest($request);
        $request->attributes->add($parameters);
        unset($parameters['_route'], $parameters['_controller']);
        $request->attributes->set('_route_params', $parameters);
    }
}
