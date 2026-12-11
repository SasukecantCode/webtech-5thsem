<?php
// This shared block displays the article rows supplied by Home, Categories, or Search.
if (count($articles) === 0): ?>
  <p class="text-secondary">No articles found.</p>
<?php else: ?>
  <div class="row row-cols-1 row-cols-md-3 g-3">
    <?php foreach ($articles as $article): ?>
      <div class="col">
        <article class="card h-100">
          <!-- This blank box stands in for an image until uploads are added. -->
          <div class="image-placeholder" aria-label="No picture available">
            <svg viewBox="0 0 24 24" role="img" aria-hidden="true">
              <rect x="3" y="3" width="18" height="18" rx="1" />
              <circle cx="8.5" cy="8.5" r="1.5" />
              <path d="m21 15-5-5L5 21" />
            </svg>
          </div>

          <!-- Show the short article details and link to the full story. -->
          <div class="card-body">
            <h2 class="h5 card-title"><?= e($article['title']) ?></h2>
            <p class="small text-secondary mb-2"><?= e($article['category']) ?></p>
            <p class="card-text text-secondary"><?= e($article['excerpt']) ?></p>
            <a class="btn btn-outline-primary btn-sm" href="article.php?id=<?= (int)$article['id'] ?>">Read more</a>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
