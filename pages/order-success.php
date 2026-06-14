<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
protect_page();

$order_id = (int)($_GET['order_id'] ?? 0);
$order    = null;

if ($order_id) {
    $conn = db_connect();
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1");
    $uid  = (int)$_SESSION['user_id'];
    $stmt->bind_param("ii", $order_id, $uid);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
}

if (!$order) {
    header('Location: orders.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <style>
        .success-page { max-width: 600px; margin: 4rem auto; text-align: center; padding: 2rem; }
        .success-icon { font-size: 5rem; margin-bottom: 1rem; animation: pop .4s ease; }
        @keyframes pop { from { transform: scale(0); } to { transform: scale(1); } }
        .success-page h2 { color: var(--dark-green); margin-bottom: .5rem; }
        .order-id-box { background: var(--light-bg); border-radius: 12px; padding: 1rem 2rem; margin: 1.5rem auto; display: inline-block; }
        .order-id-box strong { font-size: 1.2rem; color: var(--dark-green); }
        .order-detail-list { text-align: left; background: #fff; border: 1px solid var(--border-color); border-radius: 12px; padding: 1.5rem; margin: 1.5rem 0; }
        .order-detail-list li { padding: .3rem 0; }
        .success-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem; }
    </style>
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <div class="success-page">
        <div class="success-icon">✅</div>
        <h2>Order Placed Successfully!</h2>
        <p>Thank you for your order. We'll start processing it right away.</p>

        <div class="order-id-box">
            Order ID: <strong>#<?= $order['id'] ?></strong>
        </div>

        <ul class="order-detail-list">
            <li>📦 <strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></li>
            <li>💳 <strong>Payment:</strong> <?= htmlspecialchars($order['payment_method']) ?></li>
            <li>💰 <strong>Total:</strong> ₹<?= number_format($order['total_amount'], 2) ?></li>
            <li>📍 <strong>Delivery to:</strong> <?= htmlspecialchars($order['city'] . ', ' . $order['state']) ?></li>
            <li>🕒 <strong>Ordered:</strong> <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></li>
        </ul>

        <div class="success-actions">
            <a href="orders.php" class="btn-primary">View My Orders</a>
            <a href="category.php" class="btn-outline">Continue Shopping</a>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
</body>
</html>
