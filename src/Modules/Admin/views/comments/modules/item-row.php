<tr>
    <td><?= $this->e($item->getName()) ?></td>
    <td><?= $this->e($item->getUser()->getName()) ?></td>
    <td><a href="<?= $this->e($item->getPost()->getURL([], 'frontend')) ?>"><?= $this->e($item->getPost()->title) ?></a></td>
    <td class="text-nowrap"><?= date('j M Y, H:i', strtotime($item->created)) ?></td>
    <td><div class="row-actions"><?= $this->load('/modules/delete-button', ['item' => $item]) ?></div></td>
</tr>
