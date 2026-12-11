<?php
// Optional reader login: verify the password hash and remember the user in a session.
require __DIR__ . '/includes/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $stmt = $db->prepare('SELECT id, password_hash FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true); $_SESSION['user_id'] = $user['id']; $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: index.php'); exit;
    }
    $message = 'Username or password was not correct.';
}
$title = 'Login'; $active = 'login.php'; require __DIR__ . '/includes/header.php';
?>
<h2 class="h4">Login</h2><p>Sign in to your reader account.</p>
<?php if ($message): ?><div class="alert alert-warning"><?= e($message) ?></div><?php endif; ?>
<form method="post" class="form-width">
  <?= csrf_field() ?>
  <label class="form-label" for="username">Username</label><input class="form-control mb-3" id="username" name="username" required autocomplete="username">
  <label class="form-label" for="password">Password</label><input class="form-control mb-3" type="password" id="password" name="password" required autocomplete="current-password">
  <button class="btn btn-primary">Login</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
