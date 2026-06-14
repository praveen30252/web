<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data       = json_decode(file_get_contents('php://input'), true) ?? [];
$product_id = (int)($data['product_id'] ?? 0);
$uid        = (int)$_SESSION['user_id'];

if (!$product_id || !ProductManager::find($product_id)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product.']);
    exit();
}

$conn = db_connect();

// Clear cart then add just this item
$del = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
$del->bind_param("i", $uid);
$del->execute();

$ins = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
$ins->bind_param("ii", $uid, $product_id);
$ins->execute();

echo json_encode(['success' => true, 'redirect' => '../pages/checkout.php']);
