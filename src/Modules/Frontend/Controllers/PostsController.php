<?php

declare(strict_types=1);

namespace App\Modules\Frontend\Controllers;

use App\Event\CommentCreatedEvent;
use App\Models\Comments\Comment;
use App\Models\Comments\Comments;
use App\Models\Posts\Post;
use App\Models\Posts\Posts;
use App\Models\Tags\Tags;
use App\Modules\AbstractController;
use ByTIC\Common\Forms\AbstractModelForm;
use ByTIC\Controllers\Behaviors\HasRecordPaginator;
use Nip\Records\Locator\ModelLocator;
use Nip\Records\Symfony\HttpKernel\MapRecord;
use Symfony\Component\HttpFoundation\Response;

/**
 * @method Posts getModelManager()
 */
class PostsController extends AbstractController
{
    use HasRecordPaginator;

    public function index(): Response
    {
        $query = $this->getRequest()->query;
        $tagName = $query->getString('tag');
        $search = trim($query->getString('q'));
        $tag = '' === $tagName ? null : ModelLocator::get(Tags::class)->findOneByName($tagName);
        if ('' !== $tagName && !$tag) {
            throw $this->createNotFoundException('Unknown tag.');
        }

        $paginator = $this->newRecordPaginator()
            ->setItemsPerPage(Posts::PAGE_SIZE)
            ->setPage(max(1, $query->getInt('page', 1)));
        $posts = $this->getModelManager()->findByQuery(
            $paginator->paginate($this->getModelManager()->newPublishedQuery($tag, $search))
        );
        $paginator->count();
        $this->getView()->Paginator()->setPaginator($paginator)->setURL(
            $this->generateUrl('frontend.posts.index', array_filter(['tag' => $tagName, 'q' => $search], static fn (string $value) => '' !== $value))
        );

        return $this->render('index', [
            'title' => 'Blog',
            'posts' => $posts,
            'count' => $paginator->getCount(),
            'tag' => $tag,
            'search' => $search,
        ]);
    }

    public function view(#[MapRecord(mapping: ['slug' => 'slug'])] Post $post): Response
    {
        $this->denyHiddenPost($post);

        return $this->renderPost($post, $this->commentForm($post));
    }

    public function comment(#[MapRecord(mapping: ['slug' => 'slug'])] Post $post): Response
    {
        $this->denyHiddenPost($post);
        $this->denyAccessUnlessGranted('ROLE_USER');
        $form = $this->commentForm($post);
        if (!$form->execute()) {
            return $this->renderPost($post, $form, 422);
        }

        /** @var Comment $comment */
        $comment = $form->getModel();
        event(new CommentCreatedEvent($comment));
        $this->addFlash('success', 'Your comment is published.');

        return $this->redirectResponse($post->getURL() . '#comments', 303);
    }

    private function denyHiddenPost(Post $post): void
    {
        if (!$post->isPublished() && !$this->isGranted('edit', $post)) {
            throw $this->createNotFoundException('No such post.');
        }
    }

    private function commentForm(Post $post): AbstractModelForm
    {
        $comment = ModelLocator::get(Comments::class)->getNew();
        $comment->id_post = $post->id;
        $comment->id_user = $this->getUser()?->id;
        $form = $this->getModelForm($comment, 'details');
        $form->initializeIfNotInitialized();

        return $form;
    }

    private function renderPost(Post $post, AbstractModelForm $form, int $status = 200): Response
    {
        return $this->render('view', ['title' => $post->title, 'post' => $post, 'form' => $form])->setStatusCode($status);
    }
}
