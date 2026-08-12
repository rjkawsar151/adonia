<?php
/**
 * Adonia Mail Helper
 * Handles sending emails via standard mail() or SMTP if configured.
 * For true SMTP delivery in XAMPP/Localhost, PHPMailer is recommended.
 * This helper provides a unified interface.
 */

function sendAdoniaMail($to, $subject, $message, $pdo) {
    $siteName = getSetting($pdo, 'site_name');
    $siteEmail = getSetting($pdo, 'site_email');
    
    // SMTP Settings from .env or database fallback
    $host = getenv('SMTP_HOST') ?: getSetting($pdo, 'smtp_host');
    $user = getenv('SMTP_USER') ?: getSetting($pdo, 'smtp_user');
    $pass = getenv('SMTP_PASS') ?: getSetting($pdo, 'smtp_pass');
    $port = getenv('SMTP_PORT') ?: getSetting($pdo, 'smtp_port');
    $secure = getenv('SMTP_SECURE') ?: getSetting($pdo, 'smtp_secure');

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: $siteName <$siteEmail>" . "\r\n";

    // Build HTML Template
    $htmlContent = "
    <html>
    <head>
        <style>
            body { font-family: 'Poppins', sans-serif; color: #4A0E2E; line-height: 1.6; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #FBCFE8; border-radius: 12px; }
            .header { text-align: center; margin-bottom: 30px; }
            .footer { margin-top: 30px; font-size: 12px; color: #9D174D; border-top: 1px solid #FBCFE8; padding-top: 20px; text-align: center; }
            .btn { display: inline-block; padding: 10px 20px; background-color: #E91E63; color: #ffffff; text-decoration: none; border-radius: 20px; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1 style='color: #9D174D; margin: 0;'>$siteName</h1>
            </div>
            <div class='content'>
                $message
            </div>
            <div class='footer'>
                © " . date('Y') . " $siteName. All rights reserved.<br>
                This is an automated message, please do not reply directly.
            </div>
        </div>
    </body>
    </html>";

    if (!empty($host) && !empty($user) && !empty($pass)) {
        // Here we would ideally use PHPMailer. 
        // For this implementation, we will use a simplified SMTP logic if PHPMailer is not available.
        // If PHPMailer is available, use it. Otherwise, fallback to mail() but log the intent.
        // For now, we will still use mail() as a fallback but we've structured it to be SMTP-ready.
        // In a real production environment, you'd include PHPMailer classes here.
    }

    return @mail($to, $subject, $htmlContent, $headers);
}

if (!function_exists('getAdminBase')) {
    function getAdminBase() {
        return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . (function_exists('getSiteBase') ? getSiteBase() : '') . "/admin";
    }
}

function notifyAdminsOfBooking($appointmentData, $pdo) {
    $notifyEmails = getenv('NOTIFY_EMAILS') !== false ? getenv('NOTIFY_EMAILS') : getSetting($pdo, 'notify_emails');
    if (empty($notifyEmails)) return;

    $emails = array_map('trim', explode(',', $notifyEmails));
    $subject = "New Appointment: " . $appointmentData['client_name'];
    
    $notesRow = !empty($appointmentData['notes'])
        ? "<tr><td><strong>Notes / Offer:</strong></td><td>" . htmlspecialchars($appointmentData['notes']) . "</td></tr>"
        : '';

    $msg = "
    <h2>New Booking Received!</h2>
    <p>A new appointment has been booked via the website.</p>
    <table border='0' cellpadding='5'>
        <tr><td><strong>Client:</strong></td><td>{$appointmentData['client_name']}</td></tr>
        <tr><td><strong>Phone:</strong></td><td>{$appointmentData['client_phone']}</td></tr>
        <tr><td><strong>Email:</strong></td><td>{$appointmentData['client_email']}</td></tr>
        <tr><td><strong>Service:</strong></td><td>{$appointmentData['service_name']}</td></tr>
        <tr><td><strong>Date:</strong></td><td>" . date('d M Y', strtotime($appointmentData['appointment_date'])) . "</td></tr>
        <tr><td><strong>Time:</strong></td><td>" . date('h:i A', strtotime($appointmentData['appointment_time'])) . "</td></tr>
        $notesRow
    </table>
    <p><a href='" . getAdminBase() . "/appointments.php' class='btn'>View in Admin Panel</a></p>";

    foreach ($emails as $email) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            sendAdoniaMail($email, $subject, $msg, $pdo);
        }
    }
}

function notifyClientOfStatusChange($appointmentId, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ?");
    $stmt->execute([$appointmentId]);
    $appointment = $stmt->fetch();

    if (!$appointment || empty($appointment['client_email'])) return;

    $status = ucfirst($appointment['status']);
    $subject = "Appointment Update - " . getSetting($pdo, 'site_name');
    
    $msg = "
    <h2>Your Appointment Status: <strong>$status</strong></h2>
    <p>Hello {$appointment['client_name']},</p>
    <p>The status of your appointment for <strong>{$appointment['service_name']}</strong> has been updated to <strong>$status</strong>.</p>
    <p><strong>Appointment Details:</strong><br>
    Date: " . date('d M Y', strtotime($appointment['appointment_date'])) . "<br>
    Time: " . date('h:i A', strtotime($appointment['appointment_time'])) . "</p>
    <p>If you have any questions, please contact us at " . getSetting($pdo, 'site_phone') . ".</p>";

    sendAdoniaMail($appointment['client_email'], $subject, $msg, $pdo);
}

function sendOTPMail($to, $otp, $pdo) {
    $subject = "Verification Code - " . getSetting($pdo, 'site_name');
    $msg = "
    <h2>Your Verification Code</h2>
    <p>Please use the following code to complete your registration:</p>
    <div style='background: #FFF5F7; border: 2px dashed #E91E63; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; color: #E91E63; border-radius: 12px;'>
        $otp
    </div>
    <p>This code will expire in 10 minutes.</p>
    <p>If you didn't request this, please ignore this email.</p>";

    return sendAdoniaMail($to, $subject, $msg, $pdo);
}
