<?php
require 'config.php';

$username = 'admin';
$password = 'mani1212';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user) {
    // Update password
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    if ($stmt->execute([$hashed_password, $user['id']])) {
        echo "Admin password reset to 'mani1212' successfully.";
    } else {
        echo "Error updating password.";
    }
} else {
    // Create admin
    $role = 'admin';
    $mobile = '0000000000';
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, mobile) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$username, $hashed_password, $role, $mobile])) {
        echo "Admin user created with password 'mani1212'.";
    } else {
        echo "Error creating admin user.";
    }
}
?>
