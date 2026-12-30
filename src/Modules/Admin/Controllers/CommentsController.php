<?php

declare(strict_types=1);

namespace App\Modules\Admin\Controllers;

use App\Modules\Admin\AbstractAdminController;

class CommentsController extends AbstractAdminController
{
    public function index(): void
    {
        $this->listModels();
    }

    public function delete(): void
    {
        $this->deleteModel($this->getModelFromRequest());
    }

    protected function newIndexQuery()
    {
        return $this->getModelManager()->paramsToQuery()->order(['id', 'DESC']);
    }
}
