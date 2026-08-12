<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

/**
 * Unified response function to ensure clean JSON output
 */
function sendResponse($success, $message, $extra = []) {
    ob_clean();
    header('Content-Type: application/json');
    $response = array_merge(['success' => $success, 'message' => $message], $extra);
    echo json_encode($response);
    ob_end_flush();
    exit;
}

try {
    require_once '../config/db.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(false, 'Invalid request method.');
    }

    $name  = trim($_POST['client_name'] ?? '');
    $phone = trim($_POST['client_phone'] ?? '');
    $email = trim($_POST['client_email'] ?? '');
    $sid   = (int)($_POST['service_id'] ?? 0);
    $date  = trim($_POST['appointment_date'] ?? '');
    $time  = trim($_POST['appointment_time'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // Validation
    if (empty($name) || empty($phone) || empty($date) || empty($time)) {
        sendResponse(false, 'Please fill in all required fields.');
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) < strtotime(date('Y-m-d'))) {
        sendResponse(false, 'Please select a valid future date.');
    }

    // Get service name
    $svcName = '';
    if ($sid > 0) {
        $svcStmt = $pdo->prepare("SELECT name FROM services WHERE id = ? AND is_active = 1");
        $svcStmt->execute([$sid]);
        $svc = $svcStmt->fetch();
        if ($svc) $svcName = $svc['name'];
    }

    // Insert booking
    $stmt = $pdo->prepare("INSERT INTO appointments (client_name, client_email, client_phone, service_id, service_name, appointment_date, appointment_time, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $sid ?: null, $svcName, $date, $time, $notes]);

    // --- NOTIFICATIONS ---
    // Use @ to suppress any warnings during inclusion/mailing
    @require_once '../includes/mail_helper.php';
    @require_once '../config/auth.php';

    @require_once '../includes/meta_capi_helper.php';

    $appointmentData = [

        'client_name'      => $name,
        'client_email'     => $email,
        'client_phone'     => $phone,
        'service_name'     => $svcName,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'notes'            => $notes,
    ];

    // Notify Admin(s)
    if (function_exists('notifyAdminsOfBooking')) {
        @notifyAdminsOfBooking($appointmentData, $pdo);
    }

    // Notify Client (Confirmation)
    if (!empty($email) && function_exists('sendAdoniaMail')) {
        $siteName = getSetting($pdo, 'site_name');
        $subject = "Booking Confirmed - $siteName";
        $notesLine = !empty($notes) ? "\nNotes: $notes" : '';
        $msg = "<h2>Thank you for booking with us!</h2>
                <p>Hi $name, your appointment for <strong>$svcName</strong> has been received and is currently <strong>Pending</strong> confirmation.</p>
                <p><strong>Details:</strong><br>Date: $date<br>Time: $time$notesLine</p>
                <p>We will contact you shortly if any changes are needed.</p>";
        @sendAdoniaMail($email, $subject, $msg, $pdo);
    }

    $adminPhone = getSetting($pdo, 'whatsapp');
    $siteName   = getSetting($pdo, 'site_name');

    // WhatsApp Notification URL
    $notesLine = !empty($notes) ? "\nNotes/Offer: $notes" : '';
    $waMsg = "New Appointment at $siteName\n" .
             "Client: $name\n" .
             "Phone: $phone\n" .
             "Service: $svcName\n" .
             "Date: $date\n" .
             "Time: $time" . $notesLine;
    $waLink = "https://wa.me/" . preg_replace('/\D/', '', $adminPhone) . "?text=" . urlencode($waMsg);

    // Trigger Conversions API event: Schedule
    if (function_exists('send_meta_capi_event')) {
        $userData = [
            'email' => $email,
            'phone' => $phone,
            'full_name' => $name
        ];
        $customData = [
            'content_name' => $svcName,
            'content_type' => 'product'
        ];
        send_meta_capi_event('Schedule', $userData, $customData);
    }

    sendResponse(true, 'Appointment booked! We will confirm shortly.', ['whatsapp_link' => $waLink]);

} catch (Exception $e) {
    sendResponse(false, 'Internal error: ' . $e->getMessage());
} catch (Error $e) {
    sendResponse(false, 'Fatal error: ' . $e->getMessage());
}
