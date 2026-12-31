<?php

declare(strict_types=1);

namespace App\Twig;

use App\Support\Markdown;
use ByTIC\Common\CommonServiceProvider;
use Twig\Attribute\AsTwigFilter;
use Twig\Attribute\AsTwigFunction;

/**
 * What the Twig templates of the pages and the components need from the bytic services.
 */
final class AppExtension
{
    #[AsTwigFilter('markdown', isSafe: ['html'])]
    public function markdown(?string $text): string
    {
        return Markdown::toHtml((string) $text);
    }

    #[AsTwigFunction('is_granted')]
    public function isGranted(string $attribute, mixed $subject = null): bool
    {
        return app('security.authorization_checker')->isGranted($attribute, $subject);
    }

    /**
     * The hidden field that isCsrfTokenValid() of a bytic controller checks.
     */
    #[AsTwigFunction('csrf_field', isSafe: ['html'])]
    public function csrfField(string $id): string
    {
        return \sprintf(
            '<input type="hidden" name="_token" value="%s">',
            htmlspecialchars(app(CommonServiceProvider::CSRF_TOKEN_MANAGER)->getToken($id)->getValue())
        );
    }

    /**
     * @return array<string, string[]>
     */
    #[AsTwigFunction('flash_messages')]
    public function flashMessages(string $key): array
    {
        return array_map(static fn (mixed $messages): array => (array) $messages, app('flash.messages')->get($key) ?? []);
    }
}
