-- Buat Database jika belum ada
CREATE DATABASE IF NOT EXISTS `pendaftaran_siswa`;
USE `pendaftaran_siswa`;

-- Buat Tabel calon_siswa
CREATE TABLE IF NOT EXISTS `calon_siswa` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(64) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `jenis_kelamin` VARCHAR(16) NOT NULL,
  `agama` VARCHAR(16) NOT NULL,
  `sekolah_asal` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`)
)
ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
