<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
protect_page();
$user = current_user();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $updates = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'phone'     => trim($_POST['phone'] ?? ''),
            'address'   => trim($_POST['address'] ?? ''),
            'city'      => trim($_POST['city'] ?? ''),
            'state'     => trim($_POST['state'] ?? ''),
            'pincode'   => trim($_POST['pincode'] ?? ''),
        ];

        // Password change
        if (!empty($_POST['new_password'])) {
            if (!password_verify($_POST['current_password'] ?? '', $user['password'])) {
                $error = 'Current password is incorrect.';
            } elseif (strlen($_POST['new_password']) < 8) {
                $error = 'New password must be at least 8 characters.';
            } else {
                $updates['password'] = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            }
        }

        if (!$error) {
            $conn = db_connect();
            $fields = "full_name=?, phone=?, address=?, city=?, state=?, pincode=?";
            $params = [$updates['full_name'], $updates['phone'], $updates['address'], $updates['city'], $updates['state'], $updates['pincode']];
            $types = "ssssss";
            if (isset($updates['password'])) {
                $fields .= ", password=?";
                $params[] = $updates['password'];
                $types .= "s";
            }
            $params[] = $user['id'];
            $types .= "i";
            $stmt = $conn->prepare("UPDATE users SET $fields WHERE id=?");
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $user = current_user();
            $success = 'Profile updated successfully.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile – AyurWellness</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
    <link rel="stylesheet" href="../assets/css/responsive.css">
    <style>
        .profile-page { max-width: 700px; margin: 2rem auto; padding: 0 1rem; }
        .profile-card { background: #fff; border-radius: 16px; padding: 2rem; box-shadow: var(--shadow); }
        .profile-avatar { width: 80px; height: 80px; border-radius: 50%; background: var(--gradient); display: flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 1rem; }
        .profile-section { margin-bottom: 2rem; }
        .profile-section h3 { margin-bottom: 1rem; padding-bottom: .5rem; border-bottom: 2px solid var(--light-green); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .alert-success { background: #e8f5e9; color: #2e7d32; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-error { background: #ffebee; color: #c62828; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        @media(max-width:600px){ .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<main>
    <div class="profile-page">
        <div class="profile-card">
            <div class="profile-avatar">👤</div>
            <h2><?= htmlspecialchars($user['username'] ?? '') ?></h2>
            <p class="text-muted"><?= htmlspecialchars($user['email'] ?? '') ?></p>

            <?php if ($success): ?><div class="alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

            <form method="POST" action="profile.php">
                <?= csrf_field() ?>

                <div class="profile-section">
                    <h3>Personal Information</h3>
                    <div class="form-row">
                        <div class="input-group">
                            <input type="text" id="full_name" name="full_name" placeholder=" "
                                   value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
                            <label for="full_name">Full Name</label>
                        </div>
                        <div class="input-group">
                            <input type="tel" id="phone" name="phone" placeholder=" "
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            <label for="phone">Phone</label>
                        </div>
                    </div>
                </div>

                <div class="profile-section">
                    <h3>Default Address</h3>
                    <div class="input-group">
                        <input type="text" id="address" name="address" placeholder=" "
                               value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                        <label for="address">Address</label>
                    </div>
                    <div class="form-row">
                        <div class="input-group">
                            <input type="text" id="city" name="city" placeholder=" "
                                   value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                            <label for="city">City</label>
                        </div>
                        <div class="input-group">
                            <input type="text" id="state" name="state" placeholder=" "
                                   value="<?= htmlspecialchars($user['state'] ?? '') ?>">
                            <label for="state">State</label>
                        </div>
                        <div class="input-group">
                            <input type="text" id="pincode" name="pincode" placeholder=" "
                                   value="<?= htmlspecialchars($user['pincode'] ?? '') ?>">
                            <label for="pincode">Pincode</label>
                        </div>
                    </div>
                </div>

                <div class="profile-section">
                    <h3>Change Password</h3>
                    <div class="input-group">
                        <input type="password" id="current_password" name="current_password" placeholder=" " autocomplete="current-password">
                        <label for="current_password">Current Password</label>
                    </div>
                    <div class="input-group">
                        <input type="password" id="new_password" name="new_password" placeholder=" " autocomplete="new-password">
                        <label for="new_password">New Password (leave blank to keep)</label>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
<script src="../assets/js/main.js"></script>
</body>
</html>
