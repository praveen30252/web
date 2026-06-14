<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$uid  = (int)$_SESSION['user_id'];
$conn = db_connect();

$stmt = $conn->prepare(
    "SELECT c.id as cart_id, c.product_id, c.quantity,
            p.title, p.name, p.image, p.price, p.stock
     FROM cart c
     JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?"
);
$stmt->bind_param("i", $uid);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$result = array_map(fn($r) => [
    'cart_id'    => $r['cart_id'],
    'product_id' => $r['product_id'],
    'name'       => $r['title'] ?: $r['name'],
    'image'      => $r['image'] ?? '',
    'price'      => (float)$r['price'],
    'quantity'   => (int)$r['quantity'],
    'stock'      => (int)$r['stock'],
], $rows);

echo json_encode($result);
