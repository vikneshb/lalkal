<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

function razorpay_config(): array {
    $owner = trim(setting('razorpay_owner', defined('RAZORPAY_OWNER') ? RAZORPAY_OWNER : ''));
    $accountId = trim(setting('razorpay_account_id', defined('RAZORPAY_ACCOUNT_ID') ? RAZORPAY_ACCOUNT_ID : ''));
    $merchantId = trim(setting('razorpay_merchant_id', defined('RAZORPAY_MERCHANT_ID') ? RAZORPAY_MERCHANT_ID : ''));
    $keyId = trim(setting('razorpay_key_id', ''));
    if ($keyId === '' && defined('RAZORPAY_KEY_ID')) {
        $keyId = trim((string)RAZORPAY_KEY_ID);
    }
    $keySecret = trim(setting('razorpay_key_secret', ''));
    if ($keySecret === '' && defined('RAZORPAY_KEY_SECRET')) {
        $keySecret = trim((string)RAZORPAY_KEY_SECRET);
    }
    $webhookSecret = trim(setting('razorpay_webhook_secret', ''));
    if ($webhookSecret === '' && defined('RAZORPAY_WEBHOOK_SECRET')) {
        $webhookSecret = trim((string)RAZORPAY_WEBHOOK_SECRET);
    }

    $hasValidKeyId = str_starts_with($keyId, 'rzp_test_') || str_starts_with($keyId, 'rzp_live_');
    $enabled = $hasValidKeyId && $keySecret !== '';

    return [
        'owner' => $owner,
        'account_id' => $accountId,
        'merchant_id' => $merchantId,
        'key_id' => $keyId,
        'key_secret' => $keySecret,
        'webhook_secret' => $webhookSecret,
        'enabled' => $enabled,
        'mode' => str_starts_with($keyId, 'rzp_live_') ? 'Live' : 'Test',
    ];
}

function razorpay_create_order(int $amountPaise, string $receipt, array $notes = []): array {
    $cfg = razorpay_config();
    if (!$cfg['enabled']) {
        throw new RuntimeException('Razorpay API Key ID and Key Secret are not configured yet.');
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL extension is required for Razorpay API calls.');
    }

    $payload = [
        'amount' => max(100, $amountPaise),
        'currency' => CURRENCY,
        'receipt' => substr($receipt, 0, 40),
        'payment_capture' => 1,
    ];
    if ($notes) {
        $payload['notes'] = $notes;
    }

    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_USERPWD => $cfg['key_id'] . ':' . $cfg['key_secret'],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR),
        CURLOPT_TIMEOUT => 20,
    ]);

    $raw = curl_exec($ch);
    $curlErr = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false) {
        throw new RuntimeException('Could not connect to Razorpay API: ' . $curlErr);
    }

    $data = json_decode($raw, true);
    if ($code < 200 || $code >= 300 || empty($data['id'])) {
        $msg = $data['error']['description'] ?? ('Razorpay API error (HTTP ' . $code . ')');
        throw new RuntimeException($msg);
    }

    return $data;
}

function razorpay_verify_signature(string $rpOrderId, string $rpPaymentId, string $rpSignature): bool {
    $cfg = razorpay_config();
    if ($cfg['key_secret'] === '' || $rpOrderId === '' || $rpPaymentId === '' || $rpSignature === '') {
        return false;
    }
    $expected = hash_hmac('sha256', $rpOrderId . '|' . $rpPaymentId, $cfg['key_secret']);
    return hash_equals($expected, $rpSignature);
}
