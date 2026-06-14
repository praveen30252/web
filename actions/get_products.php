<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$cat = trim($_GET['cat'] ?? 'all');
$q   = trim($_GET['q'] ?? '');

if ($q) {
    $products = ProductManager::search($q);
} elseif ($cat !== 'all') {
    $products = ProductManager::byCategory($cat);
} else {
    $products = ProductManager::all();
}

echo json_encode(array_values($products));
