<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
protect_page();

$uid  = (int)$_SESSION['user_id'];
$conn = db_connect();

$stmt = $conn->prepare(
    "SELECT p.*, w.id as wish_id FROM wishlist w
     JOIN products p ON p.id = w.product_id
     WHERE w.user_id = ? ORDER BY w.created_at DESC"
);
$stmt->bind_param("i", $uid);
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist – AyurWellness</title>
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
            <h2>My Wishlist</h2>
            <span class="product-count"><?= count($products) ?> items</span>
        </div>

        <?php if (empty($products)): ?>
        <div class="empty-state">
            <p>Your wishlist is empty. <a href="category.php">Browse products</a> to add some.</p>
        </div>
        <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $p): ?>
            <div class="product-card" id="wish-card-<?= $p['id'] ?>">
                <a href="product.php?id=<?= $p['id'] ?>">
                    <img src="../assets/images/<?= htmlspecialchars($p['image'] ?? '') ?>"
                         alt="<?= htmlspecialchars($p['title'] ?? $p['name']) ?>"
                         class="product-image"
                         data-error-handled="false"
                         onerror="if(!this.dataset.errorHandled){this.dataset.errorHandled='true';this.src='../assets/images/product-placeholder.svg';}">
                </a>
                <div class="product-info">
                    <h3><a href="product.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['title'] ?? $p['name']) ?></a></h3>
                    <div class="product-price">₹<?= number_format($p['price'], 2) ?></div>
                    <div class="product-actions">
                        <button class="btn-primary btn-add-cart" data-id="<?= $p['id'] ?>">Move to Cart</button>
                        <button class="btn-remove-wish" data-id="<?= $p['id'] ?>" title="Remove">✕</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/products.js"></script>
<script>
$(function(){
    // Remove from wishlist
    $(document).on('click', '.btn-remove-wish', function(){
        var pid = $(this).data('id');
        $.post('../ajax/wishlist-handler.php',
            JSON.stringify({ action: 'remove', product_id: pid }),
            function(r){ if(r.success) $('#wish-card-'+pid).remove(); },
            'json'
        ).fail(function(){ showToast('Failed to remove.', true); });
    });
});
</script>
</body>
</html>
