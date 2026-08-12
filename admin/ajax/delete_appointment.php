<?php
require_once '../../config/db.php';
require_once '../../config/auth.php';
requireAdminLogin();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $pdo->prepare("DELETE FROM appointments WHERE id=?")->execute([$id]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
