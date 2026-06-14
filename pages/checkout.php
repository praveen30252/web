<?php
require_once '../includes/auth.php';
protect_page();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/checkout.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <section class="checkout-section">
        <h2>Checkout</h2>
        <div class="checkout-container">
            <div class="checkout-form">
                <h3>Shipping Information</h3>
                <form id="checkout-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                    <div class="form-row">
                        <div class="input-group">
                            <input type="text" id="fullname" name="fullname" placeholder=" " required
                                   value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
                            <label for="fullname">Full Name</label>
                        </div>
                        <div class="input-group">
                            <input type="email" id="email" name="email" placeholder=" " required
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                            <label for="email">Email</label>
                        </div>
                    </div>
                    <div class="input-group">
                        <input type="text" id="address" name="address" placeholder=" " required
                               value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                        <label for="address">Address</label>
                    </div>
                    <div class="form-row">
                        <div class="input-group">
                            <input type="text" id="city" name="city" placeholder=" " required
                                   value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                            <label for="city">City</label>
                        </div>
                        <div class="input-group">
                            <input type="text" id="state" name="state" placeholder=" " required
                                   value="<?= htmlspecialchars($user['state'] ?? '') ?>">
                            <label for="state">State</label>
                        </div>
                        <div class="input-group">
                            <input type="text" id="pincode" name="pincode" placeholder=" " required pattern="[0-9]{6}"
                                   value="<?= htmlspecialchars($user['pincode'] ?? '') ?>">
                            <label for="pincode">Pincode</label>
                        </div>
                    </div>
                    <div class="input-group">
                        <input type="tel" id="mobile" name="mobile" placeholder=" " required
                               value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        <label for="mobile">Mobile Number</label>
                    </div>

                    <h3>Payment Method</h3>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <span>💵 Cash on Delivery</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="upi">
                            <span>📱 UPI</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card">
                            <span>💳 Card Payment</span>
                        </label>
                    </div>

                    <div id="checkout-error" class="form-error" hidden></div>
                    <button type="submit" class="btn-primary btn-block" id="place-order-btn">Place Order</button>
                </form>
            </div>

            <div class="order-summary">
                <h3>Order Summary</h3>
                <div id="summary-items"><div class="loading">Loading...</div></div>
                <hr>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="summary-total-price">₹0.00</span>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/checkout.js"></script>
</body>
</html>
