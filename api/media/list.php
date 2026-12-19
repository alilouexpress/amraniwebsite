<?php
/**
 * List Media API
 * Returns media library with pagination and filtering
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

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

try {
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $perPage = isset($_GET['per_page']) ? min(50, max(1, (int)$_GET['per_page'])) : ITEMS_PER_PAGE;
    $category = $_GET['category'] ?? null;
    $search = $_GET['search'] ?? null;
    
    $offset = ($page - 1) * $perPage;
    
    // Build query
    $where = [];
    $params = [];
    
    if ($category) {
        $where[] = "category = ?";
        $params[] = $category;
    }
    
    if ($search) {
        $where[] = "(file_name LIKE ? OR alt_text LIKE ? OR caption LIKE ?)";
        $searchTerm = '%' . $search . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
    
    // Get total count
    $countSql = "SELECT COUNT(*) as count FROM media_library $whereClause";
    $total = getRow($pdo, $countSql, $params)['count'];
    
    // Get media
    $sql = "SELECT m.*, u.full_name as uploaded_by_name 
            FROM media_library m 
            LEFT JOIN users u ON m.uploaded_by = u.id 
            $whereClause 
            ORDER BY m.uploaded_at DESC 
            LIMIT ? OFFSET ?";
    
    $params[] = $perPage;
    $params[] = $offset;
    
    $media = getRows($pdo, $sql, $params);
    
    // Add URLs
    foreach ($media as &$item) {
        $item['url'] = SITE_URL . '/' . $item['file_path'];
        
        // Check for thumbnail
        $pathInfo = pathinfo($item['file_path']);
        $thumbPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];
        $fullThumbPath = ROOT_PATH . '/' . $thumbPath;
        
        if (file_exists($fullThumbPath)) {
            $item['thumbnail_url'] = SITE_URL . '/' . $thumbPath;
        } else {
            $item['thumbnail_url'] = $item['url'];
        }
    }
    
    jsonResponse([
        'success' => true,
        'media' => $media,
        'pagination' => [
            'total' => (int)$total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ]
    ]);
    
} catch (Exception $e) {
    error_log("List media error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Failed to retrieve media'], 500);
}
?>
