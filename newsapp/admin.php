<?php
// This page lists every article and links to the add, edit, and delete actions.
require __DIR__ . '/includes/db.php';

// Get the columns needed for the article table.
$stmt = $db->query('SELECT id, title, category FROM articles ORDER BY created_at DESC');
$articles = $stmt->fetchAll();

$title = 'Manage articles';
require __DIR__ . '/includes/header.php';
?>

<h2 class="h4">Manage articles</h2>
<p class="text-secondary">Add a new article or edit an existing one.</p>
<p><a class="btn btn-primary btn-sm" href="article_form.php">Add article</a></p>

<!-- This table shows each article and its available actions. -->
<div class="table-responsive">
  <table class="table table-bordered align-middle">
    <thead>
      <tr>
        <th>Title</th>
        <th>Category</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($articles as $article): ?>
        <tr>
          <td><?= e($article['title']) ?></td>
          <td><?= e($article['category']) ?></td>
          <td>
            <!-- Send this article ID to the edit form. -->
            <a class="btn btn-outline-primary btn-sm" href="article_form.php?id=<?= (int)$article['id'] ?>">Edit</a>

            <!-- Send the ID as a POST form so a link cannot delete by accident. -->
            <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this article? This cannot be undone.');">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int)$article['id'] ?>">
              <button class="btn btn-outline-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>

      <?php if (count($articles) === 0): ?>
        <tr><td colspan="3">No articles yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
