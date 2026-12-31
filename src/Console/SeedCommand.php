<?php

declare(strict_types=1);

namespace App\Console;

use App\DataFixtures\BlogFixtures;
use ByTIC\Console\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Replaces everything in the database with the demo content.
 */
class SeedCommand extends Command
{
    protected function configure(): void
    {
        $this->setName('demo:seed')
            ->setDescription('Delete all content and load the demo users, posts, tags and comments');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        (new BlogFixtures())->load();
        $output->writeln('<info>Demo content loaded.</info> Sign in as jane@example.com or john@example.com, password "kitten".');

        return self::SUCCESS;
    }
}
