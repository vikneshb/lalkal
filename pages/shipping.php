<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$pageTitle = 'Shipping Policy';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="panel">
    <span class="section-kicker">Dispatch &amp; Packaging</span>
    <h1>Herbal &amp; Organic Shipping Policy</h1>
    <p>Every herbal oil, churanam, legiyam, and botanical pack is inspected and sealed before leaving our apothecary store.</p>
    <ul>
        <li><strong>Dispatch Cut-off:</strong> Orders placed before 2:00 PM IST (Monday&ndash;Saturday) are packed and dispatched the same working day.</li>
        <li><strong>Delivery Timelines:</strong> Tamil Nadu &amp; South India deliveries take 3&ndash;5 working days; rest of India deliveries take 5&ndash;8 working days.</li>
        <li><strong>Free Shipping:</strong> Orders of <?= money((float)setting('free_shipping_threshold', '999')) ?> or more qualify for free standard shipping.</li>
        <li><strong>Safe Packaging:</strong> Liquid thailams and glass-packed formulations are double-sealed and cushioned to prevent transit leaks.</li>
    </ul>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
