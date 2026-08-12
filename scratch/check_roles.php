<?php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
