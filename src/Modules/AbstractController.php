<?php

declare(strict_types=1);

namespace App\Modules;

use App\Http\ResponseException;
use App\Support\ViewFunctions;
use ByTIC\Controllers\Behaviors\HasForms;
use ByTIC\Controllers\Behaviors\HasModels;
use Nip\Controllers\AbstractController as BaseController;
use Nip\Controllers\Traits\HasViewTrait;
use Nip\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * The bytic controller with Symfony's helper methods, plus views and models.
 */
abstract class AbstractController extends BaseController
{
    use HasViewTrait;
    use HasModels;
    use HasForms;

    /**
     * Only methods written in the controller itself are pages. Without this, the public methods of
     * the traits above would have a URL too.
     */
    protected function validAction($action)
    {
        if (!parent::validAction($action)) {
            return false;
        }
        $method = new \ReflectionMethod($this, (string) $action);

        return $method->getFileName() === (new \ReflectionClass($this))->getFileName();
    }

    protected function getViewObject(): View
    {
        $view = new View();
        ViewFunctions::register($view);

        return $view;
    }

    /**
     * As in Symfony, the first argument names the template: "view" is posts/view in the posts
     * controller. The version of bytic/controllers ignores it, and prints the page instead of returning it.
     */
    protected function renderView(string $view, array $parameters = []): string
    {
        $engine = $this->getView();
        $this->populateView($engine);
        $engine->with($parameters);
        $engine->setBlock('content', str_contains($view, '/') ? $view : $this->getName() . '/' . $view);

        return (string) $engine->load($this->getLayoutPath(), [], true);
    }

    /**
     * bytic/controllers sends the header and exits. This version lets the kernel finish the request.
     */
    protected function redirect($url, $code = null): never
    {
        throw new ResponseException(new RedirectResponse($url, (int) ($code ?: 302)));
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
