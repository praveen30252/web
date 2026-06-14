<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data    = json_decode(file_get_contents('php://input'), true) ?? [];
$cart_id = (int)($data['cart_id'] ?? 0);
$uid     = (int)$_SESSION['user_id'];

$conn = db_connect();
$stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $cart_id, $uid);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(403);
    echo json_encode(['error' => 'Item not found.']);
}
