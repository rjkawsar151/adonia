<?php
require_once __DIR__ . '/../config/db.php';

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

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
