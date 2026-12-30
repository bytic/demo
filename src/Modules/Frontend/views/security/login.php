<div class="login">
    <form method="post" class="login-form">
        <h1 class="typography-headline-lg">Sign in</h1>
        <?php if ($this->error) : ?><div class="alert theme-danger" role="alert"><?= $this->e($this->error) ?></div><?php endif ?>
        <?= $this->csrf('login') ?>
        <label for="email">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= $this->e($this->email) ?>" autocomplete="username" required autofocus>
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
        <button type="submit" class="btn-solid theme-primary">Sign in</button>
    </form>
    <aside class="card card-filled card-body">
        <h2 class="typography-title-lg">Demo accounts</h2>
        <p>The password is <code>kitten</code> for all of them.</p>
        <dl>
            <dt>Administrators</dt><dd>jane@example.com<br>tom@example.com</dd>
            <dt>User</dt><dd>john@example.com</dd>
        </dl>
    </aside>
</div>
