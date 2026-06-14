<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
auth_middleware();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$uid  = (int)$_SESSION['user_id'];

$required = ['fullname','address','city','state','pincode','mobile','email','payment_method'];
foreach ($required as $f) {
    if (empty($data[$f])) {
        http_response_code(400);
        echo json_encode(['error' => "Field '$f' is required."]);
        exit();
    }
}

$conn = db_connect();

// Get cart items
$stmt = $conn->prepare(
    "SELECT c.product_id, c.quantity, p.title, p.image, p.price
     FROM cart c JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?"
);
$stmt->bind_param("i", $uid);
$stmt->execute();
$cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    http_response_code(400);
    echo json_encode(['error' => 'Your cart is empty.']);
    exit();
}

$total = 0;
$order_items = [];
foreach ($cart_items as $ci) {
    $order_items[] = [
        'product_id'    => $ci['product_id'],
        'product_title' => $ci['title'],
        'product_image' => $ci['image'],
        'price'         => (float)$ci['price'],
        'quantity'      => (int)$ci['quantity'],
    ];
    $total += $ci['price'] * $ci['quantity'];
}

$order_number = 'AW' . strtoupper(substr(uniqid(), -6));
$items_json   = json_encode($order_items);
$now          = date('Y-m-d H:i:s');

$stmt = $conn->prepare(
    "INSERT INTO orders (user_id, order_number, items, total_amount, status, fullname, email, phone, address, city, state, pincode, payment_method, created_at)
     VALUES (?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
$fullname = htmlspecialchars($data['fullname']);
$email    = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
$phone    = htmlspecialchars($data['mobile']);
$address  = htmlspecialchars($data['address']);
$city     = htmlspecialchars($data['city']);
$state    = htmlspecialchars($data['state']);
$pincode  = htmlspecialchars($data['pincode']);
$payment  = htmlspecialchars($data['payment_method']);

$stmt->bind_param("issdsssssssss",
    $uid, $order_number, $items_json, $total,
    $fullname, $email, $phone, $address, $city, $state, $pincode, $payment, $now
);
$result = $stmt->execute();
$order_id = $result ? $conn->insert_id : 0;

if ($order_id) {
    $del = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $del->bind_param("i", $uid);
    $del->execute();

    echo json_encode([
        'success'  => true,
        'order_id' => $order_id,
        'redirect' => "order-success.php?order_id=$order_id",
    ]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to place order.']);
}
