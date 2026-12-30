<?php $user = $this->currentUser(); ?>
<form method="post" action="<?= $this->url('frontend.security.logout') ?>" class="admin-user">
    <a href="<?= $this->url('frontend.users.profile') ?>"><?= $this->e($user->getName()) ?></a>
    <?= $this->csrf('logout') ?>
    <button type="submit" class="btn btn-sm btn-outline-secondary">Sign out</button>
</form>
