<?php $mine = app('security.authorization_checker')->isGranted('edit', $item); ?>
<tr>
    <td><?php if ($mine) : ?><a href="<?= $this->e($item->getEditURL()) ?>"><?= $this->e($item->title) ?></a><?php else : ?><?= $this->e($item->title) ?><?php endif ?><?php if (!$item->isPublished()) : ?> <?= $this->load('/posts/modules/scheduled.html.twig') ?><?php endif ?></td>
    <td><?= $this->e($item->getUser()->getName()) ?></td>
    <td class="text-nowrap"><?= date('j M Y, H:i', strtotime($item->published_at)) ?></td>
    <td><div class="row-actions">
        <a class="btn btn-sm btn-outline-secondary" href="<?= $this->e($item->getURL([], 'frontend')) ?>">View</a>
        <?php if ($mine) : ?><?= $this->load('/modules/delete-button', ['item' => $item]) ?><?php endif ?>
    </div></td>
</tr>
