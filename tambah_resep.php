<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Koleksi Resep Saya</h1>
        <a href="tambah_resep.php">Tambah Resep Baru</a>
        <button id="dark-mode-toggle">🌙 Dark Mode</button> 
        <a href="logout.php" id="logout-btn">Logout</a>
    </header>
    <h1>Tambah Resep Baru</h1>
    <?php
    include 'koneksi.php';
    // Pengecekan status login
    session_start();
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit; 
}
?>
    <form action="crud.php" method="POST" id="resep-form"> 
        <input type="hidden" name="aksi" value="tambah">

        <label for="nama">Nama Resep:</label>
        <input type="text" id="nama" name="nama" required>

        <label for="kategori">Kategori:</label>
        <select id="kategori" name="kategori">
            <option value="Sarapan">Sarapan</option>
            <option value="Makan Siang">Makan Siang</option>
            </select>
        
        <label for="bahan">Bahan-bahan (pisahkan dengan koma/enter):</label>
        <textarea id="bahan" name="bahan" rows="6" required></textarea>

        <label for="langkah">Langkah-langkah Memasak:</label>
        <textarea id="langkah" name="langkah" rows="10" required></textarea>

        <button type="submit">Simpan Resep</button>
    </form>
    
    <script src="script.js"></script>
</body>
</html>