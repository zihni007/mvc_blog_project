<?php require_once BASE_PATH . '/app/Views/layouts/header.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4">Admin Panel</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Posts</h5>
                    <p class="card-text display-6"><?= count($posts) ?></p>
                    <a href="/mvc_blog/public/admin/posts" class="btn btn-light btn-sm">Manage Posts</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text display-6"><?= count($users) ?></p>
                    <a href="/mvc_blog/public/admin/users" class="btn btn-light btn-sm">Manage Users</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Categories</h5>
                    <p class="card-text display-6"><?= count($categories) ?></p>
                    <a href="/mvc_blog/public/admin/categories" class="btn btn-light btn-sm">Manage Categories</a>
                </div>
            </div>
        </div>
    </div>

    <h4>Recent Posts</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($posts, 0, 5) as $post): ?>
                <tr>
                    <td><?= $post['id'] ?></td>
                    <td><?= htmlspecialchars($post['title']) ?></td>
                    <td><?= htmlspecialchars($post['username']) ?></td>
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