<?php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';
$userId = $_SESSION['user_id'];

if ($action === 'suggestion') {
    $msg = trim($_POST['message'] ?? '');
    if (empty($msg)) {
        echo json_encode(['success' => false, 'message' => 'Message is empty']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO suggestions (user_id, message) VALUES (?, ?)");
    if ($stmt->execute([$userId, $msg])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save suggestion']);
    }
}

if ($action === 'upload') {
    if (empty($_FILES['image']['name'])) {
        echo json_encode(['success' => false, 'message' => 'Please select an image']);
        exit;
    }

    $uploadDir = '../uploads/user_gallery/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $fileName = 'user_' . $userId . '_' . time() . '.' . $ext;
    $dbPath = 'uploads/user_gallery/' . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
        $title   = trim($_POST['title'] ?? '');
        $caption = trim($_POST['caption'] ?? '');
        $stmt = $pdo->prepare("INSERT INTO user_images (user_id, image_path, title, caption, publisher_name) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$userId, $dbPath, $title, $caption, $_SESSION['user_name']])) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Upload failed']);
    }
}

if ($action === 'update_profile') {
    $full_name  = trim($_POST['full_name'] ?? '');
    $birth_date = $_POST['birth_date'] ?? null;
    $address    = trim($_POST['address'] ?? '');
    
    if (empty($full_name)) {
        echo json_encode(['success' => false, 'message' => 'Name is required']);
        exit;
    }

    $profile_image = null;
    if (!empty($_FILES['profile_image']['name'])) {
        $uploadDir = '../uploads/profiles/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $fileName = 'profile_' . $userId . '_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadDir . $fileName)) {
            $profile_image = 'uploads/profiles/' . $fileName;
        }
    }

    $sql = "UPDATE users SET full_name = ?, birth_date = ?, address = ?";
    $params = [$full_name, $birth_date, $address];
    
    if ($profile_image) {
        $sql .= ", profile_image = ?";
        $params[] = $profile_image;
    }
    
    $sql .= " WHERE id = ?";
    $params[] = $userId;
    
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($params)) {
        $_SESSION['user_name'] = $full_name; // Update session
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
    }
}
