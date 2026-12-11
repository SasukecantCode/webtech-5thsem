<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="h4">Sign up</h2>
<p>Create a reader account to browse the news.</p>
<?= view('partials/errors', ['errors' => $errors]) ?>
<form method="post" action="<?= site_url('signup') ?>" class="form-width">
  <?= csrf_field() ?>
  <label class="form-label" for="username">Username</label>
  <input class="form-control" id="username" name="username" required minlength="3" maxlength="80" value="<?= set_value('username') ?>">
  <div class="form-text mb-3">Use letters, numbers, dots, underscores, or hyphens.</div>
  <label class="form-label" for="password">Password</label>
  <input class="form-control" type="password" id="password" name="password" required minlength="8">
  <div class="form-text mb-3">Use at least 8 characters.</div>
  <label class="form-label" for="confirm_password">Confirm password</label>
  <input class="form-control mb-3" type="password" id="confirm_password" name="confirm_password" required>
  <button class="btn btn-primary">Sign up</button> <a class="ms-2" href="<?= site_url('login') ?>">Already have an account? Login</a>
</form>
<?= $this->endSection() ?>
