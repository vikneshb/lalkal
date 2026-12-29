<?php
require __DIR__ . '/_init.php';

$allowedOrder = ['placed', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
$allowedPay = ['pending', 'paid', 'failed', 'refunded'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $payStatus = $_POST['payment_status'] ?? '';
    if (in_array($status, $allowedOrder, true) && in_array($payStatus, $allowedPay, true)) {
        $s = db()->prepare('UPDATE orders SET order_status=?, payment_status=? WHERE id=?');
        $s->execute([$status, $payStatus, $id]);
        flash('success', 'Order updated.');
    }
    redirect('/admin/orders.php');
}

$filterStatus = trim($_GET['status'] ?? '');
$sql = 'SELECT * FROM orders';
$args = [];
if ($filterStatus !== '' && in_array($filterStatus, $allowedOrder, true)) {
    $sql .= ' WHERE order_status=?';
    $args[] = $filterStatus;
}
$sql .= ' ORDER BY created_at DESC';
$st = db()->prepare($sql);
$st->execute($args);
$orders = $st->fetchAll();

$pageTitle = 'Herbal Store Orders';
require dirname(__DIR__) . '/includes/header.php';
require __DIR__ . '/_nav.php';
?>
<div class="collection-tabs" style="margin-bottom:18px">
    <a class="tab-pill <?= $filterStatus === '' ? 'is-active' : '' ?>" href="<?= BASE_URL ?>/admin/orders.php">All Orders</a>
    <?php foreach ($allowedOrder as $stOpt): ?>
        <a class="tab-pill <?= $filterStatus === $stOpt ? 'is-active' : '' ?>" href="<?= BASE_URL ?>/admin/orders.php?status=<?= urlencode($stOpt) ?>"><?= e(ucfirst($stOpt)) ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$orders): ?>
    <div class="empty">No orders found for this filter.</div>
<?php else: ?>
    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Order</th><th>Customer &amp; Address</th><th>Phone</th><th>Total &amp; Payment</th><th>Update Status &amp; Payment</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td>
                            <strong><?= e($o['order_number']) ?></strong><br>
                            <small class="muted"><?= e($o['created_at']) ?></small><br>
                            <span class="status-badge"><?= e(ucfirst($o['order_status'])) ?></span>
                        </td>
                        <td>
                            <strong><?= e($o['customer_name']) ?></strong><br>
                            <small class="muted"><?= e($o['address']) ?>, <?= e($o['city']) ?>, <?= e($o['state']) ?> - <?= e($o['pincode']) ?></small>
                        </td>
                        <td><?= e($o['phone']) ?></td>
                        <td>
                            <strong><?= money($o['total']) ?></strong><br>
                            <small class="muted"><?= e(strtoupper($o['payment_method'])) ?> &middot; <?= e(ucfirst($o['payment_status'])) ?></small>
                            <?php if (!empty($o['razorpay_payment_id'])): ?>
                                <br><small><code><?= e($o['razorpay_payment_id']) ?></code></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                                <select class="field" name="status" aria-label="Order status">
                                    <?php foreach ($allowedOrder as $a): ?>
                                        <option value="<?= e($a) ?>" <?= $a === $o['order_status'] ? 'selected' : '' ?>><?= e(ucfirst($a)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="field" name="payment_status" aria-label="Payment status">
                                    <?php foreach ($allowedPay as $ps): ?>
                                        <option value="<?= e($ps) ?>" <?= $ps === $o['payment_status'] ? 'selected' : '' ?>>Pay: <?= e(ucfirst($ps)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-sm gold">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
