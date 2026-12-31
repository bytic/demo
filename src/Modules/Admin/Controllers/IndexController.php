<?php

declare(strict_types=1);

namespace App\Modules\Admin\Controllers;

use App\Models\Comments\Comments;
use App\Models\Posts\Posts;
use App\Models\Users\Users;
use App\Modules\Admin\AbstractAdminController;
use ByTIC\AdminBase\Widgets\Cards\CardStats;
use Nip\Records\Locator\ModelLocator;
use Symfony\UX\Chartjs\Model\Chart;

class IndexController extends AbstractAdminController
{
    private const CHART_POSTS = 8;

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
                ->setValue(ModelLocator::get($manager)->count())
                ->setUrl($url)
                ->withTitle($title)
                ->withIcon('<i class="fa ' . $icon . '"></i>');
        }

        $comments = ModelLocator::get(Comments::class);
        [$chart, $summary] = $this->commentsChart();
        $this->payload()->with([
            'title' => 'Dashboard',
            'cards' => $cards,
            'chart' => $chart,
            'summary' => $summary,
            'comments' => $comments->findByQuery($comments->paramsToQuery()->order(['id', 'DESC'])->limit(5)),
        ]);
    }

    /**
     * The number of comments on each of the latest posts, for Symfony UX Chart.js, and the same in words.
     *
     * @return array{Chart, string}
     */
    private function commentsChart(): array
    {
        $posts = ModelLocator::get(Posts::class);
        $counts = [];
        foreach ($posts->findByQuery($posts->newPublishedQuery()->limit(self::CHART_POSTS)) as $post) {
            $counts[] = [(string) $post->title, \count($post->getComments() ?? [])];
        }

        $chart = new Chart(Chart::TYPE_BAR);
        $chart->setData([
            'labels' => array_column($counts, 0),
            'datasets' => [[
                'label' => 'Comments',
                'data' => array_column($counts, 1),
                'backgroundColor' => '#2a78d6',
                'borderRadius' => 4,
                'maxBarThickness' => 18,
            ]],
        ]);
        $chart->setOptions([
            'indexAxis' => 'y',
            'maintainAspectRatio' => false,
            'plugins' => ['legend' => ['display' => false]],
            'scales' => [
                'x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
                'y' => ['grid' => ['display' => false]],
            ],
        ]);
        $summary = implode(', ', array_map(static fn (array $row) => $row[0] . ': ' . $row[1], $counts));

        return [$chart, 'Comments on the latest posts. ' . $summary];
    }
}
