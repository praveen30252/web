<?php
require_once '../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$product = $id ? ProductManager::find($id) : null;

if (!$product) {
    header('Location: category.php');
    exit();
}

$related = array_filter(ProductManager::byCategory($product['category'] ?? ''), fn($p) => $p['id'] !== $product['id']);
$related = array_slice(array_values($related), 0, 4);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['title'] ?? $product['name']) ?> – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/products.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <div class="breadcrumb">
        <a href="home.php">Home</a> &rsaquo;
        <a href="category.php?cat=<?= urlencode($product['category'] ?? '') ?>"><?= htmlspecialchars($product['category'] ?? 'Products') ?></a> &rsaquo;
        <?= htmlspecialchars($product['title'] ?? $product['name']) ?>
    </div>

    <section class="product-detail">
        <div class="product-detail-img">
            <img src="../assets/images/<?= htmlspecialchars($product['image'] ?? '') ?>"
                 alt="<?= htmlspecialchars($product['title'] ?? $product['name']) ?>"
                 data-error-handled="false"
                 onerror="if(!this.dataset.errorHandled){this.dataset.errorHandled='true';this.src='../assets/images/product-placeholder.svg';}">
        </div>
        <div class="product-detail-info">
            <span class="product-category"><?= htmlspecialchars($product['category'] ?? '') ?></span>
            <h1><?= htmlspecialchars($product['title'] ?? $product['name']) ?></h1>

            <div class="product-rating large">
                <?php $r = round($product['rating'] ?? 0); for ($i=1;$i<=5;$i++) echo $i<=$r ? '★' : '☆'; ?>
                <span><?= number_format($product['rating'] ?? 0, 1) ?> / 5</span>
            </div>

            <div class="product-price large">₹<?= number_format($product['price'], 2) ?></div>

            <p class="product-description"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

            <div class="stock-info <?= ($product['stock'] ?? 0) > 0 ? 'in-stock' : 'out-of-stock' ?>">
                <?= ($product['stock'] ?? 0) > 0 ? '✓ In Stock (' . $product['stock'] . ' left)' : '✗ Out of Stock' ?>
            </div>

            <?php if (($product['stock'] ?? 0) > 0): ?>
            <div class="quantity-selector">
                <label>Qty:</label>
                <button type="button" class="qty-btn" id="qty-minus">–</button>
                <input type="number" id="qty-input" value="1" min="1" max="<?= $product['stock'] ?>">
                <button type="button" class="qty-btn" id="qty-plus">+</button>
            </div>

            <div class="product-detail-actions">
                <button class="btn-primary btn-add-cart" data-id="<?= $product['id'] ?>" id="btn-add-cart">
                    🛒 Add to Cart
                </button>
                <button class="btn-secondary btn-buy-now" data-id="<?= $product['id'] ?>" id="btn-buy-now">
                    ⚡ Buy Now
                </button>
                <?php if (is_logged_in()): ?>
                <button class="btn-wish btn-wish-detail" data-id="<?= $product['id'] ?>">♥ Wishlist</button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if (!empty($related)): ?>
    <section class="related-products">
        <h2>Related Products</h2>
        <div class="product-grid">
            <?php foreach ($related as $rp): ?>
            <div class="product-card">
                <a href="product.php?id=<?= $rp['id'] ?>">
                    <img src="../assets/images/<?= htmlspecialchars($rp['image'] ?? '') ?>"
                         alt="<?= htmlspecialchars($rp['title'] ?? $rp['name']) ?>"
                         data-error-handled="false"
                         onerror="if(!this.dataset.errorHandled){this.dataset.errorHandled='true';this.src='../assets/images/product-placeholder.svg';}">
                </a>
                <div class="product-info">
                    <h3><a href="product.php?id=<?= $rp['id'] ?>"><?= htmlspecialchars($rp['title'] ?? $rp['name']) ?></a></h3>
                    <div class="product-price">₹<?= number_format($rp['price'], 2) ?></div>
                    <button class="btn-primary btn-add-cart" data-id="<?= $rp['id'] ?>">Add to Cart</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/products.js"></script>
<script>
// Product detail quantity controls
$(document).ready(function(){
    $('#qty-minus').on('click', function(){
        var v = parseInt($('#qty-input').val());
        if (v > 1) $('#qty-input').val(v - 1);
    });
    $('#qty-plus').on('click', function(){
        var v = parseInt($('#qty-input').val());
        var max = parseInt($('#qty-input').attr('max'));
        if (v < max) $('#qty-input').val(v + 1);
    });
    $('#btn-add-cart').on('click', function(){
        var qty = parseInt($('#qty-input').val());
        addToCart(<?= $product['id'] ?>, qty);
    });
    $('#btn-buy-now').on('click', function(){
        buyNow(<?= $product['id'] ?>);
    });
});
</script>
</body>
</html>
