<?php

declare(strict_types=1);

namespace App\Modules\Frontend\Controllers;

use App\Modules\AbstractController;
use App\Security\Security;
use Symfony\Component\HttpFoundation\Response;

class SecurityController extends AbstractController
{
    public function login(): Response
    {
        $request = $this->getRequest();
        $target = $request->query->getString('target');
        // Only paths of this site, or the login could send people to another one
        $target = preg_match('#^/(?![/\\\\])[^\\\\\s]*$#', $target) ? $target : '';

        if ($this->getUser()) {
            return $this->redirectResponse($target ?: '/');
        }

        $error = null;
        if ($this->isPost()) {
            $this->checkCsrf('login');
            $user = app(Security::class)->login(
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
        $this->checkCsrf('logout');
        app(Security::class)->logout();

        return $this->redirectResponse('/', 303);
    }
}
