<?php
/**
 * Update Settings API
 * Updates site settings (theme, contact info, etc.)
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

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['settings']) || !is_array($input['settings'])) {
    jsonResponse(['success' => false, 'message' => 'Invalid settings data'], 400);
}

try {
    $pdo->beginTransaction();
    
    $updated = 0;
    foreach ($input['settings'] as $key => $value) {
        // Sanitize key
        $key = sanitize($key);
        
        // Validate based on setting type
        $settingInfo = getRow($pdo, "SELECT setting_type FROM site_settings WHERE setting_key = ?", [$key]);
        
        if (!$settingInfo) {
            continue; // Skip unknown settings
        }
        
        // Type-specific validation
        switch ($settingInfo['setting_type']) {
            case 'color':
                if (!isValidColor($value)) {
                    throw new Exception("Invalid color value for {$key}");
                }
                break;
            case 'url':
                // Allow empty URLs or validate
                if (!empty($value) && !isValidUrl($value)) {
                    throw new Exception("Invalid URL value for {$key}");
                }
                break;
            case 'text':
            case 'font':
                $value = sanitize($value);
                break;
        }
        
        // Update setting
        $sql = "UPDATE site_settings SET setting_value = ? WHERE setting_key = ?";
        executeQuery($pdo, $sql, [$value, $key]);
        $updated++;
    }
    
    $pdo->commit();
    
    // Log activity
    logActivity(
        $pdo, 
        $_SESSION['user_id'], 
        'update', 
        'Settings updated: ' . $updated . ' items', 
        'site_settings'
    );
    
    jsonResponse([
        'success' => true,
        'message' => "Successfully updated {$updated} settings"
    ]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Update settings error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
