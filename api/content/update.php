<?php
/**
 * Update Content API
 * Updates section content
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
if (!isset($input['section_id']) || !isset($input['content'])) {
    jsonResponse(['success' => false, 'message' => 'Section ID and content are required'], 400);
}

try {
    $pdo->beginTransaction();
    
    $sectionId = (int)$input['section_id'];
    $content = $input['content'];
    
    // Verify section exists
    $section = getRow($pdo, "SELECT * FROM page_sections WHERE id = ?", [$sectionId]);
    if (!$section) {
        throw new Exception('Section not found');
    }
    
    $updated = 0;
    foreach ($content as $key => $data) {
        $key = sanitize($key);
        $value = $data['value'] ?? '';
        $type = $data['type'] ?? 'text';
        
        // Sanitize based on type
        if ($type === 'html') {
            // Allow HTML but sanitize dangerous tags
            $value = strip_tags($value, '<p><br><strong><em><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6>');
        } else {
            $value = sanitize($value);
        }
        
        // Check if content exists
        $existing = getRow($pdo, "
            SELECT id FROM section_contents 
            WHERE section_id = ? AND content_key = ?
        ", [$sectionId, $key]);
        
        if ($existing) {
            // Update existing
            executeQuery($pdo, "
                UPDATE section_contents 
                SET content_value = ?, content_type = ? 
                WHERE id = ?
            ", [$value, $type, $existing['id']]);
        } else {
            // Insert new
            executeQuery($pdo, "
                INSERT INTO section_contents (section_id, content_key, content_type, content_value) 
                VALUES (?, ?, ?, ?)
            ", [$sectionId, $key, $type, $value]);
        }
        
        $updated++;
    }
    
    $pdo->commit();
    
    // Log activity
    logActivity(
        $pdo, 
        $_SESSION['user_id'], 
        'update', 
        "Updated section content: {$section['section_title']}", 
        'section_contents',
        $sectionId
    );
    
    jsonResponse([
        'success' => true,
        'message' => "Successfully updated {$updated} content items"
    ]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    error_log("Update content error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
