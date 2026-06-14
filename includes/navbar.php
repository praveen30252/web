<?php
if (!function_exists('db_connect')) require_once __DIR__ . '/db.php';
// Determine base path relative to current file location
$base = str_repeat('../', substr_count(str_replace($_SERVER['DOCUMENT_ROOT'], '', $_SERVER['SCRIPT_FILENAME']), '/') - 1);
if (empty($base)) $base = './';

$user = is_logged_in() ? current_user() : null;

// Cart & wishlist counts from MySQL
$cart_count = 0;
$wish_count = 0;
if (is_logged_in() && isset($_SESSION['user_id'])) {
    $uid  = (int)$_SESSION['user_id'];
    $conn = db_connect();
    $cart_count = (int)$conn->query("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id=$uid")->fetch_row()[0];
    $wish_count = (int)$conn->query("SELECT COUNT(*) FROM wishlist WHERE user_id=$uid")->fetch_row()[0];
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="sticky-nav">
    <nav class="navbar">
        <div class="logo">
            <a href="<?= $base ?>pages/home.php">🌿 AyurWellness</a>
        </div>
        <ul class="nav-links" id="nav-links">
            <li><a href="<?= $base ?>pages/home.php" <?= $current_page === 'home.php' ? 'class="active"' : '' ?>>Home</a></li>
            <li><a href="<?= $base ?>pages/category.php" <?= $current_page === 'category.php' ? 'class="active"' : '' ?>>Products</a></li>
            <li><a href="<?= $base ?>pages/cart.php" class="badge-link <?= $current_page === 'cart.php' ? 'active' : '' ?>">
                🛒 Cart <?php if ($cart_count > 0): ?><span class="badge" id="cart-badge"><?= $cart_count ?></span><?php endif; ?>
            </a></li>
            <?php if (is_logged_in()): ?>
            <li><a href="<?= $base ?>pages/wishlist.php" class="badge-link <?= $current_page === 'wishlist.php' ? 'active' : '' ?>">
                ♥ Wishlist <?php if ($wish_count > 0): ?><span class="badge wish-badge" id="wish-badge"><?= $wish_count ?></span><?php endif; ?>
            </a></li>
            <li><a href="<?= $base ?>pages/orders.php" <?= $current_page === 'orders.php' ? 'class="active"' : '' ?>>Orders</a></li>
            <li class="dropdown">
                <a href="#" class="dropdown-toggle">👤 <?= htmlspecialchars($user['username'] ?? 'Account') ?> ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="<?= $base ?>pages/profile.php">My Profile</a></li>
                    <li><a href="<?= $base ?>actions/logout.php">Logout</a></li>
                </ul>
            </li>
            <?php else: ?>
            <li><a href="<?= $base ?>pages/login.php" class="btn-nav <?= $current_page === 'login.php' ? 'active' : '' ?>">Login</a></li>
            <li><a href="<?= $base ?>pages/signup.php" class="btn-nav btn-signup <?= $current_page === 'signup.php' ? 'active' : '' ?>">Sign Up</a></li>
            <?php endif; ?>
        </ul>
        <div class="nav-right">
            <a href="<?= $base ?>pages/search.php" class="search-icon" title="Search">🔍</a>
            <button class="mobile-menu-icon" id="mobileMenuBtn" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>
</header>
