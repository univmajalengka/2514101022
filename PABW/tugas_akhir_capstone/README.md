# Wisata Majalengka — PHP Native
- Firman Nuryaman
- Informatika 3B
- FT - UNMA

MVP sistem informasi dan booking wisata berbasis PHP native, MySQL/PostgreSQL, HTML, CSS, dan JavaScript.

## Struktur folder

- `index.php` — front controller dan routing sederhana
- `config/` — konfigurasi aplikasi dan koneksi database
- `app/controllers/` — proses autentikasi, booking, dan admin
- `app/views/` — tampilan publik, user, dan admin
- `public/` — CSS dan JavaScript aplikasi
- `database/` — schema dan data awal
- `assets/img/` — gambar destinasi
- `assets/uploads/` — bukti pembayaran dan gambar yang diunggah

## Cara menjalankan

1. Pastikan XAMPP/Laragon aktif dan ekstensi PHP `pdo_mysql` / `pdo_pgsql` aktif.
2. Periksa konfigurasi database pada `config/config.php`.
3. Jalankan migrasi database sesuai file di folder `database/`.

Akun admin awal:
- Email: `admin@wisatamajalengka.test`
- Password: `admin123`

## Booking tanpa akun

Wisatawan tidak perlu registrasi atau login. Mereka dapat memilih destinasi, mengisi nama, email, nomor telepon, tanggal kunjungan, dan jumlah tiket. Setelah booking dibuat, sistem memberikan kode booking yang digunakan untuk melihat detail dan mengunggah bukti pembayaran.
