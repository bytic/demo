<?php

declare(strict_types=1);

namespace App\Models\Posts\Filters;

use ByTIC\Common\Records\Filters\PlainTextFilter;

/**
 * bytic/orm finds this class by its name. It holds the filters of the post list in the admin.
 */
class FilterManager extends \Nip\Records\Filters\FilterManager
{
    public function init(): void
    {
        $this->addFilter((new PlainTextFilter())->setField('title'));
        $this->addFilter((new \Nip\Records\Filters\Column\BasicFilter())->setField('id_user'));
    }
}
