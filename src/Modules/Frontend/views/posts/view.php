<?php $post = $this->post; $user = $this->currentUser(); $comments = $post->getComments() ?? []; ?>
<article class="post">
    <h1 class="typography-display-sm"><?= $this->e($post->title) ?></h1>
    <p class="meta">
        <?= date('j F Y', strtotime($post->published_at)) ?>, <?= $this->e($post->getUser()->getName()) ?>
        <?php if (app('security.authorization_checker')->isGranted('edit', $post)) : ?>
            · <a href="<?= $this->e($post->compileURL('edit', [], 'admin')) ?>">Edit</a>
        <?php endif ?>
    </p>
    <div class="post-content"><?= $this->markdown($post->content) ?></div>
    <?= $this->load('/modules/tags', ['names' => $post->getTagNames()]) ?>
</article>

<section class="post" id="comments">
    <h2 class="typography-headline-sm"><?= count($comments) === 0 ? 'No comments yet' : (count($comments) . (count($comments) === 1 ? ' comment' : ' comments')) ?></h2>
    <?php if ($user) : ?>
        <form method="post" action="<?= $this->e($this->url('frontend.posts.comment', ['slug' => $post->slug])) ?>" class="comment-form" novalidate>
            <?php foreach ($this->form->getErrors() as $error) : ?>
                <div class="alert theme-danger" role="alert"><?= $error ?></div>
            <?php endforeach ?>
            <?= $this->form->getElement('_token')->renderElement() ?>
            <label for="comment">Your comment, in Markdown</label>
            <textarea class="form-control" id="comment" name="content" rows="4" required><?= $this->form->getElement('content')->getValue() ?></textarea>
            <button type="submit" class="btn-solid theme-primary">Publish comment</button>
        </form>
    <?php else : ?>
        <p><a href="<?= $this->e($this->url('frontend.security.login', ['target' => $post->getURL()])) ?>">Sign in</a> to comment.</p>
    <?php endif ?>
    <?php foreach ($comments as $comment) : ?>
        <article class="comment">
            <p class="meta"><strong><?= $this->e($comment->getUser()->getName()) ?></strong>, <?= date('j F Y, H:i', strtotime($comment->created)) ?></p>
            <?= $this->markdown($comment->content) ?>
        </article>
    <?php endforeach ?>
</section>
