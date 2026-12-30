<?php

declare(strict_types=1);

namespace App\Modules;

use App\Support\ViewFunctions;
use ByTIC\Controllers\Behaviors\HasForms;
use ByTIC\Controllers\Behaviors\HasModels;
use Nip\Controllers\AbstractController as BaseController;
use Nip\Controllers\Traits\HasViewTrait;
use Nip\View\View;

/**
 * The bytic controller with Symfony's helper methods, plus views and models.
 */
abstract class AbstractController extends BaseController
{
    use HasViewTrait;
    use HasModels;
    use HasForms;

    protected function getViewObject(): View
    {
        $view = new View();
        ViewFunctions::register($view);

        return $view;
    }

    /**
     * App\Forms\Posts\EditForm for the action "edit" of posts, else App\Forms\Posts\DetailsForm.
     */
    protected function getModelFormClass($model, $action = null): string
    {
        $namespace = 'App\\Forms\\' . (new \ReflectionClass($model->getManager()))->getShortName() . '\\';
        $class = $namespace . ucfirst((string) $action) . 'Form';

        return class_exists($class) ? $class : $namespace . 'DetailsForm';
    }

    protected function checkCsrf(string $id): void
    {
        if (!$this->isPost() || !$this->isCsrfTokenValid($id, (string) $this->getRequest()->request->get('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
    }

    protected function isPost(): bool
    {
        return $this->getRequest()->isMethod('POST');
    }
}
