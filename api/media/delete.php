<?php
/**
 * Delete Media API
 * Deletes media file and database record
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

// Only accept DELETE or POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

// Get input
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents('php://input'), $_DELETE);
    $mediaId = $_DELETE['id'] ?? null;
} else {
    $input = json_decode(file_get_contents('php://input'), true);
    $mediaId = $input['id'] ?? null;
}

if (!$mediaId) {
    jsonResponse(['success' => false, 'message' => 'Media ID is required'], 400);
}

try {
    // Get media info
    $media = getRow($pdo, "SELECT * FROM media_library WHERE id = ?", [$mediaId]);
    
    if (!$media) {
        jsonResponse(['success' => false, 'message' => 'Media not found'], 404);
    }
    
    // Check if media is being used
    $usageChecks = [
        "SELECT COUNT(*) as count FROM services WHERE image_id = ?" => [$mediaId],
        "SELECT COUNT(*) as count FROM before_after_cases WHERE before_image_id = ? OR after_image_id = ?" => [$mediaId, $mediaId],
        "SELECT COUNT(*) as count FROM testimonials WHERE patient_avatar_id = ?" => [$mediaId]
    ];
    
    foreach ($usageChecks as $sql => $params) {
        $result = getRow($pdo, $sql, $params);
        if ($result['count'] > 0) {
            jsonResponse([
                'success' => false, 
                'message' => 'Cannot delete media: it is currently in use'
            ], 400);
        }
    }
    
    // Delete physical file
    deleteFile($media['file_path']);
    
    // Delete from database
    executeQuery($pdo, "DELETE FROM media_library WHERE id = ?", [$mediaId]);
    
    // Log activity
    logActivity(
        $pdo, 
        $_SESSION['user_id'], 
        'delete', 
        "Deleted media: {$media['file_name']}", 
        'media_library',
        $mediaId
    );
    
    jsonResponse([
        'success' => true,
        'message' => 'Media deleted successfully'
    ]);
    
} catch (Exception $e) {
    error_log("Delete media error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to delete media'], 500);
}
?>
