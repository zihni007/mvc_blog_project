<?php require_once BASE_PATH . '/app/Views/layouts/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h2 class="mb-4">Latest Posts</h2>
            <?php if (empty($posts)): ?>
                <div class="alert alert-info">No posts yet.</div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="/mvc_blog/public/posts/<?= htmlspecialchars($post['slug']) ?>">
                                    <?= htmlspecialchars($post['title']) ?>
                                </a>
                            </h5>
                            <p class="text-muted small">
                                By <?= htmlspecialchars($post['username']) ?> 
                                | <?= htmlspecialchars($post['category_name'] ?? 'Uncategorized') ?>
                                | <?= date('M d, Y', strtotime($post['created_at'])) ?>
                            </p>
                            <p class="card-text"><?= htmlspecialchars($post['excerpt'] ?? '') ?></p>
                            <a href="/mvc_blog/public/posts/<?= htmlspecialchars($post['slug']) ?>" 
                               class="btn btn-primary btn-sm">Read More</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Search</h5>
                    <form action="/mvc_blog/public/search" method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" placeholder="Search posts...">
                            <button class="btn btn-outline-primary" type="submit">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/app/Views/layouts/footer.php'; ?>