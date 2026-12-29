<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/razorpay.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

$cfg = razorpay_config();
$secret = $cfg['webhook_secret'];
if ($secret === '') {
    http_response_code(503);
    exit('Webhook secret not configured');
}

$rawBody = file_get_contents('php://input') ?: '';
$sig = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
$expected = hash_hmac('sha256', $rawBody, $secret);
if (!is_string($sig) || $sig === '' || !hash_equals($expected, $sig)) {
    http_response_code(401);
    exit('Invalid signature');
}

$payload = json_decode($rawBody, true);
$event = $payload['event'] ?? '';
$paymentEntity = $payload['payload']['payment']['entity'] ?? [];
$rpOrderId = $paymentEntity['order_id'] ?? '';
$rpPaymentId = $paymentEntity['id'] ?? '';

if ($rpOrderId !== '') {
    $st = db()->prepare('SELECT id, payment_status FROM orders WHERE razorpay_order_id=? LIMIT 1');
    $st->execute([$rpOrderId]);
    $order = $st->fetch();

    if ($order) {
        $oid = (int)$order['id'];
        if ($event === 'payment.captured' && $order['payment_status'] !== 'paid') {
            $pdo = db();
            $pdo->beginTransaction();
            $itemsSt = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id=?');
            $itemsSt->execute([$oid]);
            $stockDec = $pdo->prepare('UPDATE products SET stock_qty=GREATEST(0, stock_qty-?) WHERE id=?');
            foreach ($itemsSt->fetchAll() as $it) {
                if (!empty($it['product_id'])) {
                    $stockDec->execute([(int)$it['quantity'], (int)$it['product_id']]);
                }
            }
            $pdo->prepare("UPDATE orders SET payment_status='paid', order_status='confirmed', razorpay_payment_id=? WHERE id=?")
                ->execute([$rpPaymentId, $oid]);
            $pdo->commit();
        } elseif ($event === 'payment.failed' && $order['payment_status'] === 'pending') {
            db()->prepare("UPDATE orders SET payment_status='failed' WHERE id=?")->execute([$oid]);
        }
    }
}

http_response_code(200);
header('Content-Type: application/json');
echo json_encode(['status' => 'ok']);
