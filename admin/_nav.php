<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="admin-brand">🌿 AyurWellness<span>Admin</span></div>
    <nav class="admin-nav">
        <a href="dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">📊 Dashboard</a>
        <a href="products.php"  class="<?= $current==='products.php'?'active':'' ?>">🛍️ Products</a>
        <a href="add-product.php" class="<?= strpos($current,'product')!==false && $current!=='products.php'?'active':'' ?>">➕ Add Product</a>
        <a href="orders.php"    class="<?= $current==='orders.php'?'active':'' ?>">📦 Orders</a>
        <a href="users.php"     class="<?= $current==='users.php'?'active':'' ?>">👥 Users</a>
        <hr>
        <a href="../pages/home.php" target="_blank">🌐 View Site</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>
</aside>
