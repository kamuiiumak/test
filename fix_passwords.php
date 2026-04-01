<?php
require_once 'includes/db.php';

$new_hash = password_hash('password123', PASSWORD_BCRYPT, ['cost' => 12]);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ?, failed_attempts = 0 WHERE role IN ('admin', 'teacher', 'student')");
    $stmt->execute([$new_hash]);
    
    // Also clear login attempts
    $pdo->exec("DELETE FROM login_attempts");
    
    echo "SUCCESS: Passwords updated. Hash: $new_hash\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
