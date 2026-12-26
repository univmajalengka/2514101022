-- Jalankan file ini jika database wisata_majalengka sudah pernah dibuat
-- menggunakan schema lama sebelum fitur booking tanpa akun dan fitur QR Check-in.

USE `wisata_majalengka`;

ALTER TABLE `bookings`
    MODIFY COLUMN `user_id` INT UNSIGNED NULL;

ALTER TABLE `bookings`
    ADD COLUMN `guest_name` VARCHAR(120) NULL AFTER `user_id`,
    ADD COLUMN `guest_email` VARCHAR(160) NULL AFTER `guest_name`,
    ADD COLUMN `checkin_status` ENUM('not_checked_in', 'checked_in') NOT NULL DEFAULT 'not_checked_in' AFTER `payment_status`,
    ADD COLUMN `checked_in_at` DATETIME NULL AFTER `checkin_status`;

-- Data booking lama tetap dapat dibaca.
-- Booking baru dari aplikasi akan mengisi guest_name dan guest_email.
