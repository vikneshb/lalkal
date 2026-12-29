<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/razorpay.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/account/orders.php');
}
verify_csrf();

$orderId = (int)($_POST['order_id'] ?? 0);
$rpOrderId = trim($_POST['razorpay_order_id'] ?? '');
$rpPaymentId = trim($_POST['razorpay_payment_id'] ?? '');
$rpSignature = trim($_POST['razorpay_signature'] ?? '');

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

if ($rpOrderId === '' || $rpOrderId !== (string)$order['razorpay_order_id'] || !razorpay_verify_signature($rpOrderId, $rpPaymentId, $rpSignature)) {
    db()->prepare("UPDATE orders SET payment_status='failed' WHERE id=?")->execute([$orderId]);
    flash('error', 'Razorpay signature verification failed. Please retry your payment or choose Cash on Delivery.');
    redirect('/payment.php?order_id=' . $orderId);
}

try {
    $pdo = db();
    $pdo->beginTransaction();

    $lock = $pdo->prepare('SELECT payment_status FROM orders WHERE id=? FOR UPDATE');
    $lock->execute([$orderId]);
    if ($lock->fetchColumn() !== 'paid') {
        $itemsSt = $pdo->prepare('SELECT product_id, quantity, product_name FROM order_items WHERE order_id=?');
        $itemsSt->execute([$orderId]);
        $stockDec = $pdo->prepare('UPDATE products SET stock_qty=GREATEST(0, stock_qty-?) WHERE id=?');
        foreach ($itemsSt->fetchAll() as $it) {
            if (!empty($it['product_id'])) {
                $stockDec->execute([(int)$it['quantity'], (int)$it['product_id']]);
            }
        }
        $pdo->prepare("UPDATE orders SET payment_status='paid', order_status='confirmed', razorpay_payment_id=?, razorpay_signature=? WHERE id=?")
            ->execute([$rpPaymentId, $rpSignature, $orderId]);
    }

    $pdo->commit();
    unset($_SESSION['cart']);
    flash('success', 'Payment verified! Thank you for shopping with ' . store_name() . '.');
    redirect('/account/order.php?id=' . $orderId);
} catch (Throwable) {
    if (db()->inTransaction()) db()->rollBack();
    flash('error', 'Payment received, but could not finalize order record. Please contact support with Payment ID: ' . $rpPaymentId);
    redirect('/account/order.php?id=' . $orderId);
}
