<nav class="pages" aria-label="Pages">
    <?php if ($this->page > 1) : ?>
        <a class="btn-outline theme-primary" rel="prev" href="<?= $this->e($this->paginator->url($this->page - 1)) ?>">Newer posts</a>
    <?php endif ?>
    <span>Page <?= (int) $this->page ?> of <?= (int) $this->pages ?></span>
    <?php if ($this->page < $this->pages) : ?>
        <a class="btn-outline theme-primary" rel="next" href="<?= $this->e($this->paginator->url($this->page + 1)) ?>">Older posts</a>
    <?php endif ?>
</nav>
