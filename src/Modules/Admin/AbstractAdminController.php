<?php

declare(strict_types=1);

namespace App\Modules\Admin;

use App\Modules\AbstractController;
use ByTIC\AdminBase\Library\Controllers\Traits\HasAdminViewPathsTrait;
use ByTIC\AdminBase\Screen\Actions\Dto\LinkAction;
use ByTIC\AdminBase\Screen\Actions\Dto\MenuItem;
use ByTIC\AdminBase\Screen\Layouts\Dto\AbstractLayout;
use ByTIC\AdminBase\Screen\Layouts\Dto\BaseLayout;
use ByTIC\Controllers\Behaviors\Models\HasAfterActions;
use ByTIC\Controllers\Behaviors\Models\HasModelLister;
use ByTIC\Controllers\Behaviors\HasRecordPaginator;
use Nip\Records\AbstractModels\Record;

/**
 * Lists and edits models in the bytic style: an action fills the payload, and the page is
 * rendered after it, with the templates of admin-base behind those of this module.
 */
abstract class AbstractAdminController extends AbstractController
{
    use HasAdminViewPathsTrait;
    use HasAfterActions;
    use HasModelLister;
    use HasRecordPaginator;

    private const PAGE_SIZE = 10;

    protected function beforeAction(): void
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $this->payload()->with(['user' => $this->getUser()]);
    }

    protected function listModels(): void
    {
        $this->doModelsListing();
        $this->payload()->with(['modelManager' => $this->getModelManager()]);
        $this->breadcrumbs();
    }

    protected function prepareRecordPaginator(): void
    {
        $this->getRecordPaginator()
            ->setPage(max(1, $this->getRequest()->query->getInt('page', 1)))
            ->setItemsPerPage(self::PAGE_SIZE);
    }

    /**
     * Shows the form of a model, or saves it and goes back to the list.
     */
    protected function editModel(Record $record, string $type, string $title): void
    {
        $form = $this->getModelForm($record, $type);
        if ($form->execute()) {
            $this->setAfterUrl('after-' . $type, $this->getModelManager()->getURL());
            $this->afterActionRedirect($type, $record);
        }

        $this->payload()->with([
            'modelManager' => $this->getModelManager(),
            'item' => $record,
            'form' => $form,
            'title' => htmlspecialchars($title),
        ]);
        $this->breadcrumbs($title);
    }

    protected function deleteModel(Record $record): void
    {
        $this->checkCsrf('delete');
        $record->delete();
        $this->deleteRedirect($record);
    }

    protected function breadcrumbs(?string $current = null): void
    {
        $manager = $this->getModelManager();
        $breadcrumbs = $this->getView()->Breadcrumbs();
        $breadcrumbs->addItem($manager->getLabel('title'), $manager->getURL());
        if ($current !== null) {
            $breadcrumbs->addItem(htmlspecialchars($current));
        }
    }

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
