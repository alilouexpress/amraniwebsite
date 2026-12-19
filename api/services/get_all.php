<?php
/**
 * Get All Services API (Admin)
 */

session_start();
require_once '../../config/database.php';
require_once '../../config/config.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

try {
    $sql = "SELECT * FROM services ORDER BY display_order, service_name";
    $services = getRows($pdo, $sql);
    
    jsonResponse(['success' => true, 'services' => $services]);
    
} catch (Exception $e) {
    error_log("Get all services error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to retrieve services'], 500);
}
?>
