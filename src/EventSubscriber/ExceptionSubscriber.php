<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Http\ErrorPage;
use App\Http\ResponseException;
use App\Security\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * Turns the exceptions of controllers into pages.
 */
final class ExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::EXCEPTION => ['onException', 10]];
    }

    public function onException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof ResponseException) {
            $event->allowCustomResponseCode();
            $event->setResponse($exception->response);

            return;
        }

        if ($exception instanceof AccessDeniedException && app(Security::class)->user() === null) {
            $event->allowCustomResponseCode();
            $event->setResponse(new RedirectResponse(app('router')->generate('frontend.security.login', [
                'target' => $event->getRequest()->isMethod('GET') ? $event->getRequest()->getRequestUri() : null,
            ])));

            return;
        }

        $status = match (true) {
            $exception instanceof AccessDeniedException => 403,
            $exception instanceof ResourceNotFoundException => 404,
            $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
            default => 500,
        };

        // Other errors keep the debug page in development
        if ($status >= 500 && config('app.debug')) {
            return;
        }
        $event->setResponse(str_starts_with($event->getRequest()->getPathInfo(), '/api/')
            ? new JsonResponse(['error' => Response::$statusTexts[$status] ?? 'Error'], $status)
            : ErrorPage::render($status));
    }
}
