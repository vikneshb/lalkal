<?php
require __DIR__ . '/_init.php';
require_once dirname(__DIR__) . '/includes/razorpay.php';

$plainKeys = [
    'store_name',
    'store_tagline',
    'support_email',
    'free_shipping_threshold',
    'shipping_flat_rate',
    'razorpay_owner',
    'razorpay_account_id',
    'razorpay_merchant_id',
    'razorpay_key_id',
];
$secretKeys = ['razorpay_key_secret', 'razorpay_webhook_secret'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $st = db()->prepare('INSERT INTO settings(setting_key, setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
    foreach ($plainKeys as $k) {
        $st->execute([$k, trim($_POST[$k] ?? '')]);
    }
    foreach ($secretKeys as $sk) {
        $val = trim($_POST[$sk] ?? '');
        if ($val !== '') {
            $st->execute([$sk, $val]);
        } elseif (!empty($_POST['clear_' . $sk])) {
            $st->execute([$sk, '']);
        }
    }
    flash('success', 'Storefront and Razorpay settings saved.');
    redirect('/admin/settings.php');
}

$rp = razorpay_config();
$pageTitle = 'Store & Payment Settings';
require dirname(__DIR__) . '/includes/header.php';
require __DIR__ . '/_nav.php';
?>
<div class="grid-two">
    <form method="post" class="form-card form-stack">
        <?= csrf_field() ?>
        <h3>Herbal Storefront Configuration</h3>
        <label>Store Name
            <input class="field" name="store_name" required value="<?= e(setting('store_name', APP_NAME)) ?>">
        </label>
        <label>Store Tagline
            <input class="field" name="store_tagline" value="<?= e(setting('store_tagline', 'Pure Botanicals & Certified Organic Wellness')) ?>">
        </label>
        <label>Customer Support Email
            <input class="field" type="email" name="support_email" required value="<?= e(setting('support_email', 'care@loganherbals.com')) ?>">
        </label>
        <label>Free Shipping Threshold (INR)
            <input class="field" type="number" min="0" name="free_shipping_threshold" value="<?= e(setting('free_shipping_threshold', '999')) ?>">
        </label>
        <label>Flat Shipping Rate (INR)
            <input class="field" type="number" min="0" name="shipping_flat_rate" value="<?= e(setting('shipping_flat_rate', '0')) ?>">
        </label>

        <hr class="form-divider">
        <div class="panel-head">
            <h3>Razorpay Payment Gateway</h3>
            <span class="stock-pill <?= $rp['enabled'] ? 'ok' : 'low' ?>">
                <?= $rp['enabled'] ? e($rp['mode']) . ' API Ready' : 'API Keys Needed' ?>
            </span>
        </div>

        <label>Account Owner
            <input class="field" name="razorpay_owner" value="<?= e($rp['owner']) ?>">
        </label>
        <label>Razorpay Account ID
            <input class="field" name="razorpay_account_id" value="<?= e($rp['account_id']) ?>">
        </label>
        <label>Razorpay Merchant ID
            <input class="field" name="razorpay_merchant_id" value="<?= e($rp['merchant_id']) ?>">
        </label>
        <label>Razorpay API Key ID (<code>rzp_test_...</code> or <code>rzp_live_...</code>)
            <input class="field" name="razorpay_key_id" placeholder="rzp_test_xxxxxxxxxxxxxx" value="<?= e($rp['key_id']) ?>">
        </label>
        <label>Razorpay Key Secret <?= $rp['key_secret'] !== '' ? '<small class="muted">(Configured &mdash; leave blank to keep existing)</small>' : '' ?>
            <input class="field" type="password" name="razorpay_key_secret" placeholder="<?= $rp['key_secret'] !== '' ? '••••••••••••' : 'Paste Razorpay Key Secret' ?>" autocomplete="new-password">
        </label>
        <label>Webhook Secret (optional, for <code>razorpay_webhook.php</code>)
            <input class="field" type="password" name="razorpay_webhook_secret" placeholder="<?= $rp['webhook_secret'] !== '' ? '••••••••••••' : 'Optional webhook signing secret' ?>" autocomplete="new-password">
        </label>

        <button class="btn gold">Save Store &amp; Razorpay Settings</button>
    </form>

    <div class="panel" style="align-self:start">
        <h3>Razorpay Integration Status</h3>
        <p class="muted">Merchant profile configured for online UPI, Cards, NetBanking &amp; Wallet checkout:</p>
        <ul class="rp-info-list">
            <li><strong>Owner:</strong> <?= e($rp['owner'] ?: '—') ?></li>
            <li><strong>Account ID:</strong> <code><?= e($rp['account_id'] ?: '—') ?></code></li>
            <li><strong>Merchant ID:</strong> <code><?= e($rp['merchant_id'] ?: '—') ?></code></li>
            <li><strong>API Key ID:</strong> <?= $rp['key_id'] !== '' ? '<code>' . e($rp['key_id']) . '</code>' : '<span class="muted">Not set yet</span>' ?></li>
            <li><strong>Key Secret:</strong> <?= $rp['key_secret'] !== '' ? '<span class="stock-pill ok">Saved</span>' : '<span class="stock-pill low">Missing</span>' ?></li>
        </ul>
        <div class="notice <?= $rp['enabled'] ? 'success' : 'error' ?>">
            <?php if ($rp['enabled']): ?>
                Razorpay Checkout is active in <strong><?= e($rp['mode']) ?></strong> mode. Customers selecting Razorpay at checkout are routed to <code>payment.php</code> for server-side order creation and HMAC-SHA256 verification.
            <?php else: ?>
                To activate live/test Razorpay payments, open your Razorpay Dashboard &rarr; <strong>Account &amp; Settings &rarr; API Keys</strong>, generate a Key ID (<code>rzp_test_...</code> or <code>rzp_live_...</code>) and Key Secret, and paste them on the left.
            <?php endif; ?>
        </div>
        <p class="muted">Webhook URL (optional): <code><?= e(BASE_URL) ?>/razorpay_webhook.php</code></p>
    </div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
