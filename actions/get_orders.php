<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$uid  = (int)$_SESSION['user_id'];
$conn = db_connect();

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$result = array_map(function($o) {
    $items = json_decode($o['items'] ?? '[]', true) ?: [];
    $normalized = array_map(fn($i) => [
        'product_id' => $i['product_id'] ?? 0,
        'name'       => $i['product_title'] ?? $i['name'] ?? 'Product',
        'image'      => $i['product_image'] ?? $i['image'] ?? '',
        'price'      => (float)($i['price'] ?? 0),
        'quantity'   => (int)($i['quantity'] ?? 1),
    ], $items);

    return [
        'order_id'       => $o['id'],
        'order_number'   => $o['order_number'] ?? '#' . $o['id'],
        'total_amount'   => (float)$o['total_amount'],
        'status'         => $o['status'],
        'payment_method' => $o['payment_method'] ?? '',
        'city'           => $o['city'] ?? '',
        'created_at'     => $o['created_at'],
        'items'          => $normalized,
    ];
}, $orders);

echo json_encode($result);
