<?php /** @var \Nip\View\Template\Template $this */ $user = $this->currentUser(); $section = (string) $this->controller; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($this->title) ?> | <?= $this->e(config('app.name')) ?></title>
    <link rel="icon" href="data:,">
    <link rel="alternate" type="application/rss+xml" title="Latest posts" href="/blog/rss.xml">
    <link rel="stylesheet" href="/build/frontend/materialize.min.css">
    <link rel="stylesheet" href="/css/site.css">
    <script type="module" src="/build/frontend/materialize.min.js"></script>
</head>
<body>
<header class="site-header">
    <div class="site-width site-bar">
        <a class="site-brand" href="/"><?= $this->e(config('app.name')) ?></a>
        <nav class="site-nav" aria-label="Main">
            <a class="btn-text theme-secondary" href="/blog"<?= $section === 'posts' ? ' aria-current="page"' : '' ?>>Blog</a>
            <?php if ($user && $user->isAdmin()) : ?>
                <a class="btn-text theme-secondary" href="/admin">Admin</a>
            <?php endif ?>
            <?php if ($user) : ?>
                <a class="btn-text theme-secondary" href="<?= $this->url('frontend.users.profile') ?>"<?= $section === 'users' ? ' aria-current="page"' : '' ?>><?= $this->e($user->getName()) ?></a>
                <form method="post" action="<?= $this->url('frontend.security.logout') ?>">
                    <?= $this->csrf('logout') ?>
                    <button type="submit" class="btn-outline theme-primary">Sign out</button>
                </form>
            <?php else : ?>
                <a class="btn-solid theme-primary" href="<?= $this->url('frontend.security.login') ?>">Sign in</a>
            <?php endif ?>
        </nav>
    </div>
</header>
<main class="site-width site-main">
    <?= $this->load('/modules/flash', ['key' => $section]) ?>
    <?= $this->render('content') ?>
</main>
<footer class="site-footer">
    <div class="site-width site-bar">
        <span>Built with the bytic packages on Symfony components.</span>
        <nav aria-label="Footer"><a href="/blog/rss.xml">RSS</a> <a href="/api/posts">JSON API</a></nav>
    </div>
</footer>
</body>
</html>
