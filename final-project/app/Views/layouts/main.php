<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Chanaya Times') ?> | Chanaya Times</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('css/styles.css') ?>" rel="stylesheet">
</head>
<body>

<?php $active = $active ?? '' ?>

<header class="site-header border-bottom bg-light">
  <div class="container py-3">
    <h1 class="h3 mb-1">Chanaya Times</h1>
    <p class="text-secondary mb-3">Technology news, made simple.</p>
    <nav class="d-flex flex-wrap gap-3">
      <a href="<?= site_url('/') ?>" <?= $active == 'home' ? 'aria-current="page"' : '' ?>>Home</a>
      <a href="<?= site_url('categories') ?>" <?= $active == 'categories' ? 'aria-current="page"' : '' ?>>Categories</a>
      <a href="<?= site_url('search') ?>" <?= $active == 'search' ? 'aria-current="page"' : '' ?>>Search</a>
      <?php if (session('user_id')): ?>
        <a href="<?= site_url('logout') ?>">Logout</a>
      <?php else: ?>
        <a href="<?= site_url('login') ?>" <?= $active == 'login' ? 'aria-current="page"' : '' ?>>Login</a>
        <a href="<?= site_url('signup') ?>" <?= $active == 'signup' ? 'aria-current="page"' : '' ?>>Sign up</a>
      <?php endif ?>
      <a href="<?= site_url('admin') ?>" <?= $active == 'admin' ? 'aria-current="page"' : '' ?>>Articles</a>
    </nav>
  </div>
</header>

<main class="container py-4">
  <?= $this->renderSection('content') ?>
</main>

<footer class="site-footer border-top py-3">
  <div class="container small text-secondary">Chanaya Times</div>
</footer>

</body>
</html>
