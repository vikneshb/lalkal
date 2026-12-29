<?php
declare(strict_types=1);

define('APP_NAME', 'LOGAN Herbals');
define('BASE_URL', 'http://localhost:8000'); // Change for your domain
define('APP_KEY', 'CHANGE-THIS-TO-A-LONG-RANDOM-SECRET-BEFORE-LAUNCH');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'loganx_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('CURRENCY', 'INR');
define('CURRENCY_SYMBOL', '₹');
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/products/');
define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024);

// Razorpay Gateway Profile & API Credentials (API Key ID & Secret can also be set in Admin -> Store Settings)
define('RAZORPAY_OWNER', 'Viknesh Babu');
define('RAZORPAY_ACCOUNT_ID', 'acc_TS8ynI9Qgg2LOH');
define('RAZORPAY_MERCHANT_ID', 'TS8ynI9Qgg2LOH');
define('RAZORPAY_KEY_ID', getenv('RAZORPAY_KEY_ID') ?: '');
define('RAZORPAY_KEY_SECRET', getenv('RAZORPAY_KEY_SECRET') ?: '');
define('RAZORPAY_WEBHOOK_SECRET', getenv('RAZORPAY_WEBHOOK_SECRET') ?: '');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'httponly' => true, 'secure' => $secure, 'samesite' => 'Lax'
    ]);
    session_start();
}
