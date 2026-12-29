<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/razorpay.php';
require_login();

$orderId = (int)($_GET['order_id'] ?? 0);
$st = db()->prepare('SELECT * FROM orders WHERE id=? AND user_id=?');
$st->execute([$orderId, current_user()['id']]);
$order = $st->fetch();
if (!$order) {
    http_response_code(404);
    exit('Order not found');
}

if ($order['payment_status'] === 'paid') {
    redirect('/account/order.php?id=' . $orderId);
}

$itemsSt = db()->prepare('SELECT * FROM order_items WHERE order_id=?');
$itemsSt->execute([$orderId]);
$items = $itemsSt->fetchAll();

// Allow customer to switch a pending online order to COD if desired
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'switch_cod') {
    verify_csrf();
    try {
        $pdo = db();
        $pdo->beginTransaction();
        $lock = $pdo->prepare('SELECT payment_status, payment_method FROM orders WHERE id=? AND user_id=? FOR UPDATE');
        $lock->execute([$orderId, current_user()['id']]);
        $cur = $lock->fetch();
        if (!$cur || $cur['payment_status'] === 'paid') {
            throw new RuntimeException('Order is already paid.');
        }
        $stockDec = $pdo->prepare('UPDATE products SET stock_qty=stock_qty-? WHERE id=? AND stock_qty>=?');
        foreach ($items as $it) {
            if ($it['product_id']) {
                $stockDec->execute([(int)$it['quantity'], (int)$it['product_id'], (int)$it['quantity']]);
                if (!$stockDec->rowCount()) {
                    throw new RuntimeException('Insufficient stock for ' . $it['product_name'] . '.');
                }
            }
        }
        $pdo->prepare("UPDATE orders SET payment_method='cod', payment_status='pending', order_status='placed' WHERE id=?")->execute([$orderId]);
        $pdo->commit();
        unset($_SESSION['cart']);
        flash('success', 'Switched to Cash on Delivery and confirmed your order.');
        redirect('/account/order.php?id=' . $orderId);
    } catch (Throwable $e) {
        if (db()->inTransaction()) db()->rollBack();
        flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Could not switch payment method.');
        redirect('/payment.php?order_id=' . $orderId);
    }
}

$rp = razorpay_config();
$rpOrderId = (string)($order['razorpay_order_id'] ?? '');
$rpError = '';
$amountPaise = (int)round(((float)$order['total']) * 100);

if ($rp['enabled'] && $rpOrderId === '') {
    try {
        $rpOrder = razorpay_create_order($amountPaise, $order['order_number'], [
            'store' => store_name(),
            'merchant_id' => $rp['merchant_id'],
            'account_id' => $rp['account_id'],
            'local_order_id' => (string)$orderId,
        ]);
        $rpOrderId = (string)$rpOrder['id'];
        db()->prepare('UPDATE orders SET razorpay_order_id=? WHERE id=?')->execute([$rpOrderId, $orderId]);
    } catch (Throwable $e) {
        $rpError = $e->getMessage();
    }
}

$pageTitle = 'Complete Payment · ' . $order['order_number'];
require __DIR__ . '/includes/header.php';
?>
<div class="section-head">
    <div>
        <span class="section-kicker">Razorpay Secure Gateway</span>
        <h2>Complete Your Payment</h2>
    </div>
    <a class="muted-link" href="<?= BASE_URL ?>/account/orders.php">My Orders</a>
</div>

<div class="grid-two">
    <div class="panel">
        <div class="panel-head">
            <h3>Pay with Razorpay</h3>
            <span class="status-badge"><?= $rp['enabled'] ? e($rp['mode']) . ' Checkout' : 'Setup Needed' ?></span>
        </div>

        <div class="rp-merchant-box">
            <div><strong>Payee / Owner:</strong> <?= e($rp['owner'] ?: store_name()) ?></div>
            <div><strong>Merchant ID:</strong> <code><?= e($rp['merchant_id'] ?: '—') ?></code></div>
            <div><strong>Account ID:</strong> <code><?= e($rp['account_id'] ?: '—') ?></code></div>
            <div><strong>Order Reference:</strong> <code><?= e($order['order_number']) ?></code></div>
        </div>

        <div class="payment-amount-banner">
            <span>Amount to Pay</span>
            <strong><?= money($order['total']) ?></strong>
        </div>

        <?php if ($rpError !== ''): ?>
            <div class="notice error">Razorpay order creation failed: <?= e($rpError) ?></div>
        <?php endif; ?>

        <?php if ($rp['enabled'] && $rpOrderId !== ''): ?>
            <p class="muted">Click below to open Razorpay Checkout and pay securely via UPI, Credit/Debit Card, NetBanking, or Wallets.</p>

            <button type="button" id="rzpPayBtn" class="btn gold" style="width:100%;padding:14px 20px;font-size:15px">
                Pay Securely with Razorpay &middot; <?= money($order['total']) ?>
            </button>

            <form id="rzpVerifyForm" method="post" action="<?= BASE_URL ?>/razorpay_verify.php" hidden>
                <?= csrf_field() ?>
                <input type="hidden" name="order_id" value="<?= $orderId ?>">
                <input type="hidden" name="razorpay_order_id" id="rzp_order_id">
                <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
                <input type="hidden" name="razorpay_signature" id="rzp_signature">
            </form>

            <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
            <script>
                (function () {
                    const payBtn = document.getElementById('rzpPayBtn');
                    const form = document.getElementById('rzpVerifyForm');
                    if (!payBtn || typeof Razorpay === 'undefined') return;

                    const options = {
                        key: <?= json_encode($rp['key_id']) ?>,
                        amount: <?= json_encode($amountPaise) ?>,
                        currency: <?= json_encode(CURRENCY) ?>,
                        name: <?= json_encode(store_name()) ?>,
                        description: <?= json_encode('Herbal Order ' . $order['order_number']) ?>,
                        order_id: <?= json_encode($rpOrderId) ?>,
                        prefill: {
                            name: <?= json_encode($order['customer_name']) ?>,
                            email: <?= json_encode(current_user()['email']) ?>,
                            contact: <?= json_encode($order['phone']) ?>
                        },
                        notes: {
                            merchant_id: <?= json_encode($rp['merchant_id']) ?>,
                            account_id: <?= json_encode($rp['account_id']) ?>,
                            order_number: <?= json_encode($order['order_number']) ?>
                        },
                        theme: { color: '#0d1f42' },
                        handler: function (response) {
                            document.getElementById('rzp_order_id').value = response.razorpay_order_id || '';
                            document.getElementById('rzp_payment_id').value = response.razorpay_payment_id || '';
                            document.getElementById('rzp_signature').value = response.razorpay_signature || '';
                            form.submit();
                        }
                    };

                    const rzp = new Razorpay(options);
                    payBtn.addEventListener('click', function () { rzp.open(); });
                })();
            </script>
        <?php else: ?>
            <div class="notice error">
                <strong>Razorpay API Key ID &amp; Key Secret required to open the payment popup.</strong><br>
                Your merchant profile (<code><?= e($rp['account_id']) ?></code> / <code><?= e($rp['merchant_id']) ?></code>) is saved, but Razorpay requires your API Key ID (<code>rzp_test_...</code> or <code>rzp_live_...</code>) and Key Secret from <em>Razorpay Dashboard &rarr; Account &amp; Settings &rarr; API Keys</em> to create orders and verify signatures. Configure them in <a href="<?= BASE_URL ?>/admin/settings.php" style="text-decoration:underline">Admin &rarr; Store Settings</a>.
            </div>
        <?php endif; ?>

        <hr class="form-divider">
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="switch_cod">
            <button type="submit" class="btn btn-outline-dark" style="width:100%">
                Prefer to pay later? Switch to Cash on Delivery (COD)
            </button>
        </form>
    </div>

    <div class="panel" style="align-self:start">
        <h3>Order Summary &middot; <?= e($order['order_number']) ?></h3>
        <div class="checkout-items">
            <?php foreach ($items as $it): ?>
                <div class="checkout-item-row">
                    <div>
                        <strong><?= e($it['product_name']) ?></strong>
                        <br><small class="muted"><?= e($it['sku']) ?> &times; <?= (int)$it['quantity'] ?></small>
                    </div>
                    <strong><?= money($it['line_total']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <hr class="form-divider">
        <div class="checkout-totals">
            <div><span>Subtotal</span><span><?= money($order['subtotal']) ?></span></div>
            <div><span>Shipping</span><span><?= (float)$order['shipping'] > 0 ? money($order['shipping']) : 'Free' ?></span></div>
            <div class="checkout-grand"><strong>Total</strong><strong><?= money($order['total']) ?></strong></div>
        </div>
        <hr class="form-divider">
        <p class="muted" style="margin:0;font-size:13px">
            <strong>Shipping to:</strong> <?= e($order['customer_name']) ?>, <?= e($order['address']) ?>, <?= e($order['city']) ?>, <?= e($order['state']) ?> - <?= e($order['pincode']) ?> (<?= e($order['phone']) ?>)
        </p>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
