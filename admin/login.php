<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
if (is_admin_logged_in()) { header('Location: dashboard.php'); exit(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!check_rate_limit('admin_login', 5, 900)) {
        $error = 'Too many attempts. Try again in 15 minutes.';
    } else {
        $conn = db_connect();
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ? OR username = ? LIMIT 1");
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id']        = $admin['id'];
            $_SESSION['admin_username']  = $admin['username'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="auth-body" style="background: linear-gradient(135deg, #1a3c2a, #2e7d52);">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">🌿 Admin Panel</div>
            <h2>Admin Login</h2>
            <?php if ($error): ?><div class="form-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" action="login.php">
                <?= csrf_field() ?>
                <div class="input-group">
                    <input type="text" name="login" placeholder=" " required autofocus value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
                    <label>Username or Email</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder=" " required autocomplete="current-password">
                    <label>Password</label>
                </div>
                <button type="submit" class="btn-primary btn-block">Login</button>
            </form>
            <p style="margin-top:1rem;font-size:.85rem;color:#888;text-align:center;">Default: admin / password</p>
        </div>
    </div>
</body>
</html>
