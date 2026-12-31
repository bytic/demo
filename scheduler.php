<?php

/**
 * Tasks that run by the clock. A worker runs them: php vendor/bin/bytic messenger:consume scheduler_bytic
 */

use App\Console\DailyDigestCommand;

$scheduler = scheduler();

$scheduler->command(DailyDigestCommand::class)
    ->dailyAt('07:00')
    ->name('Daily digest')
    ->using('symfony');
