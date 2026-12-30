<?php if ($names) : ?>
    <ul class="tags" aria-label="Tags">
        <?php foreach ($names as $name) : ?>
            <li><a href="<?= $this->e($this->url('frontend.posts.index', ['tag' => $name])) ?>"><?= $this->e($name) ?></a></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
