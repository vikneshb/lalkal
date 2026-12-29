<?php
require_once dirname(__DIR__) . '/includes/functions.php';
require_login();

$s = db()->prepare('SELECT * FROM orders WHERE id=? AND user_id=?');
$s->execute([(int)($_GET['id'] ?? 0), current_user()['id']]);
$o = $s->fetch();
if (!$o) {
    http_response_code(404);
    exit('Order not found');
}

$i = db()->prepare('SELECT * FROM order_items WHERE order_id=?');
$i->execute([$o['id']]);
$items = $i->fetchAll();

$payLabel = match ($o['payment_method']) {
    'razorpay' => 'Razorpay Online (' . ucfirst($o['payment_status']) . ')',
    'manual' => 'Manual (' . ucfirst($o['payment_status']) . ')',
    default => 'Cash on Delivery (' . ucfirst($o['payment_status']) . ')',
};

$pageTitle = 'Order ' . $o['order_number'];
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="panel">
    <span class="section-kicker">Order Confirmation</span>
    <h2><?= $o['payment_status'] === 'paid' ? 'Payment Verified &amp; Order Confirmed!' : 'Thank you for your order!' ?></h2>
    <p>Order number: <strong><?= e($o['order_number']) ?></strong></p>
    <p>
        Status: <span class="status-badge"><?= e(ucfirst($o['order_status'])) ?></span>
        &middot; Payment: <strong><?= e($payLabel) ?></strong>
    </p>
    <?php if (!empty($o['razorpay_payment_id'])): ?>
        <p class="muted">Razorpay Payment ID: <code><?= e($o['razorpay_payment_id']) ?></code></p>
    <?php endif; ?>
    <?php if ($o['payment_method'] === 'razorpay' && in_array($o['payment_status'], ['pending', 'failed'], true) && $o['order_status'] !== 'cancelled'): ?>
        <p><a class="btn gold" href="<?= BASE_URL ?>/payment.php?order_id=<?= (int)$o['id'] ?>">Complete Razorpay Payment &rarr;</a></p>
    <?php endif; ?>

    <h3>Delivery address</h3>
    <p>
        <?= e($o['customer_name']) ?><br>
        <?= e($o['address']) ?>, <?= e($o['city']) ?>, <?= e($o['state']) ?> - <?= e($o['pincode']) ?><br>
        <?= e($o['phone']) ?>
    </p>

    <h3>Items</h3>
    <div class="table-wrap">
        <table class="compact-table">
            <thead><tr><th>Herbal Formulation</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><?= e($it['product_name']) ?> <small class="muted">(<?= e($it['sku']) ?>)</small></td>
                    <td><?= (int)$it['quantity'] ?></td>
                    <td><?= money($it['unit_price']) ?></td>
                    <td><strong><?= money($it['line_total']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="cart-summary-bar">
        <div class="muted">
            Subtotal: <?= money($o['subtotal']) ?> &middot;
            Shipping: <?= (float)$o['shipping'] > 0 ? money($o['shipping']) : 'Free' ?>
        </div>
        <h2>Total: <?= money($o['total']) ?></h2>
    </div>

    <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn" href="<?= BASE_URL ?>/account/orders.php">My orders</a>
        <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/shop.php">Continue shopping</a>
    </div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
