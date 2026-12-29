<?php
require_once __DIR__ . '/includes/functions.php';
$storeName = store_name();
$pageTitle = 'Pure Herbal & Organic Wellness';
$fullWidthPage = true;

$cats = db()->query('SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order, name LIMIT 6')->fetchAll();
$newArrivals = db()->query('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 AND p.stock_qty>0 ORDER BY p.created_at DESC, p.id DESC LIMIT 8')->fetchAll();
$catalogProducts = db()->query('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 ORDER BY p.id ASC LIMIT 12')->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<!-- 1. HERO SLIDESHOW -->
<section class="hero-slider" data-slider aria-label="Featured herbal collections">
    <div class="slides-track" data-slides>
        <!-- Slide 1 -->
        <article class="hero-slide is-active slide-royal">
            <div class="container slide-grid">
                <div class="slide-copy">
                    <span class="eyebrow">Welcome to <?= e($storeName) ?> &middot; Pure Organic Formulations</span>
                    <h1>Traditional Herbs.<br><span>Certified Organic</span> Purity.</h1>
                    <p>Small-batch cold-pressed thailams, stone-milled churanams, spiced legiyams, and whole sun-dried botanicals crafted without fillers or synthetic preservatives.</p>
                    <div class="slide-cta-row">
                        <a class="btn gold" href="<?= BASE_URL ?>/shop.php">Explore All Remedies &rarr;</a>
                        <a class="btn btn-outline-light" href="#collections">Shop by Department</a>
                    </div>
                </div>
                <div class="slide-visual">
                    <div class="hero-emblem-card">
                        <div class="emblem-ring">
                            <span class="emblem-mono">L<span>H</span></span>
                            <small>PURE HERBS &middot; ORGANIC</small>
                        </div>
                        <div class="hero-mini-stats">
                            <div><strong>100%</strong><span>Pure Botanicals</span></div>
                            <div><strong>0%</strong><span>Fillers &amp; Dyes</span></div>
                            <div><strong>COD</strong><span>Pan-India</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <!-- Slide 2 -->
        <article class="hero-slide slide-sapphire">
            <div class="container slide-grid">
                <div class="slide-copy">
                    <span class="eyebrow">Why Choose <?= e($storeName) ?></span>
                    <h1>Three Promises Behind Every Herbal Jar.</h1>
                    <div class="pillar-pills">
                        <div class="pillar-pill"><span>01</span><div><strong>Whole Herb Integrity</strong><small>Shade-dried roots, leaves, and cold-pressed oils</small></div></div>
                        <div class="pillar-pill"><span>02</span><div><strong>Honest Direct Pricing</strong><small>Authentic Siddha &amp; organic wellness without markups</small></div></div>
                        <div class="pillar-pill"><span>03</span><div><strong>Fresh Small-Batch Dispatch</strong><small>Packed hygienically and delivered across India</small></div></div>
                    </div>
                    <a class="btn gold" href="<?= BASE_URL ?>/shop.php?organic=1">Browse Certified Organic &rarr;</a>
                </div>
                <div class="slide-visual">
                    <div class="slide-showcase-cards">
                        <div class="mini-float-card"><img src="<?= BASE_URL ?>/assets/img/herb-oil.svg" alt="Herbal Hair Oil"><span>Herbal Oils &amp; Thailam</span></div>
                        <div class="mini-float-card"><img src="<?= BASE_URL ?>/assets/img/herb-powder.svg" alt="Ashwagandha Powder"><span>Churanam &amp; Powders</span></div>
                    </div>
                </div>
            </div>
        </article>

        <!-- Slide 3 -->
        <article class="hero-slide slide-gold-accent">
            <div class="container slide-grid">
                <div class="slide-copy">
                    <span class="eyebrow">Daily Immunity, Skin &amp; Digestive Care</span>
                    <h1>Nourish Naturally from Root to Leaf.</h1>
                    <p>Explore Neelibringadi hair oil, Nagori ashwagandha powder, organic amla legiyam, moringa tablets, and wild kasturi manjal skin care.</p>
                    <div class="slide-cta-row">
                        <a class="btn gold" href="<?= BASE_URL ?>/shop.php?category=Herbal%20Oils%20%26%20Thailam">Shop Herbal Oils &rarr;</a>
                        <a class="btn btn-outline-light" href="<?= BASE_URL ?>/shop.php?category=Churanam%20%26%20Powders">Shop Churanams</a>
                    </div>
                </div>
                <div class="slide-visual">
                    <div class="slide-showcase-cards">
                        <div class="mini-float-card"><img src="<?= BASE_URL ?>/assets/img/herb-legiyam.svg" alt="Organic Legiyam"><span>Organic Legiyam</span></div>
                        <div class="mini-float-card"><img src="<?= BASE_URL ?>/assets/img/herb-raw.svg" alt="Raw Tulsi & Hibiscus"><span>Raw Botanicals</span></div>
                    </div>
                </div>
            </div>
        </article>
    </div>

    <div class="slider-controls-bar">
        <button type="button" class="slider-ctrl-btn" data-prev aria-label="Previous slide">&lsaquo;</button>
        <div class="slider-dots" data-dots role="tablist" aria-label="Slide pagination">
            <button type="button" class="slider-dot is-active" data-slide-to="0" aria-label="Slide 1"></button>
            <button type="button" class="slider-dot" data-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" class="slider-dot" data-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <button type="button" class="slider-ctrl-btn" data-next aria-label="Next slide">&rsaquo;</button>
        <span class="slider-sep" aria-hidden="true"></span>
        <button type="button" class="slider-ctrl-btn" data-pause aria-label="Pause slideshow" title="Pause / Play">||</button>
    </div>
</section>

<!-- 2. CIRCULAR HERBAL CATEGORY SHOWCASE STRIP -->
<section class="section-band">
    <div class="container">
        <div class="category-circles category-circles-6">
            <?php foreach ($cats as $c): ?>
                <a class="cat-circle-card" href="<?= BASE_URL ?>/shop.php?category=<?= urlencode($c['name']) ?>">
                    <span class="cat-circle-badge">
                        <?= category_icon_svg((string)$c['slug']) ?>
                    </span>
                    <span class="cat-circle-name"><?= e($c['name']) ?></span>
                    <span class="cat-circle-cta">Buy &rarr;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. PAN-INDIA HERBAL DISPATCH CALLOUT -->
<section class="callout-band">
    <div class="container callout-inner">
        <span class="callout-kicker">Fresh Apothecary Dispatch</span>
        <h2>PURE HERBAL WELLNESS ACROSS INDIA!</h2>
        <p class="callout-cities">Chennai &nbsp;|&nbsp; Coimbatore &nbsp;|&nbsp; Bengaluru &nbsp;|&nbsp; Hyderabad &nbsp;|&nbsp; Mumbai &nbsp;|&nbsp; Delhi NCR</p>
        <p class="callout-sub">Moisture-locked jars and cushioned oil bottles shipped daily with Cash on Delivery. <a href="<?= BASE_URL ?>/pages/shipping.php">View dispatch policy</a></p>
    </div>
</section>

<!-- 4. FEATURED COLLECTION GRID: FRESH HARVEST ARRIVALS -->
<section class="section-band">
    <div class="container">
        <div class="section-head-center">
            <span class="section-kicker">Small-Batch Botanicals</span>
            <h2>New Herbal Arrivals</h2>
        </div>
        <div class="products-grid">
            <?php foreach ($newArrivals as $p): ?>
                <?php render_product_card($p, false); ?>
            <?php endforeach; ?>
        </div>
        <div class="section-footer-cta">
            <a class="btn btn-navy" href="<?= BASE_URL ?>/shop.php">View all herbal remedies</a>
        </div>
    </div>
</section>

<!-- 5. INTERACTIVE HERBAL COLLECTIONS (WITH QUICK ADD TO CART) -->
<section class="section-band section-alt" id="collections">
    <div class="container">
        <div class="section-head-split">
            <div>
                <span class="section-kicker">Browse by Formulation</span>
                <h2>Herbal &amp; Organic Catalogue</h2>
            </div>
            <div class="collection-tabs" role="tablist" aria-label="Filter herbal collection products" data-collection-tabs>
                <button type="button" class="tab-pill is-active" data-filter="all">All Formulations</button>
                <?php foreach ($cats as $c): ?>
                    <button type="button" class="tab-pill" data-filter="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="products-grid" data-collection-grid>
            <?php foreach ($catalogProducts as $p): ?>
                <?php render_product_card($p, true, '/#collections'); ?>
            <?php endforeach; ?>
        </div>

        <div class="section-footer-cta">
            <a class="btn gold" href="<?= BASE_URL ?>/shop.php">Explore full apothecary &rarr;</a>
        </div>
    </div>
</section>

<!-- 6. HERITAGE & ORGANIC STORY BANNER -->
<section class="story-banner" id="our-story">
    <div class="container">
        <div class="story-card">
            <span class="eyebrow">Rooted in Traditional Wisdom</span>
            <h2>Traditional Formulations, Certified Organic Care</h2>
            <p>At <?= e($storeName) ?>, every churanam, cold-pressed thailam, and spiced legiyam honours time-tested herbal craft. We source shade-dried roots, wildcrafted forest fruits, and unrefined cold-pressed base oils directly from trusted growers &mdash; delivering clean potency with complete ingredient transparency.</p>
            <div class="story-metrics">
                <div><strong>100%</strong><span>Whole-Herb Ingredients</span></div>
                <div><strong>Zero</strong><span>Artificial Preservatives</span></div>
                <div><strong>Small-Batch</strong><span>Freshly Packed</span></div>
            </div>
        </div>
    </div>
</section>

<!-- 7. 50/50 SPLIT FEATURE BLOCK -->
<section class="section-band">
    <div class="container">
        <div class="split-feature">
            <div class="split-media">
                <div class="split-art-grid">
                    <div class="art-tile"><img src="<?= BASE_URL ?>/assets/img/herb-tablets.svg" alt="Herbal Tablets"></div>
                    <div class="art-tile"><img src="<?= BASE_URL ?>/assets/img/herb-skincare.svg" alt="Botanical Care"></div>
                    <div class="art-tile"><img src="<?= BASE_URL ?>/assets/img/herb-legiyam.svg" alt="Organic Legiyam"></div>
                    <div class="art-tile"><img src="<?= BASE_URL ?>/assets/img/herb-raw.svg" alt="Raw Botanicals"></div>
                </div>
            </div>
            <div class="split-panel">
                <span class="eyebrow">From Farm Harvest to Daily Wellness</span>
                <h2>Pure Botanicals for Hair, Immunity &amp; Skin</h2>
                <p>Whether you are building a daily herbal tea ritual, nourishing hair roots with traditional Neelibringadi oil, or stocking pure organic powders, every SKU lists full botanical names, ingredients, and clear usage guidance.</p>
                <a class="btn gold" href="<?= BASE_URL ?>/shop.php">Browse All Herbs &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- 8. OUR MISSION & ORGANIC PILLARS -->
<section class="section-band mission-band">
    <div class="container">
        <div class="mission-copy">
            <span class="section-kicker">Our Mission</span>
            <h2>Clean, Accessible Herbal Living for Every Home</h2>
            <p>We bridge authentic traditional Siddha &amp; Ayurvedic knowledge with modern organic quality checks &mdash; keeping potent botanical remedies honest, traceable, and affordable.</p>
        </div>
        <div class="mission-pillars">
            <div class="mission-card">
                <span class="mission-num">01</span>
                <h3>Ethically Sourced Herbs</h3>
                <p>Shade-dried leaves, roots, and forest fruits harvested at peak potency without harsh chemical sprays.</p>
            </div>
            <div class="mission-card">
                <span class="mission-num">02</span>
                <h3>Full Ingredient Clarity</h3>
                <p>Every product page displays botanical Latin names, purity grades, pack weights, and preparation notes.</p>
            </div>
            <div class="mission-card">
                <span class="mission-num">03</span>
                <h3>Safe Protective Packing</h3>
                <p>Moisture-sealed pouches and cushioned containers delivered safely with Cash on Delivery support.</p>
            </div>
        </div>
    </div>
</section>

<!-- 9. HERBAL & ORGANIC FAQ ACCORDION -->
<section class="faq-section" id="faqs">
    <div class="container faq-container">
        <div class="faq-header">
            <span class="eyebrow">Herbal Care Questions</span>
            <h2>FAQs about <?= e($storeName) ?>.</h2>
        </div>
        <div class="faq-list" data-faq-list>
            <?php
            $faqs = [
                ['Are your herbal powders and oils 100% natural and preservative-free?', 'Yes. Our churanams, cold-pressed thailams, raw herbs, and botanical packs contain zero synthetic fragrances, mineral oils, artificial colours, or chemical preservatives.'],
                ['How should I store organic powders and legiyams after opening?', 'Keep powders and raw dried herbs in a cool, dry cupboard away from moisture and direct sunlight. Always use a dry spoon when scooping legiyams or churanams.'],
                ['Do you deliver herbal oils safely without leakage?', 'Yes. All herbal oil and thailam bottles are induction-sealed and wrapped in protective cushioning before dispatch across India.'],
                ['Is Cash on Delivery (COD) available for herbal orders?', 'Yes, Cash on Delivery is available across serviceable Indian PIN codes. Orders of ₹999 or more also qualify for free standard shipping.'],
                ['How long does delivery take?', 'Orders within Tamil Nadu & South India generally arrive in 3–5 working days, while pan-India shipments arrive in 5–8 working days.'],
                ['Where can I see ingredients and dosage/usage notes?', 'Open any product page to inspect its botanical name, purity grade, full ingredient list, and traditional usage instructions before ordering.'],
                ['Can I place wholesale or clinic apothecary orders?', 'Yes! Contact care@loganherbals.com with your required herbs and pack quantities for bulk apothecary quotes.'],
            ];
            foreach ($faqs as $idx => [$q, $a]): ?>
                <div class="faq-item<?= $idx === 0 ? ' is-open' : '' ?>">
                    <button type="button" class="faq-trigger" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                        <span class="faq-icon" aria-hidden="true">&#10003;</span>
                        <span class="faq-question"><?= e($q) ?></span>
                        <span class="faq-chevron" aria-hidden="true">&#9662;</span>
                    </button>
                    <div class="faq-answer"<?= $idx === 0 ? '' : ' hidden' ?>>
                        <p><?= e($a) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 10. CUSTOMER REVIEWS CAROUSEL -->
<section class="section-band reviews-section">
    <div class="container">
        <div class="reviews-header">
            <span class="section-kicker">Verified Herbal Shoppers</span>
            <h2>Let Customers Speak for Us</h2>
            <div class="rating-summary">
                <span class="stars-gold" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                <span><strong>4.9 / 5.0</strong> &middot; From 190+ verified organic orders</span>
            </div>
        </div>

        <div class="reviews-carousel" data-reviews-carousel>
            <button type="button" class="carousel-arrow" data-rev-prev aria-label="Previous reviews">&lsaquo;</button>
            <div class="reviews-viewport">
                <div class="reviews-track" data-rev-track>
                    <?php
                    $reviews = [
                        ['Lakshmi Narayanan', 'Madurai', 'Neelibringadi Herbal Hair Oil', 'Authentic herbal aroma and zero mineral oil stickiness. Noticeably reduced scalp dryness within three weeks.'],
                        ['Senthil Kumar', 'Coimbatore', 'Organic Ashwagandha Root Powder', 'Very finely milled and fresh. Mixing half a spoon in warm milk at night really helps me unwind.'],
                        ['Ananya Iyer', 'Chennai', 'Kasturi Manjal & Rose Glow Pack', 'Gentle on sensitive skin with a genuine natural fragrance. Packed cleanly with zero clumping.'],
                        ['Raghavan Pillai', 'Kochi', 'Inji Marabba Ginger Legiyam', 'Tastes just like traditional homemade ginger legiyam with palm jaggery. Great after heavy meals.'],
                        ['Kavitha Devi', 'Bengaluru', 'Whole Dried Tulsi & Hibiscus Tea', 'Vibrant hibiscus colour and fragrant tulsi leaves. My favourite evening caffeine-free herbal cup.'],
                        ['Prakash Verma', 'Hyderabad', 'Organic Moringa Leaf Tablets', 'Convenient daily greens without any chalky taste. Arrived in 4 days with Cash on Delivery.'],
                    ];
                    foreach ($reviews as [$name, $city, $prod, $quote]): ?>
                        <article class="review-card">
                            <div class="stars-gold">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <p class="review-quote">&ldquo;<?= e($quote) ?>&rdquo;</p>
                            <div class="review-meta">
                                <strong><?= e($name) ?></strong>
                                <span><?= e($city) ?> &middot; <?= e($prod) ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="button" class="carousel-arrow" data-rev-next aria-label="Next reviews">&rsaquo;</button>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
