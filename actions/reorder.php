<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data     = json_decode(file_get_contents('php://input'), true) ?? [];
$order_id = (int)($data['order_id'] ?? 0);
$uid      = (int)$_SESSION['user_id'];

$conn = db_connect();
$stmt = $conn->prepare("SELECT items FROM orders WHERE id = ? AND user_id = ? LIMIT 1");
$stmt->bind_param("ii", $order_id, $uid);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    http_response_code(403);
    echo json_encode(['error' => 'Order not found.']);
    exit();
}

$items = json_decode($order['items'], true) ?: [];
foreach ($items as $item) {
    $pid = (int)$item['product_id'];
    $qty = (int)($item['quantity'] ?? 1);
    $stmt = $conn->prepare(
        "INSERT INTO cart (user_id, product_id, quantity)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
    );
    $stmt->bind_param("iii", $uid, $pid, $qty);
    $stmt->execute();
}

echo json_encode(['success' => true, 'message' => 'Items added to cart.']);
