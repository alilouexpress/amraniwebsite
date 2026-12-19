<?php
/**
 * Get Content API
 * Returns content for a specific page or section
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
    $pageSlug = $_GET['page'] ?? null;
    $sectionKey = $_GET['section'] ?? null;
    
    if (!$pageSlug) {
        jsonResponse(['success' => false, 'message' => 'Page parameter is required'], 400);
    }
    
    // Get page
    $page = getRow($pdo, "SELECT * FROM pages WHERE page_slug = ?", [$pageSlug]);
    
    if (!$page) {
        jsonResponse(['success' => false, 'message' => 'Page not found'], 404);
    }
    
    // Get sections
    $sectionsQuery = "SELECT * FROM page_sections WHERE page_id = ?";
    $params = [$page['id']];
    
    if ($sectionKey) {
        $sectionsQuery .= " AND section_key = ?";
        $params[] = $sectionKey;
    }
    
    $sectionsQuery .= " ORDER BY display_order";
    $sections = getRows($pdo, $sectionsQuery, $params);
    
    // Get content for each section
    foreach ($sections as &$section) {
        $contents = getRows($pdo, "
            SELECT * FROM section_contents 
            WHERE section_id = ? 
            ORDER BY display_order
        ", [$section['id']]);
        
        // Format content as key-value pairs
        $section['content'] = [];
        foreach ($contents as $content) {
            $section['content'][$content['content_key']] = [
                'type' => $content['content_type'],
                'value' => $content['content_value']
            ];
        }
    }
    
    jsonResponse([
        'success' => true,
        'page' => $page,
        'sections' => $sections
    ]);
    
} catch (Exception $e) {
    error_log("Get content error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to retrieve content'], 500);
}
?>
