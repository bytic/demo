<?php

declare(strict_types=1);

namespace App\Modules\Admin\Controllers;

use App\Models\Comments\Comments;
use App\Models\Posts\Posts;
use App\Models\Users\Users;
use App\Modules\Admin\AbstractAdminController;
use ByTIC\AdminBase\Widgets\Cards\CardStats;
use Nip\Records\Locator\ModelLocator;

class IndexController extends AbstractAdminController
{
    public function index(): void
    {
        $cards = [];
        foreach (
            [
                ['Posts', Posts::class, 'fa-newspaper', '/admin/posts'],
                ['Comments', Comments::class, 'fa-comments', '/admin/comments'],
                ['Users', Users::class, 'fa-users', '/admin/users'],
            ] as [$title, $manager, $icon, $url]
        ) {
            $cards[] = CardStats::make()
                ->withTitle($title)
                ->withIcon('<i class="fa ' . $icon . '"></i>')
                ->setValue(ModelLocator::get($manager)->count())
                ->setUrl($url);
        }

        $comments = ModelLocator::get(Comments::class);
        $this->payload()->with([
            'title' => 'Dashboard',
            'cards' => $cards,
            'comments' => $comments->findByQuery($comments->paramsToQuery()->order(['id', 'DESC'])->limit(5)),
        ]);
    }
}
