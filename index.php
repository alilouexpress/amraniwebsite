<?php
/**
 * Main Router
 * Dr. Amrani Samir - Dental Clinic Website
 */

require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';
require_once 'includes/translations.php';

// Language Logic
session_start();
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'fr';
$dir = $lang === 'ar' ? 'rtl' : 'ltr';

// Get page parameter
$page = $_GET['page'] ?? 'home';

// Sanitize page name
$page = preg_replace('/[^a-z_]/', '', strtolower($page));

// Check if page exists in database
$pageData = getRow($pdo, "SELECT * FROM pages WHERE page_slug = ? AND is_active = 1", [$page]);

if (!$pageData) {
    $page = 'home'; // Fallback to home
    $pageData = getRow($pdo, "SELECT * FROM pages WHERE page_slug = 'home'");
}

// Get site settings
$settingsRows = getRows($pdo, "SELECT setting_key, setting_value FROM site_settings");
$settings = [];
foreach ($settingsRows as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Set page title
$pageTitle = $pageData['page_title'] . ' - ' . ($settings['site_name'] ?? 'Dr. Amrani Samir');
$metaDescription = $pageData['meta_description'] ?? $settings['site_description'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($settings['meta_keywords'] ?? ''); ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=<?php echo urlencode($settings['heading_font'] ?? 'Poppins'); ?>:wght@400;500;600;700&family=<?php echo urlencode($settings['body_font'] ?? 'Inter'); ?>:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Dynamic Theme Styles -->
    <style>
        :root {
            --primary-color: <?php echo $settings['primary_color'] ?? '#0066cc'; ?>;
            --secondary-color: <?php echo $settings['secondary_color'] ?? '#00a8cc'; ?>;
            --accent-color: <?php echo $settings['accent_color'] ?? '#ff6b6b'; ?>;
            --text-color: <?php echo $settings['text_color'] ?? '#333333'; ?>;
            --background-color: <?php echo $settings['background_color'] ?? '#ffffff'; ?>;
            --heading-font: '<?php echo $settings['heading_font'] ?? 'Poppins'; ?>', sans-serif;
            --body-font: '<?php echo $settings['body_font'] ?? 'Inter'; ?>', sans-serif;
        }
    </style>
    
    <?php if (!empty($settings['google_analytics'])): ?>
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($settings['google_analytics']); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo htmlspecialchars($settings['google_analytics']); ?>');
    </script>
    <?php endif; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <?php
        // Load page template
        $pageFile = "pages/{$page}.php";
        if (file_exists($pageFile)) {
            include $pageFile;
        } else {
            echo '<div class="container"><h1>Page not found</h1></div>';
        }
        ?>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <!-- Main JavaScript -->
    <script src="assets/js/main.js"></script>
</body>
</html>
