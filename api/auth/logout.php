<?php
/**
 * Logout API
 * Handles user logout
 */

session_start();
require_once '../../config/database.php';
require_once '../../config/config.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    jsonResponse(['success' => false, 'message' => 'Not logged in'], 401);
}

try {
    // Log activity
    if (isset($_SESSION['user_id'])) {
        logActivity($pdo, $_SESSION['user_id'], 'logout', 'User logged out');
    }
    
    // Destroy session
    session_unset();
    session_destroy();
    
    jsonResponse(['success' => true, 'message' => 'Logout successful']);
    
} catch (Exception $e) {
    error_log("Logout error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'An error occurred during logout'], 500);
}
?>
