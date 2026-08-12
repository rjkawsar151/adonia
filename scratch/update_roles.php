<?php
require_once 'config/db.php';

try {
    // Change role column to varchar to be more flexible, or update enum
    $pdo->exec("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) DEFAULT 'customer'");
    echo "User roles updated successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
