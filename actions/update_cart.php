<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data     = json_decode(file_get_contents('php://input'), true) ?? [];
$cart_id  = (int)($data['cart_id'] ?? 0);
$quantity = (int)($data['quantity'] ?? 0);
$uid      = (int)$_SESSION['user_id'];

if (!$cart_id || $quantity < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid data.']);
    exit();
}

$conn = db_connect();
$stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
$stmt->bind_param("iii", $quantity, $cart_id, $uid);
$stmt->execute();

echo json_encode(['success' => true]);
