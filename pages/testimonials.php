<?php
/**
 * Testimonials Page Template
 */

// Get all approved testimonials
$testimonials = getRows($pdo, "
    SELECT t.*, m.file_path as avatar_path 
    FROM testimonials t 
    LEFT JOIN media_library m ON t.patient_avatar_id = m.id 
    WHERE t.is_approved = 1 
    ORDER BY t.is_featured DESC, t.created_at DESC
");
?>

<section class="page-header">
    <div class="container">
        <h1><?php echo __('testimonials_title', $lang); ?></h1>
        <p><?php echo $lang === 'fr' ? 'Découvrez les expériences de nos patients.' : 'اكتشف تجارب مرضانا.'; ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($testimonials)): ?>
            <div style="text-align: center; padding: 5rem 0; color: var(--gray);">
                <i class="fas fa-comment-dots" style="font-size: 4rem; margin-bottom: 1.5rem; opacity: 0.2;"></i>
                <h3>Aucun témoignage pour le moment.</h3>
            </div>
        <?php else: ?>
            <div style="column-count: 3; column-gap: 2rem; break-inside: avoid;">
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="card" style="display: inline-block; width: 100%; margin-bottom: 2rem; padding: 2.5rem; break-inside: avoid;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem;">
                            <?php if ($testimonial['avatar_path']): ?>
                                <img src="<?php echo SITE_URL . '/' . htmlspecialchars($testimonial['avatar_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($testimonial['patient_name']); ?>"
                                     style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-color); 
                                            display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem; font-weight: 600;">
                                    <?php echo strtoupper(substr($testimonial['patient_name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h4 style="margin: 0;"><?php echo htmlspecialchars($testimonial['patient_name']); ?></h4>
                                <?php if ($testimonial['treatment_type']): ?>
                                    <p style="font-size: 0.8rem; color: var(--gray); margin: 0;">
                                        <?php echo htmlspecialchars($testimonial['treatment_type']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div style="color: #ffc107; margin-bottom: 1rem; font-size: 0.9rem;">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <i class="<?php echo $i < $testimonial['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        
                        <div style="position: relative;">
                            <i class="fas fa-quote-left" style="position: absolute; top: -0.5rem; left: -1rem; font-size: 2rem; color: rgba(0,0,0,0.05); z-index: 0;"></i>
                            <p style="position: relative; z-index: 1; font-style: italic; color: var(--text-color); line-height: 1.7;">
                                "<?php echo htmlspecialchars($testimonial['testimonial_text']); ?>"
                            </p>
                        </div>
                        
                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #eee; font-size: 0.8rem; color: var(--gray);">
                            <?php echo __('posted_on', $lang); ?> <?php echo formatDate($testimonial['created_at']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section" style="background-color: var(--light-gray);">
    <div class="container" style="max-width: 800px; text-align: center;">
        <h2 style="margin-bottom: 1.5rem;">Partagez votre expérience</h2>
        <p style="margin-bottom: 2.5rem;">Votre avis est précieux pour nous et aide d'autres patients à nous faire confiance.</p>
        <button class="btn btn-primary btn-lg">Laisser un avis</button>
    </div>
</section>
