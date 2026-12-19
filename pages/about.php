<?php
/**
 * About Page Template
 */

// Get settings for contact info
$phone = $settings['phone'] ?? '+213 XXX XXX XXX';
$email = $settings['email'] ?? 'contact@dramrani.dz';
$address = $settings['address'] ?? 'Algiers, Algeria';
?>

<section class="page-header">
    <div class="container">
        <h1><?php echo __('about', $lang); ?></h1>
        <p><?php echo __('site_tagline', $lang); ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-2" style="align-items: center; gap: 4rem;">
            <div class="about-image">
                <div style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); 
                            height: 500px; border-radius: 1.5rem; display: flex; align-items: center; 
                            justify-content: center; color: white; font-size: 5rem; box-shadow: var(--shadow-lg);">
                    <i class="fas fa-clinic-medical"></i>
                </div>
            </div>
            <div class="about-text">
                <h2 style="margin-bottom: 1.5rem;"><?php echo __('why_choose_us', $lang); ?></h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-color); margin-bottom: 2rem;">
                    <?php 
                        if ($lang === 'fr') {
                            echo "Le Dr Amrani Samir et son équipe s'engagent à fournir des soins dentaires d'excellence dans un environnement moderne et chaleureux. Notre clinique utilise les dernières technologies pour assurer des traitements précis et confortables.";
                        } elseif ($lang === 'ar') {
                            echo "يلتزم الدكتور عمراني سمير وفريقه بتقديم رعاية أسنان متميزة في بيئة حديثة وودودة. عيادتنا تستخدم أحدث التقنيات لضمان علاجات دقيقة ومريحة.";
                        } else {
                            echo "Dr. Amrani Samir and his team are committed to providing excellence in dental care in a modern and warm environment. Our clinic uses the latest technologies to ensure precise and comfortable treatments.";
                        }
                    ?>
                </p>
                
                <div class="features-list">
                    <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
                        <div style="background: rgba(0, 102, 204, 0.1); color: var(--primary-color); 
                                    width: 40px; height: 40px; border-radius: 50%; display: flex; 
                                    align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 0.25rem;">
                                <?php 
                                    if ($lang === 'fr') echo 'Expertise Médicale';
                                    elseif ($lang === 'ar') echo 'الخبرة الطبية';
                                    else echo 'Medical Expertise';
                                ?>
                            </h4>
                            <p style="font-size: 0.95rem; color: var(--gray);">
                                <?php 
                                    if ($lang === 'fr') echo "Plus de 15 ans d'expérience dans les soins dentaires complexes.";
                                    elseif ($lang === 'ar') echo "أكثر من 15 عاماً من الخبرة في رعاية الأسنان المعقدة.";
                                    else echo "Over 15 years of experience in complex dental care.";
                                ?>
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
                        <div style="background: rgba(0, 168, 204, 0.1); color: var(--secondary-color); 
                                    width: 40px; height: 40px; border-radius: 50%; display: flex; 
                                    align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 0.25rem;">
                                <?php 
                                    if ($lang === 'fr') echo 'Technologie Moderne';
                                    elseif ($lang === 'ar') echo 'تكنولوجيا حديثة';
                                    else echo 'Modern Technology';
                                ?>
                            </h4>
                            <p style="font-size: 0.95rem; color: var(--gray);">
                                <?php 
                                    if ($lang === 'fr') echo "Équipements de pointe pour un diagnostic précis et des soins rapides.";
                                    elseif ($lang === 'ar') echo "أحدث المعدات لتشخيص دقيق وعلاج سريع.";
                                    else echo "State-of-the-art equipment for precise diagnosis and rapid care.";
                                ?>
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: flex-start; gap: 1rem;">
                        <div style="background: rgba(255, 107, 107, 0.1); color: var(--accent-color); 
                                    width: 40px; height: 40px; border-radius: 50%; display: flex; 
                                    align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div>
                            <h4 style="margin-bottom: 0.25rem;">
                                <?php 
                                    if ($lang === 'fr') echo 'Approche Humaine';
                                    elseif ($lang === 'ar') echo 'نهج إنساني';
                                    else echo 'Human Approach';
                                ?>
                            </h4>
                            <p style="font-size: 0.95rem; color: var(--gray);">
                                <?php 
                                    if ($lang === 'fr') echo "Votre confort est notre priorité absolue. Nous prenons le temps de vous écouter.";
                                    elseif ($lang === 'ar') echo "راحتكم هي أولويتنا القصوى. نحن نأخذ الوقت الكافي للاستماع إليكم.";
                                    else echo "Your comfort is our top priority. We take the time to listen to you.";
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background-color: var(--light-gray);">
    <div class="container">
        <div class="section-header" style="text-align: center; max-width: 700px; margin: 0 auto 4rem;">
            <h2>
                <?php 
                    if ($lang === 'fr') echo 'Nos Valeurs';
                    elseif ($lang === 'ar') echo 'قيمنا';
                    else echo 'Our Values';
                ?>
            </h2>
            <p>
                <?php 
                    if ($lang === 'fr') echo "Ce qui nous définit et nous guide chaque jour dans la prestation de nos services.";
                    elseif ($lang === 'ar') echo "ما يميزنا ويوجهنا كل يوم في تقديم خدماتنا.";
                    else echo "What defines us and guides us every day in providing our services.";
                ?>
            </p>
        </div>
        
        <div class="grid grid-3">
            <div class="card" style="text-align: center; padding: 3rem 2rem;">
                <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1.5rem;">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>
                    <?php 
                        if ($lang === 'fr') echo 'Intégrité';
                        elseif ($lang === 'ar') echo 'النزاهة';
                        else echo 'Integrity';
                    ?>
                </h3>
                <p>
                    <?php 
                        if ($lang === 'fr') echo "Nous agissons avec honnêteté et professionnalisme envers tous nos patients.";
                        elseif ($lang === 'ar') echo "نحن نتصرف بصدق ومهنية تجاه جميع مرضانا.";
                        else echo "We act with honesty and professionalism towards all our patients.";
                    ?>
                </p>
            </div>
            
            <div class="card" style="text-align: center; padding: 3rem 2rem;">
                <div style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 1.5rem;">
                    <i class="fas fa-star"></i>
                </div>
                <h3>
                    <?php 
                        if ($lang === 'fr') echo 'Excellence';
                        elseif ($lang === 'ar') echo 'التميز';
                        else echo 'Excellence';
                    ?>
                </h3>
                <p>
                    <?php 
                        if ($lang === 'fr') echo "Nous visons les meilleurs résultats possibles pour chaque traitement entrepris.";
                        elseif ($lang === 'ar') echo "نحن نسعى لتحقيق أفضل النتائج الممكنة لكل علاج نقوم به.";
                        else echo "We aim for the best possible results for every treatment undertaken.";
                    ?>
                </p>
            </div>
            
            <div class="card" style="text-align: center; padding: 3rem 2rem;">
                <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1.5rem;">
                    <i class="fas fa-users"></i>
                </div>
                <h3>
                    <?php 
                        if ($lang === 'fr') echo 'Équipe';
                        elseif ($lang === 'ar') echo 'الفريق';
                        else echo 'Team';
                    ?>
                </h3>
                <p>
                    <?php 
                        if ($lang === 'fr') echo "Un environnement collaboratif pour offrir des soins multidisciplinaires complets.";
                        elseif ($lang === 'ar') echo "بيئة تعاونية لتقديم رعاية شاملة متعددة التخصصات.";
                        else echo "A collaborative environment to provide comprehensive multidisciplinary care.";
                    ?>
                </p>
            </div>
        </div>
    </div>
</section>
