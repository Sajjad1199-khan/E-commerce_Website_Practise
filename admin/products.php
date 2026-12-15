<?php
// admin/products.php
// Manage products - list, search, filter, delete
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        deleteProduct($_GET['delete']);
        $success = 'Product deleted successfully.';
    } catch (Exception $e) {
        $error = 'Failed to delete product.';
    }
}

// Get all products
$products = getAllProducts(100);
$categories = getAllCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - AMZEEN LLC Admin</title>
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
        .table-container {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            overflow: hidden;
        }
        .table-row {
            display: grid;
            grid-template-columns: 40px 1fr 1fr 100px 100px 120px 120px;
            padding: 12px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            align-items: center;
            gap: 16px;
            transition: background 0.2s ease;
        }
        .table-row:hover { background: rgba(255, 255, 255, 0.02); }
        .table-row.header {
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .badge-in-stock { background: rgba(52, 211, 153, 0.15); color: #34d399; }
        .badge-out-of-stock { background: rgba(255, 107, 107, 0.15); color: #ff6b6b; }
        .badge-pre-order { background: rgba(251, 191, 36, 0.15); color: #fbbf24; }
        .badge-featured { background: rgba(0, 219, 233, 0.15); color: #00dbe9; }
        .btn-icon {
            padding: 6px;
            border-radius: 6px;
            color: rgba(255, 255, 255, 0.4);
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-icon:hover { color: #fff; background: rgba(255, 255, 255, 0.05); }
        .btn-icon.danger:hover { color: #ff6b6b; background: rgba(255, 107, 107, 0.1); }
        .search-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px 16px;
            border-radius: 8px;
            color: #e5e2e1;
            width: 100%;
            max-width: 300px;
            outline: none;
            transition: all 0.3s ease;
        }
        .search-box:focus { border-color: #00dbe9; }
        .search-box::placeholder { color: rgba(255, 255, 255, 0.3); }
        .btn-primary {
            background: #00dbe9;
            color: #00363a;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover { background: #7df4ff; transform: translateY(-2px); box-shadow: 0 0 30px rgba(0, 219, 233, 0.2); }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { padding: 20px 16px; }
            .table-row { grid-template-columns: 1fr; padding: 16px 20px; gap: 8px; }
            .table-row.header { display: none; }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <span class="material-symbols-outlined">bolt</span>
            AMZEEN LLC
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
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold font-montserrat text-white">Products</h1>
                <p class="text-on-surface-variant text-sm mt-1">Manage your product catalog</p>
            </div>
            <div class="flex gap-4 flex-wrap">
                <input type="text" class="search-box" placeholder="Search products..." id="searchInput">
                <a href="add-product.php" class="btn-primary">
                    <span class="material-symbols-outlined text-sm">add</span> Add Product
                </a>
            </div>
        </div>

        <?php if (isset($success)): ?>
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg mb-6 text-sm">
            <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <!-- Products Table -->
        <div class="table-container">
            <div class="table-row header">
                <span>#</span>
                <span>Product</span>
                <span>Category</span>
                <span>Price</span>
                <span>Stock</span>
                <span>Status</span>
                <span>Actions</span>
            </div>

            <?php if (!empty($products)): ?>
            <?php foreach ($products as $index => $product): ?>
            <div class="table-row product-row" data-name="<?php echo strtolower($product['name']); ?>">
                <span class="text-on-surface-variant text-sm"><?php echo $index + 1; ?></span>
                <div>
                    <span class="font-medium text-sm"><?php echo htmlspecialchars($product['name']); ?></span>
                    <?php if ($product['is_featured']): ?>
                    <span class="badge badge-featured text-[9px] ml-2">Featured</span>
                    <?php endif; ?>
                </div>
                <span class="text-sm text-on-surface-variant"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
                <span class="text-sm font-medium">$<?php echo number_format($product['price'], 2); ?></span>
                <span class="text-sm"><?php echo $product['stock_quantity']; ?></span>
                <span>
                    <span class="badge <?php echo $product['stock_status'] === 'in_stock' ? 'badge-in-stock' : ($product['stock_status'] === 'pre_order' ? 'badge-pre-order' : 'badge-out-of-stock'); ?>">
                        <?php echo str_replace('_', ' ', $product['stock_status']); ?>
                    </span>
                </span>
                <div class="flex gap-2">
                    <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn-icon" title="Edit">
                        <span class="material-symbols-outlined text-sm">edit</span>
                    </a>
                    <a href="?delete=<?php echo $product['id']; ?>" class="btn-icon danger" title="Delete" onclick="return confirm('Delete this product?')">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center text-on-surface-variant py-12">
                <span class="material-symbols-outlined text-5xl mb-4 opacity-30">inventory_2</span>
                <p class="text-lg font-medium">No products found</p>
                <p class="text-sm mt-2">Start by adding your first product</p>
                <a href="add-product.php" class="inline-block mt-4 text-primary-fixed-dim hover:underline">Add Product →</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Simple search filter
        document.getElementById('searchInput').addEventListener('keyup', function() {
            var filter = this.value.toLowerCase();
            var rows = document.querySelectorAll('.product-row');
            rows.forEach(function(row) {
                var name = row.dataset.name || '';
                row.style.display = name.includes(filter) ? '' : 'none';
            });
        });
    </script>

</body>
</html>