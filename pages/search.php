<?php
require_once '../includes/auth.php';

$q = trim($_GET['q'] ?? '');
$results = $q ? ProductManager::search($q) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/products.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <section class="search-section">
        <div class="search-box-wrap">
            <form method="GET" action="search.php" class="search-form-big">
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
                       placeholder="Search for products..." class="search-input-big" autofocus>
                <button type="submit" class="btn-primary">Search</button>
            </form>
        </div>

        <?php if ($q): ?>
        <div class="products-header">
            <h2>Results for "<?= htmlspecialchars($q) ?>"</h2>
            <span class="product-count"><?= count($results) ?> found</span>
        </div>
        <?php endif; ?>

        <div class="product-grid">
            <?php if ($q && empty($results)): ?>
            <p class="empty-state">No products found for "<?= htmlspecialchars($q) ?>". Try a different keyword.</p>
            <?php elseif (!$q): ?>
            <p class="empty-state">Enter a search term above to find products.</p>
            <?php else: foreach ($results as $p): ?>
            <div class="product-card">
                <a href="product.php?id=<?= $p['id'] ?>">
                    <img src="../assets/images/<?= htmlspecialchars($p['image'] ?? '') ?>"
                         alt="<?= htmlspecialchars($p['title'] ?? $p['name']) ?>"
                         class="product-image"
                         data-error-handled="false"
                         onerror="if(!this.dataset.errorHandled){this.dataset.errorHandled='true';this.src='../assets/images/product-placeholder.svg';}">
                </a>
                <div class="product-info">
                    <span class="product-category"><?= htmlspecialchars($p['category'] ?? '') ?></span>
                    <h3><a href="product.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title'] ?? $p['name']) ?></a></h3>
                    <div class="product-price">₹<?= number_format($p['price'], 2) ?></div>
                    <button class="btn-primary btn-add-cart" data-id="<?= $p['id'] ?>">Add to Cart</button>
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
