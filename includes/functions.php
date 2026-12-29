<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/database.php';

function e(?string $v): string { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function money(float|int|string $v): string { return CURRENCY_SYMBOL . number_format((float)$v, 2); }
function redirect(string $path): never { header('Location: ' . BASE_URL . $path); exit; }

function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}

function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }

function verify_csrf(): void {
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419); exit('Your session expired. Please go back and try again.');
    }
}

function flash(string $key, ?string $value = null): ?string {
    if ($value !== null) { $_SESSION['_flash'][$key] = $value; return null; }
    $v = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $v;
}

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('/auth/login.php'); }
function require_admin(): void {
    if (empty($_SESSION['admin'])) redirect('/admin/login.php');
}

function cart_count(): int {
    return array_sum(array_map('intval', $_SESSION['cart'] ?? []));
}

function setting(string $key, string $default=''): string {
    static $cache = [];
    if (array_key_exists($key, $cache)) return $cache[$key];
    try {
        $s = db()->prepare('SELECT setting_value FROM settings WHERE setting_key=?');
        $s->execute([$key]); return $cache[$key] = (string)($s->fetchColumn() ?: $default);
    } catch (Throwable) { return $default; }
}

function store_name(): string {
    return setting('store_name', APP_NAME);
}

function nav_categories(): array {
    static $cats = null;
    if (is_array($cats)) return $cats;
    try {
        return $cats = db()->query('SELECT id, name, slug FROM categories WHERE is_active=1 ORDER BY sort_order, name LIMIT 12')->fetchAll();
    } catch (Throwable) {
        return $cats = [];
    }
}

function product_image(?string $image, ?string $sku = null, ?string $categorySlug = null): string {
    if ($image) {
        return BASE_URL . '/uploads/products/' . rawurlencode($image);
    }
    $skuMap = [
        'LX-HB-001' => 'herb-oil.svg',
        'LX-HB-002' => 'herb-oil.svg',
        'LX-HB-003' => 'herb-powder.svg',
        'LX-HB-004' => 'herb-powder.svg',
        'LX-HB-005' => 'herb-legiyam.svg',
        'LX-HB-006' => 'herb-legiyam.svg',
        'LX-HB-007' => 'herb-tablets.svg',
        'LX-HB-008' => 'herb-tablets.svg',
        'LX-HB-009' => 'herb-skincare.svg',
        'LX-HB-010' => 'herb-skincare.svg',
        'LX-HB-011' => 'herb-raw.svg',
        'LX-HB-012' => 'herb-raw.svg',
    ];
    if ($sku && isset($skuMap[$sku]) && is_file(dirname(__DIR__) . '/assets/img/' . $skuMap[$sku])) {
        return BASE_URL . '/assets/img/' . $skuMap[$sku];
    }
    $catMap = [
        'herbal-oils' => 'herb-oil.svg',
        'churanam-powders' => 'herb-powder.svg',
        'organic-legiyam' => 'herb-legiyam.svg',
        'herbal-tablets' => 'herb-tablets.svg',
        'personal-skin-care' => 'herb-skincare.svg',
        'raw-herbs' => 'herb-raw.svg',
    ];
    if ($categorySlug && isset($catMap[$categorySlug]) && is_file(dirname(__DIR__) . '/assets/img/' . $catMap[$categorySlug])) {
        return BASE_URL . '/assets/img/' . $catMap[$categorySlug];
    }
    return BASE_URL . '/assets/img/product-placeholder.svg';
}

function category_icon_svg(string $slug): string {
    return match ($slug) {
        'herbal-oils' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 8h8v5l4 5v18a4 4 0 0 1-4 4H20a4 4 0 0 1-4-4V18l4-5V8z"/><path d="M19 8h10"/><path d="M24 23c3 3 4 5.5 4 7.5a4 4 0 0 1-8 0c0-2 1-4.5 4-7.5z"/></svg>',
        'churanam-powders' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 24h24c0 9-5.5 14-12 14s-12-5-12-14z"/><path d="M16 24c2-4 5-6 8-6s6 2 8 6"/><path d="M28 11l6 7"/></svg>',
        'organic-legiyam' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="14" y="14" width="20" height="24" rx="4"/><path d="M16 10h16v4H16z"/><path d="M20 26c2.5-3.5 5.5-3.5 8 0-2.5 3.5-5.5 3.5-8 0z"/></svg>',
        'herbal-tablets' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="14" y="13" width="20" height="26" rx="4"/><path d="M18 9h12v4H18z"/><path d="M24 21v8M20 25h8"/></svg>',
        'personal-skin-care' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="11" y="19" width="26" height="17" rx="7"/><path d="M24 19c0-6 5-9 10-9-1 5-4 9-10 9z"/><path d="M24 19c0-5-4-8-8-8 1 4 3.5 8 8 8z"/></svg>',
        'raw-herbs' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M24 38V14"/><path d="M24 28c-7 0-11-5-11-11 6 0 11 4 11 11z"/><path d="M24 22c7 0 11-5 11-11-6 0-11 4-11 11z"/></svg>',
        default => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 35C13 21 23 11 35 11c0 12-10 24-22 24z"/><path d="M13 35c5-6 11-11 18-16"/></svg>',
    };
}

function render_product_card(array $p, bool $showQuickAdd = true, string $returnTo = ''): void {
    $id = (int)$p['id'];
    $price = (float)$p['price'];
    $compare = isset($p['compare_price']) ? (float)$p['compare_price'] : 0.0;
    $hasSale = $compare > $price;
    $inStock = (int)($p['stock_qty'] ?? 0) > 0;
    $img = product_image($p['image'] ?? null, $p['sku'] ?? null, $p['category_slug'] ?? null);
    $catName = $p['category_name'] ?? '';
    $packSize = trim((string)($p['pack_size'] ?? ''));
    $isOrganic = !empty($p['is_organic']);
    $url = BASE_URL . '/product.php?id=' . $id;
    ?>
    <article class="product-card" data-category="<?= e($p['category_slug'] ?? '') ?>">
        <a class="product-media" href="<?= $url ?>">
            <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>" loading="lazy">
            <?php if ($hasSale): ?>
                <span class="badge-sale">Sale</span>
            <?php elseif (!$inStock): ?>
                <span class="badge-soldout">Sold out</span>
            <?php endif; ?>
            <?php if ($isOrganic): ?>
                <span class="badge-organic">Organic</span>
            <?php endif; ?>
        </a>
        <div class="product-info">
            <?php if ($catName !== '' || $packSize !== ''): ?>
                <div class="product-vendor">
                    <?= e($catName) ?><?= ($catName !== '' && $packSize !== '') ? ' · ' : '' ?><?= e($packSize) ?>
                </div>
            <?php endif; ?>
            <h3 class="product-title"><a href="<?= $url ?>"><?= e($p['name']) ?></a></h3>
            <?php if (!empty($p['botanical_name'])): ?>
                <div class="product-botanical"><?= e($p['botanical_name']) ?></div>
            <?php endif; ?>
            <div class="product-price-row">
                <span class="price"><?= money($price) ?></span>
                <?php if ($hasSale): ?>
                    <span class="old-price"><?= money($compare) ?></span>
                <?php endif; ?>
            </div>
            <?php if ($showQuickAdd): ?>
                <?php if ($inStock): ?>
                    <form method="post" action="<?= BASE_URL ?>/cart.php" class="quick-add-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= $id ?>">
                        <input type="hidden" name="qty" value="1">
                        <?php if ($returnTo !== ''): ?>
                            <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
                        <?php endif; ?>
                        <button type="submit" class="btn btn-card">Add to cart</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-card btn-muted" href="<?= $url ?>">View details</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </article>
    <?php
}
