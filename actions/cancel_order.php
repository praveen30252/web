<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data     = json_decode(file_get_contents('php://input'), true) ?? [];
$order_id = (int)($data['order_id'] ?? 0);
$uid      = (int)$_SESSION['user_id'];

$conn = db_connect();
$stmt = $conn->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ? LIMIT 1");
$stmt->bind_param("ii", $order_id, $uid);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    http_response_code(403);
    echo json_encode(['error' => 'Order not found.']);
    exit();
}

if (!in_array($order['status'], ['pending', 'processing'])) {
    http_response_code(400);
    echo json_encode(['error' => 'This order cannot be cancelled.']);
    exit();
}

$stmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $uid);
$stmt->execute();
echo json_encode(['success' => true, 'message' => 'Order cancelled.']);
