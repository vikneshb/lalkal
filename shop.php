<?php
require_once __DIR__ . '/includes/functions.php';

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sort = trim($_GET['sort'] ?? 'newest');
$inStockOnly = !empty($_GET['in_stock']);
$organicOnly = !empty($_GET['organic']);

$pageTitle = $category !== '' ? $category : 'All Herbal & Organic Products';

$sql = 'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1';
$args = [];

if ($q !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.description LIKE ? OR p.botanical_name LIKE ? OR p.ingredients LIKE ?)';
    $args[] = "%$q%";
    $args[] = "%$q%";
    $args[] = "%$q%";
    $args[] = "%$q%";
}
if ($category !== '') {
    $sql .= ' AND c.name=?';
    $args[] = $category;
}
if ($inStockOnly) {
    $sql .= ' AND p.stock_qty > 0';
}
if ($organicOnly) {
    $sql .= ' AND p.is_organic = 1';
}

$orderBy = match ($sort) {
    'price_asc' => 'p.price ASC, p.id DESC',
    'price_desc' => 'p.price DESC, p.id DESC',
    'name_asc' => 'p.name ASC',
    default => 'p.created_at DESC, p.id DESC',
};
$sql .= ' ORDER BY ' . $orderBy;

$st = db()->prepare($sql);
$st->execute($args);
$products = $st->fetchAll();

$cats = db()->query('SELECT name FROM categories WHERE is_active=1 ORDER BY sort_order, name')->fetchAll();
$returnTo = '/shop.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');

require __DIR__ . '/includes/header.php';
?>
<div class="shop-hero-bar">
    <div>
        <span class="section-kicker">Herbal &amp; Organic Apothecary</span>
        <h1><?= e($category !== '' ? $category : 'All Herbal Remedies') ?></h1>
    </div>
    <span class="count-pill"><?= count($products) ?> formulation<?= count($products) === 1 ? '' : 's' ?></span>
</div>

<form class="shop-tools" method="get">
    <input class="field" name="q" value="<?= e($q) ?>" placeholder="Search herbs, botanicals, ingredients...">
    <select name="category" class="field">
        <option value="">All herbal categories</option>
        <?php foreach ($cats as $c): ?>
            <option value="<?= e($c['name']) ?>" <?= $category === $c['name'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="sort" class="field">
        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Sort: Fresh Arrivals</option>
        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Alphabetical: A &ndash; Z</option>
    </select>
    <label class="check-pill">
        <input type="checkbox" name="organic" value="1" <?= $organicOnly ? 'checked' : '' ?>>
        <span>Organic only</span>
    </label>
    <label class="check-pill">
        <input type="checkbox" name="in_stock" value="1" <?= $inStockOnly ? 'checked' : '' ?>>
        <span>In stock</span>
    </label>
    <button class="btn">Apply</button>
    <?php if ($q !== '' || $category !== '' || $inStockOnly || $organicOnly || $sort !== 'newest'): ?>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/shop.php">Reset</a>
    <?php endif; ?>
</form>

<?php if (!$products): ?>
    <div class="empty">
        <h3>No herbal formulations matched your filters</h3>
        <p class="muted">Try clearing your search or choosing another herbal category.</p>
        <br>
        <a class="btn gold" href="<?= BASE_URL ?>/shop.php">View all herbal products</a>
    </div>
<?php else: ?>
    <div class="products-grid">
        <?php foreach ($products as $p): ?>
            <?php render_product_card($p, true, $returnTo); ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
