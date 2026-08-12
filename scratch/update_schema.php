<?php
require_once 'config/db.php';

try {
    // Add columns to users table
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) DEFAULT NULL");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS birth_date DATE DEFAULT NULL");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS address TEXT DEFAULT NULL");
    echo "Users table updated.\n";

    // Add title column to gallery table
    $pdo->exec("ALTER TABLE gallery ADD COLUMN IF NOT EXISTS title VARCHAR(255) DEFAULT NULL");
    echo "Gallery table updated.\n";

    // Add title column to user_images table
    $pdo->exec("ALTER TABLE user_images ADD COLUMN IF NOT EXISTS title VARCHAR(255) DEFAULT NULL");
    echo "User images table updated.\n";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
