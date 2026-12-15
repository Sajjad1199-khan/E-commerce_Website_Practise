<?php
// admin/login.php
// Admin & User Login with Security Features
session_start();
require_once '../config/database.php';

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$error = '';
$show_captcha = false;
$blocked_message = '';

// Get user IP using database.php function
$ip_address = getClientIP();

// Check if IP is blocked using database.php function
if (isIPBlocked($pdo, $ip_address)) {
    $blocked_message = 'Your IP has been temporarily blocked due to multiple failed login attempts. Please try again later.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$blocked_message) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $login_type = $_POST['login_type'] ?? 'admin';
    
    // CAPTCHA validation if shown
    if ($show_captcha) {
        $captcha = $_POST['captcha'] ?? '';
        if ($captcha != $_SESSION['captcha_result']) {
            $error = 'Invalid security code! Please try again.';
            $show_captcha = true;
            goto skip_login;
        }
    }
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Check failed attempts using database.php function
        $attempts = getFailedAttempts($pdo, $email, $ip_address);
        
        if ($attempts >= 5) {
            // Block IP using database.php function
            blockIP($pdo, $ip_address, $email);
            $blocked_message = 'Too many failed attempts! Your IP has been blocked for 30 minutes.';
            logLoginAttempt($pdo, $email, $ip_address, 0);
        } else {
            // Check user
            $stmt = $pdo->prepare("SELECT id, username, password_hash, full_name, role FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $row = $stmt->fetch();
            
            if ($row) {
                if (password_verify($password, $row['password_hash'])) {
                    // Successful login
                    logLoginAttempt($pdo, $email, $ip_address, 1);
                    
                    if ($row['role'] === 'admin' && $login_type === 'admin') {
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_id'] = $row['id'];
                        $_SESSION['admin_username'] = $row['username'];
                        $_SESSION['admin_email'] = $email;
                        $_SESSION['admin_full_name'] = $row['full_name'];
                        
                        // Clear any blocked status
                        clearBlockedIP($ip_address);
                        
                        header('Location: dashboard.php');
                        exit();
                    } elseif ($login_type === 'user') {
                        $_SESSION['user_id'] = $row['id'];
                        $_SESSION['username'] = $row['username'];
                        $_SESSION['user_email'] = $email;
                        $_SESSION['full_name'] = $row['full_name'];
                        
                        // Clear any blocked status
                        clearBlockedIP($ip_address);
                        
                        header('Location: ../index.php');
                        exit();
                    } else {
                        $error = 'Invalid login type for this account!';
                        logLoginAttempt($pdo, $email, $ip_address, 0);
                    }
                } else {
                    $error = 'Invalid email or password!';
                    logLoginAttempt($pdo, $email, $ip_address, 0);
                    
                    // Check if should show captcha
                    $attempts = getFailedAttempts($pdo, $email, $ip_address);
                    if ($attempts >= 3) {
                        $show_captcha = true;
                    }
                }
            } else {
                $error = 'Invalid email or password!';
                logLoginAttempt($pdo, $email, $ip_address, 0);
                
                // Check if should show captcha
                $attempts = getFailedAttempts($pdo, $email, $ip_address);
                if ($attempts >= 3) {
                    $show_captcha = true;
                }
            }
        }
    }
    
    skip_login:
    // Nothing here
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LUMINA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: #0e0e0e;
            color: #e5e2e1;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 40px 32px;
        }
        .input-field {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e5e2e1;
            padding: 12px 16px;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease;
            outline: none;
        }
        .input-field:focus {
            border-color: #00dbe9;
            box-shadow: 0 0 20px rgba(0, 219, 233, 0.1);
        }
        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }
        .btn-primary {
            background: #00dbe9;
            color: #00363a;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .btn-primary:hover {
            background: #7df4ff;
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(0, 219, 233, 0.3);
        }
        .tab-btn {
            padding: 10px 20px;
            border: none;
            background: transparent;
            color: #849495;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }
        .tab-btn.active {
            color: #00dbe9;
            border-bottom-color: #00dbe9;
        }
        .tab-btn:hover {
            color: #e5e2e1;
        }
        .error-box {
            background: rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.2);
            color: #ff6b6b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .blocked-box {
            background: rgba(255, 0, 0, 0.15);
            border: 1px solid rgba(255, 0, 0, 0.3);
            color: #ff6b6b;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .blocked-box .material-symbols-outlined {
            font-size: 48px;
            display: block;
            margin-bottom: 8px;
        }
        .captcha-box {
            background: rgba(255, 255, 255, 0.03);
            padding: 16px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .captcha-box .math {
            color: #00dbe9;
            font-size: 24px;
            font-weight: bold;
        }
        .captcha-box input {
            width: 80px;
            text-align: center;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            padding: 8px;
            color: #e5e2e1;
            font-size: 18px;
            outline: none;
        }
        .captcha-box input:focus {
            border-color: #00dbe9;
        }
    </style>
</head>
<body>
    <div class="glass-panel login-container">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-[#00dbe9] font-montserrat mb-2">AMZEEN LLC</h1>
            <!-- <p class="text-[#849495] text-sm">Sign in to your account</p> -->
        </div>
        
        <?php if ($blocked_message): ?>
        <div class="blocked-box">
            <span class="material-symbols-outlined">block</span>
            <?php echo htmlspecialchars($blocked_message); ?>
        </div>
        <?php else: ?>
        
        <?php if ($error): ?>
        <div class="error-box">
            <?php echo htmlspecialchars($error); ?>
            <?php if ($show_captcha): ?>
            <div class="mt-1 text-sm text-[#849495]">
                <span class="material-symbols-outlined text-sm align-middle">warning</span>
                Multiple failed attempts! Please complete security check.
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Login Type Tabs -->
        <div class="flex gap-4 mb-6 border-b border-white/5 pb-2">
            <button onclick="switchLogin('admin')" id="adminTab" class="tab-btn active">Admin</button>
            <button onclick="switchLogin('user')" id="userTab" class="tab-btn">Customer</button>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="login_type" id="login_type" value="admin">
            
            <div class="mb-4">
                <label class="text-[#849495] text-sm mb-2 block">Email Address</label>
                <input type="email" name="email" class="input-field" placeholder="Enter your email" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            
            <div class="mb-4">
                <label class="text-[#849495] text-sm mb-2 block">Password</label>
                <input type="password" name="password" class="input-field" placeholder="Enter your password" required>
            </div>
            
            <?php if ($show_captcha): ?>
            <!-- Simple Math CAPTCHA -->
            <div class="captcha-box mb-4">
                <p class="text-sm text-[#849495] mb-2">Security Check</p>
                <div class="flex items-center gap-4">
                    <span class="math">
                        <?php 
                        $num1 = rand(1, 10);
                        $num2 = rand(1, 10);
                        $_SESSION['captcha_result'] = $num1 + $num2;
                        echo $num1 . ' + ' . $num2 . ' = ';
                        ?>
                    </span>
                    <input type="number" name="captcha" placeholder="?" required>
                </div>
            </div>
            <?php endif; ?>
            
            <button type="submit" class="btn-primary">Sign In</button>
        </form>
        
        <div class="mt-6 text-center">
            <p class="text-[#849495] text-sm">
                Don't have an account? 
                <a href="../register.php" class="text-[#00dbe9] hover:underline">Sign Up</a>
            </p>
            <p class="text-[#849495] text-xs mt-2">
                <a href="#" class="hover:text-[#00dbe9]">Forgot Password?</a>
            </p>
        </div>
        
        <div class="mt-6 pt-6 border-t border-white/5 text-center">
            <p class="text-[#849495]/50 text-xs">
                <!-- Default: admin@lumina.com / 123456 -->
            </p>
        </div>
        
        <?php endif; ?>
    </div>

    <script>
        function switchLogin(type) {
            document.getElementById('login_type').value = type;
            
            // Update tabs
            document.getElementById('adminTab').className = type === 'admin' 
                ? 'tab-btn active' 
                : 'tab-btn';
            document.getElementById('userTab').className = type === 'user' 
                ? 'tab-btn active' 
                : 'tab-btn';
        }
    </script>
</body>
</html>