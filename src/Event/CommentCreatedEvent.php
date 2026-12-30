<?php

declare(strict_types=1);

namespace App\Event;

use App\Models\Comments\Comment;
use Symfony\Contracts\EventDispatcher\Event;

final class CommentCreatedEvent extends Event
{
    public function __construct(public readonly Comment $comment)
    {
    }
}
