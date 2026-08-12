<?php
require_once 'config/db.php';

try {
    $result = $pdo->query("SHOW COLUMNS FROM users LIKE 'google_id'");
    $exists = $result->fetch();

    if (!$exists) {
        $pdo->exec("ALTER TABLE users ADD COLUMN google_id VARCHAR(255) DEFAULT NULL AFTER email");
        echo "Column 'google_id' added successfully.\n";
    } else {
        echo "Column 'google_id' already exists.\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
