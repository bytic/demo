<?php

declare(strict_types=1);

namespace App\Console;

use App\DataFixtures\BlogFixtures;
use ByTIC\Console\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Filesystem;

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
        // The ORM keeps the table columns here for ever, so a new migration would not be noticed
        (new Filesystem())->remove(dirname(__DIR__, 2) . '/storage/cache/db-metadata');
        (new BlogFixtures())->load();
        $output->writeln('<info>Demo content loaded.</info> Sign in as jane@example.com or john@example.com, password "kitten".');

        return self::SUCCESS;
    }
}
