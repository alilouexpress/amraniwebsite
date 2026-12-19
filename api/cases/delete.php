<?php
/**
 * Delete Case API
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
    jsonResponse(['success' => false, 'message' => 'Case ID is required'], 400);
}

try {
    executeQuery($pdo, "DELETE FROM before_after_cases WHERE id = ?", [$input['id']]);
    
    logActivity($pdo, $_SESSION['user_id'], 'delete', "Deleted case ID: {$input['id']}", 'before_after_cases', $input['id']);
    
    jsonResponse(['success' => true, 'message' => 'Case deleted successfully']);
    
} catch (Exception $e) {
    error_log("Delete case error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to delete case'], 500);
}
?>
