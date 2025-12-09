<?php
// File: tambah_rencana.php
session_start();
// Cek sesi login
if (!isset($_SESSION['loggedin'])) {
    http_response_code(401); die(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
}
include 'koneksi.php';

// Pastikan method adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data POST
    $resep_id = mysqli_real_escape_string($koneksi, $_POST['resep_id']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $waktu_makan = mysqli_real_escape_string($koneksi, $_POST['waktu_makan']);
    $user_id = 1; // Asumsi ID Pengguna sementara (berdasarkan tabel pengguna Anda)

    // Cek duplikasi: Jika slot di tanggal dan waktu yang sama sudah terisi, lakukan UPDATE
    $check_sql = "SELECT id FROM meal_plan WHERE tanggal = '$tanggal' AND waktu_makan = '$waktu_makan'";
    $check_result = mysqli_query($koneksi, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        // Lakukan UPDATE (ganti resep lama)
        $update_sql = "UPDATE meal_plan SET resep_id = '$resep_id' WHERE tanggal = '$tanggal' AND waktu_makan = '$waktu_makan'";
        $success = mysqli_query($koneksi, $update_sql);
        $action = "diperbarui";
    } else {
        // Lakukan INSERT (buat rencana baru)
        $insert_sql = "INSERT INTO meal_plan (user_id, resep_id, tanggal, waktu_makan) VALUES ('$user_id', '$resep_id', '$tanggal', '$waktu_makan')";
        $success = mysqli_query($koneksi, $insert_sql);
        $action = "disimpan";
    }

    if ($success) {
        // Respon sukses dalam format JSON
        echo json_encode(['status' => 'success', 'message' => 'Rencana berhasil ' . $action . '.']);
    } else {
        // Respon gagal dalam format JSON
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan rencana: ' . mysqli_error($koneksi)]);
    }
} else {
    // Jika bukan method POST
    http_response_code(405); die(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
}

mysqli_close($koneksi);
?>