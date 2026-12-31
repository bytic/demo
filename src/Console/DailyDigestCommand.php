<?php

declare(strict_types=1);

namespace App\Console;

use App\Models\Comments\Comments;
use App\Models\Users\User;
use App\Models\Users\Users;
use ByTIC\Console\Command;
use Nip\Records\Locator\ModelLocator;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Notifier\Notification\Notification;

/**
 * Tells the administrators how many comments were written in the last day. scheduler.php runs it every morning.
 */
class DailyDigestCommand extends Command
{
    protected function configure(): void
    {
        $this->setName('demo:digest')->setDescription('Send the administrators the number of new comments');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $comments = ModelLocator::get(Comments::class);
        $query = $comments->newQuery()->where('`created` >= ?', date('Y-m-d H:i:s', strtotime('-1 day')));
        $count = \count($comments->findByQuery($query));
        $text = $count . ' new ' . (1 === $count ? 'comment' : 'comments') . ' in the last day';
        app('log')->info('Daily digest: ' . $text . '.');
        $output->writeln($text . '.');

        if (0 === $count || 'none' === config('mail.default')) {
            return self::SUCCESS;
        }
        /** @var User $user */
        foreach (ModelLocator::get(Users::class)->findAll() as $user) {
            if ($user->isAdmin()) {
                // A Symfony notification works too, without a class of your own
                $user->notify(new Notification($text, ['email']));
            }
        }

        return self::SUCCESS;
    }
}
