<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="h4">Categories</h2>
<form method="get" action="<?= site_url('categories') ?>" class="form-width mb-3">
  <label class="form-label" for="category">Choose a category</label>
  <select class="form-select" id="category" name="category">
    <option value="">All categories</option>
    <?php foreach ($categories as $category): ?>
      <option value="<?= esc($category, 'attr') ?>" <?= $selected === $category ? 'selected' : '' ?>><?= esc($category) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-primary btn-sm mt-2">Show articles</button>
</form>
<?= view('partials/article_cards', ['articles' => $articles]) ?>
<?= $this->endSection() ?>
