<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle = 'Returns & Refunds Policy';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="panel">
    <span class="section-kicker">Customer Care</span>
    <h1>Returns &amp; Refunds Policy</h1>
    <p>Because herbal powders, legiyams, and cold-pressed oils are consumable natural wellness products, please review our return guidelines:</p>
    <ul>
        <li><strong>Damaged or Leaking Parcels:</strong> If an item arrives damaged, broken, or incorrect, email <a href="mailto:<?= e(setting('support_email', 'care@loganherbals.com')) ?>"><?= e(setting('support_email', 'care@loganherbals.com')) ?></a> within 48 hours of delivery with your order number and parcel photo for a prompt replacement or refund.</li>
        <li><strong>Unopened Products:</strong> Unopened, tamper-seal intact items may be requested for return within 7 days of delivery.</li>
        <li><strong>Opened Consumables:</strong> Opened herbal powders, teas, tablets, and oils cannot be returned for hygiene and safety reasons unless a quality defect is reported.</li>
    </ul>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
