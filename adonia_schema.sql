-- ============================================================
-- Adonia Beauty Salon - Fresh Database Schema
-- Safe to upload. No credentials or personal data included.
-- ============================================================
-- Tables:   admin_users, appointments, blogs, contacts, gallery,
--           offers, services, service_categories, site_settings,
--           suggestions, testimonials, users, user_images
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table: admin_users
-- --------------------------------------------------------

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin (password: changeme123 — CHANGE THIS IMMEDIATELY after setup)
INSERT INTO `admin_users` (`id`, `username`, `password`, `full_name`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Adonia Admin', 'admin@example.com', NOW());

-- --------------------------------------------------------
-- Table: appointments
-- --------------------------------------------------------

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(100) DEFAULT NULL,
  `client_phone` varchar(20) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `service_name` varchar(150) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: blogs
-- --------------------------------------------------------

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: contacts
-- --------------------------------------------------------

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: gallery
-- --------------------------------------------------------

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'General',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: offers
-- --------------------------------------------------------

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: service_categories
-- --------------------------------------------------------

CREATE TABLE `service_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(100) DEFAULT 'fa-star',
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `service_categories` (`id`, `name`, `icon`, `sort_order`, `is_active`) VALUES
(1,  'Hair Cut',                'fa-scissors',      1,  1),
(2,  'Threading',               'fa-spa',            2,  1),
(3,  'Hair Treatment Basic',    'fa-scissors',      3,  1),
(4,  'Permanent Hair Treatment','fa-scissors',      4,  1),
(5,  'Hair Color',              'fa-scissors',      5,  1),
(6,  'Basic Facial',            'fa-face-smile',    6,  1),
(7,  'Advance Facial',          'fa-face-smile',    7,  1),
(8,  'Fair Polish',             'fa-spa',            8,  1),
(9,  'Hand & Foot Care',        'fa-spa',            9,  1),
(10, 'Wax',                     'fa-spa',            10, 1),
(11, 'Massage & Scrubbing',     'fa-hand-sparkles', 11, 1),
(12, 'Piercing',                'fa-spa',            12, 1),
(13, 'Hair Do',                 'fa-scissors',      13, 1),
(14, 'Party Make Up',           'fa-spa',            14, 1),
(15, 'Bridal Package',          'fa-gem',            15, 1),
(16, 'Makeover Add On',         'fa-spa',            16, 1),
(17, 'Mehendi',                 'fa-hand-sparkles', 0,  1);

-- --------------------------------------------------------
-- Table: services
-- --------------------------------------------------------

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration` varchar(50) DEFAULT '30 min',
  `is_featured` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `services` (`id`, `category_id`, `name`, `description`, `price`, `duration`, `is_featured`, `is_active`, `created_at`) VALUES
-- Hair Cut
(1,  1, 'Any kind of fashionable hair cut',  NULL, 1500.00, '30 min', 1, 1, NOW()),
(2,  1, 'Front layer',                        NULL,  500.00, '30 min', 1, 1, NOW()),
(3,  1, 'Front layer with bangs',             NULL,  600.00, '30 min', 0, 1, NOW()),
(4,  1, 'Normal U & V cut',                   NULL,  600.00, '30 min', 0, 1, NOW()),
(5,  1, 'Deep U/V cut',                       NULL,  700.00, '30 min', 0, 1, NOW()),
(6,  1, 'Straight cut',                       NULL,  500.00, '30 min', 0, 1, NOW()),
(7,  1, 'Split end with machine',             NULL, 1500.00, '30 min', 0, 1, NOW()),
(8,  1, 'Baby hair cut',                      NULL, 1000.00, '30 min', 0, 1, NOW()),
(9,  1, 'Full hair shave',                    NULL, 1000.00, '30 min', 0, 1, NOW()),
-- Threading
(10, 2, 'Eyebrow threading',                  NULL,  100.00, '30 min', 1, 1, NOW()),
(11, 2, 'Upper lip threading',                NULL,  100.00, '30 min', 1, 1, NOW()),
(12, 2, 'Forehead threading',                 NULL,   50.00, '30 min', 0, 1, NOW()),
(13, 2, 'Chin',                               NULL,  100.00, '30 min', 0, 1, NOW()),
(14, 2, 'Two cheek',                          NULL,  200.00, '30 min', 0, 1, NOW()),
(15, 2, 'Full face threading',                NULL,  800.00, '30 min', 0, 1, NOW()),
(16, 2, 'Nose threading',                     NULL,   50.00, '30 min', 0, 1, NOW()),
-- Hair Treatment Basic
(17, 3, 'Hot oil massage without wash (S)',   NULL,  700.00, '30 min', 1, 1, NOW()),
(18, 3, 'Hot oil massage without wash (M)',   NULL,  900.00, '30 min', 1, 1, NOW()),
(19, 3, 'Hot oil massage without wash (L)',   NULL, 1100.00, '30 min', 0, 1, NOW()),
(20, 3, 'Hot oil massage without wash (XL)',  NULL, 1300.00, '30 min', 0, 1, NOW()),
(21, 3, 'Hot oil massage without wash (XXL)', NULL, 1500.00, '30 min', 0, 1, NOW()),
-- Permanent Hair Treatment
(22, 4, 'Hair smoothing (S)',                 NULL,  8000.00, '30 min', 1, 1, NOW()),
(23, 4, 'Hair smoothing (M)',                 NULL, 10000.00, '30 min', 1, 1, NOW()),
(24, 4, 'Hair smoothing (L)',                 NULL, 12000.00, '30 min', 0, 1, NOW()),
(25, 4, 'Hair smoothing (XL)',                NULL, 15000.00, '30 min', 0, 1, NOW()),
(26, 4, 'Hair smoothing (XXL)',               NULL, 18000.00, '30 min', 0, 1, NOW()),
-- Hair Color
(27, 5, 'Gray coverage',                      NULL,  2000.00, '30 min', 1, 1, NOW()),
(28, 5, 'Global/Base',                        NULL,  8000.00, '30 min', 1, 1, NOW()),
(29, 5, 'Highlights full hair',               NULL, 10000.00, '30 min', 0, 1, NOW()),
(30, 5, 'Balayage color',                     NULL, 15000.00, '30 min', 0, 1, NOW()),
(31, 5, 'Ombre',                              NULL,  7000.00, '30 min', 0, 1, NOW()),
-- Basic Facial
(32, 6, 'Basic herbal cleansing',             NULL, 1000.00, '30 min', 1, 1, NOW()),
(33, 6, 'Deep cleansing facial',              NULL, 1200.00, '30 min', 1, 1, NOW()),
(34, 6, 'Herbal fruit facial',                NULL, 1500.00, '30 min', 0, 1, NOW()),
(35, 6, 'De-tan facial',                      NULL, 1800.00, '30 min', 0, 1, NOW()),
(36, 6, 'Acne facial',                        NULL, 1800.00, '30 min', 0, 1, NOW()),
-- Advance Facial
(37, 7, 'Esthemax hydrojelly facial',         NULL, 3500.00, '30 min', 0, 1, NOW()),
(38, 7, 'Glycolic facial',                    NULL, 4000.00, '30 min', 0, 1, NOW()),
(39, 7, 'Alpha beta facial',                  NULL, 4500.00, '30 min', 0, 1, NOW()),
(40, 7, 'Active tightening glow facial',      NULL, 5000.00, '30 min', 0, 1, NOW()),
(41, 7, 'Anti wrinkle facial',                NULL, 5000.00, '30 min', 0, 1, NOW()),
-- Fair Polish
(42, 8, 'Upper lip polish',                   NULL,   200.00, '30 min', 0, 1, NOW()),
(43, 8, 'Under arms polish',                  NULL,   700.00, '30 min', 0, 1, NOW()),
(44, 8, 'Full face polish',                   NULL,   800.00, '30 min', 0, 1, NOW()),
(45, 8, 'Full body polish with bikini',       NULL, 10000.00, '30 min', 0, 1, NOW()),
-- Hand & Foot Care
(46, 9, 'Herbal manicure',                    NULL,  700.00, '30 min', 0, 1, NOW()),
(47, 9, 'Herbal pedicure',                    NULL, 1000.00, '30 min', 0, 1, NOW()),
(48, 9, 'Deluxe manicure',                    NULL,  900.00, '30 min', 0, 1, NOW()),
(49, 9, 'Deluxe pedicure',                    NULL, 1200.00, '30 min', 0, 1, NOW()),
-- Wax
(50, 10, 'Upper lip wax',                     NULL,  200.00, '30 min', 0, 1, NOW()),
(51, 10, 'Full face wax',                     NULL, 1000.00, '30 min', 0, 1, NOW()),
(52, 10, 'Full leg wax',                      NULL, 2000.00, '30 min', 0, 1, NOW()),
(53, 10, 'Full body wax with bikini',         NULL, 8000.00, '30 min', 0, 1, NOW()),
-- Massage & Scrubbing
(54, 11, 'Foot massage (30 min)',             NULL,  700.00, '30 min', 0, 1, NOW()),
(55, 11, 'Foot massage (60 min)',             NULL, 1500.00, '30 min', 0, 1, NOW()),
(56, 11, 'Back massage (30 min)',             NULL,  800.00, '30 min', 0, 1, NOW()),
(57, 11, 'Back massage (60 min)',             NULL, 1600.00, '30 min', 0, 1, NOW()),
-- Piercing
(58, 12, 'Nose piercing',                     NULL, 1000.00, '30 min', 0, 1, NOW()),
(59, 12, 'Ear piercing',                      NULL, 2000.00, '30 min', 0, 1, NOW()),
(60, 12, 'One ear piercing',                  NULL, 1000.00, '30 min', 0, 1, NOW()),
-- Hair Do
(61, 13, 'Blowout set',                       NULL, 1000.00, '30 min', 0, 1, NOW()),
(62, 13, 'Bridal bun',                        NULL, 2000.00, '30 min', 0, 1, NOW()),
(63, 13, 'Hair extension added',              NULL, 2500.00, '30 min', 0, 1, NOW()),
-- Party Make Up
(64, 14, 'Only face light makeup',            NULL, 2500.00, '30 min', 0, 1, NOW()),
(65, 14, 'Glam makeup only face',             NULL, 3000.00, '30 min', 0, 1, NOW()),
(66, 14, 'Customisable makeup with sharee drapping', NULL, 7500.00, '30 min', 0, 1, NOW()),
-- Bridal Package
(67, 15, 'Simple glam look',                  NULL,  8000.00, '30 min', 0, 1, NOW()),
(68, 15, 'Gorgeous glam look',                NULL, 12000.00, '30 min', 0, 1, NOW()),
(69, 15, 'Customised glam look',              NULL, 15000.00, '30 min', 0, 1, NOW()),
-- Makeover Add On
(70, 16, 'Sharee drapping',                   NULL,  300.00, '30 min', 0, 1, NOW()),
(71, 16, 'Hijab setting',                     NULL,  500.00, '30 min', 0, 1, NOW()),
(72, 16, 'Eyelash added',                     NULL,  300.00, '30 min', 0, 1, NOW()),
(73, 16, 'Fake nail setting',                 NULL,  500.00, '30 min', 0, 1, NOW()),
-- Mehendi
(74, 17, 'Simple string (one side)',          '', 300.00,  '30 min', 1, 1, NOW()),
(75, 17, 'Gorgeous string (one side)',        '', 400.00,  '',       1, 1, NOW()),
(76, 17, 'Simple string till wrist (One side)',  '', 500.00, '', 1, 1, NOW()),
(77, 17, 'Gorgeous string till wrist (One side)','', 750.00, '', 0, 1, NOW()),
(78, 17, 'Simple Mandala design (One side)',  '', 350.00,  '', 0, 1, NOW()),
(79, 17, 'Mandala design till wrist (One side)', '', 500.00, '', 0, 1, NOW()),
(80, 17, 'Quarter Length Mid-way Mehendi design (One side)', '', 1000.00, '', 0, 1, NOW()),
(81, 17, 'Semi Bridal Mehendi Design (Both Hand)', '', 4500.00, '', 0, 1, NOW()),
(82, 17, 'Full Bridal Mehendi design',        '', 6000.00, '', 0, 1, NOW()),
(83, 17, 'Feet simple design (Both feet)',    '', 1000.00, '', 0, 1, NOW()),
(84, 17, 'Gorgeous design (Both feet)',       '', 2500.00, '', 0, 1, NOW());

-- --------------------------------------------------------
-- Table: site_settings
-- --------------------------------------------------------

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1,  'site_name',        'Adonia',                                                    NOW()),
(2,  'site_tagline',     'Where Beauty Meets Elegance',                               NOW()),
(3,  'site_phone',       '+8801770060031',                                            NOW()),
(4,  'site_phone2',      '',                                                          NOW()),
(5,  'site_email',       'info@adonia.com.bd',                                        NOW()),
(6,  'site_address',     'Rahman Tower, Level 4, Bashundhara R/A, Dhaka-1212',       NOW()),
(7,  'working_hours',    '10AM–10PM All Days',                                        NOW()),
(8,  'whatsapp',         '+8801770060031',                                            NOW()),
(9,  'facebook',         'https://facebook.com/adoniabd',                            NOW()),
(10, 'instagram',        'https://instagram.com/adoniabd',                           NOW()),
(11, 'map_embed',        'https://share.google/fDS2agh4093tWEpUB',                   NOW()),
(23, 'chairman_name',    'Ansar F.M.Q Rahman',                                       NOW()),
(24, 'chairman_title',   'Chairman',                                                  NOW()),
(25, 'chairman_message', 'At Adonia, our vision is to become a leading and trusted beauty destination where confidence, elegance, and professionalism unite. We believe that true beauty reflects inner confidence, and our purpose is to help every individual feel empowered, valued, and radiant. Through expert hands, premium products, modern techniques, and a welcoming environment, we are committed to delivering excellence in every service we provide.\r\n\r\nWe continuously strive to raise our standards, embrace innovation, and ensure complete client satisfaction with integrity and care. Your trust and support inspire us to grow stronger each day. Together, we will continue building Adonia as a symbol of beauty, confidence, and excellence.\r\n\r\nWarm regards,', NOW()),
(26, 'md_name',          'Mahmuda Rahman',                                           NOW()),
(27, 'md_title',         'Managing Director',                                         NOW()),
(28, 'md_message',       'At Adonia, we do more than provide beauty services, we create experiences that inspire confidence and self expression. As Managing Director, my focus is on building a culture of professionalism, creativity, and personalized care. Our vision is to make Adonia a name that stands for trust, innovation, and consistent excellence in the beauty industry.\r\n\r\nEvery day, we work to refine our skills, embrace modern trends, and maintain the highest standards of hygiene and service quality. Our commitment is simple: to ensure that every client leaves Adonia feeling confident, valued, and beautiful. Your continued trust motivates us to grow, improve, and serve you with dedication.\r\n\r\nSincerely,', NOW()),
(29, 'site_logo',        'assets/images/logo/logo_1772197185.png',                  NOW()),
-- SMTP: leave blank — configure via .env file instead
(47, 'smtp_host',        '',                                                          NOW()),
(48, 'smtp_port',        '587',                                                       NOW()),
(49, 'smtp_user',        '',                                                          NOW()),
(50, 'smtp_pass',        '',                                                          NOW()),
(51, 'smtp_secure',      'tls',                                                       NOW()),
(52, 'notify_emails',    '',                                                          NOW());

-- --------------------------------------------------------
-- Table: testimonials
-- --------------------------------------------------------

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_photo` varchar(255) DEFAULT NULL,
  `review` text NOT NULL,
  `rating` tinyint(4) DEFAULT 5,
  `service` varchar(100) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`id`, `client_name`, `client_photo`, `review`, `rating`, `service`, `is_active`, `created_at`) VALUES
(1, 'Fatima Rahman',  NULL, 'Absolutely loved my experience at Adonia! The bridal makeup was stunning and the team was so professional. Highly recommend!', 5, 'Bridal Makeup',    1, NOW()),
(2, 'Sadia Islam',    NULL, 'The hair spa treatment left my hair feeling silky smooth. The environment is so relaxing and the staff is the best!',           5, 'Hair Spa',         1, NOW()),
(3, 'Nusrat Jahan',   NULL, 'Got my gel nail extensions done here and they look amazing! Very detailed work and the best nail art in Bashundhara.',          5, 'Gel Nail Extension',1, NOW()),
(4, 'Maliha Ahmed',   NULL, 'The gold facial gave me such a glow! Adonia is my go-to salon for all beauty needs. Love this place!',                          5, 'Gold Facial',      1, NOW()),
(5, 'Tahmina Akter',  NULL, 'Best salon in Bashundhara R/A by far. The staff is friendly, skilled and the ambiance is beautiful. Will definitely come back!',5, 'Hair Coloring',    1, NOW());

-- --------------------------------------------------------
-- Table: suggestions
-- --------------------------------------------------------

CREATE TABLE `suggestions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'customer',
  `google_id` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `otp_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table: user_images
-- --------------------------------------------------------

CREATE TABLE `user_images` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `publisher_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `title` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Indexes
-- ============================================================

ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`);

ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

ALTER TABLE `suggestions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `user_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

-- ============================================================
-- AUTO_INCREMENT
-- ============================================================

ALTER TABLE `admin_users`       MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `appointments`      MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `blogs`             MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `contacts`          MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `gallery`           MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `offers`            MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `services`          MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;
ALTER TABLE `service_categories` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
ALTER TABLE `site_settings`     MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;
ALTER TABLE `suggestions`       MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `testimonials`      MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
ALTER TABLE `users`             MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;
ALTER TABLE `user_images`       MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- ============================================================
-- Foreign Key Constraints
-- ============================================================

ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL;

ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`id`) ON DELETE CASCADE;

ALTER TABLE `suggestions`
  ADD CONSTRAINT `suggestions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `user_images`
  ADD CONSTRAINT `user_images_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
