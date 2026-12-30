<div class="page-title">
    <h1 class="typography-headline-lg">
        <?php if ($this->tag) : ?>Posts about “<?= $this->e($this->tag->name) ?>”<?php elseif ($this->search !== '' && $this->search !== null) : ?>Results for “<?= $this->e($this->search) ?>”<?php else : ?>Blog<?php endif ?>
    </h1>
    <form class="search" role="search" action="/blog" method="get">
        <label class="visually-hidden" for="q">Search the titles</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= $this->e($this->search) ?>" placeholder="Search the titles">
        <button type="submit" class="btn-outline theme-primary">Search</button>
    </form>
</div>
<?php if ($this->tag || $this->search) : ?>
    <p><?= (int) $this->count ?> <?= (int) $this->count === 1 ? 'post' : 'posts' ?>. <a href="/blog">Show all posts</a></p>
<?php endif ?>
<?php if (count($this->posts) === 0) : ?>
    <p>No posts here.</p>
<?php endif ?>
<?php foreach ($this->posts as $post) : ?>
    <article class="post-item">
        <h2 class="typography-title-lg"><a href="<?= $this->e($post->getURL()) ?>"><?= $this->e($post->title) ?></a></h2>
        <p class="meta"><?= date('j F Y', strtotime($post->published_at)) ?>, <?= $this->e($post->getUser()->getName()) ?></p>
        <p><?= $this->e($post->summary) ?></p>
        <?= $this->load('/modules/tags', ['names' => $post->getTagNames()]) ?>
    </article>
<?php endforeach ?>
<?= $this->Paginator()->render() ?>
