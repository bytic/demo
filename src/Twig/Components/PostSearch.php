<?php

declare(strict_types=1);

namespace App\Twig\Components;

use App\Models\Posts\Post;
use App\Models\Posts\Posts;
use App\Models\Tags\Tags;
use Nip\Records\Locator\ModelLocator;
use Nip\Records\Navigator\Pagination\Paginator;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\Metadata\UrlMapping;

/**
 * The list of the blog, which searches while the visitor types. The filters are in the address of the page, and
 * without JavaScript the same form and links load a new page.
 */
#[AsLiveComponent]
final class PostSearch
{
    use DefaultActionTrait;

    #[LiveProp(writable: true, onUpdated: 'searchChanged', url: new UrlMapping(as: 'q'))]
    public ?string $search = null;

    #[LiveProp(url: true)]
    public ?string $tag = null;

    #[LiveProp(url: true)]
    public ?int $page = null;

    /** @var Post[]|null */
    private ?array $posts = null;

    private Paginator $paginator;

    /**
     * Back to the first page. A filter that is null is left out of the address.
     */
    public function searchChanged(): void
    {
        $this->page = null;
        $this->search = '' === trim((string) $this->search) ? null : $this->search;
    }

    public function getCurrentPage(): int
    {
        return max(1, (int) $this->page);
    }

    /**
     * @return Post[]
     */
    public function getPosts(): array
    {
        if (null === $this->posts) {
            $manager = ModelLocator::get(Posts::class);
            $tag = null === $this->tag || '' === $this->tag ? null : ModelLocator::get(Tags::class)->findOneByName($this->tag);
            $this->paginator = (new Paginator())->setItemsPerPage(Posts::PAGE_SIZE)->setPage($this->getCurrentPage());
            $query = $this->paginator->paginate($manager->newPublishedQuery($tag, trim((string) $this->search)));
            $this->posts = iterator_to_array($manager->findByQuery($query), false);
            $this->paginator->count();
        }

        return $this->posts;
    }

    public function getCount(): int
    {
        $this->getPosts();

        return (int) $this->paginator->getCount();
    }

    public function getPages(): int
    {
        $this->getPosts();

        return (int) $this->paginator->getPages();
    }

    /**
     * The parameters in the address of another page of this list.
     *
     * @return array<string, int|string>
     */
    public function pageQuery(int $page): array
    {
        return array_filter(
            ['tag' => (string) $this->tag, 'q' => trim((string) $this->search), 'page' => $page],
            static fn (int|string $value) => '' !== $value && 1 !== $value
        );
    }
}
