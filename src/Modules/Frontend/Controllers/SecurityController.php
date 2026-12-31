<?php

declare(strict_types=1);

namespace App\Modules\Frontend\Controllers;

use App\Modules\AbstractController;
use ByTIC\Common\Http\RedirectTarget;
use ByTIC\Common\Security\LoginManager;
use Symfony\Component\HttpFoundation\Response;

class SecurityController extends AbstractController
{
    public function login(): Response
    {
        $request = $this->getRequest();
        // Only paths of this site, or the login could send people to another one
        $target = RedirectTarget::from($request->query->getString('target'), '');

        if ($this->getUser()) {
            return $this->redirectResponse($target ?: '/');
        }

        $error = null;
        if ($this->isPost()) {
            $this->denyInvalidCsrfToken('login');
            $user = app(LoginManager::class)->login(
                trim($request->request->getString('email')),
                $request->request->getString('password')
            );
            if ($user) {
                return $this->redirectResponse($target ?: ($user->isAdmin() ? '/admin' : '/blog'), 303);
            }
            $error = 'Wrong e-mail or password.';
        }

        return $this->render('login', [
            'title' => 'Sign in',
            'error' => $error,
            'email' => $request->request->getString('email'),
        ])->setStatusCode($error ? 422 : 200);
    }

    public function logout(): Response
    {
        $this->denyInvalidCsrfToken('logout');
        app(LoginManager::class)->logout();

        return $this->redirectResponse('/', 303);
    }
}
