<?php
require_once '../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Name and message are required.']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$name, $email, $phone, $subject, $message]);

// Trigger Conversions API event: Contact
@require_once '../includes/meta_capi_helper.php';
if (function_exists('send_meta_capi_event')) {
    $userData = [
        'email' => $email,
        'phone' => $phone,
        'full_name' => $name
    ];
    send_meta_capi_event('Contact', $userData);
}

echo json_encode(['success' => true, 'message' => 'Your message has been sent! We will reply shortly.']);

