-- =========================================================
-- DATABASE SUPABASE (POSTGRESQL) - WISATA MAJALENGKA
-- Jalankan script ini di SQL Editor Supabase.
-- =========================================================

CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS destinations (
    id SERIAL PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    category VARCHAR(40) NOT NULL,
    location VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    best_time VARCHAR(120) NULL,
    suitable_for VARCHAR(180) NULL,
    price INT NOT NULL DEFAULT 0,
    capacity INT NOT NULL DEFAULT 100,
    image VARCHAR(255) NOT NULL,
    is_active SMALLINT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bookings (
    id SERIAL PRIMARY KEY,
    booking_code VARCHAR(40) NOT NULL UNIQUE,
    user_id INT NULL,
    guest_name VARCHAR(120) NOT NULL,
    guest_email VARCHAR(160) NOT NULL,
    destination_id INT NOT NULL,
    visit_date DATE NOT NULL,
    quantity INT NOT NULL,
    unit_price INT NOT NULL,
    total_price INT NOT NULL,
    phone VARCHAR(30) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    payment_status VARCHAR(30) NOT NULL DEFAULT 'unpaid',
    checkin_status VARCHAR(30) NOT NULL DEFAULT 'not_checked_in',
    checked_in_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_booking_destination FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    booking_id INT NOT NULL UNIQUE,
    method VARCHAR(40) NOT NULL DEFAULT 'bank_transfer',
    amount INT NOT NULL,
    proof_path VARCHAR(255) NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'unpaid',
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payment_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reviews (
    id SERIAL PRIMARY KEY,
    booking_id INT NOT NULL,
    user_id INT NOT NULL,
    destination_id INT NOT NULL,
    rating SMALLINT NOT NULL,
    comment TEXT NOT NULL,
    is_visible SMALLINT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_review_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_review_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_review_destination FOREIGN KEY (destination_id) REFERENCES destinations(id)
);

-- =========================================================
-- AKUN ADMIN AWAL (Password: admin123)
-- =========================================================
INSERT INTO users (name, email, password, role)
VALUES (
    'Administrator',
    'admin@wisatamajalengka.test',
    '$2y$10$TtuyVEEhmxsORD8uKZ0vXeqhHCACP3CxWsqyj8rLdb66pLgoVFYPq',
    'admin'
)
ON CONFLICT (email) DO UPDATE 
SET role = 'admin';

-- =========================================================
-- DATA DESTINASI AWAL
-- =========================================================
INSERT INTO destinations (name, category, location, description, best_time, suitable_for, price, capacity, image, is_active)
SELECT 'Bukit Panyaweuyan', 'alam', 'Kecamatan Argapura', 'Sawah terasering di lereng perbukitan yang terkenal dengan suasana pagi, kabut tipis, dan latar Gunung Ciremai.', 'Pagi hari', 'Foto lanskap dan wisata santai', 10000, 150, 'assets/img/panyaweuyanmjl.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE name = 'Bukit Panyaweuyan');

INSERT INTO destinations (name, category, location, description, best_time, suitable_for, price, capacity, image, is_active)
SELECT 'Curug Cipeuteuy', 'air', 'Kecamatan Sindangwangi', 'Air terjun di kawasan hutan dengan udara sejuk, aliran air jernih, dan jalur kunjungan yang cocok untuk keluarga.', 'Pagi hingga siang', 'Bermain air dan menikmati hutan', 15000, 100, 'assets/img/curugcipeteuy.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE name = 'Curug Cipeuteuy');

INSERT INTO destinations (name, category, location, description, best_time, suitable_for, price, capacity, image, is_active)
SELECT 'Situ Cipanten', 'air', 'Kecamatan Sindang', 'Danau alami yang dikelilingi pepohonan, cocok untuk berjalan santai dan menikmati suasana tenang.', 'Pagi atau sore', 'Wisata keluarga dan relaksasi', 10000, 120, 'assets/img/cipanten2.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE name = 'Situ Cipanten');

INSERT INTO destinations (name, category, location, description, best_time, suitable_for, price, capacity, image, is_active)
SELECT 'Curug Muara Jaya', 'air', 'Kecamatan Argapura', 'Air terjun bertingkat dengan lanskap hijau yang populer untuk menikmati suasana segar di kaki gunung.', 'Pagi hingga siang', 'Foto, piknik, dan wisata air', 12000, 100, 'assets/img/curugmuara.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE name = 'Curug Muara Jaya');

INSERT INTO destinations (name, category, location, description, best_time, suitable_for, price, capacity, image, is_active)
SELECT 'Gunung Ciremai via Apuy', 'gunung', 'Kecamatan Argapura', 'Jalur pendakian menuju Gunung Ciremai via Apuy yang dikenal dengan pemandangan lereng dan udara dingin.', 'Musim kemarau', 'Pendaki berpengalaman', 50000, 80, 'assets/img/ciremayviaapuy.jpg', 1
WHERE NOT EXISTS (SELECT 1 FROM destinations WHERE name = 'Gunung Ciremai via Apuy');
