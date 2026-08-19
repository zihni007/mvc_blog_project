<?php require_once BASE_PATH . '/app/Views/layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Posts</h2>
        <div class="d-flex gap-2">
            <a href="/mvc_blog/public/posts/create" class="btn btn-dark">+ New Post</a>
            <a href="/mvc_blog/public/admin" class="btn btn-secondary">← Back</a>
        </div>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?= $post['id'] ?></td>
                    <td><?= htmlspecialchars($post['title']) ?></td>
                    <td><?= htmlspecialchars($post['username']) ?></td>
                    <td><?= htmlspecialchars($post['category_name'] ?? 'Uncategorized') ?></td>
                    <td>
                        <span class="badge <?= $post['status'] === 'published' ? 'bg-success' : 'bg-warning' ?>">
                            <?= $post['status'] ?>
                        </span>
                    </td>
                    <td><?= date('M d, Y', strtotime($post['created_at'])) ?></td>
                    <td>
                        <a href="/mvc_blog/public/posts/<?= $post['id'] ?>/edit" 
                           class="btn btn-warning btn-sm">Edit</a>
                        <form action="/mvc_blog/public/posts/<?= $post['id'] ?>/delete" 
                              method="POST" style="display:inline"
                              onsubmit="return confirm('Are you sure?')">
                            <?= CSRF::getTokenField() ?>
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once BASE_PATH . '/app/Views/layouts/footer.php'; ?>