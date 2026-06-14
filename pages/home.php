<?php
require_once '../includes/auth.php';
$featured = ProductManager::topRated(8);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AyurWellness – Pure Ayurvedic Products</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <!-- Hero -->
    <section class="hero-section">
        <div class="hero-content">
            <span class="hero-badge">100% Natural & Organic</span>
            <h1>Pure Ayurvedic Wellness<br>for a Healthier Life</h1>
            <p>Discover the power of nature with authentic herbal products crafted from ancient Ayurvedic wisdom.</p>
            <div class="hero-btns">
                <a href="category.php" class="btn-primary">Shop Now</a>
                <a href="category.php?cat=Herbal+Drinks" class="btn-outline">Explore Herbs</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="../assets/images/hero-banner.png" alt="Ayurvedic Products" onerror="this.style.display='none'">
        </div>
    </section>

    <!-- Categories -->
    <section class="categories-section">
        <div class="section-header">
            <h2>Shop by Category</h2>
            <a href="category.php" class="view-all">View All →</a>
        </div>
        <div class="category-grid">
            <?php
            $categories = [
                ['name' => 'Skin Care',          'img' => 'cat-skin-care.jpg',      'icon' => '✨'],
                ['name' => 'Hair Care',           'img' => 'cat-hair-care.jpg',      'icon' => '💆'],
                ['name' => 'Herbal Drinks',       'img' => 'cat-herbal-drinks.jpg',  'icon' => '🍵'],
                ['name' => 'Organic Supplements', 'img' => 'cat-supplements.jpg',    'icon' => '💊'],
                ['name' => 'Herbal Oils',         'img' => 'cat-herbal-oils.jpg',    'icon' => '🫙'],
                ['name' => 'Natural Soaps',       'img' => 'cat-natural-soaps.jpg',  'icon' => '🧼'],
            ];
            foreach ($categories as $cat):
            ?>
            <a href="category.php?cat=<?= urlencode($cat['name']) ?>" class="category-card">
                <div class="cat-icon"><?= $cat['icon'] ?></div>
                <img src="../assets/images/<?= $cat['img'] ?>" alt="<?= htmlspecialchars($cat['name']) ?>"
                     onerror="this.style.display='none'">
                <h3><?= htmlspecialchars($cat['name']) ?></h3>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-section">
        <div class="section-header">
            <h2>Featured Products</h2>
            <a href="category.php" class="view-all">View All →</a>
        </div>
        <div class="product-grid">
            <?php foreach ($featured as $p): ?>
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
                        <button class="btn-wish" data-id="<?= $p['id'] ?>" title="Add to Wishlist">♥</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="benefits-section">
        <h2>Why Choose AyurWellness?</h2>
        <div class="benefits-grid">
            <div class="benefit-card">
                <img src="../assets/images/icon-natural.png" alt="" onerror="this.style.display='none'">
                <span class="benefit-icon">🌿</span>
                <h4>100% Natural</h4>
                <p>Pure ingredients, no artificial additives.</p>
            </div>
            <div class="benefit-card">
                <img src="../assets/images/icon-chemical-free.png" alt="" onerror="this.style.display='none'">
                <span class="benefit-icon">🚫</span>
                <h4>Chemical Free</h4>
                <p>Free from harmful chemicals and preservatives.</p>
            </div>
            <div class="benefit-card">
                <img src="../assets/images/icon-organic.png" alt="" onerror="this.style.display='none'">
                <span class="benefit-icon">🌾</span>
                <h4>Organic Sourced</h4>
                <p>From certified organic farms across India.</p>
            </div>
            <div class="benefit-card">
                <img src="../assets/images/icon-trusted.png" alt="" onerror="this.style.display='none'">
                <span class="benefit-icon">🏆</span>
                <h4>Trusted Ayurveda</h4>
                <p>Ancient wisdom, modern quality standards.</p>
            </div>
            <div class="benefit-card">
                <img src="../assets/images/icon-eco-friendly.png" alt="" onerror="this.style.display='none'">
                <span class="benefit-icon">♻️</span>
                <h4>Eco Friendly</h4>
                <p>Sustainable and recyclable packaging.</p>
            </div>
            <div class="benefit-card">
                <img src="../assets/images/icon-safe.png" alt="" onerror="this.style.display='none'">
                <span class="benefit-icon">🛡️</span>
                <h4>Safe Daily Use</h4>
                <p>Gentle formulations for everyday wellness.</p>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/products.js"></script>
</body>
</html>
