<footer class="site-footer" dir="<?php echo $dir; ?>">
    <div class="container">
        <div class="footer-grid">
            <!-- About Column -->
            <div class="footer-column">
                <div class="footer-logo" style="margin-bottom: 1.5rem;">
                    <i class="fas fa-tooth" style="font-size: 2rem; color: var(--accent-color);"></i>
                    <span style="font-size: 1.5rem; font-weight: 700; color: white; margin-left: 0.5rem;"><?php echo htmlspecialchars($settings['site_name'] ?? 'Dr. Amrani Samir'); ?></span>
                </div>
                <p><?php echo __('footer_desc', $lang); ?></p>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-column">
                <h4><?php echo __('quick_links', $lang); ?></h4>
                <ul>
                    <li><a href="?page=home"><?php echo __('home', $lang); ?></a></li>
                    <li><a href="?page=about"><?php echo __('about', $lang); ?></a></li>
                    <li><a href="?page=services"><?php echo __('services', $lang); ?></a></li>
                    <li><a href="?page=contact"><?php echo __('contact', $lang); ?></a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="footer-column">
                <h4><?php echo __('contact_us', $lang); ?></h4>
                <ul class="contact-info">
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>" dir="ltr">
                            <?php echo htmlspecialchars($settings['phone'] ?? ''); ?>
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:<?php echo htmlspecialchars($settings['email'] ?? ''); ?>">
                            <?php echo htmlspecialchars($settings['email'] ?? ''); ?>
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo __('location', $lang); ?></span>
                    </li>
                </ul>
            </div>
            
            <!-- Social Media -->
            <div class="footer-column">
                <h4><?php echo __('follow_us', $lang); ?></h4>
                <div class="social-links">
                    <?php if (!empty($settings['facebook_url']) && $settings['facebook_url'] !== '#'): ?>
                        <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank" rel="noopener">
                            <i class="fab fa-facebook"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php if (!empty($settings['instagram_url']) && $settings['instagram_url'] !== '#'): ?>
                        <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank" rel="noopener">
                            <i class="fab fa-instagram"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php if (!empty($settings['linkedin_url']) && $settings['linkedin_url'] !== '#'): ?>
                        <a href="<?php echo htmlspecialchars($settings['linkedin_url']); ?>" target="_blank" rel="noopener">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <p style="margin-top: 1rem;">
                    <strong><?php echo __('working_hours_desc', $lang); ?></strong>
                </p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['site_name'] ?? 'Dr. Amrani Samir'); ?>. <?php echo __('all_rights_reserved', $lang); ?></p>
        </div>
    </div>
</footer>
