<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
header('Content-Type: application/json');

// Rate limiting
if (!check_rate_limit('login', 5, 900)) {
    http_response_code(429);
    echo json_encode(['error' => 'Too many attempts. Try again in 15 minutes.']);
    exit();
}

$data     = json_decode(file_get_contents('php://input'), true) ?? [];
$email    = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email and password are required.']);
    exit();
}

$conn = db_connect();
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($id, $username, $hashed);
$found = $stmt->fetch();
$stmt->close();

if ($found && password_verify($password, $hashed)) {
    session_regenerate_id(true);
    $_SESSION['user_id']  = $id;
    $_SESSION['username'] = $username;
    $_SESSION['rl']       = [];
    echo json_encode(['success' => true, 'message' => 'Login successful.']);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid email or password.']);
}
