<?php
require_once dirname(__DIR__) . '/includes/functions.php';
if (!empty($_SESSION['admin'])) redirect('/admin/index.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $s = db()->prepare('SELECT id, email, password_hash FROM admins WHERE email=? AND is_active=1');
    $s->execute([$email]);
    $a = $s->fetch();
    if ($a && password_verify($pass, $a['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => (int)$a['id'], 'email' => $a['email']];
        redirect('/admin/index.php');
    }
    $err = 'Invalid admin credentials.';
}
$pageTitle = 'Admin Sign In';
require dirname(__DIR__) . '/includes/header.php';
?>
<div class="auth-center">
    <div class="form-card form-stack">
        <span class="section-kicker">Apothecary Management</span>
        <h2><?= e(store_name()) ?> &middot; Admin Portal</h2>
        <p class="muted">Sign in to manage herbal formulations, organic inventory, categories, and customer orders.</p>
        <?php if ($err): ?><div class="notice error"><?= e($err) ?></div><?php endif; ?>
        <form method="post" class="form-stack">
            <?= csrf_field() ?>
            <label>Admin email
                <input class="field" type="email" name="email" placeholder="admin@loganherbals.com" required>
            </label>
            <label>Password
                <input class="field" type="password" name="password" placeholder="Enter admin password" required>
            </label>
            <button class="btn gold">Sign in to Admin &rarr;</button>
        </form>
    </div>
</div>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
