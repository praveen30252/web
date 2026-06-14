<?php
require_once '../includes/auth.php';
admin_protect();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $title    = trim($_POST['title'] ?? '');
        $desc     = trim($_POST['description'] ?? '');
        $price    = (float)($_POST['price'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $stock    = (int)($_POST['stock'] ?? 0);
        $rating   = min(5, max(0, (float)($_POST['rating'] ?? 0)));

        if (!$title || !$desc || $price <= 0 || !$category) {
            $error = 'Please fill in all required fields.';
        } else {
            $image_filename = '';

            // Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $allowed_types = ['image/jpeg','image/png','image/webp','image/gif'];
                $ftype = mime_content_type($_FILES['image']['tmp_name']);

                if (!in_array($ftype, $allowed_types)) {
                    $error = 'Invalid image type. Use JPG, PNG, WEBP, or GIF.';
                } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                    $error = 'Image size must be under 2MB.';
                } else {
                    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $image_filename = 'product_' . uniqid() . '.' . $ext;
                    $upload_path = __DIR__ . '/../assets/images/' . $image_filename;
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $error = 'Failed to upload image.';
                    }
                }
            }

            if (!$error) {
                $id = ProductManager::create([
                    'title'       => $title,
                    'name'        => $title,
                    'description' => $desc,
                    'price'       => $price,
                    'category'    => $category,
                    'stock'       => $stock,
                    'rating'      => $rating,
                    'image'       => $image_filename,
                ]);
                if ($id) {
                    header('Location: products.php?saved=1');
                    exit();
                }
                $error = 'Failed to save product.';
            }
        }
    }
}

$categories = ['Skin Care','Hair Care','Herbal Drinks','Organic Supplements','Herbal Oils','Natural Soaps'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product – Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .product-form { padding: 2rem; }
        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #f0f2f5;
        }
        .form-section:last-of-type { border-bottom: none; }
        .form-section-title {
            font-size: .7rem;
            font-weight: 700;
            color: #4caf50;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 1.25rem 0;
        }
        .field { margin-bottom: 1.25rem; }
        .field label {
            display: block;
            font-size: .85rem;
            font-weight: 600;
            color: #444;
            margin-bottom: .4rem;
        }
        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: .7rem 1rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: .92rem;
            background: #fff;
            box-sizing: border-box;
            color: #222;
            transition: border-color .2s;
        }
        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline: none;
            border-color: #4caf50;
            box-shadow: 0 0 0 3px rgba(76,175,80,.08);
        }
        .field textarea { resize: vertical; min-height: 100px; }
        .field small { display: block; margin-top: .35rem; font-size: .78rem; color: #999; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem; }
        /* File upload */
        .file-upload-area {
            border: 2px dashed #d0d0d0;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #fafafa;
            position: relative;
        }
        .file-upload-area:hover { border-color: #4caf50; background: #f0fdf4; }
        .file-upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .file-upload-area .upload-icon { font-size: 2rem; margin-bottom: .5rem; }
        .file-upload-area p { font-size: .88rem; color: #666; margin: 0; }
        .file-upload-area span { font-size: .78rem; color: #999; }
        #file-name { font-size: .82rem; color: #4caf50; margin-top: .5rem; display: none; }
        /* Actions */
        .form-actions { display: flex; gap: 1rem; padding-top: .5rem; }
        .btn-primary {
            background: #4caf50;
            color: #fff;
            border: none;
            padding: .75rem 2.5rem;
            border-radius: 50px;
            font-size: .95rem;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background .2s;
        }
        .btn-primary:hover { background: #388e3c; }
        .btn-outline {
            background: #fff;
            color: #666;
            border: 1.5px solid #ddd;
            padding: .75rem 2rem;
            border-radius: 50px;
            font-size: .95rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
        }
        .btn-outline:hover { border-color: #aaa; color: #333; }
        @media(max-width:640px){
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="admin-body">
<?php include '_nav.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <h1>Add Product</h1>
        <a href="products.php" class="btn-sm">← Back</a>
    </div>

    <?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="admin-card">
        <form method="POST" action="add-product.php" enctype="multipart/form-data" class="product-form">
            <?= csrf_field() ?>

            <!-- Basic Info -->
            <div class="form-section">
                <p class="form-section-title">Basic Info</p>
                <div class="grid-2">
                    <div class="field">
                        <label for="title">Product Title <span style="color:#e53935">*</span></label>
                        <input type="text" id="title" name="title" required placeholder="e.g. Aloe Vera Gel"
                               value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label for="category">Category <span style="color:#e53935">*</span></label>
                        <select id="category" name="category" required>
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c ?>" <?= ($_POST['category'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label for="description">Description <span style="color:#e53935">*</span></label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="Describe the product benefits and ingredients..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Pricing & Inventory -->
            <div class="form-section">
                <p class="form-section-title">Pricing & Inventory</p>
                <div class="grid-3">
                    <div class="field">
                        <label for="price">Price (₹) <span style="color:#e53935">*</span></label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required
                               placeholder="0.00" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label for="stock">Stock <span style="color:#e53935">*</span></label>
                        <input type="number" id="stock" name="stock" min="0" required
                               placeholder="0" value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label for="rating">Rating (0–5)</label>
                        <input type="number" id="rating" name="rating" step="0.1" min="0" max="5"
                               placeholder="4.0" value="<?= htmlspecialchars($_POST['rating'] ?? '4.0') ?>">
                    </div>
                </div>
            </div>

            <!-- Image Upload -->
            <div class="form-section">
                <p class="form-section-title">Product Image</p>
                <div class="field">
                    <div class="file-upload-area" id="upload-area">
                        <input type="file" name="image" id="image-input"
                               accept="image/jpeg,image/png,image/webp,image/gif"
                               onchange="showFileName(this)">
                        <div class="upload-icon">🖼️</div>
                        <p>Click to upload or drag & drop</p>
                        <span>JPG, PNG, WEBP, GIF — Max 2MB</span>
                        <div id="file-name"></div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Add Product</button>
                <a href="products.php" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>

    <script>
    function showFileName(input) {
        const label = document.getElementById('file-name');
        if (input.files && input.files[0]) {
            label.textContent = '✅ ' + input.files[0].name;
            label.style.display = 'block';
        }
    }
    </script>
</main>
</body>
</html>
