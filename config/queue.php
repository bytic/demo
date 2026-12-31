<?php

declare(strict_types=1);

return [
    'default' => 'messenger',
    // Jobs go through Symfony Messenger, see config/packages/messenger.yaml
    'connections' => [
        'messenger' => ['driver' => 'messenger'],
    ],
];
