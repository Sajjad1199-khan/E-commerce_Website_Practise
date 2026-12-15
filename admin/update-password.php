<?php
// admin/update-password.php
require_once '../config/database.php';

$email = 'admin@lumina.com';
$new_password = 'admin123';

// Generate new hash
$hash = password_hash($new_password, PASSWORD_DEFAULT);

// Update database
$stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
$result = $stmt->execute([$hash, $email]);

if ($result) {
    echo "✅ Password updated successfully!<br>";
    echo "Email: " . $email . "<br>";
    echo "Password: " . $new_password . "<br>";
    echo "New Hash: " . $hash . "<br><br>";
    
    // Verify the new password
    $verify = password_verify($new_password, $hash);
    echo "Verification: " . ($verify ? '✅ SUCCESS' : '❌ FAILED');
} else {
    echo "❌ Failed to update password.";
}
?>