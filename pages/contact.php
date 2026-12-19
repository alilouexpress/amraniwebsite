<?php
/**
 * Contact Page Template
 */

$phone = $settings['phone'] ?? '+213 XXX XXX XXX';
$email = $settings['email'] ?? 'contact@dramrani.dz';
$address = $settings['address'] ?? 'Algiers, Algeria';
$workingHours = $settings['working_hours'] ?? 'Mon-Fri: 9:00 AM - 6:00 PM';
?>

<section class="page-header">
    <div class="container">
        <h1><?php echo __('contact_us', $lang); ?></h1>
        <p><?php echo $lang === 'fr' ? 'Nous sommes là pour répondre à toutes vos questions.' : 'نحن هنا للإجابة على جميع أسئلتكم.'; ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-2" style="gap: 4rem;">
            <!-- Contact Info -->
            <div class="contact-info">
                <h2 style="margin-bottom: 2rem;"><?php echo __('or_contact_directly', $lang); ?></h2>
                
                <div class="contact-cards">
                    <div class="card" style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem; padding: 1.5rem;">
                        <div style="background: rgba(0, 102, 204, 0.1); color: var(--primary-color); 
                                    width: 50px; height: 50px; border-radius: 50%; display: flex; 
                                    align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 0.25rem;"><?php echo __('phone_number', $lang); ?></p>
                            <h4 style="margin: 0;"><?php echo htmlspecialchars($phone); ?></h4>
                        </div>
                    </div>
                    
                    <div class="card" style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem; padding: 1.5rem;">
                        <div style="background: rgba(0, 168, 204, 0.1); color: var(--secondary-color); 
                                    width: 50px; height: 50px; border-radius: 50%; display: flex; 
                                    align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 0.25rem;"><?php echo __('email_address', $lang); ?></p>
                            <h4 style="margin: 0;"><?php echo htmlspecialchars($email); ?></h4>
                        </div>
                    </div>
                    
                    <div class="card" style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem; padding: 1.5rem;">
                        <div style="background: rgba(255, 107, 107, 0.1); color: var(--accent-color); 
                                    width: 50px; height: 50px; border-radius: 50%; display: flex; 
                                    align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 0.25rem;">Localisation</p>
                            <h4 style="margin: 0;"><?php echo htmlspecialchars($address); ?></h4>
                        </div>
                    </div>

                    <div class="card" style="display: flex; align-items: center; gap: 1.5rem; padding: 1.5rem;">
                        <div style="background: rgba(76, 175, 80, 0.1); color: #4caf50; 
                                    width: 50px; height: 50px; border-radius: 50%; display: flex; 
                                    align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.25rem;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 0.25rem;">Horaires d'ouverture</p>
                            <h4 style="margin: 0;"><?php echo htmlspecialchars($workingHours); ?></h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-container">
                <div class="card" style="padding: 2.5rem; border-radius: 1.5rem; box-shadow: var(--shadow-lg);">
                    <h3 style="margin-bottom: 2rem;">Envoyez-nous un message</h3>
                    <form id="contactForm" class="form">
                        <div class="form-group">
                            <label><?php echo __('full_name', $lang); ?></label>
                            <input type="text" name="name" required placeholder="Votre nom complet">
                        </div>
                        
                        <div class="form-group">
                            <label><?php echo __('email_address', $lang); ?></label>
                            <input type="email" name="email" required placeholder="votre@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label>Sujet</label>
                            <input type="text" name="subject" required placeholder="Sujet de votre message">
                        </div>
                        
                        <div class="form-group">
                            <label>Message</label>
                            <textarea name="message" rows="5" required placeholder="Votre message ici..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block" style="margin-top: 1rem;">
                            <span>Envoyer le Message</span>
                            <i class="fas fa-paper-plane" style="margin-left: 0.5rem;"></i>
                        </button>
                    </form>
                    <div id="contactResponse" style="margin-top: 1.5rem; display: none;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section style="height: 450px; background-color: #eee;">
    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--gray);">
        <div style="text-align: center;">
            <i class="fas fa-map-marked-alt" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
            <p>Emplacement de la clinique (Algiers, Algeria)</p>
            <p style="font-size: 0.8rem;">[Carte intéractive Google Maps ici]</p>
        </div>
    </div>
</section>
