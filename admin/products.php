<?php
require_once '../includes/auth.php';
admin_protect();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        ProductManager::delete((int)$_POST['delete_id']);
        header('Location: products.php?deleted=1');
        exit();
    }
}

$products = ProductManager::all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products – Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
<?php include '_nav.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <h1>Products</h1>
        <a href="add-product.php" class="btn-primary">+ Add Product</a>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert-success">Product deleted.</div>
    <?php endif; ?>
    <?php if (isset($_GET['saved'])): ?>
    <div class="alert-success">Product saved.</div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td>
                            <img src="../assets/images/<?= htmlspecialchars($p['image'] ?? '') ?>"
                                 alt="" style="width:50px;height:50px;object-fit:cover;border-radius:6px;"
                                 onerror="this.src='../assets/images/product-placeholder.svg'">
                        </td>
                        <td><?= htmlspecialchars($p['title'] ?? $p['name']) ?></td>
                        <td><?= htmlspecialchars($p['category'] ?? '') ?></td>
                        <td>₹<?= number_format($p['price'], 2) ?></td>
                        <td>
                            <span class="<?= ($p['stock'] ?? 0) < 10 ? 'text-warn' : '' ?>">
                                <?= (int)($p['stock'] ?? 0) ?>
                            </span>
                        </td>
                        <td><?= number_format($p['rating'] ?? 0, 1) ?> ★</td>
                        <td class="action-btns">
                            <a href="edit-product.php?id=<?= $p['id'] ?>" class="btn-sm">Edit</a>
                            <form method="POST" action="products.php" style="display:inline"
                                  onsubmit="return confirm('Delete this product?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
