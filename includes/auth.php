<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/db.php';

// ── User auth ─────────────────────────────────────────────
function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function protect_page(): void {
    if (!is_logged_in()) {
        header('Location: /pages/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit();
    }
}

function auth_middleware(): void {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode(['error' => 'Authentication required.']);
        exit();
    }
}

function current_user(): ?array {
    if (!is_logged_in()) return null;
    $conn = db_connect();
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

// ── Admin auth ────────────────────────────────────────────
function is_admin_logged_in(): bool {
    return !empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_id']);
}

function admin_protect(): void {
    if (!is_admin_logged_in()) {
        header('Location: /admin/login.php');
        exit();
    }
}

function admin_middleware(): void {
    if (!is_admin_logged_in()) {
        http_response_code(403);
        echo json_encode(['error' => 'Admin access required.']);
        exit();
    }
}

// ── CSRF ──────────────────────────────────────────────────
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">';
}

function verify_csrf(string $token): bool {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// ── Rate limiting (session-based) ─────────────────────────
function check_rate_limit(string $key, int $max = 5, int $window = 900): bool {
    $now = time();
    if (!isset($_SESSION['rl'][$key])) {
        $_SESSION['rl'][$key] = ['count' => 0, 'start' => $now];
    }
    $rl = &$_SESSION['rl'][$key];
    if ($now - $rl['start'] > $window) {
        $rl = ['count' => 0, 'start' => $now];
    }
    if ($rl['count'] >= $max) return false;
    $rl['count']++;
    return true;
}
