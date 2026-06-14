<?php
require_once '../includes/auth.php';
protect_page();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/orders.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <section class="orders-section">
        <h2>My Orders</h2>
        <div class="orders-container" id="orders-container">
            <div class="loading">Loading orders...</div>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
<script src="../assets/js/orders.js"></script>
</body>
</html>
