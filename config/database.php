<?php
// config/database.php
// Database configuration and helper functions

// Database connection settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'lumina_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Create PDO connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper Functions

// Test database connection
function testConnection() {
    global $pdo;
    try {
        $pdo->query("SELECT 1");
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

// Get product by ID
function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get product by slug
function getProductBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.slug = ?
    ");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

// Get all products with pagination
function getAllProducts($limit = 20, $offset = 0) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$limit, $offset]);
    return $stmt->fetchAll();
}

// Get featured products
function getFeaturedProducts($limit = 4) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.is_featured = 1 
        ORDER BY p.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Get all categories
function getAllCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

// Get category by ID
function getCategoryById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Get product images
function getProductImages($product_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM product_images 
        WHERE product_id = ? 
        ORDER BY is_main DESC, sort_order ASC
    ");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

// Get main product image - Updated with fallback support
function getProductImage($product_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT image_url FROM product_images 
            WHERE product_id = ? 
            ORDER BY is_main DESC, sort_order ASC 
            LIMIT 1
        ");
        $stmt->execute([$product_id]);
        $result = $stmt->fetch();
        
        if ($result && !empty($result['image_url'])) {
            return $result['image_url'];
        }
        
        // Fallback: Check if product has any image
        $stmt = $pdo->prepare("
            SELECT image_url FROM product_images 
            WHERE product_id = ? 
            LIMIT 1
        ");
        $stmt->execute([$product_id]);
        $result = $stmt->fetch();
        
        if ($result && !empty($result['image_url'])) {
            return $result['image_url'];
        }
        
        // If no image found, return placeholder
        return 'https://via.placeholder.com/400x400?text=No+Image';
    } catch (Exception $e) {
        return 'https://via.placeholder.com/400x400?text=No+Image';
    }
}

// Get product variations
function getProductVariations($product_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM product_variations 
        WHERE product_id = ? 
        ORDER BY variation_type, variation_value
    ");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll();
}

// Get product count
function getProductCount() {
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    return $stmt->fetchColumn();
}

// Get cart items for user
function getCartItems($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT c.*, p.id as product_id, p.name, p.price, 
               pi.image_url as image,
               pv.variation_type, pv.variation_value,
               (p.price + IFNULL(pv.price_adjustment, 0)) as effective_price
        FROM cart c
        JOIN products p ON c.product_id = p.id
        LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1
        LEFT JOIN product_variations pv ON c.variation_id = pv.id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Get cart count
function getCartCount($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return (int)$stmt->fetchColumn();
}

// Save contact message
function saveContactMessage($full_name, $email, $subject, $message, $street = '', $city = '', $postal_code = '') {
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (full_name, email, subject, message, street, city, postal_code) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$full_name, $email, $subject, $message, $street, $city, $postal_code]);
}

// --- ADMIN FUNCTIONS ---

// Add product
function addProduct($data) {
    global $pdo;
    try {
        $pdo->beginTransaction();
        
        // Generate slug from name
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name'])));
        $slug = preg_replace('/-+/', '-', $slug);
        
        // Check if slug exists
        $stmt = $pdo->prepare("SELECT id FROM products WHERE slug = ?");
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            $slug = $slug . '-' . time();
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO products (
                category_id, name, slug, description, price, original_price, 
                discount_percent, stock_quantity, stock_status, is_featured
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['category_id'],
            $data['name'],
            $slug,
            $data['description'],
            $data['price'],
            $data['original_price'] ?? null,
            $data['discount_percent'] ?? 0,
            $data['stock_quantity'] ?? 0,
            $data['stock_status'] ?? 'in_stock',
            $data['is_featured'] ?? 0
        ]);
        
        $product_id = $pdo->lastInsertId();
        
        // Add images
        if (isset($data['images']) && is_array($data['images'])) {
            foreach ($data['images'] as $index => $image_url) {
                if (!empty($image_url)) {
                    $stmt = $pdo->prepare("
                        INSERT INTO product_images (product_id, image_url, is_main, sort_order) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$product_id, $image_url, $index === 0, $index]);
                }
            }
        }
        
        // Add variations
        if (isset($data['variations']) && is_array($data['variations'])) {
            foreach ($data['variations'] as $variation) {
                if (!empty($variation['type']) && !empty($variation['value'])) {
                    $stmt = $pdo->prepare("
                        INSERT INTO product_variations (
                            product_id, variation_type, variation_value, 
                            price_adjustment, stock_quantity, image_url
                        ) VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $product_id,
                        $variation['type'],
                        $variation['value'],
                        $variation['price_adjustment'] ?? 0,
                        $variation['stock_quantity'] ?? 0,
                        $variation['image_url'] ?? null
                    ]);
                }
            }
        }
        
        $pdo->commit();
        return $product_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Update product
function updateProduct($id, $data) {
    global $pdo;
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            UPDATE products SET 
                category_id = ?,
                name = ?,
                description = ?,
                price = ?,
                original_price = ?,
                discount_percent = ?,
                stock_quantity = ?,
                stock_status = ?,
                is_featured = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $data['category_id'],
            $data['name'],
            $data['description'],
            $data['price'],
            $data['original_price'] ?? null,
            $data['discount_percent'] ?? 0,
            $data['stock_quantity'] ?? 0,
            $data['stock_status'] ?? 'in_stock',
            $data['is_featured'] ?? 0,
            $id
        ]);
        
        // Update images if provided
        if (isset($data['images']) && is_array($data['images'])) {
            // Delete existing images
            $stmt = $pdo->prepare("DELETE FROM product_images WHERE product_id = ?");
            $stmt->execute([$id]);
            
            foreach ($data['images'] as $index => $image_url) {
                if (!empty($image_url)) {
                    $stmt = $pdo->prepare("
                        INSERT INTO product_images (product_id, image_url, is_main, sort_order) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$id, $image_url, $index === 0, $index]);
                }
            }
        }
        
        // Update variations if provided
        if (isset($data['variations']) && is_array($data['variations'])) {
            // Delete existing variations
            $stmt = $pdo->prepare("DELETE FROM product_variations WHERE product_id = ?");
            $stmt->execute([$id]);
            
            foreach ($data['variations'] as $variation) {
                if (!empty($variation['type']) && !empty($variation['value'])) {
                    $stmt = $pdo->prepare("
                        INSERT INTO product_variations (
                            product_id, variation_type, variation_value, 
                            price_adjustment, stock_quantity, image_url
                        ) VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $id,
                        $variation['type'],
                        $variation['value'],
                        $variation['price_adjustment'] ?? 0,
                        $variation['stock_quantity'] ?? 0,
                        $variation['image_url'] ?? null
                    ]);
                }
            }
        }
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Delete product
function deleteProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    return $stmt->execute([$id]);
}

// Add category
function addCategory($data) {
    global $pdo;
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name'])));
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
    return $stmt->execute([$data['name'], $slug, $data['description'] ?? '']);
}

// Update category
function updateCategory($id, $data) {
    global $pdo;
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name'])));
    $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
    return $stmt->execute([$data['name'], $slug, $data['description'] ?? '', $id]);
}

// Delete category
function deleteCategory($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    return $stmt->execute([$id]);
}

// Get all contact messages
function getContactMessages($limit = 50) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

// Update contact message status
function updateContactStatus($id, $status) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE contact_messages SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $id]);
}

// Get user by email
function getUserByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

// Get user by ID
function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Authenticate user
function authenticateUser($email, $password) {
    $user = getUserByEmail($email);
    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }
    return false;
}

// ============================================================
// SECURITY FUNCTIONS - Login Attempts & IP Blocking
// ============================================================

// Get client IP address
function getClientIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Check if IP is blocked
function isIPBlocked($conn, $ip) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM blocked_ips WHERE ip_address = ? AND (blocked_until IS NULL OR blocked_until > NOW())");
    $stmt->execute([$ip]);
    return $stmt->rowCount() > 0;
}

// Block IP address
function blockIP($conn, $ip, $email = null, $reason = 'Too many failed attempts', $minutes = 30) {
    global $pdo;
    $blocked_until = date('Y-m-d H:i:s', strtotime("+$minutes minutes"));
    $stmt = $pdo->prepare("INSERT INTO blocked_ips (ip_address, email, blocked_until, reason) 
                           VALUES (?, ?, ?, ?) 
                           ON DUPLICATE KEY UPDATE blocked_until = VALUES(blocked_until), reason = VALUES(reason)");
    return $stmt->execute([$ip, $email, $blocked_until, $reason]);
}

// Log login attempt
function logLoginAttempt($conn, $email, $ip, $success = 0) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO login_attempts (email, ip_address, is_blocked) VALUES (?, ?, ?)");
    return $stmt->execute([$email, $ip, $success ? 0 : 1]);
}

// Get failed attempts count
function getFailedAttempts($conn, $email, $ip) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM login_attempts 
                           WHERE (email = ? OR ip_address = ?) 
                           AND attempt_time > DATE_SUB(NOW(), INTERVAL 30 MINUTE)");
    $stmt->execute([$email, $ip]);
    $result = $stmt->fetch();
    return $result['count'] ?? 0;
}

// Clear blocked IP
function clearBlockedIP($ip) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM blocked_ips WHERE ip_address = ?");
    return $stmt->execute([$ip]);
}

// Get dashboard statistics
function getDashboardStats() {
    global $pdo;
    $stats = [];
    
    // Product count
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    $stats['total_products'] = $stmt->fetchColumn();
    
    // Category count
    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    $stats['total_categories'] = $stmt->fetchColumn();
    
    // Message count
    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'");
    $stats['unread_messages'] = $stmt->fetchColumn();
    
    // User count
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $stats['total_users'] = $stmt->fetchColumn();
    
    // Blocked IPs count
    $stmt = $pdo->query("SELECT COUNT(*) FROM blocked_ips WHERE blocked_until > NOW()");
    $stats['blocked_ips'] = $stmt->fetchColumn();
    
    // Recent orders (mock for now)
    $stats['recent_orders'] = 0;
    
    return $stats;
}
?>