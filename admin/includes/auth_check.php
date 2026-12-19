<?php
/**
 * Authentication Check Middleware
 * Include this file at the top of protected admin pages
 */

require_once dirname(__DIR__, 2) . '/config/config.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Check session timeout
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    header('Location: login.php?timeout=1');
    exit;
}

// Update last activity time
$_SESSION['login_time'] = time();

// Set user variables for easy access
$current_user_id = $_SESSION['user_id'] ?? null;
$current_username = $_SESSION['username'] ?? null;
$current_role = $_SESSION['role'] ?? null;
$current_full_name = $_SESSION['full_name'] ?? null;
?>
