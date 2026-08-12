<?php
require_once 'config/db.php';

$tables_stmt = $pdo->query("SHOW TABLES");
$tables = $tables_stmt->fetchAll(PDO::FETCH_NUM);

foreach ($tables as $table) {
    echo "TABLE: " . $table[0] . "\n";
    $columns_stmt = $pdo->query("DESCRIBE " . $table[0]);
    $columns = $columns_stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $col) {
        echo "  " . $col['Field'] . " - " . $col['Type'] . "\n";
    }
    echo "\n";
}
