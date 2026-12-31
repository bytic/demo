<?php

declare(strict_types=1);

namespace App\Modules\Admin;

use ByTIC\AdminBase\Library\Controllers\Traits\HasAdminViewPathsTrait;
use ByTIC\AdminBase\Screen\Actions\Dto\LinkAction;
use ByTIC\AdminBase\Screen\Actions\Dto\MenuItem;
use ByTIC\AdminBase\Screen\Layouts\Dto\AbstractLayout;
use ByTIC\AdminBase\Screen\Layouts\Dto\BaseLayout;
use ByTIC\Common\Controllers\AbstractAdminController as BaseController;

/**
 * bytic/common lists and edits the models, for users with ROLE_ADMIN. The pages use the templates of
 * admin-base behind those of this module.
 */
abstract class AbstractAdminController extends BaseController
{
    use HasAdminViewPathsTrait;

    protected function adminBaseLayoutGenerate(): AbstractLayout
    {
        $layout = new BaseLayout();
        $menu = [
            'index' => ['Dashboard', 'fa-chart-simple', '/admin'],
            'posts' => ['Posts', 'fa-newspaper', '/admin/posts'],
            'comments' => ['Comments', 'fa-comments', '/admin/comments'],
            'users' => ['Users', 'fa-users', '/admin/users'],
        ];
        $layout->sidebarNav()->actionsGroup()->setTitle('Content');
        foreach ($menu as $controller => [$label, $icon, $url]) {
            $item = MenuItem::make($controller)->setLabel($label)->setUrl($url);
            $item->setIcon('<i class="fa ' . $icon . '"></i>');
            $item->setDataItem('active', $controller === $this->getName());
            $layout->sidebarNav()->addGroupAction($item);
        }
        $layout->headerNav()->addGroupAction(
            LinkAction::make('site')->setLabel('View the blog')->setUrl('/blog')->addHtmlClass('nav-link')
        );

        return $layout;
    }
}
