<?php
require_once '../includes/auth.php';

$cat = trim($_GET['cat'] ?? 'all');
$products = ($cat === 'all') ? ProductManager::all() : ProductManager::byCategory($cat);
$categories = ProductManager::categories();

// Sort
$sort = $_GET['sort'] ?? 'default';
if ($sort === 'price_asc') usort($products, fn($a,$b) => $a['price'] <=> $b['price']);
elseif ($sort === 'price_desc') usort($products, fn($a,$b) => $b['price'] <=> $a['price']);
elseif ($sort === 'rating') usort($products, fn($a,$b) => ($b['rating']??0) <=> ($a['rating']??0));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/products.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <section class="products-section">
        <div class="products-header">
            <h2><?= $cat === 'all' ? 'All Products' : htmlspecialchars($cat) ?></h2>
            <span class="product-count"><?= count($products) ?> products</span>
        </div>

        <!-- Filters bar -->
        <div class="filters-bar">
            <div class="category-filters">
                <a href="category.php" class="filter-tag <?= $cat === 'all' ? 'active' : '' ?>">All</a>
                <?php foreach ($categories as $c): ?>
                <a href="category.php?cat=<?= urlencode($c) ?>&sort=<?= $sort ?>"
                   class="filter-tag <?= $cat === $c ? 'active' : '' ?>">
                    <?= htmlspecialchars($c) ?>
                </a>
                <?php endforeach; ?>
            </div>
            <div class="sort-control">
                <select id="sort-select" onchange="location.href='category.php?cat=<?= urlencode($cat) ?>&sort='+this.value">
                    <option value="default" <?= $sort==='default'?'selected':'' ?>>Sort: Default</option>
                    <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High to Low</option>
                    <option value="rating" <?= $sort==='rating'?'selected':'' ?>>Top Rated</option>
                </select>
            </div>
        </div>

        <div class="product-grid" id="product-grid">
            <?php if (empty($products)): ?>
            <p class="empty-state">No products found in this category.</p>
            <?php else: foreach ($products as $p): ?>
            <div class="product-card">
                <a href="product.php?id=<?= $p['id'] ?>" class="product-img-link">
                    <img src="../assets/images/<?= htmlspecialchars($p['image'] ?? '') ?>"
                         alt="<?= htmlspecialchars($p['title'] ?? $p['name']) ?>"
                         class="product-image"
                         data-error-handled="false"
                         onerror="if(!this.dataset.errorHandled){this.dataset.errorHandled='true';this.src='../assets/images/product-placeholder.svg';}">
                    <?php if (($p['stock'] ?? 100) < 10): ?>
                    <span class="badge-low-stock">Low Stock</span>
                    <?php endif; ?>
                </a>
                <div class="product-info">
                    <span class="product-category"><?= htmlspecialchars($p['category'] ?? '') ?></span>
                    <h3><a href="product.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title'] ?? $p['name']) ?></a></h3>
                    <div class="product-rating">
                        <?php $r = round($p['rating'] ?? 0); for ($i=1;$i<=5;$i++) echo $i<=$r ? '★' : '☆'; ?>
                        <span>(<?= number_format($p['rating'] ?? 0, 1) ?>)</span>
                    </div>
                    <div class="product-price">₹<?= number_format($p['price'], 2) ?></div>
                    <div class="product-actions">
                        <button class="btn-primary btn-add-cart" data-id="<?= $p['id'] ?>">Add to Cart</button>
                        <?php if (is_logged_in()): ?>
                        <button class="btn-wish" data-id="<?= $p['id'] ?>" title="Wishlist">♥</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/products.js"></script>
</body>
</html>
