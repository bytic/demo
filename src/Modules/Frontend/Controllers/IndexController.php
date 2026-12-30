<?php

declare(strict_types=1);

namespace App\Modules\Frontend\Controllers;

use App\Modules\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class IndexController extends AbstractController
{
    public function index(): Response
    {
        return $this->render('index', ['title' => 'Welcome']);
    }
}
