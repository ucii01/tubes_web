<?php
include 'koneksi.php';
// Pengecekan status login
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit; 
}
include 'koneksi.php';

// Cek apakah ID resep dikirim melalui URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?status=id_tidak_ditemukan");
    exit;
}

$id_resep = mysqli_real_escape_string($koneksi, $_GET['id']);

// Query untuk mengambil data resep berdasarkan ID
$sql = "SELECT * FROM resep WHERE id = '$id_resep'";
$result = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Resep dengan ID tersebut tidak ditemukan.");
}

$data_resep = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep: <?php echo htmlspecialchars($data_resep['nama']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Resep: <?php echo htmlspecialchars($data_resep['nama']); ?></h1>
    
    <form action="crud.php" method="POST" id="resep-form"> 
        <input type="hidden" name="aksi" value="update">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($data_resep['id']); ?>">

        <label for="nama">Nama Resep:</label>
        <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($data_resep['nama']); ?>" required>

        <label for="kategori">Kategori:</label>
        <select id="kategori" name="kategori">
            <?php
            // Memilih kategori yang sesuai secara otomatis
            $kategori_options = ['Sarapan', 'Makan Siang', 'Makan Malam', 'Kue', 'Minuman'];
            foreach ($kategori_options as $opt) {
                $selected = ($opt == $data_resep['kategori']) ? 'selected' : '';
                echo "<option value='$opt' $selected>$opt</option>";
                session_start(); // Wajib di baris pertama
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Jika belum login, redirect ke halaman login
    header("Location: login.php");
    exit; 
}
            }
            ?>
        </select>
        
        <label for="bahan">Bahan-bahan:</label>
        <textarea id="bahan" name="bahan" rows="6" required><?php echo htmlspecialchars($data_resep['bahan']); ?></textarea>

        <label for="langkah">Langkah-langkah Memasak:</label>
        <textarea id="langkah" name="langkah" rows="10" required><?php echo htmlspecialchars($data_resep['langkah']); ?></textarea>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </form>
    
    <script src="script.js"></script>
    <script src="script.js"></script>
</body>
</html>