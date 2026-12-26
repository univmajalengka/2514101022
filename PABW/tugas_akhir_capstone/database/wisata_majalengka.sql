-- =========================================================
-- DATABASE SISTEM BOOKING WISATA MAJALENGKA
-- Import file ini melalui phpMyAdmin.
-- =========================================================

CREATE DATABASE IF NOT EXISTS `wisata_majalengka`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `wisata_majalengka`;

-- =========================================================
-- TABEL PENGGUNA
-- =========================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(160) NOT NULL UNIQUE,
    `phone` VARCHAR(30) NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- TABEL DESTINASI
-- =========================================================
CREATE TABLE IF NOT EXISTS `destinations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(160) NOT NULL,
    `category` VARCHAR(40) NOT NULL,
    `location` VARCHAR(160) NOT NULL,
    `description` TEXT NOT NULL,
    `best_time` VARCHAR(120) NULL,
    `suitable_for` VARCHAR(180) NULL,
    `price` INT UNSIGNED NOT NULL DEFAULT 0,
    `capacity` INT UNSIGNED NOT NULL DEFAULT 100,
    `image` VARCHAR(255) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================================
-- TABEL BOOKING
-- =========================================================
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_code` VARCHAR(40) NOT NULL UNIQUE,
    `user_id` INT UNSIGNED NULL,
    `guest_name` VARCHAR(120) NOT NULL,
    `guest_email` VARCHAR(160) NOT NULL,
    `destination_id` INT UNSIGNED NOT NULL,
    `visit_date` DATE NOT NULL,
    `quantity` INT UNSIGNED NOT NULL,
    `unit_price` INT UNSIGNED NOT NULL,
    `total_price` INT UNSIGNED NOT NULL,
    `phone` VARCHAR(30) NOT NULL,
    `status` ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `payment_status` ENUM('unpaid', 'waiting_verification', 'paid', 'rejected') NOT NULL DEFAULT 'unpaid',
    `checkin_status` ENUM('not_checked_in', 'checked_in') NOT NULL DEFAULT 'not_checked_in',
    `checked_in_at` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_booking_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
    CONSTRAINT `fk_booking_destination`
        FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`)
) ENGINE=InnoDB;

-- =========================================================
-- TABEL PEMBAYARAN
-- =========================================================
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL UNIQUE,
    `method` VARCHAR(40) NOT NULL DEFAULT 'bank_transfer',
    `amount` INT UNSIGNED NOT NULL,
    `proof_path` VARCHAR(255) NULL,
    `status` ENUM('unpaid', 'waiting_verification', 'paid', 'rejected') NOT NULL DEFAULT 'unpaid',
    `paid_at` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_payment_booking`
        FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================
-- TABEL ULASAN
-- =========================================================
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `booking_id` INT UNSIGNED NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `destination_id` INT UNSIGNED NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL,
    `comment` TEXT NOT NULL,
    `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_review_booking`
        FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_review_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
    CONSTRAINT `fk_review_destination`
        FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`)
) ENGINE=InnoDB;

-- =========================================================
-- AKUN ADMIN AWAL
-- Password: admin123
-- Hash dibuat kompatibel dengan password_verify() PHP.
-- =========================================================
INSERT INTO `users` (`name`, `email`, `password`, `role`)
VALUES (
    'Administrator',
    'admin@wisatamajalengka.test',
    '$2y$10$TtuyVEEhmxsORD8uKZ0vXeqhHCACP3CxWsqyj8rLdb66pLgoVFYPq',
    'admin'
)
ON DUPLICATE KEY UPDATE
    `role` = 'admin';

-- =========================================================
-- DATA DESTINASI AWAL
-- =========================================================
INSERT INTO `destinations`
    (`name`, `category`, `location`, `description`, `best_time`, `suitable_for`, `price`, `capacity`, `image`, `is_active`)
SELECT
    'Bukit Panyaweuyan',
    'alam',
    'Kecamatan Argapura',
    'Sawah terasering di lereng perbukitan yang terkenal dengan suasana pagi, kabut tipis, dan latar Gunung Ciremai.',
    'Pagi hari',
    'Foto lanskap dan wisata santai',
    10000,
    150,
    'assets/img/panyaweuyanmjl.jpg',
    1
WHERE NOT EXISTS (
    SELECT 1 FROM `destinations` WHERE `name` = 'Bukit Panyaweuyan'
);

INSERT INTO `destinations`
    (`name`, `category`, `location`, `description`, `best_time`, `suitable_for`, `price`, `capacity`, `image`, `is_active`)
SELECT
    'Curug Cipeuteuy',
    'air',
    'Kecamatan Sindangwangi',
    'Air terjun di kawasan hutan dengan udara sejuk, aliran air jernih, dan jalur kunjungan yang cocok untuk keluarga.',
    'Pagi hingga siang',
    'Bermain air dan menikmati hutan',
    15000,
    100,
    'assets/img/curugcipeteuy.jpg',
    1
WHERE NOT EXISTS (
    SELECT 1 FROM `destinations` WHERE `name` = 'Curug Cipeuteuy'
);

INSERT INTO `destinations`
    (`name`, `category`, `location`, `description`, `best_time`, `suitable_for`, `price`, `capacity`, `image`, `is_active`)
SELECT
    'Situ Cipanten',
    'air',
    'Kecamatan Sindang',
    'Danau alami yang dikelilingi pepohonan, cocok untuk berjalan santai dan menikmati suasana tenang.',
    'Pagi atau sore',
    'Wisata keluarga dan relaksasi',
    10000,
    120,
    'assets/img/cipanten2.jpg',
    1
WHERE NOT EXISTS (
    SELECT 1 FROM `destinations` WHERE `name` = 'Situ Cipanten'
);

INSERT INTO `destinations`
    (`name`, `category`, `location`, `description`, `best_time`, `suitable_for`, `price`, `capacity`, `image`, `is_active`)
SELECT
    'Curug Muara Jaya',
    'air',
    'Kecamatan Argapura',
    'Air terjun bertingkat dengan lanskap hijau yang populer untuk menikmati suasana segar di kaki gunung.',
    'Pagi hingga siang',
    'Foto, piknik, dan wisata air',
    12000,
    100,
    'assets/img/curugmuara.jpg',
    1
WHERE NOT EXISTS (
    SELECT 1 FROM `destinations` WHERE `name` = 'Curug Muara Jaya'
);

INSERT INTO `destinations`
    (`name`, `category`, `location`, `description`, `best_time`, `suitable_for`, `price`, `capacity`, `image`, `is_active`)
SELECT
    'Gunung Ciremai via Apuy',
    'gunung',
    'Kecamatan Argapura',
    'Jalur pendakian menuju Gunung Ciremai melalui kawasan Apuy yang dikenal dengan pemandangan lereng dan udara dingin.',
    'Musim kemarau',
    'Pendaki berpengalaman',
    50000,
    80,
    'assets/img/ciremayviaapuy.jpg',
    1
WHERE NOT EXISTS (
    SELECT 1 FROM `destinations` WHERE `name` = 'Gunung Ciremai via Apuy'
);
