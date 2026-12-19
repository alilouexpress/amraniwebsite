<?php
/**
 * Create Case API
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

if (empty($input['case_title'])) {
    jsonResponse(['success' => false, 'message' => 'Case title is required'], 400);
}

try {
    $sql = "INSERT INTO before_after_cases (case_title, description, before_image_id, after_image_id, service_id, is_visible, display_order) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $params = [
        sanitize($input['case_title']),
        sanitize($input['description'] ?? ''),
        !empty($input['before_image_id']) ? (int)$input['before_image_id'] : null,
        !empty($input['after_image_id']) ? (int)$input['after_image_id'] : null,
        !empty($input['service_id']) ? (int)$input['service_id'] : null,
        isset($input['is_visible']) ? (int)$input['is_visible'] : 1,
        isset($input['display_order']) ? (int)$input['display_order'] : 0
    ];
    
    $caseId = insertAndGetId($pdo, $sql, $params);
    
    logActivity($pdo, $_SESSION['user_id'], 'create', "Created case: {$input['case_title']}", 'before_after_cases', $caseId);
    
    jsonResponse(['success' => true, 'message' => 'Case created successfully', 'id' => $caseId]);
    
} catch (Exception $e) {
    error_log("Create case error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to create case'], 500);
}
?>
