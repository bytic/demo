<?php

declare(strict_types=1);

namespace App\Models\Comments;

use ByTIC\Common\Records\Records;
use ByTIC\DataObjects\Behaviors\Timestampable\TimestampableManagerTrait;

/**
 * @method Comment getNew($data = [])
 */
class Comments extends Records
{
    use TimestampableManagerTrait;

    protected function initRelations(): void
    {
        parent::initRelations();
        $this->belongsTo('User');
        $this->belongsTo('Post');
    }
}
