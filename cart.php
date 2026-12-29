<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'set';
    $id = (int)($_POST['product_id'] ?? 0);
    $qty = (int)($_POST['qty'] ?? 0);

    if ($action === 'add' && $id > 0) {
        $st = db()->prepare('SELECT stock_qty FROM products WHERE id=? AND is_active=1');
        $st->execute([$id]);
        $stock = $st->fetchColumn();
        if ($stock === false || (int)$stock < 1) {
            flash('error', 'This product is currently out of stock.');
        } else {
            $addQty = max(1, min(20, $qty));
            $currentQty = (int)($_SESSION['cart'][$id] ?? 0);
            $newQty = min(20, (int)$stock, $currentQty + $addQty);
            $_SESSION['cart'][$id] = $newQty;
            flash('success', 'Added to your cart.');
        }
        $returnTo = $_POST['return_to'] ?? '';
        if (is_string($returnTo) && str_starts_with($returnTo, '/') && !str_starts_with($returnTo, '//')) {
            redirect($returnTo);
        }
        redirect('/cart.php');
    }

    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
    } else {
        $_SESSION['cart'][$id] = min(20, $qty);
    }
    redirect('/cart.php');
}

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;
if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $s = db()->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1");
    $s->execute($ids);
    foreach ($s as $p) {
        $qty = min((int)$cart[$p['id']], (int)$p['stock_qty']);
        if ($qty < 1) continue;
        $line = $qty * (float)$p['price'];
        $total += $line;
        $items[] = ['p' => $p, 'qty' => $qty, 'line' => $line];
    }
}

$pageTitle = 'Your cart';
require __DIR__ . '/includes/header.php';
?>
<div class="section-head">
    <div>
        <span class="section-kicker">Review Selection</span>
        <h2>Your Shopping Cart</h2>
    </div>
    <a class="muted-link" href="<?= BASE_URL ?>/shop.php">&larr; Continue shopping</a>
</div>

<?php if (!$items): ?>
    <div class="empty">
        <h3>Your cart is currently empty</h3>
        <p class="muted">Explore our curated collection to add essentials to your bag.</p>
        <br>
        <a class="btn gold" href="<?= BASE_URL ?>/shop.php">Start shopping &rarr;</a>
    </div>
<?php else: ?>
    <div class="panel">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): ?>
                        <tr>
                            <td>
                                <div class="cart-prod-cell">
                                    <img src="<?= e(product_image($it['p']['image'], $it['p']['sku'] ?? null)) ?>" alt="<?= e($it['p']['name']) ?>">
                                    <a href="<?= BASE_URL ?>/product.php?id=<?= (int)$it['p']['id'] ?>"><strong><?= e($it['p']['name']) ?></strong></a>
                                </div>
                            </td>
                            <td><?= money($it['p']['price']) ?></td>
                            <td>
                                <form method="post" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= (int)$it['p']['id'] ?>">
                                    <input class="field" style="width:78px" type="number" name="qty" min="0" max="<?= (int)$it['p']['stock_qty'] ?>" value="<?= $it['qty'] ?>">
                                    <button class="btn btn-sm">Update</button>
                                </form>
                            </td>
                            <td><strong><?= money($it['line']) ?></strong></td>
                            <td>
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= (int)$it['p']['id'] ?>">
                                    <input type="hidden" name="qty" value="0">
                                    <button class="btn btn-sm btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="cart-summary-bar">
            <div class="cart-note">Cash on Delivery available &middot; Free shipping on orders above <?= money((float)setting('free_shipping_threshold', '999')) ?></div>
            <div class="cart-total-box">
                <div class="cart-total-label">Subtotal: <strong><?= money($total) ?></strong></div>
                <a class="btn gold" href="<?= BASE_URL ?>/checkout.php">Proceed to checkout &rarr;</a>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
