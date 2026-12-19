<?php
/**
 * List Services API
 * Returns all active services (public endpoint)
 */

require_once '../../config/database.php';
require_once '../../config/config.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    // Get all active services
    $sql = "SELECT s.*, m.file_path as image_path 
            FROM services s 
            LEFT JOIN media_library m ON s.image_id = m.id 
            WHERE s.is_active = 1 
            ORDER BY s.display_order, s.service_name";
    
    $services = getRows($pdo, $sql);
    
    // Add image URLs
    foreach ($services as &$service) {
        if ($service['image_path']) {
            $service['image_url'] = SITE_URL . '/' . $service['image_path'];
        } else {
            $service['image_url'] = null;
        }
    }
    
    jsonResponse([
        'success' => true,
        'services' => $services
    ]);
    
} catch (Exception $e) {
    error_log("List services error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to retrieve services'], 500);
}
?>
