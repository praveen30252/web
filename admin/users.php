<?php
require_once '../includes/auth.php';
admin_protect();

require_once '../includes/db.php';
$conn = db_connect();

// Fetch all users from MySQL
$all_users = $conn->query("SELECT * FROM users ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);

// Orders from MySQL
$all_orders = $conn->query("SELECT id, user_id, total_amount FROM orders")->fetch_all(MYSQLI_ASSOC);

// Build user stats
$user_stats = [];
foreach ($all_orders as $o) {
    $uid = $o['user_id'];
    if (!isset($user_stats[$uid])) $user_stats[$uid] = ['count' => 0, 'spend' => 0];
    $user_stats[$uid]['count']++;
    $user_stats[$uid]['spend'] += (float)$o['total_amount'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users – Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<?php include '_nav.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <h1>Users</h1>
        <span><?= count($all_users) ?> registered users</span>
    </div>

    <div class="admin-card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['username'] ?? '') ?></td>
                        <td><?= htmlspecialchars($u['full_name'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                        <td><?= $user_stats[$u['id']]['count'] ?? 0 ?></td>
                        <td>₹<?= number_format($user_stats[$u['id']]['spend'] ?? 0, 2) ?></td>
                        <td><?= date('d M Y', strtotime($u['created_at'] ?? 'now')) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($all_users)): ?>
                    <tr><td colspan="8" style="text-align:center;color:#888;">No users yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
