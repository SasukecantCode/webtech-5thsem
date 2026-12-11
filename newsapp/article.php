<?php
// Article page: load one article by its numeric ID and show its full text.
require __DIR__ . '/includes/db.php';
$stmt = $db->prepare('SELECT * FROM articles WHERE id = ?');
$stmt->execute([(int)($_GET['id'] ?? 0)]);
$article = $stmt->fetch();
$title = $article['title'] ?? 'Article not found';
require __DIR__ . '/includes/header.php';
?>
<?php if (!$article): ?>
  <h2 class="h4">Article not found</h2><p>This article may have been removed.</p>
<?php else: ?>
  <p><a href="index.php">← Back to news</a></p>
  <p class="text-secondary"><?= e($article['category']) ?> · By <?= e($article['author']) ?></p>
  <h2><?= e($article['title']) ?></h2>
  <p class="lead"><?= e($article['excerpt']) ?></p>
  <div class="article-text"><?= nl2br(e($article['content'])) ?></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
