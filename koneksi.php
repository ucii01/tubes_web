<?php
// ⚙️ Konfigurasi Database
$host = "localhost"; // Nama host, biasanya 'localhost' jika diakses dari mesin yang sama
$user = "root";      // Username database Anda (ganti jika Anda menggunakan user lain)
$password = "";      // Password database Anda (kosongkan jika tidak ada password)
$database = "db_resep_pribadi"; // Ganti dengan nama database yang Anda buat

// 🔌 Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// ⚠️ Cek koneksi
if (!$koneksi) {
    // Jika koneksi gagal, tampilkan pesan error
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Opsional: Atur karakter set ke UTF8
mysqli_set_charset($koneksi, "utf8");

// Catatan: Variabel $koneksi sekarang siap digunakan untuk query SQL.
?>