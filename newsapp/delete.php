<?php
// Delete action: only accept a confirmed form POST, check its token, then remove that article row.
require __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Use the Delete button on the article list.'); }
check_csrf();
try {
    // Remove the selected article from the database.
    $delete = $db->prepare('DELETE FROM articles WHERE id = ?');
    $delete->execute([(int)($_POST['id'] ?? 0)]);
} catch (PDOException $error) {
    // Show a useful message if the database account has not been given DELETE permission yet.
    if (($error->errorInfo[1] ?? null) === 1142) {
        http_response_code(403);
        $title = 'Delete permission needed';
        require __DIR__ . '/includes/header.php';
        ?>
        <h2 class="h4">Delete permission needed</h2>
        <p>The website account can read and edit articles, but MariaDB has not allowed it to delete them yet.</p>
        <p>In phpMyAdmin, sign in as a MariaDB administrator, open the SQL tab, and run:</p>
        <pre class="border rounded bg-light p-3">GRANT DELETE ON chanaya_times.articles TO '<?= e($databaseConfig['username']) ?>'@'localhost';</pre>
        <p><a class="btn btn-outline-primary" href="admin.php">Return to article list</a></p>
        <?php
        require __DIR__ . '/includes/footer.php';
        exit;
    }

    // Let PHP show unexpected database errors so they can be diagnosed.
    throw $error;
}
header('Location: admin.php');
exit;
