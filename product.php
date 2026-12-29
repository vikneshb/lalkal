<?php
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.is_active=1');
$st->execute([$id]);
$p = $st->fetch();
if (!$p) {
    http_response_code(404);
    exit('Product not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $qty = max(1, min(20, (int)($_POST['qty'] ?? 1)));
    if ($qty > (int)$p['stock_qty']) {
        flash('error', 'Requested quantity is not available.');
        redirect('/product.php?id=' . $id);
    }
    $_SESSION['cart'][$id] = min(20, (int)$p['stock_qty'], (int)($_SESSION['cart'][$id] ?? 0) + $qty);
    flash('success', 'Added to your cart.');
    if (($_POST['buy_now'] ?? '') === '1') {
        redirect('/checkout.php');
    }
    redirect('/cart.php');
}

$relSt = db()->prepare('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 AND p.id<>? ORDER BY (p.category_id = ?) DESC, p.created_at DESC LIMIT 4');
$relSt->execute([$id, $p['category_id'] ?? 0]);
$related = $relSt->fetchAll();

$price = (float)$p['price'];
$compare = isset($p['compare_price']) ? (float)$p['compare_price'] : 0.0;
$hasSale = $compare > $price;
$savePct = $hasSale ? (int)round((($compare - $price) / $compare) * 100) : 0;
$inStock = (int)$p['stock_qty'] > 0;

$pageTitle = $p['name'];
require __DIR__ . '/includes/header.php';
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="<?= BASE_URL ?>/">Home</a>
    <span>/</span>
    <?php if (!empty($p['category_name'])): ?>
        <a href="<?= BASE_URL ?>/shop.php?category=<?= urlencode($p['category_name']) ?>"><?= e($p['category_name']) ?></a>
        <span>/</span>
    <?php endif; ?>
    <span><?= e($p['name']) ?></span>
</nav>

<div class="product-detail">
    <div class="pdp-gallery">
        <img src="<?= e(product_image($p['image'], $p['sku'] ?? null, $p['category_slug'] ?? null)) ?>" alt="<?= e($p['name']) ?>">
        <?php if ($hasSale): ?>
            <span class="badge-sale">Save <?= $savePct ?>%</span>
        <?php endif; ?>
        <?php if (!empty($p['is_organic'])): ?>
            <span class="badge-organic">Organic</span>
        <?php endif; ?>
    </div>

    <div class="pdp-info">
        <div class="eyebrow pdp-eyebrow">
            <?= e($p['category_name'] ?? store_name()) ?>
            <?php if (!empty($p['origin_grade'])): ?> &middot; <?= e($p['origin_grade']) ?><?php endif; ?>
        </div>
        <h1><?= e($p['name']) ?></h1>
        <?php if (!empty($p['botanical_name'])): ?>
            <div class="pdp-botanical">Botanical Name: <em><?= e($p['botanical_name']) ?></em></div>
        <?php endif; ?>

        <div class="pdp-rating">
            <span class="stars-gold">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
            <span class="muted">4.9 &middot; Small-batch purity verified</span>
        </div>

        <div class="pdp-price-row">
            <span class="price pdp-price"><?= money($price) ?></span>
            <?php if ($hasSale): ?>
                <span class="old-price"><?= money($compare) ?></span>
                <span class="save-pill">Save <?= $savePct ?>%</span>
            <?php endif; ?>
            <?php if (!empty($p['pack_size'])): ?>
                <span class="pack-pill">Pack: <?= e($p['pack_size']) ?></span>
            <?php endif; ?>
        </div>

        <div class="pdp-stock <?= $inStock ? 'in-stock' : 'out-stock' ?>">
            <?= $inStock ? 'Fresh batch in stock (' . (int)$p['stock_qty'] . ' available)' : 'Currently out of stock' ?>
        </div>

        <p class="pdp-desc"><?= nl2br(e($p['description'])) ?></p>

        <?php if (!empty($p['ingredients']) || !empty($p['usage_notes'])): ?>
            <div class="herbal-specs">
                <?php if (!empty($p['ingredients'])): ?>
                    <div class="herbal-spec-item">
                        <strong>Key Ingredients</strong>
                        <p><?= nl2br(e($p['ingredients'])) ?></p>
                    </div>
                <?php endif; ?>
                <?php if (!empty($p['usage_notes'])): ?>
                    <div class="herbal-spec-item">
                        <strong>Suggested Use &amp; Preparation</strong>
                        <p><?= nl2br(e($p['usage_notes'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($inStock): ?>
            <form method="post" class="pdp-form">
                <?= csrf_field() ?>
                <div class="qty-row">
                    <label for="pdpQty">Quantity</label>
                    <div class="qty-stepper" data-qty-stepper>
                        <button type="button" data-qty-dec aria-label="Decrease quantity">&minus;</button>
                        <input id="pdpQty" type="number" name="qty" min="1" max="<?= min(20, (int)$p['stock_qty']) ?>" value="1">
                        <button type="button" data-qty-inc aria-label="Increase quantity">+</button>
                    </div>
                </div>
                <div class="pdp-cta-stack">
                    <button type="submit" class="btn btn-navy">Add to cart</button>
                    <button type="submit" name="buy_now" value="1" class="btn gold">Buy it now &rarr;</button>
                </div>
            </form>
        <?php endif; ?>

        <div class="pdp-perks">
            <div><strong>Preservative-Free</strong><span>No synthetic dyes or fillers</span></div>
            <div><strong>COD Available</strong><span>Pay conveniently at delivery</span></div>
            <div><strong>SKU</strong><span><?= e($p['sku']) ?></span></div>
        </div>
    </div>
</div>

<?php if ($related): ?>
    <section class="section-band">
        <div class="section-head">
            <div>
                <span class="section-kicker">Complementary Formulations</span>
                <h2>Related Herbal Remedies</h2>
            </div>
            <a class="muted-link" href="<?= BASE_URL ?>/shop.php">View all &rarr;</a>
        </div>
        <div class="products-grid">
            <?php foreach ($related as $rp): ?>
                <?php render_product_card($rp, true, '/product.php?id=' . $id); ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
