<?php
// admin/add-product.php
// Add new product with variations and images - WITH FILE UPLOAD
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$categories = getAllCategories();
$error = '';
$success = '';

// Create uploads directory if not exists
$upload_dir = '../uploads/products/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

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

        // Validate
        if (empty($data['name']) || $data['price'] <= 0) {
            throw new Exception('Product name and price are required.');
        }

        // Process uploaded images
        $image_urls = [];
        
        // Check if files were uploaded
        if (isset($_FILES['product_images']) && !empty($_FILES['product_images']['name'][0])) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/jpg'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            foreach ($_FILES['product_images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['product_images']['error'][$key] === 0) {
                    $file_type = $_FILES['product_images']['type'][$key];
                    $file_size = $_FILES['product_images']['size'][$key];
                    $file_name = $_FILES['product_images']['name'][$key];
                    
                    // Validate file type
                    if (!in_array($file_type, $allowed_types)) {
                        throw new Exception("File '$file_name' is not allowed. Only JPG, PNG, GIF, WEBP allowed.");
                    }
                    
                    // Validate file size
                    if ($file_size > $max_size) {
                        throw new Exception("File '$file_name' is too large. Max 5MB allowed.");
                    }
                    
                    // Generate unique filename
                    $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                    $new_filename = time() . '_' . uniqid() . '.' . $extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    // Move uploaded file
                    if (move_uploaded_file($tmp_name, $upload_path)) {
                        $image_urls[] = 'uploads/products/' . $new_filename;
                    } else {
                        throw new Exception("Failed to upload file '$file_name'.");
                    }
                }
            }
        }
        
        // Also check for text input images (URLs)
        if (!empty($_POST['image_urls'])) {
            $text_images = array_filter(array_map('trim', explode("\n", $_POST['image_urls'])));
            $image_urls = array_merge($image_urls, $text_images);
        }
        
        $data['images'] = $image_urls;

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

        $product_id = addProduct($data);
        $success = 'Product added successfully! <a href="edit-product.php?id=' . $product_id . '">Edit this product</a>';
        
        // Clear form data
        $_POST = [];
        $_FILES = [];
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - AMZEN LLC Admin</title>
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
        select.form-control { appearance: none; cursor: pointer; }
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
        .file-upload-area {
            border: 2px dashed rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.02);
        }
        .file-upload-area:hover {
            border-color: #00dbe9;
            background: rgba(0, 219, 233, 0.05);
        }
        .file-upload-area.dragover {
            border-color: #00dbe9;
            background: rgba(0, 219, 233, 0.1);
        }
        .file-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        .file-preview-item {
            width: 80px;
            height: 80px;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }
        .file-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .file-preview-item .remove-btn {
            position: absolute;
            top: -6px;
            right: -6px;
            background: red;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            <span class="material-symbols-outlined">bolt</span> AMZEEN LLC
        </div>
        <a href="dashboard.php" class="sidebar-link">
            <span class="material-symbols-outlined">dashboard</span> Dashboard
        </a>
        <a href="products.php" class="sidebar-link">
            <span class="material-symbols-outlined">inventory_2</span> Products
        </a>
        <a href="add-product.php" class="sidebar-link active">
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
                <h1 class="text-2xl font-bold font-montserrat text-white">Add New Product</h1>
                <p class="text-on-surface-variant text-sm mt-1">Create a new product with variations and images</p>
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

        <form method="POST" action="" enctype="multipart/form-data" class="max-w-4xl">
            <!-- Basic Information -->
            <div class="bg-white/5 border border-white/5 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-white mb-4">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label">Product Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Pricing & Stock -->
            <div class="bg-white/5 border border-white/5 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-white mb-4">Pricing & Stock</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="form-group">
                        <label class="form-label">Price *</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Original Price</label>
                        <input type="number" name="original_price" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['original_price'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Discount %</label>
                        <input type="number" name="discount_percent" class="form-control" min="0" max="100" value="<?php echo htmlspecialchars($_POST['discount_percent'] ?? 0); ?>">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="form-group">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock_quantity" class="form-control" min="0" value="<?php echo htmlspecialchars($_POST['stock_quantity'] ?? 0); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock Status</label>
                        <select name="stock_status" class="form-control">
                            <option value="in_stock" <?php echo (isset($_POST['stock_status']) && $_POST['stock_status'] === 'in_stock') ? 'selected' : ''; ?>>In Stock</option>
                            <option value="pre_order" <?php echo (isset($_POST['stock_status']) && $_POST['stock_status'] === 'pre_order') ? 'selected' : ''; ?>>Pre-Order</option>
                            <option value="out_of_stock" <?php echo (isset($_POST['stock_status']) && $_POST['stock_status'] === 'out_of_stock') ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>
                    <div class="form-group flex items-center pt-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" <?php echo isset($_POST['is_featured']) ? 'checked' : ''; ?> class="w-5 h-5 accent-primary-fixed-dim">
                            <span class="text-sm text-on-surface-variant">Feature this product</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Images - WITH FILE UPLOAD -->
            <div class="bg-white/5 border border-white/5 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-white mb-4">Product Images</h3>
                
                <!-- File Upload Area -->
                <div class="file-upload-area" id="dropZone">
                    <span class="material-symbols-outlined text-4xl text-on-surface-variant/30">cloud_upload</span>
                    <p class="text-on-surface-variant mt-2">Drag & drop images here or click to browse</p>
                    <p class="text-on-surface-variant/40 text-xs mt-1">Supports: JPG, PNG, GIF, WEBP (Max 5MB each)</p>
                    <input type="file" name="product_images[]" id="fileInput" class="hidden" multiple accept="image/*">
                </div>
                
                <!-- File Preview -->
                <div class="file-preview" id="filePreview"></div>
                
                <div class="form-group mt-4">
                    <label class="form-label">Or add image URLs (one per line, first is main)</label>
                    <textarea name="image_urls" class="form-control" rows="3" placeholder="https://example.com/image1.jpg&#10;https://example.com/image2.jpg"><?php echo htmlspecialchars($_POST['image_urls'] ?? ''); ?></textarea>
                    <p class="text-on-surface-variant/40 text-xs mt-2">You can either upload images or add URLs. Uploaded images will be stored in /uploads/products/</p>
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
                    <?php if (!empty($_POST['variations'])): ?>
                    <?php foreach ($_POST['variations'] as $index => $variation): ?>
                    <div class="variation-item" data-index="<?php echo $index; ?>">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <div>
                                <label class="form-label text-xs">Type</label>
                                <input type="text" name="variations[<?php echo $index; ?>][type]" class="form-control" placeholder="e.g. Size, Color" value="<?php echo htmlspecialchars($variation['type'] ?? ''); ?>">
                            </div>
                            <div>
                                <label class="form-label text-xs">Value</label>
                                <input type="text" name="variations[<?php echo $index; ?>][value]" class="form-control" placeholder="e.g. Large, Red" value="<?php echo htmlspecialchars($variation['value'] ?? ''); ?>">
                            </div>
                            <div>
                                <label class="form-label text-xs">Price Adjustment</label>
                                <input type="number" name="variations[<?php echo $index; ?>][price_adjustment]" class="form-control" step="0.01" placeholder="0.00" value="<?php echo htmlspecialchars($variation['price_adjustment'] ?? 0); ?>">
                            </div>
                            <div>
                                <label class="form-label text-xs">Stock</label>
                                <input type="number" name="variations[<?php echo $index; ?>][stock_quantity]" class="form-control" placeholder="0" value="<?php echo htmlspecialchars($variation['stock_quantity'] ?? 0); ?>">
                            </div>
                            <div class="flex items-end">
                                <button type="button" class="btn-secondary text-red-400 border-red-400/20 hover:bg-red-500/10 w-full" onclick="removeVariation(this)">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full md:w-auto">
                <span class="material-symbols-outlined text-sm">save</span> Save Product
            </button>
        </form>
    </div>

    <script>
        // File upload handling
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const filePreview = document.getElementById('filePreview');
        let uploadedFiles = [];

        // Click to browse
        dropZone.addEventListener('click', function() {
            fileInput.click();
        });

        // File selection
        fileInput.addEventListener('change', function(e) {
            handleFiles(e.target.files);
        });

        // Drag and drop
        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });

        function handleFiles(files) {
            for (let file of files) {
                if (file.type.startsWith('image/')) {
                    uploadedFiles.push(file);
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'file-preview-item';
                        div.innerHTML = `
                            <img src="${e.target.result}" alt="${file.name}">
                            <button type="button" class="remove-btn" onclick="removeFile(this)">×</button>
                        `;
                        filePreview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                }
            }
            // Update file input
            const dt = new DataTransfer();
            uploadedFiles.forEach(f => dt.items.add(f));
            fileInput.files = dt.files;
        }

        function removeFile(btn) {
            const item = btn.closest('.file-preview-item');
            const index = Array.from(filePreview.children).indexOf(item);
            uploadedFiles.splice(index, 1);
            item.remove();
            
            // Update file input
            const dt = new DataTransfer();
            uploadedFiles.forEach(f => dt.items.add(f));
            fileInput.files = dt.files;
        }

        // Variations
        let variationCount = <?php echo isset($_POST['variations']) ? count($_POST['variations']) : 0; ?>;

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