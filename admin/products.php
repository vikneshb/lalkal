<?php
require __DIR__ . '/_init.php';

$cats = db()->query('SELECT id, name FROM categories ORDER BY sort_order, name')->fetchAll();
$grades = ['Certified Organic', 'Wildcrafted Herbal', 'Cold-Pressed Herbal', 'Traditional Siddha', '100% Pure Botanical', 'Sun-Dried Raw Herb', 'Small-Batch Organic'];
$err = '';

$editId = (int)($_GET['edit'] ?? 0);
$editing = null;
if ($editId > 0) {
    $st = db()->prepare('SELECT * FROM products WHERE id=?');
    $st->execute([$editId]);
    $editing = $st->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $postAction = $_POST['post_action'] ?? 'save';

    if ($postAction === 'toggle_active') {
        $pid = (int)($_POST['id'] ?? 0);
        $newState = (int)($_POST['is_active'] ?? 0) ? 1 : 0;
        db()->prepare('UPDATE products SET is_active=? WHERE id=?')->execute([$newState, $pid]);
        flash('success', $newState ? 'Herbal product restored to storefront.' : 'Herbal product hidden from storefront.');
        redirect('/admin/products.php');
    }

    $pid = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $sku = strtoupper(trim($_POST['sku'] ?? ''));
    $botanical = trim($_POST['botanical_name'] ?? '');
    $grade = trim($_POST['origin_grade'] ?? '');
    $packSize = trim($_POST['pack_size'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $usageNotes = trim($_POST['usage_notes'] ?? '');
    $isOrganic = !empty($_POST['is_organic']) ? 1 : 0;
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $comparePriceRaw = trim($_POST['compare_price'] ?? '');
    $comparePrice = ($comparePriceRaw !== '' && (float)$comparePriceRaw > 0) ? (float)$comparePriceRaw : null;
    $stock = max(0, (int)($_POST['stock_qty'] ?? 0));
    $cat = (int)($_POST['category_id'] ?? 0);
    $image = $_POST['existing_image'] ?? null;
    if ($image === '') $image = null;

    if (!$name || !$sku || $price <= 0) {
        $err = 'Product name, unique SKU, and a positive price are required.';
    } else {
        if (!empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
            $f = $_FILES['image'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if ($f['size'] > MAX_UPLOAD_BYTES || !isset($allowed[$mime])) {
                $err = 'Image must be JPG, PNG, or WEBP and under 3 MB.';
            } else {
                $image = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
                move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $image);
            }
        }
        if (!$err) {
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
            try {
                if ($pid > 0) {
                    $s = db()->prepare('UPDATE products SET category_id=?, name=?, slug=?, sku=?, botanical_name=?, origin_grade=?, pack_size=?, ingredients=?, usage_notes=?, is_organic=?, description=?, price=?, compare_price=?, stock_qty=?, image=? WHERE id=?');
                    $s->execute([$cat ?: null, $name, $slug, $sku, $botanical ?: null, $grade ?: null, $packSize ?: null, $ingredients ?: null, $usageNotes ?: null, $isOrganic, $desc ?: null, $price, $comparePrice, $stock, $image, $pid]);
                    flash('success', 'Herbal product updated.');
                } else {
                    $s = db()->prepare('INSERT INTO products(category_id, name, slug, sku, botanical_name, origin_grade, pack_size, ingredients, usage_notes, is_organic, description, price, compare_price, stock_qty, image, is_active) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)');
                    $s->execute([$cat ?: null, $name, $slug, $sku, $botanical ?: null, $grade ?: null, $packSize ?: null, $ingredients ?: null, $usageNotes ?: null, $isOrganic, $desc ?: null, $price, $comparePrice, $stock, $image]);
                    flash('success', 'New herbal product added to catalogue.');
                }
                redirect('/admin/products.php');
            } catch (PDOException) {
                $err = 'SKU must be unique. Please check the SKU code.';
            }
        }
    }
}

$products = db()->query('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.is_active DESC, p.created_at DESC, p.id DESC')->fetchAll();
$pageTitle = 'Herbal & Organic Products';
require dirname(__DIR__) . '/includes/header.php';
require __DIR__ . '/_nav.php';
?>
<?php if ($err): ?><div class="notice error"><?= e($err) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-card">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>">
    <input type="hidden" name="existing_image" value="<?= e($editing['image'] ?? '') ?>">
    <div class="panel-head">
        <h3><?= $editing ? 'Edit Herbal Formulation: ' . e($editing['name']) : 'Add Herbal / Organic Product' ?></h3>
        <?php if ($editing): ?><a class="muted-link" href="<?= BASE_URL ?>/admin/products.php">Cancel edit</a><?php endif; ?>
    </div>

    <div class="admin-form-grid">
        <label>Product Name *
            <input class="field" name="name" placeholder="e.g. Organic Brahmi Hair Oil" required value="<?= e($editing['name'] ?? '') ?>">
        </label>
        <label>Unique SKU *
            <input class="field" name="sku" placeholder="e.g. LX-HB-013" required value="<?= e($editing['sku'] ?? '') ?>">
        </label>
        <label>Herbal Category
            <select class="field" name="category_id">
                <option value="">Choose category</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= ((int)($editing['category_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Botanical / Scientific Name
            <input class="field" name="botanical_name" placeholder="e.g. Bacopa monnieri" value="<?= e($editing['botanical_name'] ?? '') ?>">
        </label>
        <label>Purity / Organic Grade
            <select class="field" name="origin_grade">
                <option value="">Select grade</option>
                <?php foreach ($grades as $g): ?>
                    <option value="<?= e($g) ?>" <?= (($editing['origin_grade'] ?? '') === $g) ? 'selected' : '' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Net Pack Size
            <input class="field" name="pack_size" placeholder="e.g. 200 ml, 250 g, 60 Tablets" value="<?= e($editing['pack_size'] ?? '') ?>">
        </label>
        <label>Selling Price (INR) *
            <input class="field" type="number" step="0.01" min="1" name="price" placeholder="349.00" required value="<?= e($editing['price'] ?? '') ?>">
        </label>
        <label>Compare-at MRP (INR)
            <input class="field" type="number" step="0.01" min="0" name="compare_price" placeholder="Optional higher MRP" value="<?= e($editing['compare_price'] ?? '') ?>">
        </label>
        <label>Batch Stock Qty
            <input class="field" type="number" min="0" name="stock_qty" value="<?= e((string)($editing['stock_qty'] ?? '20')) ?>">
        </label>
        <label>Product Photo (JPG/PNG/WEBP, max 3 MB)
            <input class="field" type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </label>
    </div>

    <div class="admin-form-stack">
        <label>Key Herbal Ingredients
            <textarea class="field" name="ingredients" rows="2" placeholder="List primary herbs, cold-pressed oils, or roots..."><?= e($editing['ingredients'] ?? '') ?></textarea>
        </label>
        <label>Usage / Dosage Instructions
            <textarea class="field" name="usage_notes" rows="2" placeholder="Recommended daily intake or external application method..."><?= e($editing['usage_notes'] ?? '') ?></textarea>
        </label>
        <label>Product Description
            <textarea class="field" name="description" rows="3" placeholder="Benefits, harvesting method, and storage tips..."><?= e($editing['description'] ?? '') ?></textarea>
        </label>
        <label class="check-pill">
            <input type="checkbox" name="is_organic" value="1" <?= (!isset($editing) || !empty($editing['is_organic'])) ? 'checked' : '' ?>>
            <span>Mark as Certified Organic / Natural Formulation</span>
        </label>
    </div>

    <div style="margin-top:16px">
        <button class="btn gold"><?= $editing ? 'Update Herbal Product' : 'Save Herbal Product' ?></button>
    </div>
</form>

<div class="panel">
    <div class="panel-head">
        <h3>Catalogue Inventory (<?= count($products) ?> SKUs)</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU &amp; Pack</th>
                    <th>Category &amp; Grade</th>
                    <th>Price / MRP</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td>
                        <div class="cart-prod-cell">
                            <img src="<?= e(product_image($p['image'], $p['sku'] ?? null, $p['category_slug'] ?? null)) ?>" alt="">
                            <div>
                                <strong><?= e($p['name']) ?></strong>
                                <?php if (!empty($p['botanical_name'])): ?>
                                    <br><small class="muted"><em><?= e($p['botanical_name']) ?></em></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <strong><?= e($p['sku']) ?></strong><br>
                        <small class="muted"><?= e($p['pack_size'] ?? 'Standard') ?></small>
                    </td>
                    <td>
                        <?= e($p['category_name'] ?? '—') ?><br>
                        <small class="muted"><?= e($p['origin_grade'] ?? 'Botanical') ?></small>
                    </td>
                    <td>
                        <strong><?= money($p['price']) ?></strong>
                        <?php if (!empty($p['compare_price']) && (float)$p['compare_price'] > (float)$p['price']): ?>
                            <br><small class="old-price"><?= money($p['compare_price']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><span class="stock-pill <?= (int)$p['stock_qty'] <= 10 ? 'low' : 'ok' ?>"><?= (int)$p['stock_qty'] ?></span></td>
                    <td><?= !empty($p['is_active']) ? '<span class="status-badge">Active</span>' : '<span class="muted">Hidden</span>' ?></td>
                    <td>
                        <div class="inline-form">
                            <a class="btn btn-sm btn-outline-dark" href="?edit=<?= (int)$p['id'] ?>">Edit</a>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="post_action" value="toggle_active">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <input type="hidden" name="is_active" value="<?= !empty($p['is_active']) ? '0' : '1' ?>">
                                <button class="btn btn-sm <?= !empty($p['is_active']) ? 'btn-danger' : 'gold' ?>">
                                    <?= !empty($p['is_active']) ? 'Hide' : 'Restore' ?>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
