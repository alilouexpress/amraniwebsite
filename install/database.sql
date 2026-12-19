-- ============================================
-- Dr. Amrani Samir - Dental Clinic CMS
-- Database Schema Installation Script
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `dental_clinic_cms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dental_clinic_cms`;

-- ============================================
-- TABLE: users
-- ============================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `full_name` varchar(100) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_role` (`role`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: site_settings
-- ============================================
CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `setting_type` enum('text','color','font','image','json','boolean') NOT NULL DEFAULT 'text',
  `category` varchar(50) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `idx_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: pages
-- ============================================
CREATE TABLE `pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(50) NOT NULL,
  `page_title` varchar(100) NOT NULL,
  `meta_description` text,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_slug` (`page_slug`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: page_sections
-- ============================================
CREATE TABLE `page_sections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_id` int(11) NOT NULL,
  `section_key` varchar(50) NOT NULL,
  `section_title` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `settings_json` text,
  PRIMARY KEY (`id`),
  KEY `page_id` (`page_id`),
  KEY `idx_is_active` (`is_active`),
  CONSTRAINT `page_sections_ibfk_1` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: section_contents
-- ============================================
CREATE TABLE `section_contents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section_id` int(11) NOT NULL,
  `content_key` varchar(50) NOT NULL,
  `content_type` enum('text','html','image','video','url') NOT NULL DEFAULT 'text',
  `content_value` text NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `section_id` (`section_id`),
  CONSTRAINT `section_contents_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `page_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: media_library
-- ============================================
CREATE TABLE `media_library` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) NOT NULL,
  `file_size` int(11) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `caption` text,
  `uploaded_by` int(11) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `category` varchar(50) DEFAULT 'general',
  PRIMARY KEY (`id`),
  KEY `uploaded_by` (`uploaded_by`),
  KEY `idx_category` (`category`),
  CONSTRAINT `media_library_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: services
-- ============================================
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `image_id` int(11) DEFAULT NULL,
  `price_range` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `image_id` (`image_id`),
  KEY `idx_is_active` (`is_active`),
  CONSTRAINT `services_ibfk_1` FOREIGN KEY (`image_id`) REFERENCES `media_library` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: before_after_cases
-- ============================================
CREATE TABLE `before_after_cases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `case_title` varchar(100) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `before_image_id` int(11) NOT NULL,
  `after_image_id` int(11) NOT NULL,
  `description` text,
  `treatment_date` date DEFAULT NULL,
  `disclaimer` text,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `service_id` (`service_id`),
  KEY `before_image_id` (`before_image_id`),
  KEY `after_image_id` (`after_image_id`),
  KEY `idx_is_visible` (`is_visible`),
  CONSTRAINT `before_after_cases_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  CONSTRAINT `before_after_cases_ibfk_2` FOREIGN KEY (`before_image_id`) REFERENCES `media_library` (`id`),
  CONSTRAINT `before_after_cases_ibfk_3` FOREIGN KEY (`after_image_id`) REFERENCES `media_library` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: testimonials
-- ============================================
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(100) NOT NULL,
  `patient_avatar_id` int(11) DEFAULT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 5,
  `testimonial_text` text NOT NULL,
  `treatment_type` varchar(100) DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `patient_avatar_id` (`patient_avatar_id`),
  KEY `idx_is_approved` (`is_approved`),
  KEY `idx_is_featured` (`is_featured`),
  CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`patient_avatar_id`) REFERENCES `media_library` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: appointments
-- ============================================
CREATE TABLE `appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(100) NOT NULL,
  `patient_email` varchar(100) NOT NULL,
  `patient_phone` varchar(20) NOT NULL,
  `preferred_date` date NOT NULL,
  `preferred_time` time NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `message` text,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `admin_notes` text,
  PRIMARY KEY (`id`),
  KEY `service_id` (`service_id`),
  KEY `idx_status` (`status`),
  KEY `idx_preferred_date` (`preferred_date`),
  CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: availability
-- ============================================
CREATE TABLE `availability` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `day_of_week` tinyint(1) NOT NULL COMMENT '0=Sunday, 6=Saturday',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_duration` int(11) NOT NULL DEFAULT 30 COMMENT 'Minutes',
  `max_appointments` int(11) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_day_of_week` (`day_of_week`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE: activity_logs
-- ============================================
CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action_type` varchar(50) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_action_type` (`action_type`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INITIAL DATA: Default Admin User
-- ============================================
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `full_name`, `is_active`) VALUES
('admin', 'admin@dentalclinic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrator', 1);
-- Default password: admin123

-- ============================================
-- INITIAL DATA: Site Settings (Theme)
-- ============================================
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_type`, `category`) VALUES
-- Theme Colors
('primary_color', '#0066cc', 'color', 'theme'),
('secondary_color', '#00a8cc', 'color', 'theme'),
('accent_color', '#ff6b6b', 'color', 'theme'),
('text_color', '#333333', 'color', 'theme'),
('background_color', '#ffffff', 'color', 'theme'),

-- Typography
('heading_font', 'Poppins', 'font', 'theme'),
('body_font', 'Inter', 'font', 'theme'),

-- Site Info
('site_name', 'Dr. Amrani Samir - Dental Clinic', 'text', 'general'),
('site_tagline', 'Your Smile, Our Priority', 'text', 'general'),
('site_description', 'Professional dental care with state-of-the-art technology and compassionate service.', 'text', 'general'),

-- Contact Info
('phone', '+213 XXX XXX XXX', 'text', 'contact'),
('email', 'contact@dramrani.dz', 'text', 'contact'),
('address', 'Algiers, Algeria', 'text', 'contact'),
('working_hours', 'Mon-Fri: 9:00 AM - 6:00 PM', 'text', 'contact'),

-- Social Media
('facebook_url', '#', 'url', 'social'),
('instagram_url', '#', 'url', 'social'),
('linkedin_url', '#', 'url', 'social'),

-- SEO
('meta_keywords', 'dental clinic, dentist, teeth whitening, dental care, Algeria', 'text', 'seo'),
('google_analytics', '', 'text', 'seo');

-- ============================================
-- INITIAL DATA: Pages
-- ============================================
INSERT INTO `pages` (`page_slug`, `page_title`, `meta_description`, `is_active`, `display_order`) VALUES
('home', 'Home', 'Welcome to Dr. Amrani Samir Dental Clinic - Professional dental care in Algeria', 1, 1),
('about', 'About Us', 'Learn about our clinic, our mission, and our experienced dental team', 1, 2),
('services', 'Our Services', 'Comprehensive dental services including cosmetic dentistry, orthodontics, and more', 1, 3),
('gallery', 'Before & After Gallery', 'See the amazing transformations from our dental treatments', 1, 4),
('testimonials', 'Patient Testimonials', 'Read what our patients say about their experience', 1, 5),
('appointment', 'Book Appointment', 'Schedule your dental appointment online', 1, 6),
('contact', 'Contact Us', 'Get in touch with our dental clinic', 1, 7);

-- ============================================
-- INITIAL DATA: Page Sections (Home Page)
-- ============================================
INSERT INTO `page_sections` (`page_id`, `section_key`, `section_title`, `is_active`, `display_order`) VALUES
(1, 'hero', 'Hero Section', 1, 1),
(1, 'about_preview', 'About Preview', 1, 2),
(1, 'services_preview', 'Services Preview', 1, 3),
(1, 'why_choose_us', 'Why Choose Us', 1, 4),
(1, 'gallery_preview', 'Gallery Preview', 1, 5),
(1, 'testimonials_preview', 'Testimonials Preview', 1, 6),
(1, 'cta', 'Call to Action', 1, 7);

-- ============================================
-- INITIAL DATA: Section Contents (Hero)
-- ============================================
INSERT INTO `section_contents` (`section_id`, `content_key`, `content_type`, `content_value`, `display_order`) VALUES
(1, 'title', 'text', 'Welcome to Dr. Amrani Samir Dental Clinic', 1),
(1, 'subtitle', 'text', 'Experience world-class dental care with cutting-edge technology and compassionate service', 2),
(1, 'cta_text', 'text', 'Book Your Appointment', 3),
(1, 'cta_url', 'url', '?page=appointment', 4),
(1, 'background_image', 'image', '', 5);

-- ============================================
-- INITIAL DATA: Section Contents (About Preview)
-- ============================================
INSERT INTO `section_contents` (`section_id`, `content_key`, `content_type`, `content_value`, `display_order`) VALUES
(2, 'title', 'text', 'About Our Clinic', 1),
(2, 'description', 'html', '<p>At Dr. Amrani Samir Dental Clinic, we are committed to providing exceptional dental care in a comfortable and welcoming environment. With years of experience and state-of-the-art technology, we ensure that every patient receives personalized treatment tailored to their unique needs.</p>', 2),
(2, 'image', 'image', '', 3);

-- ============================================
-- INITIAL DATA: Section Contents (Why Choose Us)
-- ============================================
INSERT INTO `section_contents` (`section_id`, `content_key`, `content_type`, `content_value`, `display_order`) VALUES
(4, 'title', 'text', 'Why Choose Us', 1),
(4, 'reason_1_title', 'text', 'Experienced Professionals', 2),
(4, 'reason_1_desc', 'text', 'Our team of highly qualified dentists brings years of expertise to every treatment', 3),
(4, 'reason_2_title', 'text', 'Modern Technology', 4),
(4, 'reason_2_desc', 'text', 'We use the latest dental equipment and techniques for optimal results', 5),
(4, 'reason_3_title', 'text', 'Patient-Centered Care', 6),
(4, 'reason_3_desc', 'text', 'Your comfort and satisfaction are our top priorities', 7),
(4, 'reason_4_title', 'text', 'Affordable Pricing', 8),
(4, 'reason_4_desc', 'text', 'Quality dental care at competitive prices with flexible payment options', 9);

-- ============================================
-- INITIAL DATA: Services
-- ============================================
INSERT INTO `services` (`service_name`, `description`, `icon`, `price_range`, `duration`, `is_active`, `display_order`) VALUES
('General Dentistry', 'Comprehensive dental check-ups, cleanings, and preventive care to maintain optimal oral health.', 'fas fa-tooth', '3,000 - 8,000 DZD', '30-60 min', 1, 1),
('Cosmetic Dentistry', 'Teeth whitening, veneers, and smile makeovers to enhance your smile aesthetics.', 'fas fa-smile', '15,000 - 50,000 DZD', '60-120 min', 1, 2),
('Orthodontics', 'Braces and aligners to correct teeth alignment and bite issues.', 'fas fa-teeth', '80,000 - 200,000 DZD', 'Multiple visits', 1, 3),
('Dental Implants', 'Permanent tooth replacement solutions for missing teeth.', 'fas fa-teeth-open', '60,000 - 150,000 DZD', '90-180 min', 1, 4),
('Root Canal Treatment', 'Save infected teeth with advanced endodontic procedures.', 'fas fa-tooth', '12,000 - 25,000 DZD', '60-90 min', 1, 5),
('Teeth Whitening', 'Professional whitening treatments for a brighter, whiter smile.', 'fas fa-star', '8,000 - 15,000 DZD', '45-60 min', 1, 6);

-- ============================================
-- INITIAL DATA: Availability (Default Schedule)
-- ============================================
INSERT INTO `availability` (`day_of_week`, `start_time`, `end_time`, `slot_duration`, `max_appointments`, `is_active`) VALUES
(1, '09:00:00', '17:00:00', 30, 1, 1), -- Monday
(2, '09:00:00', '17:00:00', 30, 1, 1), -- Tuesday
(3, '09:00:00', '17:00:00', 30, 1, 1), -- Wednesday
(4, '09:00:00', '17:00:00', 30, 1, 1), -- Thursday
(5, '09:00:00', '13:00:00', 30, 1, 1); -- Friday (half day)

-- ============================================
-- INITIAL DATA: Sample Testimonials
-- ============================================
INSERT INTO `testimonials` (`patient_name`, `rating`, `testimonial_text`, `treatment_type`, `is_approved`, `is_featured`) VALUES
('Sarah M.', 5, 'Dr. Amrani and his team are absolutely wonderful! My teeth whitening results exceeded my expectations. Highly recommend!', 'Teeth Whitening', 1, 1),
('Ahmed K.', 5, 'Professional, caring, and skilled. The dental implant procedure was smooth and painless. Thank you!', 'Dental Implants', 1, 1),
('Fatima B.', 5, 'Best dental clinic in Algeria! The staff is friendly and the clinic is very clean and modern.', 'General Check-up', 1, 0);

-- ============================================
-- END OF INSTALLATION SCRIPT
-- ============================================
