<?php
// This page adds a new article or edits an article selected by its ID.
require __DIR__ . '/includes/db.php';

// An ID in the URL means edit mode. No ID means add mode.
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$message = '';

// Start with empty values so the form works for a new article.
$titleValue = '';
$categoryValue = '';
$authorValue = '';
$excerptValue = '';
$contentValue = '';

// In edit mode, load the saved article to fill in the form.
if ($id > 0) {
    $stmt = $db->prepare('SELECT * FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if ($article) {
        $titleValue = $article['title'];
        $categoryValue = $article['category'];
        $authorValue = $article['author'];
        $excerptValue = $article['excerpt'];
        $contentValue = $article['content'];
    } else {
        $message = 'That article could not be found.';
    }
}

// When Save is clicked, check the form and write the values to MariaDB.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    // Read and trim each value the visitor entered.
    $titleValue = trim($_POST['title'] ?? '');
    $categoryValue = trim($_POST['category'] ?? '');
    $authorValue = trim($_POST['author'] ?? '');
    $excerptValue = trim($_POST['excerpt'] ?? '');
    $contentValue = trim($_POST['content'] ?? '');

    if ($titleValue === '' || $categoryValue === '' || $authorValue === '' || $excerptValue === '' || $contentValue === '') {
        $message = 'Please fill in every field.';
    } elseif ($id > 0) {
        // Update the existing row when editing an article.
        $stmt = $db->prepare('UPDATE articles SET title = ?, category = ?, author = ?, excerpt = ?, content = ? WHERE id = ?');
        $stmt->execute([$titleValue, $categoryValue, $authorValue, $excerptValue, $contentValue, $id]);
        header('Location: admin.php');
        exit;
    } else {
        // Insert a new row when creating an article.
        $stmt = $db->prepare('INSERT INTO articles (title, category, author, excerpt, content) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$titleValue, $categoryValue, $authorValue, $excerptValue, $contentValue]);
        header('Location: admin.php');
        exit;
    }
}

// Set the heading before loading the shared header.
$title = $id > 0 ? 'Edit article' : 'Add article';
require __DIR__ . '/includes/header.php';
?>

<h2 class="h4"><?= e($title) ?></h2>

<?php if ($message !== ''): ?>
  <div class="alert alert-warning"><?= e($message) ?></div>
<?php endif; ?>

<!-- This form is used for both adding and editing articles. -->
<form method="post" class="form-width">
  <?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= $id ?>">

  <label class="form-label" for="title">Title</label>
  <input class="form-control mb-3" id="title" name="title" maxlength="150" required value="<?= e($titleValue) ?>">

  <label class="form-label" for="category">Category</label>
  <select class="form-select mb-3" id="category" name="category" required>
    <option value="">Choose a category</option>
    <?php foreach ($categories as $category): ?>
      <option value="<?= e($category) ?>" <?= $categoryValue === $category ? 'selected' : '' ?>>
        <?= e($category) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label class="form-label" for="author">Author</label>
  <input class="form-control mb-3" id="author" name="author" maxlength="80" required value="<?= e($authorValue) ?>">

  <label class="form-label" for="excerpt">Short summary</label>
  <textarea class="form-control mb-3" id="excerpt" name="excerpt" maxlength="300" rows="2" required><?= e($excerptValue) ?></textarea>

  <label class="form-label" for="content">Article text</label>
  <textarea class="form-control mb-3" id="content" name="content" rows="8" required><?= e($contentValue) ?></textarea>

  <button class="btn btn-primary">Save article</button>
  <a class="btn btn-outline-secondary" href="admin.php">Cancel</a>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
