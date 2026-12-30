<?php

declare(strict_types=1);

namespace App\Modules\Frontend\Controllers;

use App\Modules\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class UsersController extends AbstractController
{
    public function profile(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $form = $this->getModelForm($this->getUser());
        if ($form->execute()) {
            $this->addFlash('success', 'Your profile is saved.');

            return $this->redirectResponse($this->generateUrl('frontend.users.profile'), 303);
        }

        return $this->render('profile', ['title' => 'Your profile', 'form' => $form])
            ->setStatusCode($this->isPost() ? 422 : 200);
    }
}
