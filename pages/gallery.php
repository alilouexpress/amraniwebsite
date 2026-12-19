<?php
/**
 * Gallery Page Template
 */

// Get all cases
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
");
?>

<section class="page-header">
    <div class="container">
        <h1><?php echo __('before_after', $lang); ?></h1>
        <p><?php echo __('transformations_subtitle', $lang); ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($cases)): ?>
            <div style="text-align: center; padding: 5rem 0; color: var(--gray);">
                <i class="fas fa-images" style="font-size: 4rem; margin-bottom: 1.5rem; opacity: 0.2;"></i>
                <h3>Aucune transformation à afficher pour le moment.</h3>
                <p>Revenez bientôt pour voir nos derniers travaux.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-2" style="gap: 3rem;">
                <?php foreach ($cases as $case): ?>
                    <div class="card gallery-card" style="padding: 0; overflow: hidden; border-radius: 1.5rem; box-shadow: var(--shadow-md);">
                        <div class="gallery-images" style="display: grid; grid-template-columns: 1fr 1fr; background: #000;">
                            <div style="position: relative;">
                                <?php if ($case['before_image_path']): ?>
                                    <img src="<?php echo SITE_URL . '/' . htmlspecialchars($case['before_image_path']); ?>" 
                                         alt="Before" 
                                         style="width: 100%; height: 300px; object-fit: cover; opacity: 0.9;">
                                <?php endif; ?>
                                <span style="position: absolute; bottom: 1rem; left: 1rem; background: rgba(0,0,0,0.6); 
                                             color: white; padding: 0.25rem 0.75rem; border-radius: 0.5rem; font-size: 0.8rem;">
                                    <?php echo __('before', $lang); ?>
                                </span>
                            </div>
                            <div style="position: relative;">
                                <?php if ($case['after_image_path']): ?>
                                    <img src="<?php echo SITE_URL . '/' . htmlspecialchars($case['after_image_path']); ?>" 
                                         alt="After" 
                                         style="width: 100%; height: 300px; object-fit: cover;">
                                <?php endif; ?>
                                <span style="position: absolute; bottom: 1rem; right: 1rem; background: var(--primary-color); 
                                             color: white; padding: 0.25rem 0.75rem; border-radius: 0.5rem; font-size: 0.8rem;">
                                    <?php echo __('after', $lang); ?>
                                </span>
                            </div>
                        </div>
                        <div class="gallery-content" style="padding: 2rem;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                <h3 style="margin: 0;"><?php echo htmlspecialchars($case['case_title']); ?></h3>
                                <?php if ($case['service_name']): ?>
                                    <span style="background: rgba(0, 102, 204, 0.1); color: var(--primary-color); 
                                                 padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.85rem; font-weight: 600;">
                                        <?php echo htmlspecialchars($case['service_name']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if ($case['description']): ?>
                                <p style="color: var(--gray); font-size: 0.95rem; line-height: 1.6;">
                                    <?php echo htmlspecialchars($case['description']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section" style="background-color: var(--primary-color); color: white; text-align: center;">
    <div class="container">
        <h2 style="color: white; margin-bottom: 1rem;"><?php echo __('ready_transform', $lang); ?></h2>
        <a href="?page=appointment" class="btn btn-accent btn-lg"><?php echo __('book_now_btn', $lang); ?></a>
    </div>
</section>
