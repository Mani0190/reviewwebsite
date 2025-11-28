<?php
require 'config.php';

try {
    $pdo->exec("ALTER TABLE user_plans ADD COLUMN transaction_id VARCHAR(100) DEFAULT NULL AFTER plan_id");
    echo "Column 'transaction_id' added successfully.";
} catch (PDOException $e) {
    echo "Error or column might already exist: " . $e->getMessage();
}
?>
