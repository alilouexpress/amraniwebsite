<?php
/**
 * Get Settings API
 * Returns all site settings grouped by category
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
    // Get all settings
    $sql = "SELECT setting_key, setting_value, setting_type, category FROM site_settings ORDER BY category, setting_key";
    $settings = getRows($pdo, $sql);
    
    // Group settings by category
    $grouped = [];
    foreach ($settings as $setting) {
        $category = $setting['category'];
        if (!isset($grouped[$category])) {
            $grouped[$category] = [];
        }
        $grouped[$category][$setting['setting_key']] = [
            'value' => $setting['setting_value'],
            'type' => $setting['setting_type']
        ];
    }
    
    jsonResponse([
        'success' => true,
        'settings' => $grouped
    ]);
    
} catch (Exception $e) {
    error_log("Get settings error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to retrieve settings'], 500);
}
?>
