<div class="row g-4 mb-4">
    <?php foreach ($this->cards as $card) : ?>
        <div class="col-md-4"><?= $card->render() ?></div>
    <?php endforeach ?>
</div>
<?= $this->load('/index/activity.html.twig', ['chart' => $this->chart, 'summary' => $this->summary]) ?>
<div class="card">
    <div class="card-header"><h2 class="card-title h5 mb-0">Latest comments</h2></div>
    <ul class="list-group list-group-flush">
        <?php foreach ($this->comments as $comment) : ?>
            <li class="list-group-item">
                <strong><?= $this->e($comment->getUser()->getName()) ?></strong>
                on <a href="<?= $this->e($comment->getPost()->getURL([], 'frontend')) ?>"><?= $this->e($comment->getPost()->title) ?></a>
                <div><?= $this->e($comment->getName()) ?></div>
            </li>
        <?php endforeach ?>
    </ul>
</div>
