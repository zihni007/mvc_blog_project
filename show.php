<?php require_once BASE_PATH . '/app/Views/layouts/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Categories</h2>
        <a href="/mvc_blog/public/categories/create" class="btn btn-dark">+ New Category</a>
    </div>

    <?php if (empty($categories)): ?>
        <div class="alert alert-info">No categories yet.</div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= $category['id'] ?></td>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td><?= htmlspecialchars($category['slug']) ?></td>
                        <td>
                            <a href="/mvc_blog/public/categories/<?= $category['id'] ?>/edit" 
                               class="btn btn-warning btn-sm">Edit</a>
                            <form action="/mvc_blog/public/categories/<?= $category['id'] ?>/delete" 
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
    <?php endif; ?>
</div>

<?php require_once BASE_PATH . '/app/Views/layouts/footer.php'; ?>