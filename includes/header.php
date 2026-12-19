<?php
// Get navigation pages
$navPages = getRows($pdo, "SELECT page_slug, page_title FROM pages WHERE is_active = 1 ORDER BY display_order");
?>
<header class="site-header" dir="<?php echo $dir; ?>">
    <div class="container">
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-tooth"></i>
                <div class="logo-text">
                    <span class="name"><?php echo htmlspecialchars($settings['site_name'] ?? 'Dr. Amrani Samir'); ?></span>
                    <span class="tagline"><?php echo $lang === 'fr' ? 'Clinique Dentaire' : 'عيادة طب الأسنان'; ?></span>
                </div>
            </div>
            
            <div class="nav-wrapper">
                <ul class="nav-menu">
                    <?php foreach ($navPages as $navPage): ?>
                        <li>
                            <a href="?page=<?php echo $navPage['page_slug']; ?>" 
                               class="<?php echo $page === $navPage['page_slug'] ? 'active' : ''; ?>">
                                <?php echo __($navPage['page_slug'], $lang); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <div class="header-actions">
                    <div class="lang-switcher">
                        <a href="?page=<?php echo $page; ?>&lang=fr" class="<?php echo $lang === 'fr' ? 'active' : ''; ?>">FR</a>
                        <span class="separator">|</span>
                        <a href="?page=<?php echo $page; ?>&lang=ar" class="<?php echo $lang === 'ar' ? 'active' : ''; ?>">AR</a>
                    </div>
                    
                    <a href="?page=appointment" class="btn btn-primary book-btn">
                        <i class="fas fa-calendar-alt"></i> 
                        <span><?php echo __('book_appointment', $lang); ?></span>
                    </a>
                </div>
            </div>

            <button class="mobile-menu-toggle" aria-label="<?php echo __('toggle_menu', $lang); ?>">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
    </div>
</header>
