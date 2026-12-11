<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="h4">Manage articles</h2>
<p class="text-secondary">Add a new article or edit an existing one.</p>
<p><a class="btn btn-primary btn-sm" href="<?= site_url('admin/new') ?>">Add article</a></p>
<div class="table-responsive">
  <table class="table table-bordered align-middle">
    <thead><tr><th>Title</th><th>Category</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($articles as $article): ?>
        <tr>
          <td><?= esc($article['title']) ?></td>
          <td><?= esc($article['category']) ?></td>
          <td>
            <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/edit/' . (int) $article['id']) ?>">Edit</a>
            
            <form method="post" action="<?= site_url('admin/delete/' . (int) $article['id']) ?>" class="d-inline"
                  onsubmit="return confirm('Delete this article? This cannot be undone.');">
              <?= csrf_field() ?>
              <button class="btn btn-outline-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($articles === []): ?><tr><td colspan="3">No articles yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?= $this->endSection() ?>
