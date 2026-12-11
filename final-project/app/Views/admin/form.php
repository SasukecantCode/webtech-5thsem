<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="h4"><?= esc($title) ?></h2>
<?= view('partials/errors', ['errors' => $errors]) ?>
<form method="post" action="<?= site_url($action) ?>" class="form-width">
  <?= csrf_field() ?>
  <label class="form-label" for="title">Title</label>
  <input class="form-control mb-3" id="title" name="title" maxlength="150" required value="<?= esc($article['title'], 'attr') ?>">

  <label class="form-label" for="category">Category</label>
  <select class="form-select mb-3" id="category" name="category" required>
    <option value="">Choose a category</option>
    <?php foreach ($categories as $category): ?>
      <option value="<?= esc($category, 'attr') ?>" <?= $article['category'] === $category ? 'selected' : '' ?>><?= esc($category) ?></option>
    <?php endforeach; ?>
  </select>

  <label class="form-label" for="author">Author</label>
  <input class="form-control mb-3" id="author" name="author" maxlength="80" required value="<?= esc($article['author'], 'attr') ?>">

  <label class="form-label" for="excerpt">Short summary</label>
  <textarea class="form-control mb-3" id="excerpt" name="excerpt" maxlength="300" rows="2" required><?= esc($article['excerpt']) ?></textarea>

  <label class="form-label" for="content">Article text</label>
  <textarea class="form-control mb-3" id="content" name="content" rows="8" required><?= esc($article['content']) ?></textarea>

  <button class="btn btn-primary">Save article</button>
  <a class="btn btn-outline-secondary" href="<?= site_url('admin') ?>">Cancel</a>
</form>
<?= $this->endSection() ?>
