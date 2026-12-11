<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="h4">Search Results</h2>
<form method="get" action="<?= site_url('search') ?>" class="form-width mb-3">
  <label class="form-label" for="q">Search news</label>
  <div class="input-group">
    <input class="form-control" id="q" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Enter a keyword">
    <button class="btn btn-primary">Search</button>
  </div>
</form>
<?php if ($q === ''): ?>
  <p>Enter a keyword to search the news.</p>
<?php else: ?>
  <p class="text-secondary">Results for “<?= esc($q) ?>”</p>
  <?= view('partials/article_cards', ['articles' => $articles]) ?>
<?php endif; ?>
<?= $this->endSection() ?>
