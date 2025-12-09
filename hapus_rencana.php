<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $sql = "DELETE FROM meal_plan WHERE id = '$id' AND user_id = 1"; // Pastikan user_id = 1
    
    if (mysqli_query($koneksi, $sql)) {
        header("Location: meal_planner.php?status=deleted");
    } else {
        die("Gagal menghapus rencana: " . mysqli_error($koneksi));
    }
} else {
    header("Location: meal_planner.php");
}
mysqli_close($koneksi);
?>