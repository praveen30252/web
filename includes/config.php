<?php
// Application configuration
define('APP_NAME', 'AyurWellness');
define('APP_URL', '');
define('DATA_DIR', __DIR__ . '/../data/');
define('UPLOAD_DIR', __DIR__ . '/../assets/images/products/');

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Session regeneration every 5 minutes for security
if (!isset($_SESSION['last_regen'])) {
    $_SESSION['last_regen'] = time();
} elseif (time() - $_SESSION['last_regen'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regen'] = time();
}

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/json_db.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/product_manager.php';
