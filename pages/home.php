<?php
/**
 * Home Page Template
 */

// Get page sections and content
$sections = getRows($pdo, "
    SELECT ps.* FROM page_sections ps
    JOIN pages p ON ps.page_id = p.id
    WHERE p.page_slug = 'home' AND ps.is_active = 1
    ORDER BY ps.display_order
");

// Get content for each section
$sectionContent = [];
foreach ($sections as $section) {
    $contents = getRows($pdo, "
        SELECT content_key, content_value, content_type 
        FROM section_contents 
        WHERE section_id = ? 
        ORDER BY display_order
    ", [$section['id']]);
    
    $sectionContent[$section['section_key']] = [];
    foreach ($contents as $content) {
        $sectionContent[$section['section_key']][$content['content_key']] = $content['content_value'];
    }
}

// Get services
$services = getRows($pdo, "
    SELECT s.*, m.file_path as image_path 
    FROM services s 
    LEFT JOIN media_library m ON s.image_id = m.id 
    WHERE s.is_active = 1 
    ORDER BY s.display_order 
    LIMIT 6
");

// Get testimonials
$testimonials = getRows($pdo, "
    SELECT t.*, m.file_path as avatar_path 
    FROM testimonials t 
    LEFT JOIN media_library m ON t.patient_avatar_id = m.id 
    WHERE t.is_approved = 1 
    ORDER BY t.is_featured DESC, t.created_at DESC 
    LIMIT 3
");

// Get before/after cases
$cases = getRows($pdo, "
    SELECT c.*, 
           mb.file_path as before_image_path,
           ma.file_path as after_image_path,
           s.service_name
    FROM before_after_cases c
    LEFT JOIN media_library mb ON c.before_image_id = mb.id
    LEFT JOIN media_library ma ON c.after_image_id = ma.id
    LEFT JOIN services s ON c.service_id = s.id
    WHERE c.is_visible = 1
    ORDER BY c.display_order
    LIMIT 4
");
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1><?php echo htmlspecialchars($sectionContent['hero']['title'] ?? 'Welcome to Our Clinic'); ?></h1>
            <p><?php echo htmlspecialchars($sectionContent['hero']['subtitle'] ?? ''); ?></p>
            <a href="<?php echo htmlspecialchars($sectionContent['hero']['cta_url'] ?? '?page=appointment'); ?>" class="btn btn-accent btn-lg">
                <?php echo htmlspecialchars($sectionContent['hero']['cta_text'] ?? __('book_now_btn', $lang)); ?>
            </a>
        </div>
    </div>
</section>

<!-- About Preview Section -->
<section class="section">
    <div class="container">
        <div class="grid grid-2" style="align-items: center; gap: 3rem;">
            <div>
                <h2><?php echo htmlspecialchars($sectionContent['about_preview']['title'] ?? __('about', $lang)); ?></h2>
                <div><?php echo $sectionContent['about_preview']['description'] ?? ''; ?></div>
                <a href="?page=about" class="btn btn-outline"><?php echo __('learn_more', $lang); ?></a>
            </div>
            <div>
                <?php if (!empty($sectionContent['about_preview']['image'])): ?>
                    <img src="<?php echo SITE_URL . '/' . htmlspecialchars($sectionContent['about_preview']['image']); ?>" 
                         alt="About Us" 
                         style="border-radius: 1rem; box-shadow: var(--shadow-lg);">
                <?php else: ?>
                    <div style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
                                height: 400px; border-radius: 1rem; display: flex; align-items: center; 
                                justify-content: center; color: white; font-size: 3rem;">
                        <i class="fas fa-tooth"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="section" style="background-color: var(--light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php echo __('our_services', $lang); ?></h2>
            <p class="section-subtitle"><?php echo __('services_subtitle', $lang); ?></p>
        </div>
        
        <div class="grid grid-3">
            <?php foreach ($services as $service): ?>
                <div class="card">
                    <?php if ($service['icon']): ?>
                        <div class="card-icon">
                            <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                        </div>
                    <?php endif; ?>
                    <h3 class="card-title"><?php echo htmlspecialchars($service['service_name']); ?></h3>
                    <p><?php echo htmlspecialchars(truncate($service['description'], 120)); ?></p>
                    <?php if ($service['price_range']): ?>
                        <p style="color: var(--primary-color); font-weight: 600; margin-top: 1rem;">
                            <?php echo htmlspecialchars($service['price_range']); ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="?page=services" class="btn btn-primary"><?php echo __('view_all_services', $lang); ?></a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<?php if (isset($sectionContent['why_choose_us'])): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php echo htmlspecialchars($sectionContent['why_choose_us']['title'] ?? __('why_choose_us', $lang)); ?></h2>
        </div>
        
        <div class="grid grid-4">
            <?php for ($i = 1; $i <= 4; $i++): ?>
                <?php if (isset($sectionContent['why_choose_us']["reason_{$i}_title"])): ?>
                    <div class="card" style="text-align: center;">
                        <div class="card-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($sectionContent['why_choose_us']["reason_{$i}_title"]); ?></h4>
                        <p><?php echo htmlspecialchars($sectionContent['why_choose_us']["reason_{$i}_desc"] ?? ''); ?></p>
                    </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Before/After Gallery Preview -->
<?php if (!empty($cases)): ?>
<section class="section" style="background-color: var(--light-gray);">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php echo __('before_after', $lang); ?></h2>
            <p class="section-subtitle"><?php echo __('transformations_subtitle', $lang); ?></p>
        </div>
        
        <div class="grid grid-2">
            <?php foreach ($cases as $case): ?>
                <div class="card">
                    <h4><?php echo htmlspecialchars($case['case_title']); ?></h4>
                    <?php if ($case['service_name']): ?>
                        <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($case['service_name']); ?>
                        </p>
                    <?php endif; ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <p style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo __('before', $lang); ?></p>
                            <?php if ($case['before_image_path']): ?>
                                <img src="<?php echo SITE_URL . '/' . htmlspecialchars($case['before_image_path']); ?>" 
                                     alt="Before" 
                                     style="border-radius: 0.5rem; width: 100%;">
                            <?php endif; ?>
                        </div>
                        <div>
                            <p style="font-weight: 600; margin-bottom: 0.5rem;"><?php echo __('after', $lang); ?></p>
                            <?php if ($case['after_image_path']): ?>
                                <img src="<?php echo SITE_URL . '/' . htmlspecialchars($case['after_image_path']); ?>" 
                                     alt="After" 
                                     style="border-radius: 0.5rem; width: 100%;">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="?page=gallery" class="btn btn-primary"><?php echo __('view_full_gallery', $lang); ?></a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php echo __('testimonials_title', $lang); ?></h2>
        </div>
        
        <div class="grid grid-3">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <?php if ($testimonial['avatar_path']): ?>
                            <img src="<?php echo SITE_URL . '/' . htmlspecialchars($testimonial['avatar_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($testimonial['patient_name']); ?>"
                                 style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--primary-color); 
                                        display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                                <?php echo strtoupper(substr($testimonial['patient_name'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h4 style="margin: 0;"><?php echo htmlspecialchars($testimonial['patient_name']); ?></h4>
                            <div style="color: #ffc107;">
                                <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                                    <i class="fas fa-star"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    <p><?php echo htmlspecialchars($testimonial['testimonial_text']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="section" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; text-align: center;">
    <div class="container">
        <h2 style="color: white; font-size: 2.5rem; margin-bottom: 1rem;"><?php echo __('ready_transform', $lang); ?></h2>
        <p style="font-size: 1.25rem; margin-bottom: 2rem; opacity: 0.95;"><?php echo __('book_now_desc', $lang); ?></p>
        <a href="?page=appointment" class="btn btn-accent" style="font-size: 1.125rem; padding: 1rem 2rem;">
            <i class="fas fa-calendar-alt"></i> <?php echo __('book_now_btn', $lang); ?>
        </a>
    </div>
</section>
