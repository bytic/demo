<form method="post" action="<?= $this->e($item->getDeleteURL()) ?>" onsubmit="return confirm('Delete this for good?')">
    <?= $this->csrf('delete') ?>
    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
</form>
