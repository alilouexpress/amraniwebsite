<?php
/**
 * Get All Cases API (Admin)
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
    $sql = "SELECT c.*, 
            mb.file_path as before_image_path,
            ma.file_path as after_image_path,
            s.service_name
            FROM before_after_cases c
            LEFT JOIN media_library mb ON c.before_image_id = mb.id
            LEFT JOIN media_library ma ON c.after_image_id = ma.id
            LEFT JOIN services s ON c.service_id = s.id
            ORDER BY c.display_order, c.created_at DESC";
            
    $cases = getRows($pdo, $sql);
    
    // Add full URLs
    foreach ($cases as &$case) {
        $case['before_image_url'] = $case['before_image_path'] ? SITE_URL . '/' . $case['before_image_path'] : null;
        $case['after_image_url'] = $case['after_image_path'] ? SITE_URL . '/' . $case['after_image_path'] : null;
    }
    
    jsonResponse(['success' => true, 'cases' => $cases]);
    
} catch (Exception $e) {
    error_log("Get all cases error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to retrieve cases'], 500);
}
?>
