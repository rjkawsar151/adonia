<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdminLoggedIn() {
    $roles = ['admin', 'manager', 'customer_support'];
    return isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], $roles);
}

function hasPermission($permission) {
    if (!isset($_SESSION['user_role'])) return false;
    $role = $_SESSION['user_role'];

    // Admin has all permissions
    if ($role === 'admin') return true;

    // Manager permissions: can control everything except site and smtp settings
    if ($role === 'manager') {
        $forbidden = ['settings', 'users']; // Settings includes site and smtp
        return !in_array($permission, $forbidden);
    }

    // Customer Support permissions: bookings, user submission, offers
    if ($role === 'customer_support') {
        $allowed = ['bookings', 'submissions', 'user_images', 'offers', 'dashboard'];
        return in_array($permission, $allowed);
    }

    return false;
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . getSiteBase() . '/login.php');
        exit;
    }
}

function requirePermission($permission) {
    requireAdminLogin();
    if (!hasPermission($permission)) {
        header('Location: ' . getAdminBase() . '/dashboard.php');
        exit;
    }
}

if (!function_exists('getSiteBase')) {
    function getSiteBase() {
        $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
        $dir = str_replace('\\', '/', __DIR__);
        $base = str_replace('/config', '', str_replace($docRoot, '', $dir));
        return $base;
    }
}

if (!function_exists('getAdminBase')) {
    function getAdminBase() {
        return getSiteBase() . '/admin';
    }
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($str) {
    return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
}

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
