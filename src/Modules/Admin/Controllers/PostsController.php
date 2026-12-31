<?php

declare(strict_types=1);

namespace App\Modules\Admin\Controllers;

use App\Models\Posts\Post;
use App\Models\Posts\Posts;
use App\Modules\Admin\AbstractAdminController;
use App\Security\PostVoter;

/**
 * @method Posts getModelManager()
 * @method Post  getModelFromRequest()
 */
class PostsController extends AbstractAdminController
{
    public function index(): void
    {
        $this->listModels();
    }

    public function add(): void
    {
        /** @var Post $post */
        $post = $this->getModelManager()->getNew();
        $post->id_user = $this->getUser()->id;
        $this->editModel($post, 'add', $this->getModelManager()->getLabel('add'));
    }

    public function view(): void
    {
        $this->redirect($this->getModelFromRequest()->compileURL('edit'));
    }

    public function edit(): void
    {
        $post = $this->getModelFromRequest();
        $this->denyAccessUnlessGranted(PostVoter::EDIT, $post);
        $this->editModel($post, 'edit', $post->title);
    }

    public function delete(): void
    {
        $post = $this->getModelFromRequest();
        $this->denyAccessUnlessGranted(PostVoter::DELETE, $post);
        $this->deleteModel($post);
    }

    protected function newIndexQuery()
    {
        return $this->getModelManager()->paramsToQuery()->order(['published_at', 'DESC']);
    }
}
