<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
include 'koneksi.php';

// Cek apakah ID resep dikirim melalui URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_resep = mysqli_real_escape_string($koneksi, $_GET['id']);

// Query untuk mengambil data resep berdasarkan ID
$sql = "SELECT * FROM resep WHERE id = '$id_resep'";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Resep tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);
mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($data['nama']); ?> - Resep Saya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Detail Resep</h1>
        <a href="index.php">Kembali ke Koleksi</a>
        <button id="dark-mode-toggle">🌙 Dark Mode</button>
        <a href="logout.php" id="logout-btn">Logout</a>
    </header>

    <div class="recipe-detail-container">
        <h2><?php echo htmlspecialchars($data['nama']); ?></h2>
        <p class="detail-category">Kategori: <strong><?php echo htmlspecialchars($data['kategori']); ?></strong></p>
        
        <hr>

        <div class="section-bahan">
            <h3>Bahan-bahan</h3>
            <pre><?php echo htmlspecialchars($data['bahan']); ?></pre>
        </div>

        <div class="section-langkah">
            <h3>Langkah-langkah Memasak</h3>
            <pre><?php echo htmlspecialchars($data['langkah']); ?></pre>
        </div>
        
        <div class="detail-actions">
             <a href='edit_resep.php?id=<?php echo $data['id']; ?>' class='action-btn edit'>Edit Resep Ini</a>
             <a href='crud.php?aksi=hapus&id=<?php echo $data['id']; ?>' onclick='return confirm("Yakin ingin menghapus resep ini?")' class='action-btn hapus'>Hapus Resep</a>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>