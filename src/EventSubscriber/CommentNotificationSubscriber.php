<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Event\CommentCreatedEvent;
use App\Jobs\NotifyPostAuthor;
use ByTIC\Queue\JobQueue\Jobs\Job;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Puts a job in the queue, so that the visitor does not wait for the mail server.
 */
final class CommentNotificationSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [CommentCreatedEvent::class => 'onCommentCreated'];
    }

    public function onCommentCreated(CommentCreatedEvent $event): void
    {
        $comment = $event->comment;
        if ((int) $comment->getPost()->id_user === (int) $comment->id_user) {
            return;
        }

        $job = new Job([NotifyPostAuthor::class, 'handle']);
        $job->arguments([(int) $comment->id]);
        try {
            dispatch($job);
        } catch (\Throwable $exception) {
            // The comment is saved, so a queue or mail server that is down must not show an error page
            $this->logger->error('Comment notification failed.', ['exception' => $exception]);
        }
    }
}
