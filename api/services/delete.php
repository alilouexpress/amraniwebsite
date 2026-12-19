<?php
/**
 * Delete Service API
 */

session_start();
require_once '../../config/database.php';
require_once '../../config/config.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (empty($input['id'])) {
    jsonResponse(['success' => false, 'message' => 'Service ID is required'], 400);
}

try {
    // Check if service has appointments
    $check = getRow($pdo, "SELECT COUNT(*) as count FROM appointments WHERE service_id = ?", [$input['id']]);
    
    if ($check['count'] > 0) {
        // Soft delete instead
        executeQuery($pdo, "UPDATE services SET is_active = 0 WHERE id = ?", [$input['id']]);
        $message = 'Service deactivated (has existing appointments)';
    } else {
        // Hard delete
        executeQuery($pdo, "DELETE FROM services WHERE id = ?", [$input['id']]);
        $message = 'Service deleted successfully';
    }
    
    logActivity($pdo, $_SESSION['user_id'], 'delete', "Deleted/Deactivated service ID: {$input['id']}", 'services', $input['id']);
    
    jsonResponse(['success' => true, 'message' => $message]);
    
} catch (Exception $e) {
    error_log("Delete service error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to delete service'], 500);
}
?>
