<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="h4">Login</h2>
<p>Sign in to your reader account.</p>
<?php if (session('notice')): ?><div class="alert alert-success"><?= esc(session('notice')) ?></div><?php endif; ?>
<?php if ($message): ?><div class="alert alert-warning"><?= esc($message) ?></div><?php endif; ?>
<form method="post" action="<?= site_url('login') ?>" class="form-width">
  <?= csrf_field() ?>
  <label class="form-label" for="username">Username</label>
  <input class="form-control mb-3" id="username" name="username" required autocomplete="username" value="<?= set_value('username') ?>">
  <label class="form-label" for="password">Password</label>
  <input class="form-control mb-3" type="password" id="password" name="password" required autocomplete="current-password">
  <button class="btn btn-primary">Login</button>
</form>
<?= $this->endSection() ?>
