<?php
require 'config.php';

// Create Admin User
$username = 'admin';
$password = 'mani1212';
$role = 'admin';
$mobile = '0000000000';

// Check if admin exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() == 0) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, mobile) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$username, $hashed_password, $role, $mobile])) {
        echo "Admin user created successfully.<br>";
    } else {
        echo "Error creating admin user.<br>";
    }
} else {
    echo "Admin user already exists.<br>";
}

echo "Setup complete. Please ensure you have imported database.sql into your MySQL database 'review_app'.";
?>
