<?php
require 'config.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS `customer_proofs` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `customer_link_id` int(11) NOT NULL,
      `screenshot` varchar(255) NOT NULL,
      `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      FOREIGN KEY (`customer_link_id`) REFERENCES `customer_links`(`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    $pdo->exec($sql);
    echo "Table customer_proofs created successfully.";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
