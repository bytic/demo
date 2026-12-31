<?php

declare(strict_types=1);

use App\Security\PostVoter;

return [
    // Answers isGranted() and #[IsGranted], together with the roles of the user
    'authorization' => [
        'voters' => [PostVoter::class],
    ],
];
