<?php
require __DIR__ . '/_init.php';

$count = (int)db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$sales = (float)db()->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE order_status<>'cancelled'")->fetchColumn();
$productsCount = (int)db()->query('SELECT COUNT(*) FROM products WHERE is_active=1')->fetchColumn();
$organicCount = (int)db()->query('SELECT COUNT(*) FROM products WHERE is_active=1 AND is_organic=1')->fetchColumn();
$pending = (int)db()->query("SELECT COUNT(*) FROM orders WHERE order_status IN ('placed','confirmed','processing')")->fetchColumn();
$lowStockList = db()->query('SELECT id, name, sku, pack_size, stock_qty FROM products WHERE is_active=1 AND stock_qty<=20 ORDER BY stock_qty ASC, name ASC LIMIT 6')->fetchAll();
$catSummary = db()->query('SELECT c.name, COUNT(p.id) AS sku_count, COALESCE(SUM(p.stock_qty),0) AS total_units FROM categories c LEFT JOIN products p ON p.category_id=c.id AND p.is_active=1 GROUP BY c.id ORDER BY c.sort_order, c.name')->fetchAll();
$recent = db()->query('SELECT id, order_number, customer_name, city, total, order_status, payment_status, created_at FROM orders ORDER BY created_at DESC LIMIT 8')->fetchAll();

$pageTitle = 'Herbal Store Overview';
require dirname(__DIR__) . '/includes/header.php';
require __DIR__ . '/_nav.php';
?>
<div class="stat-grid">
    <div class="stat">
        <span class="muted">Total Orders</span>
        <strong><?= $count ?></strong>
        <small class="muted"><?= $pending ?> awaiting dispatch</small>
    </div>
    <div class="stat">
        <span class="muted">Gross Revenue</span>
        <strong><?= money($sales) ?></strong>
        <small class="muted">Excluding cancelled</small>
    </div>
    <div class="stat">
        <span class="muted">Active Herbal SKUs</span>
        <strong><?= $productsCount ?></strong>
        <small class="muted"><?= $organicCount ?> certified organic</small>
    </div>
    <div class="stat">
        <span class="muted">Stock Watchlist</span>
        <strong><?= count($lowStockList) ?></strong>
        <small class="muted">Items at or below 20 units</small>
    </div>
</div>

<div class="grid-two">
    <div class="panel">
        <div class="panel-head">
            <h3>Inventory by Herbal Department</h3>
            <a class="muted-link" href="<?= BASE_URL ?>/admin/categories.php">Manage &rarr;</a>
        </div>
        <div class="table-wrap">
            <table class="compact-table">
                <thead><tr><th>Department</th><th>SKUs</th><th>Units in Stock</th></tr></thead>
                <tbody>
                <?php foreach ($catSummary as $cs): ?>
                    <tr>
                        <td><strong><?= e($cs['name']) ?></strong></td>
                        <td><?= (int)$cs['sku_count'] ?></td>
                        <td><?= (int)$cs['total_units'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>Batch Stock Watchlist</h3>
            <a class="muted-link" href="<?= BASE_URL ?>/admin/products.php">Restock &rarr;</a>
        </div>
        <?php if (!$lowStockList): ?>
            <p class="muted">All active herbal products have healthy stock levels.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="compact-table">
                    <thead><tr><th>Product</th><th>Pack</th><th>Stock</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($lowStockList as $ls): ?>
                        <tr>
                            <td><strong><?= e($ls['name']) ?></strong><br><small class="muted"><?= e($ls['sku']) ?></small></td>
                            <td><?= e($ls['pack_size'] ?? '—') ?></td>
                            <td><span class="stock-pill <?= (int)$ls['stock_qty'] <= 10 ? 'low' : 'ok' ?>"><?= (int)$ls['stock_qty'] ?></span></td>
                            <td><a class="muted-link" href="<?= BASE_URL ?>/admin/products.php?edit=<?= (int)$ls['id'] ?>">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Recent Customer Orders</h3>
        <a class="muted-link" href="<?= BASE_URL ?>/admin/orders.php">All orders &rarr;</a>
    </div>
    <?php if (!$recent): ?>
        <p class="muted">No orders placed yet. Orders from the storefront checkout will appear here.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($recent as $r): ?>
                    <tr>
                        <td><strong><?= e($r['order_number']) ?></strong></td>
                        <td><?= e($r['customer_name']) ?><br><small class="muted"><?= e($r['city']) ?></small></td>
                        <td><?= money($r['total']) ?></td>
                        <td><?= e(ucfirst($r['payment_status'])) ?></td>
                        <td><span class="status-badge"><?= e(ucfirst($r['order_status'])) ?></span></td>
                        <td><?= e($r['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
