<?php
// admin/edit-product.php
// Edit existing product
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($id);

if (!$product) {
    header('Location: products.php');
    exit();
}

$categories = getAllCategories();
$existing_images = getProductImages($id);
$existing_variations = getProductVariations($id);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price' => floatval($_POST['price'] ?? 0),
            'original_price' => !empty($_POST['original_price']) ? floatval($_POST['original_price']) : null,
            'discount_percent' => intval($_POST['discount_percent'] ?? 0),
            'stock_quantity' => intval($_POST['stock_quantity'] ?? 0),
            'stock_status' => $_POST['stock_status'] ?? 'in_stock',
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'images' => [],
            'variations' => []
        ];

        if (empty($data['name']) || $data['price'] <= 0) {
            throw new Exception('Product name and price are required.');
        }

        // Process images
        if (!empty($_POST['images'])) {
            $data['images'] = array_filter(array_map('trim', explode("\n", $_POST['images'])));
        }

        // Process variations
        if (!empty($_POST['variations'])) {
            foreach ($_POST['variations'] as $variation) {
                if (!empty($variation['type']) && !empty($variation['value'])) {
                    $data['variations'][] = [
                        'type' => trim($variation['type']),
                        'value' => trim($variation['value']),
                        'price_adjustment' => floatval($variation['price_adjustment'] ?? 0),
                        'stock_quantity' => intval($variation['stock_quantity'] ?? 0),
                        'image_url' => trim($variation['image_url'] ?? '')
                    ];
                }
            }
        }

        updateProduct($id, $data);
        $success = 'Product updated successfully!';
        
        // Refresh product data
        $product = getProductById($id);
        $existing_images = getProductImages($id);
        $existing_variations = getProductVariations($id);
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

$main_image = getProductImage($id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - LUMINA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0e0e0e;
            color: #e5e2e1;
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.03);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            padding: 24px 16px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            flex-shrink: 0;
        }
        .sidebar-brand {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: #00dbe9;
            padding: 0 8px 24px 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-brand span { font-size: 28px; }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: all 0.3s ease;
            margin-bottom: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        .sidebar-link:hover { background: rgba(255, 255, 255, 0.05); color: #fff; }
        .sidebar-link.active {
            background: rgba(0, 219, 233, 0.1);
            color: #00dbe9;
            border: 1px solid rgba(0, 219, 233, 0.2);
        }
        .sidebar-link .material-symbols-outlined { font-size: 22px; }
        .main-content { flex: 1; padding: 32px 40px; overflow-y: auto; }
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 12px 16px;
            color: #e5e2e1;
            transition: all 0.3s ease;
            outline: none;
            font-size: 14px;
        }
        .form-control:focus { border-color: #00dbe9; box-shadow: 0 0 20px rgba(0, 219, 233, 0.05); }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.2); }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .btn-primary {
            background: #00dbe9;
            color: #00363a;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary:hover { background: #7df4ff; transform: translateY(-2px); box-shadow: 0 0 30px rgba(0, 219, 233, 0.2); }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: #e5e2e1;
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover { background: rgba(255, 255, 255, 0.1); }
        .variation-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 12px;
        }
        .current-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { padding: 20px 16px; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <span class="material-symbols-outlined">bolt</span> LUMINA
        </div>
        <a href="dashboard.php" class="sidebar-link">
            <span class="material-symbols-outlined">dashboard</span> Dashboard
        </a>
        <a href="products.php" class="sidebar-link active">
            <span class="material-symbols-outlined">inventory_2</span> Products
        </a>
        <a href="add-product.php" class="sidebar-link">
            <span class="material-symbols-outlined">add_circle</span> Add Product
        </a>
        <a href="categories.php" class="sidebar-link">
            <span class="material-symbols-outlined">category</span> Categories
        </a>
        <a href="messages.php" class="sidebar-link">
            <span class="material-symbols-outlined">mail</span> Messages
        </a>
        <a href="users.php" class="sidebar-link">
            <span class="material-symbols-outlined">people</span> Users
        </a>
        <a href="logout.php" class="sidebar-link" style="margin-top: 40px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
            <span class="material-symbols-outlined">logout</span> Logout
        </a>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold font-montserrat text-white">Edit Product</h1>
                <p class="text-on-surface-variant text-sm mt-1">Editing: <?php echo htmlspecialchars($product['name']); ?></p>
            </div>
            <a href="products.php" class="text-on-surface-variant hover:text-white transition-colors flex items-center gap-2 text-sm">
                <span class="material-symbols-outlined text-sm">arrow_back</span> Back to Products
            </a>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg mb-6 text-sm">
            <?php echo $success; ?>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="" class="max-w-4xl">
            <!-- Basic Information -->
            <div class="bg-white/5 border border-white/5 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-white mb-4">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label">Product Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Pricing & Stock -->
            <div class="bg-white/5 border border-white/5 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-white mb-4">Pricing & Stock</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="form-group">
                        <label class="form-label">Price *</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Original Price</label>
                        <input type="number" name="original_price" class="form-control" step="0.01" min="0" value="<?php echo $product['original_price']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Discount %</label>
                        <input type="number" name="discount_percent" class="form-control" min="0" max="100" value="<?php echo $product['discount_percent']; ?>">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="form-group">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock_quantity" class="form-control" min="0" value="<?php echo $product['stock_quantity']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock Status</label>
                        <select name="stock_status" class="form-control">
                            <option value="in_stock" <?php echo $product['stock_status'] === 'in_stock' ? 'selected' : ''; ?>>In Stock</option>
                            <option value="pre_order" <?php echo $product['stock_status'] === 'pre_order' ? 'selected' : ''; ?>>Pre-Order</option>
                            <option value="out_of_stock" <?php echo $product['stock_status'] === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>
                    <div class="form-group flex items-center pt-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" <?php echo $product['is_featured'] ? 'checked' : ''; ?> class="w-5 h-5 accent-primary-fixed-dim">
                            <span class="text-sm text-on-surface-variant">Feature this product</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Images -->
            <div class="bg-white/5 border border-white/5 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-white mb-4">Images</h3>
                
                <?php if (!empty($existing_images)): ?>
                <div class="flex flex-wrap gap-3 mb-4">
                    <?php foreach ($existing_images as $img): ?>
                    <div class="relative group">
                        <img src="<?php echo htmlspecialchars($img['image_url']); ?>" class="current-image">
                        <?php if ($img['is_main']): ?>
                        <span class="absolute bottom-0 left-0 right-0 text-center text-[8px] bg-primary/80 text-black px-1 rounded">Main</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label class="form-label">Image URLs (one per line, first is main)</label>
                    <textarea name="images" class="form-control" rows="4" placeholder="https://example.com/image1.jpg&#10;https://example.com/image2.jpg"><?php echo implode("\n", array_column($existing_images, 'image_url')); ?></textarea>
                    <p class="text-on-surface-variant/40 text-xs mt-2">Add image URLs, one per line. The first image will be the main image.</p>
                </div>
            </div>

            <!-- Variations -->
            <div class="bg-white/5 border border-white/5 rounded-xl p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-white">Variations</h3>
                    <button type="button" class="btn-secondary" onclick="addVariation()">
                        <span class="material-symbols-outlined text-sm align-middle">add</span> Add Variation
                    </button>
                </div>
                <div id="variations-container">
                    <?php if (!empty($existing_variations)): ?>
                    <?php foreach ($existing_variations as $index => $variation): ?>
                    <div class="variation-item" data-index="<?php echo $index; ?>">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <div>
                                <label class="form-label text-xs">Type</label>
                                <input type="text" name="variations[<?php echo $index; ?>][type]" class="form-control" placeholder="e.g. Size, Color" value="<?php echo htmlspecialchars($variation['variation_type']); ?>">
                            </div>
                            <div>
                                <label class="form-label text-xs">Value</label>
                                <input type="text" name="variations[<?php echo $index; ?>][value]" class="form-control" placeholder="e.g. Large, Red" value="<?php echo htmlspecialchars($variation['variation_value']); ?>">
                            </div>
                            <div>
                                <label class="form-label text-xs">Price Adjustment</label>
                                <input type="number" name="variations[<?php echo $index; ?>][price_adjustment]" class="form-control" step="0.01" placeholder="0.00" value="<?php echo $variation['price_adjustment']; ?>">
                            </div>
                            <div>
                                <label class="form-label text-xs">Stock</label>
                                <input type="number" name="variations[<?php echo $index; ?>][stock_quantity]" class="form-control" placeholder="0" value="<?php echo $variation['stock_quantity']; ?>">
                            </div>
                            <div class="flex items-end">
                                <button type="button" class="btn-secondary text-red-400 border-red-400/20 hover:bg-red-500/10 w-full" onclick="removeVariation(this)">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <!-- No variations -->
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full md:w-auto">
                <span class="material-symbols-outlined text-sm">save</span> Update Product
            </button>
        </form>
    </div>

    <script>
        let variationCount = <?php echo count($existing_variations); ?>;

        function addVariation() {
            const container = document.getElementById('variations-container');
            const index = variationCount++;
            const div = document.createElement('div');
            div.className = 'variation-item';
            div.dataset.index = index;
            div.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="form-label text-xs">Type</label>
                        <input type="text" name="variations[${index}][type]" class="form-control" placeholder="e.g. Size, Color">
                    </div>
                    <div>
                        <label class="form-label text-xs">Value</label>
                        <input type="text" name="variations[${index}][value]" class="form-control" placeholder="e.g. Large, Red">
                    </div>
                    <div>
                        <label class="form-label text-xs">Price Adjustment</label>
                        <input type="number" name="variations[${index}][price_adjustment]" class="form-control" step="0.01" placeholder="0.00" value="0">
                    </div>
                    <div>
                        <label class="form-label text-xs">Stock</label>
                        <input type="number" name="variations[${index}][stock_quantity]" class="form-control" placeholder="0" value="0">
                    </div>
                    <div class="flex items-end">
                        <button type="button" class="btn-secondary text-red-400 border-red-400/20 hover:bg-red-500/10 w-full" onclick="removeVariation(this)">
                            Remove
                        </button>
                    </div>
                </div>
            `;
            container.appendChild(div);
        }

        function removeVariation(btn) {
            if (document.querySelectorAll('.variation-item').length > 1) {
                btn.closest('.variation-item').remove();
            } else {
                alert('At least one variation is required.');
            }
        }
    </script>

</body>
</html>