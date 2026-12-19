<?php
/**
 * Create Service API
 */

session_start();
require_once '../../config/database.php';
require_once '../../config/config.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

// Check authentication
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (empty($input['service_name'])) {
    jsonResponse(['success' => false, 'message' => 'Service name is required'], 400);
}

try {
    $sql = "INSERT INTO services (service_name, description, icon, price_range, duration, image_id, is_active, display_order) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $params = [
        sanitize($input['service_name']),
        sanitize($input['description'] ?? ''),
        sanitize($input['icon'] ?? 'fas fa-tooth'),
        sanitize($input['price_range'] ?? ''),
        sanitize($input['duration'] ?? ''),
        !empty($input['image_id']) ? (int)$input['image_id'] : null,
        isset($input['is_active']) ? (int)$input['is_active'] : 1,
        isset($input['display_order']) ? (int)$input['display_order'] : 0
    ];
    
    $serviceId = insertAndGetId($pdo, $sql, $params);
    
    logActivity($pdo, $_SESSION['user_id'], 'create', "Created service: {$input['service_name']}", 'services', $serviceId);
    
    jsonResponse(['success' => true, 'message' => 'Service created successfully', 'id' => $serviceId]);
    
} catch (Exception $e) {
    error_log("Create service error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to create service'], 500);
}
?>
