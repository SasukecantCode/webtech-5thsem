<?php if (! empty($errors)): ?>
  <div class="alert alert-warning"><?php foreach ($errors as $error): ?><div><?= esc($error) ?></div><?php endforeach; ?></div>
<?php endif; ?>
