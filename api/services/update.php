<?php
/**
 * Update Service API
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

if (empty($input['id']) || empty($input['service_name'])) {
    jsonResponse(['success' => false, 'message' => 'Service ID and name are required'], 400);
}

try {
    $sql = "UPDATE services SET 
            service_name = ?, 
            description = ?, 
            icon = ?, 
            price_range = ?, 
            duration = ?, 
            image_id = ?, 
            is_active = ?, 
            display_order = ? 
            WHERE id = ?";
    
    $params = [
        sanitize($input['service_name']),
        sanitize($input['description'] ?? ''),
        sanitize($input['icon'] ?? 'fas fa-tooth'),
        sanitize($input['price_range'] ?? ''),
        sanitize($input['duration'] ?? ''),
        !empty($input['image_id']) ? (int)$input['image_id'] : null,
        isset($input['is_active']) ? (int)$input['is_active'] : 1,
        isset($input['display_order']) ? (int)$input['display_order'] : 0,
        (int)$input['id']
    ];
    
    executeQuery($pdo, $sql, $params);
    
    logActivity($pdo, $_SESSION['user_id'], 'update', "Updated service: {$input['service_name']}", 'services', $input['id']);
    
    jsonResponse(['success' => true, 'message' => 'Service updated successfully']);
    
} catch (Exception $e) {
    error_log("Update service error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to update service'], 500);
}
?>
