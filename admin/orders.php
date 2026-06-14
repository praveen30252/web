<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
admin_protect();

$conn = db_connect();

// Handle status change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $oid    = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $valid  = ['pending','processing','shipped','delivered','cancelled'];
    if ($oid && in_array($status, $valid)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $oid);
        $stmt->execute();
    }
    header('Location: orders.php');
    exit();
}

$filter = $_GET['status'] ?? 'all';
if ($filter !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC");
    $stmt->bind_param("s", $filter);
    $stmt->execute();
    $all_orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $all_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
}

// Decode items JSON
foreach ($all_orders as &$o) {
    $o['items'] = json_decode($o['items'] ?? '[]', true) ?: [];
}
unset($o);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders – Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<?php include '_nav.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <h1>Orders</h1>
        <div class="filter-tabs">
            <?php foreach (['all','pending','processing','shipped','delivered','cancelled'] as $s): ?>
            <a href="orders.php?status=<?= $s ?>" class="filter-tab <?= $filter===$s?'active':'' ?>">
                <?= ucfirst($s) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_orders as $o): ?>
                    <tr>
                        <td><?= htmlspecialchars($o['order_number'] ?? '#'.$o['id']) ?></td>
                        <td>
                            <strong><?= htmlspecialchars($o['fullname'] ?? '') ?></strong><br>
                            <small><?= htmlspecialchars($o['email'] ?? '') ?></small><br>
                            <small><?= htmlspecialchars(($o['city'] ?? '').' '.($o['state'] ?? '')) ?></small>
                        </td>
                        <td>
                            <?php foreach (($o['items'] ?? []) as $item): ?>
                            <div class="order-item-mini">
                                <?= htmlspecialchars($item['product_title'] ?? $item['name'] ?? '') ?>
                                × <?= (int)$item['quantity'] ?>
                            </div>
                            <?php endforeach; ?>
                        </td>
                        <td>₹<?= number_format($o['total_amount'], 2) ?></td>
                        <td><?= htmlspecialchars(strtoupper($o['payment_method'] ?? '')) ?></td>
                        <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                        <td>
                            <form method="POST" action="orders.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                <select name="status" class="status-select status-<?= $o['status'] ?>"
                                        onchange="this.form.submit()">
                                    <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($all_orders)): ?>
                    <tr><td colspan="7" style="text-align:center;color:#888;">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
