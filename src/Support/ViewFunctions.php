<?php

declare(strict_types=1);

namespace App\Support;

use App\Security\Security;
use Nip\View\View;

/**
 * Functions for every template: $this->url(), $this->csrf(), $this->markdown(), $this->currentUser().
 */
final class ViewFunctions
{
    public static function register(View $view): void
    {
        if ($view->doesFunctionExist('csrf')) {
            return;
        }

        $view->addMethods([
            'url' => static fn (string $route, array $params = []): string => app('router')->generate($route, $params),
            'csrf' => static fn (string $id): string => '<input type="hidden" name="_token" value="'
                . htmlspecialchars(app('security.csrf.token_manager')->getToken($id)->getValue()) . '">',
            'markdown' => static fn (?string $text): string => Markdown::toHtml((string) $text),
            'currentUser' => static fn () => app(Security::class)->user(),
        ]);
    }
}
