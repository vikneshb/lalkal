<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/razorpay.php';
require_login();

$cart = $_SESSION['cart'] ?? [];
if (!$cart) redirect('/cart.php');

$ids = array_map('intval', array_keys($cart));
$marks = implode(',', array_fill(0, count($ids), '?'));
$s = db()->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1");
$s->execute($ids);

$items = [];
$subtotal = 0.0;
foreach ($s as $p) {
    $qty = min((int)$cart[$p['id']], (int)$p['stock_qty']);
    if ($qty < 1) continue;
    $subtotal += $qty * (float)$p['price'];
    $items[] = [$p, $qty];
}
if (!$items) redirect('/cart.php');

$freeThresh = (float)setting('free_shipping_threshold', '999');
$flatRate = (float)setting('shipping_flat_rate', '0');
$shipping = ($freeThresh > 0 && $subtotal >= $freeThresh) ? 0.0 : max(0.0, $flatRate);
$total = $subtotal + $shipping;

$rp = razorpay_config();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $pin = trim($_POST['pincode'] ?? '');
    $payment = $_POST['payment_method'] ?? 'razorpay';

    if (!$name || !preg_match('/^[0-9+\-\s]{10,15}$/', $phone) || !$address || !$city || !$state || !preg_match('/^[0-9]{6}$/', $pin) || !in_array($payment, ['cod', 'razorpay'], true)) {
        $err = 'Please enter valid delivery details and select a payment method.';
    } else {
        try {
            $pdo = db();
            $pdo->beginTransaction();
            $orderNo = 'LX' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
            $o = $pdo->prepare('INSERT INTO orders (order_number, user_id, customer_name, phone, address, city, state, pincode, subtotal, shipping, total, payment_method, payment_status, order_status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,\'pending\',\'placed\')');
            $o->execute([$orderNo, current_user()['id'], $name, $phone, $address, $city, $state, $pin, $subtotal, $shipping, $total, $payment]);
            $oid = (int)$pdo->lastInsertId();

            $oi = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, sku, quantity, unit_price, line_total) VALUES (?,?,?,?,?,?,?)');
            $stockCheck = $pdo->prepare('SELECT stock_qty FROM products WHERE id=? AND is_active=1 FOR UPDATE');
            $stockDec = $pdo->prepare('UPDATE products SET stock_qty=stock_qty-? WHERE id=? AND stock_qty>=?');

            foreach ($items as [$p, $qty]) {
                $stockCheck->execute([$p['id']]);
                $avail = (int)$stockCheck->fetchColumn();
                if ($avail < $qty) {
                    throw new RuntimeException('Stock changed for ' . $p['name'] . '. Please review your cart.');
                }
                if ($payment === 'cod') {
                    $stockDec->execute([$qty, $p['id'], $qty]);
                    if (!$stockDec->rowCount()) {
                        throw new RuntimeException('Stock changed. Please review your cart.');
                    }
                }
                $oi->execute([$oid, $p['id'], $p['name'], $p['sku'], $qty, $p['price'], $qty * $p['price']]);
            }

            $pdo->commit();

            if ($payment === 'razorpay') {
                redirect('/payment.php?order_id=' . $oid);
            }

            unset($_SESSION['cart']);
            flash('success', 'Order placed with Cash on Delivery.');
            redirect('/account/order.php?id=' . $oid);
        } catch (Throwable $e) {
            if (db()->inTransaction()) db()->rollBack();
            $err = $e instanceof RuntimeException ? $e->getMessage() : 'Could not place order. Please try again.';
        }
    }
}

$selectedPay = $_POST['payment_method'] ?? 'razorpay';
$pageTitle = 'Checkout';
require __DIR__ . '/includes/header.php';
?>
<div class="section-head">
    <div>
        <span class="section-kicker">Secure Herbal Checkout</span>
        <h2>Delivery &amp; Payment</h2>
    </div>
    <a class="muted-link" href="<?= BASE_URL ?>/cart.php">&larr; Back to cart</a>
</div>

<?php if ($err): ?><div class="notice error"><?= e($err) ?></div><?php endif; ?>

<div class="grid-two">
    <form method="post" class="form-card form-stack">
        <?= csrf_field() ?>
        <h3>1. Delivery details</h3>
        <label>Full Name
            <input class="field" name="name" placeholder="Full name" required value="<?= e($_POST['name'] ?? current_user()['name']) ?>">
        </label>
        <label>Mobile Number
            <input class="field" name="phone" placeholder="10-digit mobile number" required value="<?= e($_POST['phone'] ?? '') ?>">
        </label>
        <label>Delivery Address
            <textarea class="field" name="address" rows="3" placeholder="House / street / landmark / area" required><?= e($_POST['address'] ?? '') ?></textarea>
        </label>
        <div class="checkout-two-col">
            <label>City
                <input class="field" name="city" placeholder="City" required value="<?= e($_POST['city'] ?? '') ?>">
            </label>
            <label>State
                <input class="field" name="state" placeholder="State" required value="<?= e($_POST['state'] ?? 'Tamil Nadu') ?>">
            </label>
        </div>
        <label>6-Digit PIN Code
            <input class="field" name="pincode" placeholder="600001" pattern="[0-9]{6}" required value="<?= e($_POST['pincode'] ?? '') ?>">
        </label>

        <hr class="form-divider">
        <h3>2. Payment method</h3>

        <label class="pay-option-card">
            <input type="radio" name="payment_method" value="razorpay" <?= $selectedPay === 'razorpay' ? 'checked' : '' ?>>
            <div>
                <div class="pay-option-head">
                    <strong>Razorpay Secure Online Payment</strong>
                    <span class="status-badge">UPI / Cards / NetBanking</span>
                </div>
                <small class="muted">
                    Pay via UPI (GPay, PhonePe, Paytm), Credit/Debit Cards, or NetBanking.
                    <?php if ($rp['owner'] || $rp['merchant_id']): ?>
                        <br>Merchant: <?= e($rp['owner']) ?> &middot; ID: <code><?= e($rp['merchant_id']) ?></code>
                    <?php endif; ?>
                </small>
            </div>
        </label>

        <label class="pay-option-card">
            <input type="radio" name="payment_method" value="cod" <?= $selectedPay === 'cod' ? 'checked' : '' ?>>
            <div>
                <div class="pay-option-head">
                    <strong>Cash on Delivery (COD)</strong>
                    <span class="pack-pill">Pay at doorstep</span>
                </div>
                <small class="muted">Pay in cash or UPI when your herbal parcel arrives.</small>
            </div>
        </label>

        <button class="btn gold">Continue to Payment &middot; <?= money($total) ?> &rarr;</button>
    </form>

    <div class="panel" style="align-self:start">
        <h3>Order Summary</h3>
        <div class="checkout-items">
            <?php foreach ($items as [$p, $qty]): ?>
                <div class="checkout-item-row">
                    <div>
                        <strong><?= e($p['name']) ?></strong>
                        <br><small class="muted"><?= e($p['pack_size'] ?? $p['sku']) ?> &times; <?= $qty ?></small>
                    </div>
                    <strong><?= money($qty * (float)$p['price']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <hr class="form-divider">
        <div class="checkout-totals">
            <div><span>Subtotal</span><span><?= money($subtotal) ?></span></div>
            <div><span>Shipping</span><span><?= $shipping > 0 ? money($shipping) : 'Free' ?></span></div>
            <div class="checkout-grand"><strong>Total Payable</strong><strong><?= money($total) ?></strong></div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
