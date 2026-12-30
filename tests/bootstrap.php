<?php

declare(strict_types=1);

/**
 * The tests talk to the application over HTTP, because bytic/form reads $_POST. This file fills the
 * test database and starts PHP's web server on a free port.
 */

use Symfony\Component\Process\Process;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
$env = ['APP_ENV' => 'test', 'APP_DEBUG' => '1', 'MAIL_MAILER' => 'none', 'DB_DATABASE' => getenv('DB_DATABASE') ?: 'bytic_demo_test'];

// bytic/migrations keeps the first database settings it saw in this file
$migrationsCache = $root . '/bootstrap/cache/migrations.php';
@unlink($migrationsCache);
// variables_order: without the E, .env would win over these values
foreach ([['migrations:migrate'], ['demo:seed']] as $command) {
    (new Process([PHP_BINARY, '-d', 'variables_order=EGPCS', 'vendor/bin/bytic', ...$command], $root, $env))->mustRun();
}
@unlink($migrationsCache);

$socket = stream_socket_server('tcp://127.0.0.1:0');
$address = stream_socket_get_name($socket, false);
fclose($socket);

$server = new Process([PHP_BINARY, '-d', 'variables_order=EGPCS', '-S', $address, '-t', 'public', 'public/router.php'], $root, $env, timeout: null);
$server->disableOutput();
$server->start();
register_shutdown_function(static fn () => $server->stop());

for ($i = 0; $i < 50 && !@file_get_contents("http://$address/health"); $i++) {
    usleep(100_000);
}
define('TEST_URL', "http://$address");
