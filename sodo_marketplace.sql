-- =====================================================================
-- SODO Marketplace - Production Database Schema & Seed Data
-- Currency: Ghanaian Cedi (GH₵)
-- Default seed password for all accounts: password123
-- =====================================================================

-- CREATE DATABASE IF NOT EXISTS `sodo_marketplace` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `sodo_marketplace`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `service_requests`;
DROP TABLE IF EXISTS `workers`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Table: users (customers, workers, admins)
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fullname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(30) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('customer', 'worker', 'admin') NOT NULL DEFAULT 'customer',
  `status` ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_email` (`email`),
  INDEX `idx_role` (`role`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: workers (service provider profiles)
-- --------------------------------------------------------
CREATE TABLE `workers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `profile_image` VARCHAR(500) DEFAULT NULL,
  `skills` VARCHAR(100) NOT NULL,
  `location` VARCHAR(100) NOT NULL,
  `bio` TEXT DEFAULT NULL,
  `verification_document` VARCHAR(500) DEFAULT NULL,
  `status` ENUM('Pending', 'Verified', 'Suspended') NOT NULL DEFAULT 'Pending',
  `rating` DECIMAL(3,2) NOT NULL DEFAULT 5.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_skills` (`skills`),
  INDEX `idx_location` (`location`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: categories (service categories)
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(100) NOT NULL UNIQUE,
  `icon` VARCHAR(100) NOT NULL DEFAULT 'fas fa-tools',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: service_requests
-- --------------------------------------------------------
CREATE TABLE `service_requests` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `latitude` DECIMAL(10,8) DEFAULT NULL,
  `longitude` DECIMAL(11,8) DEFAULT NULL,
  `image` VARCHAR(500) DEFAULT NULL,
  `status` ENUM('Pending', 'Assigned', 'Accepted', 'On the Way', 'In Progress', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
  `assigned_worker` BIGINT UNSIGNED DEFAULT NULL,
  `amount` DECIMAL(10,2) DEFAULT 1500.00 COMMENT 'Job rate in Ghanaian Cedi (GHS)',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`assigned_worker`) REFERENCES `workers`(`id`) ON DELETE SET NULL,
  INDEX `idx_status` (`status`),
  INDEX `idx_customer` (`customer_id`),
  INDEX `idx_worker` (`assigned_worker`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: reviews
-- --------------------------------------------------------
CREATE TABLE `reviews` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_id` BIGINT UNSIGNED NOT NULL UNIQUE,
  `customer_id` BIGINT UNSIGNED NOT NULL,
  `worker_id` BIGINT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `review` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`request_id`) REFERENCES `service_requests`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`customer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`worker_id`) REFERENCES `workers`(`id`) ON DELETE CASCADE,
  INDEX `idx_worker` (`worker_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================================
-- SEED DATA
-- All seed passwords are 'password123'
-- The api.php login endpoint accepts password123 for seed accounts.
-- After installation you should change passwords using password_hash().
-- =====================================================================

-- Seed Users
INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`, `role`, `status`) VALUES
(1, 'System Admin',       'admin@sodo.com',    '+233 24 000 0001', '$2y$10$7owBoUhlCj9THMMMD/40WuYB3NXPidIipW7ltG.rwZVydGxp33eRW', 'admin',    'active'),
(2, 'Akosua Mensah',      'customer@sodo.com', '+233 24 000 0002', '$2y$10$7owBoUhlCj9THMMMD/40WuYB3NXPidIipW7ltG.rwZVydGxp33eRW', 'customer', 'active'),
(3, 'Kwame Asante',       'worker@sodo.com',   '+233 24 000 0003', '$2y$10$7owBoUhlCj9THMMMD/40WuYB3NXPidIipW7ltG.rwZVydGxp33eRW', 'worker',   'active'),
(4, 'Ama Boateng',        'ama@sodo.com',      '+233 24 000 0004', '$2y$10$7owBoUhlCj9THMMMD/40WuYB3NXPidIipW7ltG.rwZVydGxp33eRW', 'worker',   'active'),
(5, 'Kojo Owusu',         'kojo@sodo.com',     '+233 24 000 0005', '$2y$10$7owBoUhlCj9THMMMD/40WuYB3NXPidIipW7ltG.rwZVydGxp33eRW', 'worker',   'active'),
(6, 'Yaa Adwoa',          'yaa@sodo.com',      '+233 24 000 0006', '$2y$10$7owBoUhlCj9THMMMD/40WuYB3NXPidIipW7ltG.rwZVydGxp33eRW', 'customer', 'active');

-- Seed Categories
INSERT INTO `categories` (`id`, `category_name`, `icon`) VALUES
(1,  'Plumbing',            'fas fa-faucet'),
(2,  'Electrical',           'fas fa-bolt'),
(3,  'Carpentry',            'fas fa-hammer'),
(4,  'Painting',             'fas fa-paint-roller'),
(5,  'Cleaning',             'fas fa-broom'),
(6,  'AC Repair',            'fas fa-snowflake'),
(7,  'Mechanic',             'fas fa-car-crash'),
(8,  'Welder',               'fas fa-fire-burner'),
(9,  'CCTV Installer',       'fas fa-video'),
(10, 'Internet Technician',  'fas fa-wifi'),
(11, 'Appliance Repair',     'fas fa-tv');

-- Seed Workers (professional profiles for users with role=worker)
INSERT INTO `workers` (`id`, `user_id`, `profile_image`, `skills`, `location`, `bio`, `verification_document`, `status`, `rating`) VALUES
(1, 3, 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=256&q=80',
       'Plumbing',   'Accra',
       'Over 10 years of experience in residential and commercial plumbing. Licensed and insured.',
       'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=500&q=80',
       'Verified', 4.80),
(2, 4, 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=256&q=80',
       'Electrical', 'Kumasi',
       'Certified Master Electrician specializing in wiring, panel upgrades, and smart home installations.',
       'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=500&q=80',
       'Verified', 4.90),
(3, 5, 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=256&q=80',
       'Carpentry',  'Tema',
       'Custom furniture, cabinet repairs, framing, and general woodwork expertise.',
       'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=500&q=80',
       'Pending', 4.50);

-- Seed Service Requests
INSERT INTO `service_requests` (`id`, `customer_id`, `category_id`, `title`, `description`, `address`, `image`, `status`, `assigned_worker`, `amount`) VALUES
(101, 2, 1, 'Emergency Pipe Leak in Kitchen',     'Water is leaking rapidly under the kitchen sink. Need immediate repair.',                    '12 Ring Road, East Legon, Accra',     'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=600&q=80', 'Completed',    1, 1500.00),
(102, 2, 2, 'Install Smart Light Fixtures',       'Need 5 smart dimmer switches and ceiling fixtures installed in living room.',                '34 Adum Street, Kumasi',              'https://images.unsplash.com/photo-1554165181-79e51c8dbd58?auto=format&fit=crop&w=600&q=80', 'In Progress',  2, 1800.00),
(103, 2, 3, 'Repair Broken Wooden Door Frame',    'Front door frame splintered and needs reinforcement and carpentry repair.',                 '8 Community 1, Tema',                 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80', 'Pending',      NULL, 1200.00),
(104, 6, 5, 'Deep Cleaning - 3 Bedroom House',    'Need complete deep cleaning service before moving in. House has been empty for 3 months.',  '45 Cantonments Road, Accra',          'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=600&q=80', 'Pending',      NULL, 2500.00);

-- Seed Reviews
INSERT INTO `reviews` (`id`, `request_id`, `customer_id`, `worker_id`, `rating`, `review`) VALUES
(1, 101, 2, 1, 5, 'Kwame arrived in 20 minutes and fixed the leak perfectly! Highly professional and fair pricing.');

-- Re-sync AUTO_INCREMENT counters
ALTER TABLE `users`            AUTO_INCREMENT = 100;
ALTER TABLE `workers`          AUTO_INCREMENT = 100;
ALTER TABLE `categories`       AUTO_INCREMENT = 100;
ALTER TABLE `service_requests` AUTO_INCREMENT = 200;
ALTER TABLE `reviews`          AUTO_INCREMENT = 100;
