# Laporan Tugas Pertemuan 10 & 11
## Menangani Error di Aplikasi & Best Practices

---

### A. Uraian Error Message, Penjelasan, dan Solusi Perbaikan

Berikut adalah daftar error message dan kesalahan yang terdeteksi pada kode program awal beserta penjelasan dan cara memperbaikinya:

#### 1. `Form-daftar.php`
* **Error / Kesalahan 1: Syntax Doctype Tidak Valid**
  * **Kode Asal:** `<DOCTYPE >`
  * **Penyebab:** Penulisan Doctype HTML salah dan tidak sesuai standar HTML5.
  * **Pesan Error:** *Parsing / Validation Warning* (Dokumen dianggap tidak valid HTML5).
  * **Solusi/Perbaikan:** Ubah menjadi `<!DOCTYPE html>`.

* **Error / Kesalahan 2: Format String Placeholder Terpisah Baris**
  * **Kode Asal:** 
    ```html
    placeholder="nama
    lengkap"
    ```
  * **Penyebab:** Terdapat *newline* (pindah baris) di dalam atribut HTML.
  * **Solusi/Perbaikan:** Satukan string menjadi `placeholder="Nama Lengkap"`.

* **Error / Kesalahan 3: Hilangnya Atribut `id` pada Input Form**
  * **Kode Asal:** `<label for="nama">Nama: </label>` tetapi pada `<input type="text" name="nama" />` tidak terdapat atribut `id="nama"`.
  * **Penyebab:** Elemen `<label>` yang memiliki atribut `for` memerlukan elemen input dengan `id` yang sesuai agar ketika label diklik, fokus kursor berpindah ke input terkait.
  * **Solusi/Perbaikan:** Tambahkan atribut `id` pada setiap tag input/textarea/select yang relevan (`id="nama"`, `id="alamat"`, `id="agama"`, `id="sekolah_asal"`).

---

#### 2. `proses-pendaftaran-2.php`
* **Error 1: Parse Error / Syntax Error pada Variabel `$sekolah`**
  * **Kode Asal:** `sekolah = $_POST['sekolah_asal'];`
  * **Pesan Error:** `PHP Parse error: syntax error, unexpected '=' in .../proses-pendaftaran-2.php on line 11`
  * **Penyebab:** Variabel PHP `sekolah` tidak diawali dengan tanda dollar (`$`).
  * **Solusi/Perbaikan:** Tambahkan tanda `$` sehingga menjadi `$sekolah = $_POST['sekolah_asal'];`.

* **Error 2: Syntax Error pada Query SQL (`VALUE` vs `VALUES`)**
  * **Kode Asal:** `INSERT INTO calon_siswa (...) VALUE ('$nama', ...)`
  * **Pesan Error:** `mysqli_sql_exception: You have an error in your SQL syntax...`
  * **Penyebab:** Penggunaan kata kunci SQL `VALUE` untuk menyisipkan data tuple tunggal. Standar SQL yang valid adalah `VALUES`.
  * **Solusi/Perbaikan:** Ganti `VALUE` menjadi `VALUES`.

* **Error 3: Variabel Undefined dalam Query SQL**
  * **Kode Asal:** Query memanggil `'$sekolah'`, padahal variabel `$sekolah` gagal dibuat akibat syntax error sebelumnya.
  * **Solusi/Perbaikan:** Setelah variabel diperbaiki menjadi `$sekolah`, nilai `$sekolah` dapat terbaca dengan benar di query.

* **Error 4: Typo Nama File Redirect / Header Location**
  * **Kode Asal:** `header('Location: indek.ph?status=gagal');`
  * **Pesan Error:** `404 Not Found` (Halaman `indek.ph` tidak ditemukan saat terjadi kegagalan proses).
  * **Penyebab:** Kesalahan penulisan ekstensi dan nama file (`indek.ph` seharusnya `index.php`).
  * **Solusi/Perbaikan:** Ubah menjadi `header('Location: index.php?status=gagal');`.

* **Rekomendasi Best Practice (Keamanan & Robustness):**
  * Gunakan `mysqli_real_escape_string()` untuk mencegah celah **SQL Injection**.
  * Gunakan Null Coalescing Operator (`?? ''`) untuk mencegah PHP Warning *Undefined array key* jika form disubmit tanpa opsi terpilih.

---

#### 3. `koneksi.php`
* **Error 1: Gagal Terhubung ke Database (Access Denied / Password)**
  * **Kode Asal:** `$password = "12345";`
  * **Pesan Error:** `mysqli_connect(): (HY000/1045): Access denied for user 'root'@'localhost'`
  * **Penyebab:** Password database default pada XAMPP/WAMP lokal untuk user `root` biasanya kosong (`""`), bukan `"12345"`.
  * **Solusi/Perbaikan:** Sesuaikan password dengan konfigurasi server lokal (misalnya `$password = "";`).

* **Error 2: Unknown Database**
  * **Kode Asal:** `$nama_database = "pendaftaran_siswa";`
  * **Pesan Error:** `mysqli_connect(): (HY000/1049): Unknown database 'pendaftaran_siswa'`
  * **Penyebab:** Database `pendaftaran_siswa` belum dibuat di MySQL Server.
  * **Solusi/Perbaikan:** Eksekusi perintah `CREATE DATABASE pendaftaran_siswa;` terlebih dahulu di MySQL Server / phpMyAdmin.

---

#### 4. `calon_siswa.sql`
* **Error / Kesalahan: Tidak Ada Perintah Pembuatan & Pemilihan Database**
  * **Kode Asal:** Mengandung klausa `CREATE TABLE calon_siswa` secara langsung tanpa membuat/memilih database.
  * **Pesan Error:** `ERROR 1046 (3D000): No database selected`
  * **Solusi/Perbaikan:** Tambahkan perintah pembentukan dan penggunaan database di awal script SQL:
    ```sql
    CREATE DATABASE IF NOT EXISTS `pendaftaran_siswa`;
    USE `pendaftaran_siswa`;
    ```
  * **Rekomendasi Best Practice:** Gunakan karakter set modern `utf8mb4` dan `utf8mb4_unicode_ci` menggantikan `latin1_swedish_ci`.

---

### B. Kesimpulan

Semua file telah diperbaiki dan disimpan dalam workspace:
1. `Form-daftar.php` (Tampilan pendaftaran HTML yang valid)
2. `proses-pendaftaran-2.php` (Skrip PHP pemroses data yang aman dari SQL Injection dan bebas error syntax)
3. `koneksi.php` (Koneksi database MySQLi yang disesuaikan)
4. `calon_siswa.sql` (Script SQL database & tabel yang lengkap)
5. `index.php` (Halaman utama penampung status pendaftaran)
