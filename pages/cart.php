<?php
require_once '../includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/cart.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <section class="cart-section">
        <h2>Shopping Cart</h2>
        <?php if (!is_logged_in()): ?>
        <div class="empty-state login-prompt">
            <p>Please <a href="login.php">login</a> to view your cart.</p>
        </div>
        <?php else: ?>
        <div class="cart-container">
            <div class="cart-items" id="cart-items">
                <div class="loading">Loading cart...</div>
            </div>
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal-price">₹0.00</span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="free-shipping">FREE</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="total-price">₹0.00</span>
                </div>
                <a href="checkout.php" class="btn-primary btn-block" id="checkout-btn">Proceed to Checkout</a>
                <a href="category.php" class="btn-outline btn-block">Continue Shopping</a>
            </div>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/cart.js"></script>
</body>
</html>
