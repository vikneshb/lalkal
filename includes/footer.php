<?php
$footerCats = nav_categories();
$supportEmail = setting('support_email', 'care@loganherbals.com');
$storeName = store_name();
?>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>Quick Links</h3>
                <a href="<?= BASE_URL ?>/shop.php">All Herbal Products</a>
                <a href="<?= BASE_URL ?>/#our-story">Our Herbal Heritage</a>
                <a href="<?= BASE_URL ?>/#faqs">Frequently Asked Questions</a>
                <a href="<?= BASE_URL ?>/pages/shipping.php">Shipping Policy</a>
                <a href="<?= BASE_URL ?>/pages/returns.php">Returns &amp; Refunds</a>
                <a href="<?= BASE_URL ?>/account/orders.php">Track Your Order</a>
                <a href="<?= BASE_URL ?>/admin/login.php">Admin Portal</a>
            </div>

            <div class="footer-col">
                <h3>Apothecary Contact</h3>
                <p><strong>Herbal Desk:</strong> Mon &ndash; Sat, 10:00 AM to 8:00 PM IST</p>
                <a href="mailto:<?= e($supportEmail) ?>"><?= e($supportEmail) ?></a>
                <p><?= e($storeName) ?> &middot; Tamil Nadu, India</p>
                <p class="footer-muted">Questions on dosage, bulk orders, or batch freshness? Write to our care desk anytime.</p>
            </div>

            <div class="footer-col">
                <h3>Delivery &amp; Freshness</h3>
                <p>Fresh small-batch herbal oils, churanams, and legiyams are sealed in food-grade &amp; amber-safe packaging before dispatch.</p>
                <p>Tamil Nadu &amp; South India: <strong>3&ndash;5 working days</strong>. Pan-India parcels: <strong>5&ndash;8 working days</strong>.</p>
            </div>

            <div class="footer-col">
                <h3>Botanical Disclaimer</h3>
                <p>Traditional herbal and organic supplements are intended to support general wellness. Consult a qualified physician if pregnant, nursing, or under medical care.</p>
                <p>No synthetic colours, mineral oils, or artificial preservatives added.</p>
            </div>

            <div class="footer-col">
                <h3>Herbal Departments</h3>
                <?php foreach (array_slice($footerCats, 0, 6) as $fc): ?>
                    <a href="<?= BASE_URL ?>/shop.php?category=<?= urlencode($fc['name']) ?>"><?= e($fc['name']) ?></a>
                <?php endforeach; ?>
            </div>

            <div class="footer-col">
                <h3>Subscribe to Our Emails</h3>
                <p>Receive fresh harvest alerts, seasonal immunity blends, and organic restock updates.</p>
                <form class="newsletter-form" data-newsletter-form>
                    <input type="email" name="email" placeholder="Enter your email address" required aria-label="Email address for newsletter">
                    <button type="submit" aria-label="Subscribe">&rarr;</button>
                </form>
                <div class="newsletter-msg" data-newsletter-msg aria-live="polite"></div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="payment-pills" aria-label="Supported payment and trust methods">
                <span class="pay-pill">100% Pure Botanicals</span>
                <span class="pay-pill">Cash on Delivery</span>
                <span class="pay-pill">UPI &amp; Cards Ready</span>
                <span class="pay-pill">Chemical-Free</span>
            </div>
            <div class="copyright">
                &copy; <?= date('Y') ?> <?= e($storeName) ?>. All rights reserved.
            </div>
        </div>
    </div>
</footer>

<button type="button" class="scroll-top-btn" id="scrollTopBtn" aria-label="Back to top" hidden>&uarr;</button>

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
