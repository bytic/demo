<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Comments\Comment;
use App\Models\Users\User;
use ByTIC\Notifications\Notification;
use Symfony\Component\Notifier\Notification\Notification as SymfonyNotification;

/**
 * Tells the author of a post about a new comment. Add "sms" or "chat/slack" to via() to use more channels.
 */
final class NewCommentNotification extends Notification
{
    public function __construct(private readonly Comment $comment)
    {
    }

    /**
     * @param User $notifiable
     *
     * @return string[]
     */
    public function via($notifiable): array
    {
        return ['email'];
    }

    /**
     * @param User $notifiable
     */
    public function toSymfony($notifiable): SymfonyNotification
    {
        $post = $this->comment->getPost();
        $url = rtrim(config('app.url'), '/') . '/blog/posts/' . $post->slug;

        return (new SymfonyNotification('New comment on "' . $post->title . '"'))
            ->content($this->comment->content . "\n\n" . $url);
    }
}
