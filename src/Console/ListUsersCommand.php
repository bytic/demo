<?php

declare(strict_types=1);

namespace App\Console;

use App\Models\Users\User;
use App\Models\Users\Users;
use ByTIC\Console\Command;
use Nip\Records\Locator\ModelLocator;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class ListUsersCommand extends Command
{
    protected function configure(): void
    {
        $this->setName('demo:users')->setDescription('List the users');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $table = (new Table($output))->setHeaders(['ID', 'Name', 'E-mail', 'Role']);
        /** @var User $user */
        foreach (ModelLocator::get(Users::class)->findAll() as $user) {
            $table->addRow([$user->id, $user->getName(), $user->email, $user->role]);
        }
        $table->render();

        return self::SUCCESS;
    }
}
