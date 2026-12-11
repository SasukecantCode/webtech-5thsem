<?php
// Home page: fetch the newest articles and pass them to the shared card layout.
require __DIR__ . '/includes/db.php';
$articles = $db->query('SELECT id, title, category, excerpt FROM articles ORDER BY created_at DESC, id DESC')->fetchAll();
$title = 'Latest News'; $active = 'index.php';
require __DIR__ . '/includes/header.php';
?>
<h2 class="h4 mb-3">Latest News</h2>
<?php require __DIR__ . '/includes/article_cards.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
