<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Comments\Comment;
use App\Models\Comments\Comments;
use App\Notifications\NewCommentNotification;
use Nip\Records\Locator\ModelLocator;

/**
 * A job gets ids, not records: a worker runs it later, in another process, and must read the current data.
 */
final class NotifyPostAuthor
{
    public static function handle(int $commentId): void
    {
        $comment = ModelLocator::get(Comments::class)->findOne($commentId);
        if (!$comment instanceof Comment) {
            // Deleted before the worker got to it
            return;
        }
        if (config('mail.default') === 'none') {
            app('log')->info('Comment notification not sent: MAIL_MAILER is none.', ['comment' => $commentId]);

            return;
        }

        // An exception makes the worker try again later
        $comment->getPost()->getUser()->notify(new NewCommentNotification($comment));
        app('log')->info('Comment notification sent.', ['comment' => $commentId]);
    }
}
