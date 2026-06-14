<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['cart' => 0, 'wishlist' => 0]);
    exit();
}

$uid  = (int)$_SESSION['user_id'];
$conn = db_connect();

$cart  = $conn->query("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id = $uid")->fetch_row()[0];
$wish  = $conn->query("SELECT COUNT(*) FROM wishlist WHERE user_id = $uid")->fetch_row()[0];

echo json_encode(['cart' => (int)$cart, 'wishlist' => (int)$wish]);
