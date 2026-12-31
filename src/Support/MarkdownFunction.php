<?php

declare(strict_types=1);

namespace App\Support;

use Nip\View\View;

/**
 * Adds $this->markdown($text) to the templates.
 */
final class MarkdownFunction
{
    public static function register(View $view): void
    {
        if (!$view->doesFunctionExist('markdown')) {
            $view->addMethods(['markdown' => static fn (?string $text): string => Markdown::toHtml((string) $text)]);
        }
    }
}
