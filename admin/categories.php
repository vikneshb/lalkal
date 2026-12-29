<?php
require __DIR__ . '/_init.php';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'create';

    if ($action === 'toggle') {
        $cid = (int)($_POST['id'] ?? 0);
        $state = (int)($_POST['is_active'] ?? 0) ? 1 : 0;
        db()->prepare('UPDATE categories SET is_active=? WHERE id=?')->execute([$state, $cid]);
        flash('success', 'Category visibility updated.');
        redirect('/admin/categories.php');
    }

    if ($action === 'sort') {
        $cid = (int)($_POST['id'] ?? 0);
        $order = (int)($_POST['sort_order'] ?? 0);
        db()->prepare('UPDATE categories SET sort_order=? WHERE id=?')->execute([$order, $cid]);
        flash('success', 'Sort order updated.');
        redirect('/admin/categories.php');
    }

    $name = trim($_POST['name'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    if ($name !== '') {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
        try {
            $s = db()->prepare('INSERT INTO categories(name, slug, sort_order) VALUES(?,?,?)');
            $s->execute([$name, $slug, $sortOrder]);
            flash('success', 'Herbal category added.');
            redirect('/admin/categories.php');
        } catch (PDOException) {
            $err = 'Category name or slug already exists.';
        }
    }
}

$cats = db()->query('SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.sort_order, c.name')->fetchAll();
$pageTitle = 'Herbal Categories';
require dirname(__DIR__) . '/includes/header.php';
require __DIR__ . '/_nav.php';
?>
<?php if ($err): ?><div class="notice error"><?= e($err) ?></div><?php endif; ?>

<form method="post" class="form-card admin-form-grid">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="create">
    <label>New Herbal Department Name
        <input class="field" name="name" placeholder="e.g. Herbal Teas & Infusions" required>
    </label>
    <label>Display Order
        <input class="field" type="number" name="sort_order" value="7">
    </label>
    <div style="display:flex;align-items:flex-end">
        <button class="btn gold">Add Category</button>
    </div>
</form>

<div class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Category</th><th>Slug</th><th>Products</th><th>Sort Order</th><th>Status</th><th>Visibility</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
                <tr>
                    <td><strong><?= e($c['name']) ?></strong></td>
                    <td><code><?= e($c['slug']) ?></code></td>
                    <td><?= (int)$c['product_count'] ?></td>
                    <td>
                        <form method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="sort">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <input class="field" style="width:76px" type="number" name="sort_order" value="<?= (int)$c['sort_order'] ?>">
                            <button class="btn btn-sm btn-outline-dark">Save</button>
                        </form>
                    </td>
                    <td><?= $c['is_active'] ? '<span class="status-badge">Active</span>' : '<span class="muted">Hidden</span>' ?></td>
                    <td>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <input type="hidden" name="is_active" value="<?= $c['is_active'] ? '0' : '1' ?>">
                            <button class="btn btn-sm <?= $c['is_active'] ? 'btn-danger' : 'gold' ?>">
                                <?= $c['is_active'] ? 'Hide' : 'Activate' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
