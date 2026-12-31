<?php

declare(strict_types=1);

namespace App\Modules;

use App\Support\MarkdownFunction;
use ByTIC\Common\Controllers\AbstractController as BaseController;
use Nip\View\View;

/**
 * Symfony's helper methods, views, models and forms come from bytic/common.
 */
abstract class AbstractController extends BaseController
{
    protected function getViewObject(): View
    {
        $view = parent::getViewObject();
        MarkdownFunction::register($view);

        return $view;
    }
}
