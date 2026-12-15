<?php
// admin/categories.php
// Manage categories
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    try {
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];
        if (empty($data['name'])) {
            throw new Exception('Category name is required.');
        }
        addCategory($data);
        $success = 'Category added successfully!';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        deleteCategory($_GET['delete']);
        $success = 'Category deleted successfully.';
    } catch (Exception $e) {
        $error = 'Failed to delete category.';
    }
}

$categories = getAllCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - AMZEEN LLC Admin</title>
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
        .form-group { margin-bottom: 16px; }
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
            padding: 10px 16px;
            color: #e5e2e1;
            transition: all 0.3s ease;
            outline: none;
            font-size: 14px;
        }
        .form-control:focus { border-color: #00dbe9; }
        .btn-primary {
            background: #00dbe9;
            color: #00363a;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary:hover { background: #7df4ff; transform: translateY(-2px); box-shadow: 0 0 30px rgba(0, 219, 233, 0.2); }
        .btn-danger {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
            padding: 4px 12px;
            border-radius: 6px;
            border: 1px solid rgba(255, 107, 107, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 12px;
            text-decoration: none;
        }
        .btn-danger:hover { background: rgba(255, 107, 107, 0.2); }
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 24px;
        }
        .table-row {
            display: grid;
            grid-template-columns: 1fr 2fr 80px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            align-items: center;
            gap: 16px;
        }
        .table-row.header {
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { padding: 20px 16px; }
            .table-row { grid-template-columns: 1fr; padding: 16px 0; }
            .table-row.header { display: none; }
        }
    </style>
</head>
<body>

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
        <a href="add-product.php" class="sidebar-link">
            <span class="material-symbols-outlined">add_circle</span> Add Product
        </a>
        <a href="categories.php" class="sidebar-link active">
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

    <div class="main-content">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold font-montserrat text-white">Categories</h1>
                <p class="text-on-surface-variant text-sm mt-1">Manage product categories</p>
            </div>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-lg mb-6 text-sm"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Add Category Form -->
        <div class="glass-panel mb-8">
            <h3 class="font-semibold text-white mb-4">Add New Category</h3>
            <form method="POST" action="" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Category Name" required>
                </div>
                <div class="form-group">
                    <input type="text" name="description" class="form-control" placeholder="Description (optional)">
                </div>
                <div>
                    <button type="submit" class="btn-primary w-full">Add Category</button>
                </div>
            </form>
        </div>

        <!-- Categories List -->
        <div class="glass-panel">
            <div class="table-row header">
                <span>Name</span>
                <span>Description</span>
                <span>Actions</span>
            </div>
            <?php if (!empty($categories)): ?>
            <?php foreach ($categories as $cat): ?>
            <div class="table-row">
                <span class="font-medium"><?php echo htmlspecialchars($cat['name']); ?></span>
                <span class="text-on-surface-variant text-sm"><?php echo htmlspecialchars($cat['description'] ?? ''); ?></span>
                <div class="flex gap-2">
                    <a href="?delete=<?php echo $cat['id']; ?>" class="btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center text-on-surface-variant py-8">No categories yet. Add your first category above.</div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>