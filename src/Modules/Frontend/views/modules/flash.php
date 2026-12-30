<?php foreach (app('flash.messages')->get($key) ?? [] as $type => $messages) : ?>
    <?php foreach ((array) $messages as $message) : ?>
        <div class="alert theme-<?= $type === 'error' ? 'danger' : $this->e($type) ?>" role="status"><?= $this->e($message) ?></div>
    <?php endforeach ?>
<?php endforeach ?>
