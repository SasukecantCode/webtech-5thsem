<?php
// Category page: use the selected category in the URL to fetch matching articles.
require __DIR__ . '/includes/db.php';
$selected = trim($_GET['category'] ?? '');

// Prepare and run a query only when one category was selected.
if ($selected !== '') {
    $stmt = $db->prepare('SELECT id, title, category, excerpt FROM articles WHERE category = ? ORDER BY created_at DESC, id DESC');
    $stmt->execute([$selected]);
    $articles = $stmt->fetchAll();
} else {
    // An empty selection means show every article.
    $articles = $db->query('SELECT id, title, category, excerpt FROM articles ORDER BY created_at DESC, id DESC')->fetchAll();
}

// Shared header needs these values to set the page title and active link.
$title = 'Categories'; $active = 'categories.php';
require __DIR__ . '/includes/header.php';
?>
<h2 class="h4">Categories</h2>
<form method="get" class="form-width mb-3">
  <label class="form-label" for="category">Choose a category</label>
  <select class="form-select" id="category" name="category">
    <option value="">All categories</option>
    <?php foreach ($categories as $category): ?>
      <option value="<?= e($category) ?>" <?= $selected === $category ? 'selected' : '' ?>>
        <?= e($category) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-primary btn-sm mt-2">Show articles</button>
</form>

<!-- The shared file loops through the articles and displays one card for each. -->
<?php require __DIR__ . '/includes/article_cards.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
