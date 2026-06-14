<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data       = json_decode(file_get_contents('php://input'), true) ?? [];
$product_id = (int)($data['product_id'] ?? 0);
$quantity   = max(1, (int)($data['quantity'] ?? 1));
$uid        = (int)$_SESSION['user_id'];

if (!$product_id || !ProductManager::find($product_id)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product.']);
    exit();
}

$conn = db_connect();

// Upsert cart item
$stmt = $conn->prepare(
    "INSERT INTO cart (user_id, product_id, quantity)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
);
$stmt->bind_param("iii", $uid, $product_id, $quantity);
$stmt->execute();

// Get total count
$stmt = $conn->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$total_count = (int)$stmt->get_result()->fetch_row()[0];

echo json_encode(['success' => true, 'message' => 'Added to cart.', 'count' => $total_count]);
