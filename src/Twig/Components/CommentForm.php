<?php

declare(strict_types=1);

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

/**
 * Shows the Markdown of a comment as it will look, while the user types. The form itself is sent to
 * PostsController::comment(), where the bytic form checks and saves it.
 */
#[AsLiveComponent]
final class CommentForm
{
    use DefaultActionTrait;

    private const PREVIEW_LENGTH = 10000;

    #[LiveProp]
    public string $action = '';

    #[LiveProp]
    public string $token = '';

    /** @var string[] */
    #[LiveProp]
    public array $errors = [];

    #[LiveProp(writable: true)]
    public string $content = '';

    public function getPreview(): string
    {
        return mb_substr(trim($this->content), 0, self::PREVIEW_LENGTH);
    }
}
