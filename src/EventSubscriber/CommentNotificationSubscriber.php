<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Event\CommentCreatedEvent;
use Nip\Mail\MessageBuilder;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

/**
 * Tells the author of a post about a new comment.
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
        $post = $event->comment->getPost();
        $author = $post->getUser();
        if ((int) $author->id === (int) $event->comment->id_user) {
            return;
        }

        $message = (new MessageBuilder())
            ->subject('New comment on "' . $post->title . '"')
            ->addTo($author->email, $author->getName());
        $message->from(sprintf('%s <%s>', config('mail.from.name'), config('mail.from.address')));
        $message->text($event->comment->content . "\n\n" . rtrim(config('app.url'), '/') . '/blog/posts/' . $post->slug);

        if (config('mail.default') === 'none') {
            $this->logger->info('Comment notification not sent: MAIL_MAILER is none.', ['comment' => $event->comment->id]);

            return;
        }

        try {
            $message->send();
            $this->logger->info('Comment notification sent.', ['comment' => $event->comment->id]);
        } catch (TransportExceptionInterface $exception) {
            // The comment is saved, so a mail server that is down must not show an error page
            $this->logger->error('Comment notification failed.', ['exception' => $exception]);
        }
    }
}
