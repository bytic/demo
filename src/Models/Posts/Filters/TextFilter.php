<?php

declare(strict_types=1);

namespace App\Models\Posts\Filters;

use Nip\Records\Filters\Column\WildcardFilter;

/**
 * The default filters search for HTML-encoded text. The columns of this application hold plain text.
 */
class TextFilter extends WildcardFilter
{
    public function cleanRequestValue($value)
    {
        return addcslashes(trim((string) $value), '%_\\');
    }
}
