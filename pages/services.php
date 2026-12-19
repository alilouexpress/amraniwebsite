<?php
/**
 * Services Page Template
 */

// Get all active services
$services = getRows($pdo, "
    SELECT s.*, m.file_path as image_path 
    FROM services s 
    LEFT JOIN media_library m ON s.image_id = m.id 
    WHERE s.is_active = 1 
    ORDER BY s.display_order, s.service_name
");
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title"><?php echo __('our_dental_services', $lang); ?></h1>
            <p class="section-subtitle"><?php echo __('comprehensive_care', $lang); ?></p>
        </div>
        
        <div class="grid grid-2" style="gap: 2rem;">
            <?php foreach ($services as $service): ?>
                <div class="card" style="display: flex; gap: 1.5rem;">
                    <?php if ($service['image_path']): ?>
                        <img src="<?php echo SITE_URL . '/' . htmlspecialchars($service['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($service['service_name']); ?>"
                             style="width: 150px; height: 150px; object-fit: cover; border-radius: 0.5rem; flex-shrink: 0;">
                    <?php elseif ($service['icon']): ?>
                        <div style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; 
                                    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
                                    border-radius: 0.5rem; color: white; font-size: 4rem; flex-shrink: 0;">
                            <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div style="flex: 1;">
                        <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($service['service_name']); ?></h3>
                        <p style="margin-bottom: 1rem;"><?php echo htmlspecialchars($service['description']); ?></p>
                        
                        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                            <?php if ($service['price_range']): ?>
                                <div style="color: var(--primary-color); font-weight: 600;">
                                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($service['price_range']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($service['duration']): ?>
                                <div style="color: var(--gray);">
                                    <i class="fas fa-clock"></i> <?php echo htmlspecialchars($service['duration']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <a href="?page=appointment&service=<?php echo $service['id']; ?>" class="btn btn-primary" style="margin-top: 1rem;">
                            <?php echo __('book_this_service', $lang); ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section" style="background-color: var(--light-gray); text-align: center;">
    <div class="container">
        <h2><?php echo __('not_sure_service', $lang); ?></h2>
        <p style="margin-bottom: 2rem;"><?php echo __('consultation_desc', $lang); ?></p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="?page=appointment" class="btn btn-primary">
                <i class="fas fa-calendar-alt"></i> <?php echo __('book_consultation', $lang); ?>
            </a>
            <a href="?page=contact" class="btn btn-outline">
                <i class="fas fa-phone"></i> <?php echo __('contact', $lang); ?>
            </a>
        </div>
    </div>
</section>
