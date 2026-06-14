<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
admin_protect();

$conn = db_connect();

$all_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$all_users  = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_row()[0];
$prod_stats = ProductManager::stats();

$total_revenue = array_sum(array_column($all_orders, 'total_amount'));
$pending_count = count(array_filter($all_orders, fn($o) => $o['status'] === 'pending'));
$recent_orders = array_slice($all_orders, 0, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<?php include '_nav.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <h1>Dashboard</h1>
        <span>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?></span>
    </div>

    <!-- Stats cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🛍️</div>
            <div>
                <h3><?= $prod_stats['total'] ?></h3>
                <p>Total Products</p>
                <?php if ($prod_stats['low_stock']): ?>
                <span class="badge-warn"><?= $prod_stats['low_stock'] ?> low stock</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div>
                <h3><?= $all_users ?></h3>
                <p>Registered Users</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div>
                <h3><?= count($all_orders) ?></h3>
                <p>Total Orders</p>
                <?php if ($pending_count): ?>
                <span class="badge-warn"><?= $pending_count ?> pending</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon">💰</div>
            <div>
                <h3>₹<?= number_format($total_revenue, 0) ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>

    <!-- Recent orders -->
    <div class="admin-card">
        <div class="card-header">
            <h2>Recent Orders</h2>
            <a href="orders.php" class="btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $o): ?>
                    <tr>
                        <td><?= htmlspecialchars($o['order_number'] ?? '#'.$o['id']) ?></td>
                        <td><?= htmlspecialchars($o['fullname'] ?? '') ?></td>
                        <td>₹<?= number_format($o['total_amount'], 2) ?></td>
                        <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                        <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                        <td><a href="orders.php?id=<?= $o['id'] ?>" class="btn-sm">View</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_orders)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#888;">No orders yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
