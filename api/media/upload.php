<?php
/**
 * Upload Media API
 * Handles file uploads with optimization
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

try {
    // Check if file was uploaded
    if (!isset($_FILES['file'])) {
        throw new Exception('No file uploaded');
    }
    
    $file = $_FILES['file'];
    $category = $_POST['category'] ?? 'general';
    $altText = $_POST['alt_text'] ?? '';
    $caption = $_POST['caption'] ?? '';
    
    // Upload and optimize image
    $fileInfo = uploadImage($file, $category);
    
    // Create thumbnail
    $thumbnailPath = createThumbnail($fileInfo['filename'], $fileInfo['filetype']);
    
    // Insert into database
    $sql = "INSERT INTO media_library 
            (file_name, file_path, file_type, file_size, alt_text, caption, uploaded_by, category) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $mediaId = insertAndGetId($pdo, $sql, [
        $fileInfo['filename'],
        $fileInfo['filepath'],
        $fileInfo['filetype'],
        $fileInfo['filesize'],
        sanitize($altText),
        sanitize($caption),
        $_SESSION['user_id'],
        $category
    ]);
    
    // Log activity
    logActivity(
        $pdo, 
        $_SESSION['user_id'], 
        'upload', 
        "Uploaded media: {$fileInfo['filename']}", 
        'media_library',
        $mediaId
    );
    
    jsonResponse([
        'success' => true,
        'message' => 'File uploaded successfully',
        'media' => [
            'id' => $mediaId,
            'filename' => $fileInfo['filename'],
            'filepath' => $fileInfo['filepath'],
            'thumbnail' => $thumbnailPath,
            'url' => SITE_URL . '/' . $fileInfo['filepath'],
            'thumbnail_url' => $thumbnailPath ? SITE_URL . '/' . $thumbnailPath : null
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Upload error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}
?>
