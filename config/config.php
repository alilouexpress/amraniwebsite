<?php
/**
 * Global Configuration
 * Dr. Amrani Samir - Dental Clinic CMS
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Africa/Algiers');

// Site URL (adjust for production)
define('SITE_URL', 'http://localhost/WEBSITEAMRANI');
define('ADMIN_URL', SITE_URL . '/admin');

// Directory paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('MEDIA_PATH', UPLOAD_PATH . '/media');
define('TEMP_PATH', UPLOAD_PATH . '/temp');

// URL paths
define('UPLOAD_URL', SITE_URL . '/uploads');
define('MEDIA_URL', UPLOAD_URL . '/media');

// Create upload directories if they don't exist
$directories = [UPLOAD_PATH, MEDIA_PATH, TEMP_PATH];
foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
}

// File upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Image optimization settings
define('MAX_IMAGE_WIDTH', 1920);
define('MAX_IMAGE_HEIGHT', 1080);
define('THUMBNAIL_WIDTH', 300);
define('THUMBNAIL_HEIGHT', 300);
define('IMAGE_QUALITY', 85);

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
ini_set('session.cookie_samesite', 'Strict');

// Session timeout (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_TIME', 'csrf_token_time');
define('CSRF_TOKEN_EXPIRY', 3600); // 1 hour

// Pagination
define('ITEMS_PER_PAGE', 10);

// Email settings (configure for production)
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 25);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('FROM_EMAIL', 'noreply@dramrani.dz');
define('FROM_NAME', 'Dr. Amrani Samir Dental Clinic');

// API settings
define('API_RATE_LIMIT', 100); // requests per hour
define('API_TIMEOUT', 30); // seconds

// Cache settings
define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600); // 1 hour

?>
