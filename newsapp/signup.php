<?php
// Optional reader signup: validate the form and store a one-way password hash.
require __DIR__ . '/includes/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = trim($_POST['username'] ?? ''); $password = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9._-]{3,80}$/', $username)) $message = 'Use 3–80 letters, numbers, dots, underscores, or hyphens for the username.';
    elseif (strlen($password) < 8) $message = 'Use a password with at least 8 characters.';
    elseif ($password !== ($_POST['confirm_password'] ?? '')) $message = 'The passwords do not match.';
    else {
        try {
            $stmt = $db->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
            $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?created=1'); exit;
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) $message = 'That username is already used.';
            else throw $error;
        }
    }
}
$title = 'Sign up'; $active = 'signup.php'; require __DIR__ . '/includes/header.php';
?>
<h2 class="h4">Sign up</h2><p>Create a reader account to browse the news.</p>
<?php if ($message): ?><div class="alert alert-warning"><?= e($message) ?></div><?php endif; ?>
<form method="post" class="form-width">
  <?= csrf_field() ?>
  <label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" required minlength="3" maxlength="80"><div class="form-text mb-3">Use letters, numbers, dots, underscores, or hyphens.</div>
  <label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" required minlength="8"><div class="form-text mb-3">Use at least 8 characters.</div>
  <label class="form-label" for="confirm_password">Confirm password</label><input class="form-control mb-3" type="password" id="confirm_password" name="confirm_password" required>
  <button class="btn btn-primary">Sign up</button> <a class="ms-2" href="login.php">Already have an account? Login</a>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
