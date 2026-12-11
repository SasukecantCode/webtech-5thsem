<?php
// Search page: a prepared LIKE query finds a keyword in title, summary, or article text.
require __DIR__ . '/includes/db.php';
$query = trim($_GET['q'] ?? '');
$articles = [];
if ($query !== '') {
    $term = '%' . $query . '%';
    $stmt = $db->prepare('SELECT id, title, category, excerpt FROM articles WHERE title LIKE ? OR excerpt LIKE ? OR content LIKE ? ORDER BY created_at DESC, id DESC');
    $stmt->execute([$term, $term, $term]);
    $articles = $stmt->fetchAll();
}
$title = 'Search'; $active = 'search.php';
require __DIR__ . '/includes/header.php';
?>
<h2 class="h4">Search Results</h2>
<form method="get" class="form-width mb-3">
  <label class="form-label" for="q">Search news</label>
  <div class="input-group"><input class="form-control" id="q" name="q" value="<?= e($query) ?>" placeholder="Enter a keyword"><button class="btn btn-primary">Search</button></div>
</form>
<?php if ($query === ''): ?><p>Enter a keyword to search the news.</p><?php else: ?><p class="text-secondary">Results for “<?= e($query) ?>”</p><?php require __DIR__ . '/includes/article_cards.php'; endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
