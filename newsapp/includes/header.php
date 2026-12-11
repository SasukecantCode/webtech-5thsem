<?php
// Shared Bootstrap header. Pages set $title and $active before including this file.
$title = $title ?? 'Chanaya Times';
$active = $active ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Chanaya Times</title>
  <!-- Bootstrap supplies the beginner-friendly grid, cards, forms, and buttons. -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="styles.css" rel="stylesheet">
</head>
<body>
<header class="site-header border-bottom bg-light">
  <div class="container py-3">
    <h1 class="h3 mb-1">Chanaya Times</h1>
    <p class="text-secondary mb-3">Technology news, made simple.</p>
    <!-- Each link opens a separate PHP page. -->
    <nav class="d-flex flex-wrap gap-3" aria-label="Main navigation">
      <?php foreach (['Home' => 'index.php', 'Categories' => 'categories.php', 'Search' => 'search.php', 'Login' => 'login.php', 'Sign up' => 'signup.php', 'Articles' => 'admin.php'] as $label => $url): ?>
        <a href="<?= e($url) ?>" <?= $active === $url ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main class="container py-4">
