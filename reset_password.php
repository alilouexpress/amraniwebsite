<?php
/**
 * Reset Admin Password
 * Run this file once to reset the admin password to 'admin123'
 */

require_once 'config/database.php';

// Generate new password hash
$newPassword = 'admin123';
$passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);

echo "Generated hash: " . $passwordHash . "\n\n";

// Update admin user
$sql = "UPDATE users SET password_hash = ? WHERE username = 'admin'";
$stmt = $pdo->prepare($sql);
$result = $stmt->execute([$passwordHash]);

if ($result) {
    echo "✓ Password updated successfully!\n";
    echo "Username: admin\n";
    echo "Password: admin123\n\n";
    
    // Verify it works
    $checkSql = "SELECT password_hash FROM users WHERE username = 'admin'";
    $checkStmt = $pdo->query($checkSql);
    $user = $checkStmt->fetch();
    
    if (password_verify($newPassword, $user['password_hash'])) {
        echo "✓ Password verification: SUCCESS\n";
    } else {
        echo "✗ Password verification: FAILED\n";
    }
} else {
    echo "✗ Failed to update password\n";
}

echo "\nYou can now delete this file for security.\n";
?>
