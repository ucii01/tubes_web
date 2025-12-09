<?php
include 'koneksi.php';
// Pengecekan status login
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit; 
}
include 'koneksi.php'; // Panggil file koneksi

// Ambil aksi yang diminta (tambah, hapus, update)
$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? ''; 

// Pastikan koneksi dan aksi tersedia
if (!$koneksi || empty($aksi)) {
    die("Aksi tidak valid atau koneksi gagal.");
}

// ----------------------------------------------------
// 1. Logika CREATE (Tambah Data)
// ----------------------------------------------------
if ($aksi == 'tambah') {
    // Ambil data dari formulir POST
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $bahan = $_POST['bahan'];
    $langkah = $_POST['langkah'];

    // Sanitasi data untuk mencegah SQL Injection (Penting!)
    $nama_clean = mysqli_real_escape_string($koneksi, $nama);
    $kategori_clean = mysqli_real_escape_string($koneksi, $kategori);
    $bahan_clean = mysqli_real_escape_string($koneksi, $bahan);
    $langkah_clean = mysqli_real_escape_string($koneksi, $langkah);

    // Query INSERT
    $sql = "INSERT INTO resep (nama, kategori, bahan, langkah) 
            VALUES ('$nama_clean', '$kategori_clean', '$bahan_clean', '$langkah_clean')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php?status=sukses_tambah"); // Redirect ke halaman utama
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
} 

// ----------------------------------------------------
// 2. Logika UPDATE (Ubah Data)
// ----------------------------------------------------
if ($aksi == 'update') {
    // Ambil semua data POST
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $bahan = $_POST['bahan'];
    $langkah = $_POST['langkah'];

    // Sanitasi data
    $id_clean = mysqli_real_escape_string($koneksi, $id);
    $nama_clean = mysqli_real_escape_string($koneksi, $nama);
    $kategori_clean = mysqli_real_escape_string($koneksi, $kategori);
    $bahan_clean = mysqli_real_escape_string($koneksi, $bahan);
    $langkah_clean = mysqli_real_escape_string($koneksi, $langkah);

    // Query UPDATE
    $sql = "UPDATE resep SET 
            nama = '$nama_clean', 
            kategori = '$kategori_clean', 
            bahan = '$bahan_clean', 
            langkah = '$langkah_clean' 
            WHERE id = '$id_clean'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php?status=sukses_update"); // Redirect kembali ke daftar
    } else {
        echo "Error saat mengupdate: " . mysqli_error($koneksi);
    }
}

// ----------------------------------------------------
// 3. Logika DELETE (Hapus Data)
// ----------------------------------------------------
if ($aksi == 'hapus') {
    // Ambil ID dari permintaan GET
    $id = $_GET['id'];
    
    // Sanitasi data
    $id_clean = mysqli_real_escape_string($koneksi, $id);

    // Query DELETE
    $sql = "DELETE FROM resep WHERE id = '$id_clean'";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php?status=sukses_hapus"); // Redirect kembali ke daftar
    } else {
        echo "Error saat menghapus: " . mysqli_error($koneksi);
    }
}
mysqli_close($koneksi); // Tutup koneksi setelah selesai
?>