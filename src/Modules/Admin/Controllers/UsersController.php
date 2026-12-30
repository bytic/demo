<?php

declare(strict_types=1);

namespace App\Modules\Admin\Controllers;

use App\Modules\Admin\AbstractAdminController;

class UsersController extends AbstractAdminController
{
    public function index(): void
    {
        $this->listModels();
    }
}
