<?php
require_once __DIR__ . '/functions.php';
$storeName = store_name();
$pageTitle = $pageTitle ?? $storeName;
$fullWidthPage = $fullWidthPage ?? false;
$navCats = nav_categories();
$user = current_user();
$cartCount = cart_count();
$supportEmail = setting('support_email', 'care@loganherbals.com');
$freeThresh = (float)setting('free_shipping_threshold', '999');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e($storeName) ?></title>
<meta name="description" content="Shop certified organic herbs, cold-pressed herbal oils, traditional churanams, legiyams, and natural wellness formulations at <?= e($storeName) ?>.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="announcement-stack">
    <div class="announce-bar announce-blue">Welcome to <?= e($storeName) ?> &mdash; Pure Botanicals, Cold-Pressed Oils &amp; Certified Organic Herbs</div>
    <div class="announce-bar announce-gold">Free Pan-India Shipping on herbal orders above <?= money($freeThresh) ?> &middot; Extra savings with <span class="code-pill">HERB10</span></div>
    <div class="announce-bar announce-navy">100% Chemical-Free &amp; Small-Batch Fresh &middot; Cash on Delivery Available Across India</div>
</div>

<header class="site-header" id="siteHeader">
    <div class="header-inner">
        <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false" data-menu-toggle>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
        </button>

        <a class="brand" href="<?= BASE_URL ?>/">
            <span class="brand-crest" aria-hidden="true">
                <svg viewBox="0 0 36 36" fill="none">
                    <rect x="2" y="2" width="32" height="32" rx="9" fill="#0e2245" stroke="#d8a94e" stroke-width="2"/>
                    <path d="M12 25C12 16 18 10 26 10c0 9-6 15-14 15z" fill="#f0cd7e" fill-opacity="0.22" stroke="#f0cd7e" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M12 25c3-4 6-7 10-10" stroke="#f0cd7e" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="brand-text">
                <span class="brand-name">LOGAN <span>HERBALS</span></span>
                <span class="brand-sub">ORGANIC APOTHECARY</span>
            </span>
        </a>

        <nav class="nav" id="primaryNav" aria-label="Main navigation">
            <a href="<?= BASE_URL ?>/">Home</a>
            <a href="<?= BASE_URL ?>/#our-story">Our Story</a>
            <a href="<?= BASE_URL ?>/shop.php">All Herbs</a>
            <div class="nav-dropdown" data-dropdown>
                <button type="button" class="nav-drop-btn" aria-expanded="false">
                    Categories
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 4.5l3 3 3-3"/></svg>
                </button>
                <div class="nav-drop-menu">
                    <?php foreach ($navCats as $c): ?>
                        <a href="<?= BASE_URL ?>/shop.php?category=<?= urlencode($c['name']) ?>"><?= e($c['name']) ?></a>
                    <?php endforeach; ?>
                    <a class="drop-all" href="<?= BASE_URL ?>/shop.php">Browse all herbal categories &rarr;</a>
                </div>
            </div>
            <div class="nav-dropdown" data-dropdown>
                <button type="button" class="nav-drop-btn" aria-expanded="false">
                    Formulations
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 4.5l3 3 3-3"/></svg>
                </button>
                <div class="nav-drop-menu">
                    <a href="<?= BASE_URL ?>/shop.php?organic=1">Certified Organic Picks</a>
                    <a href="<?= BASE_URL ?>/shop.php?sort=newest">Fresh Harvest Arrivals</a>
                    <a href="<?= BASE_URL ?>/shop.php?sort=price_asc">Value Herbal Remedies</a>
                    <a href="<?= BASE_URL ?>/shop.php?in_stock=1">Ready to Dispatch</a>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/#faqs">FAQs</a>
            <a href="<?= BASE_URL ?>/account/orders.php">Track Order</a>
            <?php if ($user): ?>
                <a class="mobile-only" href="<?= BASE_URL ?>/auth/logout.php">Logout (<?= e($user['name']) ?>)</a>
            <?php else: ?>
                <a class="mobile-only" href="<?= BASE_URL ?>/auth/login.php">Sign In / Register</a>
            <?php endif; ?>
        </nav>

        <div class="header-actions">
            <button type="button" class="icon-btn" aria-label="Search herbal catalogue" data-search-toggle aria-expanded="false">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            </button>

            <?php if ($user): ?>
                <div class="nav-dropdown account-dropdown" data-dropdown>
                    <button type="button" class="icon-btn" aria-label="Account menu" aria-expanded="false" title="<?= e($user['name']) ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </button>
                    <div class="nav-drop-menu nav-drop-right">
                        <div class="drop-user">Signed in as <strong><?= e($user['name']) ?></strong></div>
                        <a href="<?= BASE_URL ?>/account/orders.php">My Orders</a>
                        <a href="<?= BASE_URL ?>/auth/logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a class="icon-btn" href="<?= BASE_URL ?>/auth/login.php" aria-label="Sign in" title="Sign in">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </a>
            <?php endif; ?>

            <a class="icon-btn cart-btn" href="<?= BASE_URL ?>/cart.php" aria-label="Shopping cart">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
                <span class="cart-badge"><?= $cartCount ?></span>
            </a>
        </div>
    </div>

    <div class="search-drawer" id="searchDrawer" hidden>
        <form class="search-drawer-form container" method="get" action="<?= BASE_URL ?>/shop.php">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input type="search" name="q" placeholder="Search ashwagandha, triphala, thailam, tulsi tea, neem..." aria-label="Search herbal products">
            <button type="submit" class="btn gold btn-sm">Search</button>
            <button type="button" class="search-close" aria-label="Close search" data-search-close>&times;</button>
        </form>
    </div>
</header>

<main class="<?= $fullWidthPage ? 'page-main' : 'container page-main' ?>">
<div class="<?= $fullWidthPage ? 'container flash-wrap' : 'flash-wrap' ?>">
<?php if ($m = flash('success')): ?><div class="notice success"><?= e($m) ?></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="notice error"><?= e($m) ?></div><?php endif; ?>
</div>
