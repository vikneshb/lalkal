<?php
$curPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<div class="admin-topbar">
    <div>
        <span class="section-kicker">Herbal &amp; Organic Operations</span>
        <h1><?= e($pageTitle ?? 'Admin Portal') ?></h1>
    </div>
    <div class="admin-user-pill">
        Signed in: <strong><?= e($_SESSION['admin']['email'] ?? 'Admin') ?></strong>
    </div>
</div>
<nav class="admin-nav" aria-label="Admin navigation">
    <a class="btn <?= $curPage === 'index.php' ? 'gold' : 'btn-outline-dark' ?>" href="<?= BASE_URL ?>/admin/index.php">Overview</a>
    <a class="btn <?= $curPage === 'products.php' ? 'gold' : 'btn-outline-dark' ?>" href="<?= BASE_URL ?>/admin/products.php">Herbal Products</a>
    <a class="btn <?= $curPage === 'categories.php' ? 'gold' : 'btn-outline-dark' ?>" href="<?= BASE_URL ?>/admin/categories.php">Categories</a>
    <a class="btn <?= $curPage === 'orders.php' ? 'gold' : 'btn-outline-dark' ?>" href="<?= BASE_URL ?>/admin/orders.php">Orders</a>
    <a class="btn <?= $curPage === 'settings.php' ? 'gold' : 'btn-outline-dark' ?>" href="<?= BASE_URL ?>/admin/settings.php">Store Settings</a>
    <a class="btn btn-outline-dark" href="<?= BASE_URL ?>/" target="_blank" rel="noopener">View Storefront &nearr;</a>
    <a class="btn btn-danger" href="<?= BASE_URL ?>/admin/logout.php">Logout</a>
</nav>
