<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

echo json_encode([
    'loggedIn' => !empty($_SESSION['user_id']),
    'username' => $_SESSION['username'] ?? null,
]);
