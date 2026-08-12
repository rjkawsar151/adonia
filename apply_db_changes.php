<?php
require_once 'config/db.php';

try {
    // 1. Update Working Hours
    $pdo->prepare("UPDATE site_settings SET setting_value = '10AM–10PM All Days' WHERE setting_key = 'working_hours'")->execute();
    echo "Working hours updated.\n";

    // 2. Create Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20),
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Users table created.\n";

    // 3. Create Suggestions Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS suggestions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Suggestions table created.\n";

    // 4. Create Offers Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS offers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        is_active TINYINT(1) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Offers table created.\n";

    // 5. Create User Images Table (for gallery submission)
    $pdo->exec("CREATE TABLE IF NOT EXISTS user_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        image_path VARCHAR(255) NOT NULL,
        caption VARCHAR(255),
        is_approved TINYINT(1) DEFAULT 0,
        publisher_name VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "User images table created.\n";

    // 6. Add SMTP Settings placeholders
    $smtp_settings = [
        'smtp_host' => '',
        'smtp_port' => '587',
        'smtp_user' => '',
        'smtp_pass' => '',
        'smtp_secure' => 'tls',
        'notify_emails' => ''
    ];
    foreach ($smtp_settings as $key => $val) {
        $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES (?, ?)")->execute([$key, $val]);
    }
    echo "SMTP settings initialized.\n";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
