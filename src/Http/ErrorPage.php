<?php

declare(strict_types=1);

namespace App\Http;

use ByTIC\Common\View\ViewFunctions;
use Nip\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Error pages in the layout of the blog.
 */
final class ErrorPage
{
    private const TITLES = [403 => 'You cannot open this page', 404 => 'Page not found'];
    private const TEXTS = [
        403 => 'Your account does not have access to it.',
        404 => 'The address may be wrong, or the page was removed.',
    ];

    public static function render(int $status): Response
    {
        $view = new View();
        $view->setBasePath(app('app')->path() . '/Modules/Frontend/views');
        $view->setBlock('content', 'error/index');
        ViewFunctions::register($view);
        $view->with([
            'title' => self::TITLES[$status] ?? 'Something went wrong',
            'text' => self::TEXTS[$status] ?? 'Please try again in a moment.',
            'status' => $status,
        ]);

        return new Response($view->load('/layouts/default', [], true), $status);
    }
}
