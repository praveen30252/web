<?php
require_once '../includes/auth.php';
admin_protect();

$id = (int)($_GET['id'] ?? 0);
$product = $id ? ProductManager::find($id) : null;

if (!$product) {
    header('Location: products.php');
    exit();
}

$error = '';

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
            $updates = [
                'title'       => $title,
                'name'        => $title,
                'description' => $desc,
                'price'       => $price,
                'category'    => $category,
                'stock'       => $stock,
                'rating'      => $rating,
            ];

            // Handle new image upload
            if (!empty($_FILES['image']['name'])) {
                $allowed_types = ['image/jpeg','image/png','image/webp','image/gif'];
                $ftype = mime_content_type($_FILES['image']['tmp_name']);

                if (!in_array($ftype, $allowed_types)) {
                    $error = 'Invalid image type.';
                } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                    $error = 'Image size must be under 2MB.';
                } else {
                    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $image_filename = 'product_' . uniqid() . '.' . $ext;
                    $upload_path = __DIR__ . '/../assets/images/' . $image_filename;
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $updates['image'] = $image_filename;
                    } else {
                        $error = 'Failed to upload image.';
                    }
                }
            }

            if (!$error) {
                ProductManager::update($id, $updates);
                $product = ProductManager::find($id);
                header("Location: products.php?saved=1");
                exit();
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
    <title>Edit Product – Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .product-form { padding: 2rem; }
        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .form-section:last-of-type { border-bottom: none; margin-bottom: 0; }
        .form-section-title {
            font-size: .7rem;
            font-weight: 700;
            color: #16a34a;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 0 1.25rem 0;
        }
        .field { margin-bottom: 1.25rem; }
        .field:last-child { margin-bottom: 0; }
        .field label {
            display: block;
            font-size: .84rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: .4rem;
        }
        .field input,
        .field select,
        .field textarea {
            width: 100%;
            padding: .72rem 1rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 9px;
            font-family: inherit;
            font-size: .9rem;
            background: #fff;
            color: #1a1f2e;
            box-sizing: border-box;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22,163,74,.1);
        }
        .field textarea { resize: vertical; min-height: 100px; }
        .field small { display: block; margin-top: .35rem; font-size: .78rem; color: #9ca3af; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.25rem; }

        /* Current image preview */
        .image-preview-box {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 10px;
            border: 1.5px solid #f1f5f9;
            margin-bottom: 1rem;
        }
        .image-preview-box img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .image-preview-box .preview-info p { font-size: .85rem; color: #374151; font-weight: 500; }
        .image-preview-box .preview-info span { font-size: .78rem; color: #9ca3af; }

        /* File upload */
        .file-upload-area {
            border: 2px dashed #e5e7eb;
            border-radius: 10px;
            padding: 1.25rem;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #fafafa;
            position: relative;
        }
        .file-upload-area:hover { border-color: #16a34a; background: #f0fdf4; }
        .file-upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .file-upload-area .upload-icon { font-size: 1.5rem; margin-bottom: .3rem; }
        .file-upload-area p { font-size: .85rem; color: #6b7280; margin: 0; }
        .file-upload-area span { font-size: .76rem; color: #9ca3af; }
        #file-name { font-size: .81rem; color: #16a34a; margin-top: .4rem; display: none; }

        /* Actions */
        .form-actions { display: flex; gap: 1rem; padding-top: .5rem; }
        .btn-primary {
            background: #16a34a; color: #fff; border: none;
            padding: .75rem 2.5rem; border-radius: 50px;
            font-size: .92rem; font-weight: 600; cursor: pointer;
            font-family: inherit; transition: background .2s;
        }
        .btn-primary:hover { background: #15803d; }
        .btn-outline {
            background: #fff; color: #6b7280 !important;
            border: 1.5px solid #e5e7eb; padding: .75rem 2rem;
            border-radius: 50px; font-size: .92rem; font-weight: 500;
            text-decoration: none; transition: all .2s;
            display: inline-flex; align-items: center;
        }
        .btn-outline:hover { border-color: #9ca3af; color: #374151 !important; }

        @media(max-width:640px) {
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="admin-body">
<?php include '_nav.php'; ?>
<main class="admin-main">
    <div class="admin-header">
        <h1>Edit Product #<?= $product['id'] ?></h1>
        <a href="products.php" class="btn-sm">← Back</a>
    </div>

    <?php if ($error): ?><div class="alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div class="admin-card">
        <form method="POST" action="edit-product.php?id=<?= $id ?>" enctype="multipart/form-data" class="product-form">
            <?= csrf_field() ?>

            <!-- Basic Info -->
            <div class="form-section">
                <p class="form-section-title">Basic Info</p>
                <div class="grid-2">
                    <div class="field">
                        <label for="title">Product Title <span style="color:#e53935">*</span></label>
                        <input type="text" id="title" name="title" required
                               value="<?= htmlspecialchars($product['title'] ?? $product['name']) ?>">
                    </div>
                    <div class="field">
                        <label for="category">Category <span style="color:#e53935">*</span></label>
                        <select id="category" name="category" required>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?= $c ?>" <?= ($product['category'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label for="description">Description <span style="color:#e53935">*</span></label>
                    <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Pricing & Inventory -->
            <div class="form-section">
                <p class="form-section-title">Pricing & Inventory</p>
                <div class="grid-3">
                    <div class="field">
                        <label for="price">Price (₹) <span style="color:#e53935">*</span></label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required
                               value="<?= $product['price'] ?>">
                    </div>
                    <div class="field">
                        <label for="stock">Stock <span style="color:#e53935">*</span></label>
                        <input type="number" id="stock" name="stock" min="0" required
                               value="<?= (int)($product['stock'] ?? 0) ?>">
                    </div>
                    <div class="field">
                        <label for="rating">Rating (0–5)</label>
                        <input type="number" id="rating" name="rating" step="0.1" min="0" max="5"
                               value="<?= $product['rating'] ?? 0 ?>">
                    </div>
                </div>
            </div>

            <!-- Image -->
            <div class="form-section">
                <p class="form-section-title">Product Image</p>

                <?php if (!empty($product['image'])): ?>
                <div class="image-preview-box">
                    <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>"
                         alt="Current image"
                         onerror="this.parentElement.style.display='none'">
                    <div class="preview-info">
                        <p>Current Image</p>
                        <span><?= htmlspecialchars($product['image']) ?></span>
                    </div>
                </div>
                <?php endif; ?>

                <div class="field">
                    <label>Replace Image <span style="color:#9ca3af;font-weight:400">(optional)</span></label>
                    <div class="file-upload-area" id="upload-area">
                        <input type="file" name="image" id="image-input"
                               accept="image/jpeg,image/png,image/webp,image/gif"
                               onchange="showFileName(this)">
                        <div class="upload-icon">🖼️</div>
                        <p>Click to upload a new image</p>
                        <span>JPG, PNG, WEBP, GIF — Max 2MB</span>
                        <div id="file-name"></div>
                    </div>
                    <small>Leave empty to keep the current image</small>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save Changes</button>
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
