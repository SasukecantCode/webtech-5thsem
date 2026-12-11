<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h2 class="h4 mb-3">Latest News</h2>
<?= view('partials/article_cards', ['articles' => $articles]) ?>
<?= $this->endSection() ?>
