<?php
// Pengaturan Database
$host     = "localhost"; // Biasanya localhost jika di hosting/XAMPP
$user     = "root";      // Nama pengguna database (default XAMPP adalah root)
$password = "";          // Password database (default XAMPP kosong)
$database = "belajar"; // Sesuaikan dengan nama database yang Anda buat

// Membuat Koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Periksa Koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8 agar karakter simbol aman
mysqli_set_charset($koneksi, "utf8");

// Jika berhasil, tidak perlu menampilkan apa-apa agar tidak mengganggu tampilan web
?>