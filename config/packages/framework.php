<?php

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container): void {
    $container->extension('framework', [
        'secret' => '%env(APP_SECRET)%',
        'http_method_override' => false,
        'handle_all_throwables' => true,
        'router' => ['utf8' => true],
        // bytic/notifier then sends e-mails through bytic/mail, with the settings of config/mail.php
        'notifier' => ['enabled' => false],
        'scheduler' => ['enabled' => true],
        'validation' => ['enabled' => true],
    ]);
};
