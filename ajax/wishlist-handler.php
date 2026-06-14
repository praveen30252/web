<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data       = json_decode(file_get_contents('php://input'), true) ?? [];
$action     = $data['action'] ?? '';
$product_id = (int)($data['product_id'] ?? 0);
$uid        = (int)$_SESSION['user_id'];

if (!$product_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product.']);
    exit();
}

$conn = db_connect();

if ($action === 'add') {
    $stmt = $conn->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $uid, $product_id);
    $stmt->execute();
    $count = $conn->query("SELECT COUNT(*) FROM wishlist WHERE user_id = $uid")->fetch_row()[0];
    echo json_encode(['success' => true, 'message' => 'Added to wishlist.', 'count' => (int)$count]);

} elseif ($action === 'remove') {
    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $uid, $product_id);
    $stmt->execute();
    $count = $conn->query("SELECT COUNT(*) FROM wishlist WHERE user_id = $uid")->fetch_row()[0];
    echo json_encode(['success' => true, 'message' => 'Removed from wishlist.', 'count' => (int)$count]);

} elseif ($action === 'toggle') {
    $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ? LIMIT 1");
    $stmt->bind_param("ii", $uid, $product_id);
    $stmt->execute();
    $exists = $stmt->get_result()->fetch_assoc();

    if ($exists) {
        $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $uid, $product_id);
        $stmt->execute();
        $added = false;
    } else {
        $stmt = $conn->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $uid, $product_id);
        $stmt->execute();
        $added = true;
    }
    $count = $conn->query("SELECT COUNT(*) FROM wishlist WHERE user_id = $uid")->fetch_row()[0];
    echo json_encode(['success' => true, 'added' => $added, 'count' => (int)$count]);

} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid action.']);
}
