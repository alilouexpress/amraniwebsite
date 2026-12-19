<?php
/**
 * Check Authentication API
 * Verifies session and returns user info
 */

session_start();
require_once '../../config/config.php';

header('Content-Type: application/json');

// Check session timeout
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    jsonResponse(['success' => false, 'message' => 'Session expired'], 401);
}

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    jsonResponse(['success' => false, 'message' => 'Not authenticated'], 401);
}

// Return user info
jsonResponse([
    'success' => true,
    'authenticated' => true,
    'user' => [
        'id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'role' => $_SESSION['role'] ?? null,
        'full_name' => $_SESSION['full_name'] ?? null
    ]
]);
?>
