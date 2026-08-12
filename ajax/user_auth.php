<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once '../config/db.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'send_otp') {
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($pass)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
        exit;
    }

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already registered.']);
        exit;
    }

    $otp = str_pad(mt_rand(100000, 999999), 6, '0', STR_PAD_LEFT);
    require_once '../includes/mail_helper.php';
    
    if (sendOTPMail($email, $otp, $pdo)) {
        $_SESSION['reg_data'] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'pass' => password_hash($pass, PASSWORD_DEFAULT),
            'otp' => $otp,
            'time' => time()
        ];
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send OTP. Please try again.']);
    }
    exit;
}

if ($action === 'verify_register') {
    $otp = trim($_POST['otp'] ?? '');
    $data = $_SESSION['reg_data'] ?? null;

    if (!$data || $otp !== $data['otp']) {
        echo json_encode(['success' => false, 'message' => 'Invalid or expired OTP.']);
        exit;
    }

    // Check if expired (10 mins)
    if (time() - $data['time'] > 600) {
        unset($_SESSION['reg_data']);
        echo json_encode(['success' => false, 'message' => 'OTP expired. Please try again.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password, role, is_verified) VALUES (?,?,?,?,?,?)");
    if ($stmt->execute([$data['name'], $data['email'], $data['phone'], $data['pass'], 'customer', 1])) {
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_name'] = $data['name'];
        $_SESSION['user_email'] = $data['email'];
        $_SESSION['user_role'] = 'customer';
        unset($_SESSION['reg_data']);

        // Trigger Conversions API event: CompleteRegistration
        @require_once '../includes/meta_capi_helper.php';
        if (function_exists('send_meta_capi_event')) {
            $userData = [
                'email' => $_SESSION['user_email'],
                'phone' => $data['phone'],
                'full_name' => $_SESSION['user_name']
            ];
            send_meta_capi_event('CompleteRegistration', $userData);
        }

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Final registration failed.']);
    }
    exit;
}

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (empty($email) || empty($pass)) {
        echo json_encode(['success' => false, 'message' => 'Email and password required.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        $redirect = ($user['role'] === 'admin') ? 'admin/dashboard.php' : 'user_dashboard.php';
        echo json_encode(['success' => true, 'redirect' => $redirect]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    }
}

if ($action === 'google_login') {
    $token = $_POST['token'] ?? ($_REQUEST['token'] ?? '');

    if (empty($token)) {
        echo json_encode(['success' => false, 'message' => 'Token missing.']);
        exit;
    }

    // Verify token with Google's tokeninfo endpoint
    $url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $token;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$response) {
        echo json_encode(['success' => false, 'message' => 'Failed to verify Google account.']);
        exit;
    }
    
    $payload = json_decode($response, true);

    if (isset($payload['email'])) {
        $email = $payload['email'];
        $name = $payload['name'] ?? 'Google User';
        $google_id = $payload['sub'];

        // Check if user exists by email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            // Register new user
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, google_id, role, is_verified) VALUES (?, ?, ?, 'customer', 1)");
            $stmt->execute([$name, $email, $google_id]);
            $userId = $pdo->lastInsertId();
            $role = 'customer';

            // Trigger Conversions API event: CompleteRegistration
            @require_once '../includes/meta_capi_helper.php';
            if (function_exists('send_meta_capi_event')) {
                $userData = [
                    'email' => $email,
                    'full_name' => $name
                ];
                send_meta_capi_event('CompleteRegistration', $userData);
            }
        } else {
            // Login existing user, update google_id if missing
            if (empty($user['google_id'])) {
                $stmt = $pdo->prepare("UPDATE users SET google_id = ? WHERE id = ?");
                $stmt->execute([$google_id, $user['id']]);
            }
            $userId = $user['id'];
            $name = $user['full_name'];
            $role = $user['role'];
        }

        // Set session
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = $role;

        $redirect = ($role === 'admin') ? 'admin/dashboard.php' : 'user_dashboard.php';
        echo json_encode(['success' => true, 'redirect' => $redirect]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid Google account data.']);
    }
}
