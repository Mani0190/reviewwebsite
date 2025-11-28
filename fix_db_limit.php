<?php
require 'config.php';

try {
    $sql = "ALTER TABLE `tasks` ADD COLUMN `submission_limit` INT(11) DEFAULT NULL AFTER `link`;";
    $pdo->exec($sql);
    echo "Column submission_limit added successfully.";
} catch (PDOException $e) {
    echo "Error updating table: " . $e->getMessage();
}
?>
