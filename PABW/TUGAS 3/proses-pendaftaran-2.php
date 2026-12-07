<?php
include("koneksi.php");

// cek apakah tombol daftar sudah diklik atau belum?
if(isset($_POST['daftar'])){
    // ambil data dari formulir dan cegah SQL Injection
    $nama = mysqli_real_escape_string($db, $_POST['nama'] ?? '');
    $alamat = mysqli_real_escape_string($db, $_POST['alamat'] ?? '');
    $jk = mysqli_real_escape_string($db, $_POST['jenis_kelamin'] ?? '');
    $agama = mysqli_real_escape_string($db, $_POST['agama'] ?? '');
    $sekolah = mysqli_real_escape_string($db, $_POST['sekolah_asal'] ?? '');

    // buat query (diperbaiki: perbaikan variabel $sekolah & penggunaan VALUES)
    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) 
            VALUES ('$nama', '$alamat', '$jk', '$agama', '$sekolah')";
    $query = mysqli_query($db, $sql);

    // apakah query simpan berhasil?
    if( $query ) {
        // kalau berhasil alihkan ke halaman index.php dengan status=sukses
        header('Location: index.php?status=sukses');
        exit();
    } else {
        // kalau gagal alihkan ke halaman index.php dengan status=gagal (diperbaiki dari indek.ph)
        header('Location: index.php?status=gagal');
        exit();
    }
} else {
    die("Akses dilarang...");
}
?>
