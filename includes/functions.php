<?php
/**
 * Helper Functions
 * Dr. Amrani Samir - Dental Clinic CMS
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (Algerian format)
 */
function isValidPhone($phone) {
    // Remove spaces and special characters
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    // Check if it matches Algerian phone format
    return preg_match('/^(\+213|0)[5-7][0-9]{8}$/', $phone);
}

/**
 * Validate color hex code
 */
function isValidColor($color) {
    return preg_match('/^#[0-9A-Fa-f]{6}$/', $color);
}

/**
 * Validate URL
 */
function isValidUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME]) || 
        !isset($_SESSION[CSRF_TOKEN_TIME]) || 
        (time() - $_SESSION[CSRF_TOKEN_TIME]) > CSRF_TOKEN_EXPIRY) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_TIME] = time();
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    if (!isset($_SESSION[CSRF_TOKEN_NAME]) || !isset($_SESSION[CSRF_TOKEN_TIME])) {
        return false;
    }
    
    if ((time() - $_SESSION[CSRF_TOKEN_TIME]) > CSRF_TOKEN_EXPIRY) {
        return false;
    }
    
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Send JSON response
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Log activity
 */
function logActivity($pdo, $userId, $actionType, $description, $tableName = null, $recordId = null) {
    $sql = "INSERT INTO activity_logs (user_id, action_type, table_name, record_id, description, ip_address) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
    
    try {
        executeQuery($pdo, $sql, [$userId, $actionType, $tableName, $recordId, $description, $ipAddress]);
    } catch (Exception $e) {
        error_log("Activity log error: " . $e->getMessage());
    }
}

/**
 * Upload and optimize image
 */
function uploadImage($file, $category = 'general') {
    // Validate file
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new Exception('Invalid file upload');
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload failed with error code: ' . $file['error']);
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new Exception('File size exceeds maximum allowed size');
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        throw new Exception('Invalid file type. Only images are allowed');
    }
    
    // Check file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_IMAGE_EXTENSIONS)) {
        throw new Exception('Invalid file extension');
    }
    
    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = MEDIA_PATH . '/' . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception('Failed to move uploaded file');
    }
    
    // Optimize image
    optimizeImage($filepath, $mimeType);
    
    return [
        'filename' => $filename,
        'filepath' => 'uploads/media/' . $filename,
        'filetype' => $mimeType,
        'filesize' => filesize($filepath),
        'category' => $category
    ];
}

/**
 * Optimize image (resize and compress)
 */
function optimizeImage($filepath, $mimeType) {
    // Create image resource based on type
    switch ($mimeType) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($filepath);
            break;
        case 'image/png':
            $image = imagecreatefrompng($filepath);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($filepath);
            break;
        case 'image/webp':
            $image = imagecreatefromwebp($filepath);
            break;
        default:
            return; // Unsupported type
    }
    
    if (!$image) {
        return;
    }
    
    // Get current dimensions
    $width = imagesx($image);
    $height = imagesy($image);
    
    // Calculate new dimensions if image is too large
    if ($width > MAX_IMAGE_WIDTH || $height > MAX_IMAGE_HEIGHT) {
        $ratio = min(MAX_IMAGE_WIDTH / $width, MAX_IMAGE_HEIGHT / $height);
        $newWidth = round($width * $ratio);
        $newHeight = round($height * $ratio);
        
        // Create new image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG and GIF
        if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
        }
        
        // Resize
        imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);
        $image = $newImage;
    }
    
    // Save optimized image
    switch ($mimeType) {
        case 'image/jpeg':
            imagejpeg($image, $filepath, IMAGE_QUALITY);
            break;
        case 'image/png':
            imagepng($image, $filepath, 9);
            break;
        case 'image/gif':
            imagegif($image, $filepath);
            break;
        case 'image/webp':
            imagewebp($image, $filepath, IMAGE_QUALITY);
            break;
    }
    
    imagedestroy($image);
}

/**
 * Create thumbnail
 */
function createThumbnail($filepath, $mimeType) {
    // Create image resource
    switch ($mimeType) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg(MEDIA_PATH . '/' . $filepath);
            break;
        case 'image/png':
            $image = imagecreatefrompng(MEDIA_PATH . '/' . $filepath);
            break;
        case 'image/gif':
            $image = imagecreatefromgif(MEDIA_PATH . '/' . $filepath);
            break;
        case 'image/webp':
            $image = imagecreatefromwebp(MEDIA_PATH . '/' . $filepath);
            break;
        default:
            return null;
    }
    
    if (!$image) {
        return null;
    }
    
    // Get dimensions
    $width = imagesx($image);
    $height = imagesy($image);
    
    // Calculate thumbnail dimensions (crop to square)
    $size = min($width, $height);
    $x = ($width - $size) / 2;
    $y = ($height - $size) / 2;
    
    // Create thumbnail
    $thumbnail = imagecreatetruecolor(THUMBNAIL_WIDTH, THUMBNAIL_HEIGHT);
    
    // Preserve transparency
    if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
    }
    
    // Crop and resize
    imagecopyresampled($thumbnail, $image, 0, 0, $x, $y, THUMBNAIL_WIDTH, THUMBNAIL_HEIGHT, $size, $size);
    
    // Generate thumbnail filename
    $pathInfo = pathinfo($filepath);
    $thumbFilename = $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];
    $thumbPath = MEDIA_PATH . '/' . $thumbFilename;
    
    // Save thumbnail
    switch ($mimeType) {
        case 'image/jpeg':
            imagejpeg($thumbnail, $thumbPath, IMAGE_QUALITY);
            break;
        case 'image/png':
            imagepng($thumbnail, $thumbPath, 9);
            break;
        case 'image/gif':
            imagegif($thumbnail, $thumbPath);
            break;
        case 'image/webp':
            imagewebp($thumbnail, $thumbPath, IMAGE_QUALITY);
            break;
    }
    
    imagedestroy($image);
    imagedestroy($thumbnail);
    
    return 'uploads/media/' . $thumbFilename;
}

/**
 * Delete file
 */
function deleteFile($filepath) {
    $fullPath = ROOT_PATH . '/' . $filepath;
    if (file_exists($fullPath)) {
        unlink($fullPath);
        
        // Delete thumbnail if exists
        $pathInfo = pathinfo($fullPath);
        $thumbPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];
        if (file_exists($thumbPath)) {
            unlink($thumbPath);
        }
    }
}

/**
 * Format date for display
 */
function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

/**
 * Format datetime for display
 */
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    return date($format, strtotime($datetime));
}

/**
 * Get time ago string
 */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return formatDateTime($datetime);
    }
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Generate slug from text
 */
function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

?>
