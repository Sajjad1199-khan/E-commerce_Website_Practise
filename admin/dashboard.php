<?php
// admin/dashboard.php
// Admin dashboard with statistics and overview
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$stats = getDashboardStats();
$recent_products = getAllProducts(5);
$messages = getContactMessages(5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - LUMINA Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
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
        .sidebar-brand span {
            font-size: 28px;
        }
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
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }
        .sidebar-link.active {
            background: rgba(0, 219, 233, 0.1);
            color: #00dbe9;
            border: 1px solid rgba(0, 219, 233, 0.2);
        }
        .sidebar-link .material-symbols-outlined {
            font-size: 22px;
        }
        .main-content {
            flex: 1;
            padding: 32px 40px;
            overflow-y: auto;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px 24px;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
        }
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
        }
        .stat-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px 24px;
        }
        .table-row {
            display: grid;
            grid-template-columns: 50px 2fr 1fr 1fr 1fr 80px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            align-items: center;
            gap: 12px;
        }
        .table-row.header {
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .product-thumb {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid rgba(255,255,255,0.05);
        }
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .badge-unread {
            background: rgba(0, 219, 233, 0.15);
            color: #00dbe9;
        }
        .badge-read {
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.5);
        }
        .badge-in-stock {
            background: rgba(52, 211, 153, 0.15);
            color: #34d399;
        }
        .badge-out-of-stock {
            background: rgba(255, 107, 107, 0.15);
            color: #ff6b6b;
        }
        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-home:hover {
            background: rgba(0, 219, 233, 0.1);
            border-color: rgba(0, 219, 233, 0.3);
            color: #00dbe9;
            transform: translateY(-2px);
        }
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .main-content {
                padding: 20px 16px;
            }
            .table-row {
                grid-template-columns: 1fr;
                padding: 16px 0;
                gap: 4px;
            }
            .table-row.header {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <span class="material-symbols-outlined">bolt</span>
            AMZEN LLC
        </div>
        
        <a href="dashboard.php" class="sidebar-link active">
            <span class="material-symbols-outlined">dashboard</span>
            Dashboard
        </a>
        <a href="products.php" class="sidebar-link">
            <span class="material-symbols-outlined">inventory_2</span>
            Products
        </a>
        <a href="add-product.php" class="sidebar-link">
            <span class="material-symbols-outlined">add_circle</span>
            Add Product
        </a>
        <a href="categories.php" class="sidebar-link">
            <span class="material-symbols-outlined">category</span>
            Categories
        </a>
        <a href="messages.php" class="sidebar-link">
            <span class="material-symbols-outlined">mail</span>
            Messages
            <?php if ($stats['unread_messages'] > 0): ?>
            <span class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo $stats['unread_messages']; ?></span>
            <?php endif; ?>
        </a>
        <a href="users.php" class="sidebar-link">
            <span class="material-symbols-outlined">people</span>
            Users
        </a>
        <a href="logout.php" class="sidebar-link" style="margin-top: 40px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
            <span class="material-symbols-outlined">logout</span>
            Logout
        </a>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold font-montserrat text-white">Dashboard</h1>
                <p class="text-on-surface-variant text-sm mt-1">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_user']['full_name'] ?? 'Admin'); ?></p>
            </div>
            <div class="flex items-center gap-4">
                <!-- Back to Home Page Button - Fixed -->
                <a href="../index.php" class="btn-home" target="_self">
                    <span class="material-symbols-outlined text-sm">home</span>
                    Back to Home
                </a>
                <span class="text-on-surface-variant text-sm hidden md:block"><?php echo date('l, F j, Y'); ?></span>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="stat-value text-primary-fixed-dim"><?php echo $stats['total_products']; ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>
                    <span class="material-symbols-outlined text-primary-fixed-dim text-4xl opacity-50">inventory_2</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="stat-value text-secondary"><?php echo $stats['total_categories']; ?></div>
                        <div class="stat-label">Categories</div>
                    </div>
                    <span class="material-symbols-outlined text-secondary text-4xl opacity-50">category</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="stat-value <?php echo $stats['unread_messages'] > 0 ? 'text-red-400' : 'text-on-surface-variant'; ?>"><?php echo $stats['unread_messages']; ?></div>
                        <div class="stat-label">Unread Messages</div>
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant text-4xl opacity-50">mail</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="stat-value text-tertiary-fixed"><?php echo $stats['total_users']; ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>
                    <span class="material-symbols-outlined text-tertiary-fixed text-4xl opacity-50">people</span>
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Products -->
            <div class="glass-panel">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-white">Recent Products</h3>
                    <a href="products.php" class="text-primary-fixed-dim text-sm hover:underline">View All</a>
                </div>
                <div class="table-row header">
                    <span>Image</span>
                    <span>Product</span>
                    <span>Price</span>
                    <span>Stock</span>
                    <span>Status</span>
                    <span></span>
                </div>
                <?php if (!empty($recent_products)): ?>
                <?php foreach ($recent_products as $product): 
                    $product_img = getProductImage($product['id']);
                ?>
                <div class="table-row">
                    <span>
                        <img src="<?php echo htmlspecialchars($product_img); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumb" onerror="this.src='https://via.placeholder.com/40x40?text=No+Image'">
                    </span>
                    <span class="text-sm truncate"><?php echo htmlspecialchars($product['name']); ?></span>
                    <span class="text-sm font-medium">$<?php echo number_format($product['price'], 2); ?></span>
                    <span class="text-sm"><?php echo $product['stock_quantity']; ?></span>
                    <span>
                        <span class="badge <?php echo $product['stock_status'] === 'in_stock' ? 'badge-in-stock' : 'badge-out-of-stock'; ?>">
                            <?php echo str_replace('_', ' ', $product['stock_status']); ?>
                        </span>
                    </span>
                    <span>
                        <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="text-on-surface-variant hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-sm">edit</span>
                        </a>
                    </span>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="text-center text-on-surface-variant py-8 text-sm">
                    No products yet. <a href="add-product.php" class="text-primary-fixed-dim hover:underline">Add your first product</a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Recent Messages -->
            <div class="glass-panel">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-white">Recent Messages</h3>
                    <a href="messages.php" class="text-primary-fixed-dim text-sm hover:underline">View All</a>
                </div>
                <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $msg): ?>
                <div class="flex items-start gap-4 py-3 border-b border-white/5">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-sm text-white"><?php echo htmlspecialchars($msg['full_name']); ?></span>
                            <span class="badge <?php echo $msg['status'] === 'unread' ? 'badge-unread' : 'badge-read'; ?> text-[10px]">
                                <?php echo $msg['status']; ?>
                            </span>
                        </div>
                        <p class="text-on-surface-variant text-sm truncate"><?php echo htmlspecialchars($msg['message']); ?></p>
                        <span class="text-on-surface-variant/40 text-xs"><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></span>
                    </div>
                    <a href="messages.php?id=<?php echo $msg['id']; ?>" class="text-on-surface-variant hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="text-center text-on-surface-variant py-8 text-sm">
                    No messages yet.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>