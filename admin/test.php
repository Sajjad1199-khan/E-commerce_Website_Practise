<?php
// admin/test.php
require_once '../config/database.php';

echo "<h2>Debugging Admin Login</h2>";

// Check if user exists
$email = 'admin@lumina.com';
$user = getUserByEmail($email);

if ($user) {
    echo "✅ User found!<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Role: " . $user['role'] . "<br>";
    echo "Password Hash: " . $user['password_hash'] . "<br><br>";
    
    // Test password verification
    $password = 'admin123';
    $verify = password_verify($password, $user['password_hash']);
    echo "Password: " . $password . "<br>";
    echo "Password Verify: " . ($verify ? '✅ TRUE' : '❌ FALSE') . "<br><br>";
    
    // Test authenticateUser function
    $auth_user = authenticateUser($email, $password);
    echo "authenticateUser result: " . ($auth_user ? '✅ SUCCESS' : '❌ FAILED') . "<br>";
    
    if ($auth_user) {
        echo "User role: " . $auth_user['role'] . "<br>";
        echo "Is admin: " . ($auth_user['role'] === 'admin' ? '✅ YES' : '❌ NO') . "<br>";
    }
} else {
    echo "❌ User NOT found!<br>";
    echo "Please insert admin user in database.";
}
?>