<?php

declare(strict_types=1);

namespace App\Support;

use League\CommonMark\GithubFlavoredMarkdownConverter;

final class Markdown
{
    public static function toHtml(string $text): string
    {
        static $converter;
        $converter ??= new GithubFlavoredMarkdownConverter([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);

        return (string) $converter->convert($text);
    }
}
