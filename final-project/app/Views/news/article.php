<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (! $article): ?>
  <h2 class="h4">Article not found</h2>
  <p>This article may have been removed.</p>
<?php else: ?>
  <p><a href="<?= site_url('/') ?>">← Back to news</a></p>
  <p class="text-secondary"><?= esc($article['category']) ?> · By <?= esc($article['author']) ?></p>
  <h2><?= esc($article['title']) ?></h2>
  <p class="lead"><?= esc($article['excerpt']) ?></p>
  <div class="article-text"><?= nl2br(esc($article['content'])) ?></div>
<?php endif ?>

<?= $this->endSection() ?>
