<?php

return [
    'default' => 'messenger',
    // Jobs go through Symfony Messenger, see config/packages/messenger.yaml
    'connections' => [
        'messenger' => ['driver' => 'messenger'],
    ],
];
