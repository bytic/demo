<?php

declare(strict_types=1);

namespace App\Controller;

use App\Models\Posts\Post;
use App\Models\Posts\Posts;
use Nip\Records\Locator\ModelLocator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Symfony routing, attributes and responses on top of bytic models.
 */
final class PostApiController
{
    #[Route('/api/posts', name: 'api_posts', methods: ['GET'])]
    public function list(#[MapQueryParameter] int $limit = 10): JsonResponse
    {
        $posts = [];
        foreach ($this->latest(min(50, max(1, $limit))) as $post) {
            $posts[] = $this->toArray($post);
        }

        return new JsonResponse(['posts' => $posts]);
    }

    /**
     * {slug:post} loads the post with this slug, or answers 404.
     */
    #[Route('/api/posts/{slug:post}', name: 'api_post', methods: ['GET'])]
    public function show(Post $post): JsonResponse
    {
        if (!$post->isPublished()) {
            throw new NotFoundHttpException('No such post.');
        }

        return new JsonResponse($this->toArray($post) + ['content' => $post->content]);
    }

    #[Route('/blog/rss.xml', name: 'blog_rss', methods: ['GET'])]
    public function rss(): Response
    {
        $url = rtrim(config('app.url'), '/');
        $rss = new \SimpleXMLElement('<rss version="2.0"><channel/></rss>');
        $rss->channel->title = config('app.name');
        $rss->channel->link = $url . '/blog';
        $rss->channel->description = 'The latest posts';
        foreach ($this->latest(20) as $post) {
            $item = $rss->channel->addChild('item');
            $item->title = $post->title;
            $item->link = $url . '/blog/posts/' . $post->slug;
            $item->guid = $url . '/blog/posts/' . $post->slug;
            $item->description = $post->summary;
            $item->pubDate = date(\DATE_RSS, strtotime($post->published_at));
        }

        return new Response($rss->asXML(), 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    /**
     * @return iterable<Post>
     */
    private function latest(int $limit): iterable
    {
        return $this->posts()->findByQuery($this->posts()->newPublishedQuery()->limit($limit));
    }

    private function posts(): Posts
    {
        return ModelLocator::get(Posts::class);
    }

    /**
     * @return array<string, mixed>
     */
    private function toArray(Post $post): array
    {
        return [
            'title' => $post->title,
            'slug' => $post->slug,
            'summary' => $post->summary,
            'author' => $post->getUser()->getName(),
            'tags' => $post->getTagNames(),
            'publishedAt' => date(\DATE_ATOM, strtotime($post->published_at)),
        ];
    }
}
