<?php
// admin/messages.php
// Manage contact messages
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle status update
if (isset($_GET['mark']) && is_numeric($_GET['mark'])) {
    $status = $_GET['status'] ?? 'read';
    updateContactStatus($_GET['mark'], $status);
    header('Location: messages.php');
    exit();
}

$messages = getContactMessages(100);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - AMZEEN LLC Admin</title>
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
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            overflow: hidden;
        }
        .msg-item {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 120px;
            padding: 16px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            align-items: center;
            gap: 16px;
            transition: background 0.2s ease;
        }
        .msg-item:hover { background: rgba(255, 255, 255, 0.02); }
        .msg-item.header {
            color: rgba(255, 255, 255, 0.4);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .badge-unread { background: rgba(0, 219, 233, 0.15); color: #00dbe9; }
        .badge-read { background: rgba(255, 255, 255, 0.05); color: rgba(255, 255, 255, 0.5); }
        .badge-replied { background: rgba(52, 211, 153, 0.15); color: #34d399; }
        .btn-sm {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-sm-primary { background: rgba(0, 219, 233, 0.1); color: #00dbe9; border: 1px solid rgba(0, 219, 233, 0.2); }
        .btn-sm-primary:hover { background: rgba(0, 219, 233, 0.2); }
        .btn-sm-secondary { background: rgba(255, 255, 255, 0.05); color: rgba(255, 255, 255, 0.6); border: 1px solid rgba(255, 255, 255, 0.1); }
        .btn-sm-secondary:hover { background: rgba(255, 255, 255, 0.1); }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { padding: 20px 16px; }
            .msg-item { grid-template-columns: 1fr; padding: 16px; gap: 8px; }
            .msg-item.header { display: none; }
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
        <a href="categories.php" class="sidebar-link">
            <span class="material-symbols-outlined">category</span> Categories
        </a>
        <a href="messages.php" class="sidebar-link active">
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
                <h1 class="text-2xl font-bold font-montserrat text-white">Messages</h1>
                <p class="text-on-surface-variant text-sm mt-1">View and manage contact messages</p>
            </div>
            <span class="text-on-surface-variant text-sm">Total: <?php echo count($messages); ?></span>
        </div>

        <div class="glass-panel">
            <div class="msg-item header">
                <span>From</span>
                <span>Subject</span>
                <span>Date</span>
                <span>Status</span>
            </div>

            <?php if (!empty($messages)): ?>
            <?php foreach ($messages as $msg): ?>
            <div class="msg-item">
                <div>
                    <div class="font-medium text-sm"><?php echo htmlspecialchars($msg['full_name']); ?></div>
                    <div class="text-on-surface-variant text-xs"><?php echo htmlspecialchars($msg['email']); ?></div>
                </div>
                <div>
                    <div class="text-sm truncate"><?php echo htmlspecialchars($msg['subject'] ?: 'No subject'); ?></div>
                    <div class="text-on-surface-variant text-xs truncate"><?php echo htmlspecialchars(substr($msg['message'], 0, 60)) . '...'; ?></div>
                </div>
                <div class="text-sm text-on-surface-variant"><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="badge <?php echo $msg['status'] === 'unread' ? 'badge-unread' : ($msg['status'] === 'replied' ? 'badge-replied' : 'badge-read'); ?>">
                        <?php echo $msg['status']; ?>
                    </span>
                    <?php if ($msg['status'] === 'unread'): ?>
                    <a href="?mark=<?php echo $msg['id']; ?>&status=read" class="btn-sm btn-sm-primary">Mark Read</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center text-on-surface-variant py-12">
                <span class="material-symbols-outlined text-5xl mb-4 opacity-30">mail</span>
                <p>No messages yet</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>