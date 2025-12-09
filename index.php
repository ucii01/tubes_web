<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Resep Pribadi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Koleksi Resep Saya</h1>
        <a href="tambah_resep.php">Tambah Resep Baru</a>
        <a href="meal_planner.php" style="background-color: #FFC107; color: #333;">📅 Meal Planner</a>
        <button id="dark-mode-toggle">🌙 Dark Mode</button> 
        <a href="logout.php" id="logout-btn">Logout</a>
    </header>
    <h1>Koleksi Resep Saya</h1>
    <input type="text" id="search-input" placeholder="Cari resep berdasarkan nama atau kategori..." style="width: 100%; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #ccc;">
    <a href="tambah_resep.php">Tambah Resep Baru</a>
    
    <?php
    // 💡 Langkah 1: Panggil file koneksi
    include 'koneksi.php';
    session_start(); // Wajib di baris pertama
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Jika belum login, redirect ke halaman login
    header("Location: login.php");
    exit; 
}

    // 💡 Langkah 2: Query untuk mengambil semua data resep
    $sql = "SELECT id, nama, kategori, bahan FROM resep ORDER BY nama ASC";
    $result = mysqli_query($koneksi, $sql);
    ?>

   <div id="recipe-list" class="grid-view">
    <?php
    // Query untuk mengambil semua data resep (tetap sama)
    $sql = "SELECT id, nama, kategori, bahan, langkah FROM resep ORDER BY nama ASC";
    $result = mysqli_query($koneksi, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            // Kontainer untuk setiap Resep (Kartu)
            echo "<div class='recipe-card' data-search='" . htmlspecialchars(strtolower($row['nama'] . ' ' . $row['kategori'])) . "'>";            
                echo "<h3><a href='detail_resep.php?id=" . $row['id'] . "'>" . htmlspecialchars($row['nama']) . "</a></h3>";
                echo "<p class='category'>" . htmlspecialchars($row['kategori']) . "</p>";
                echo "<p class='snippet'>" . substr(htmlspecialchars($row['bahan']), 0, 70) . "...</p>";
                
                echo "<div class='card-actions'>";
                    // Link Aksi
                    echo "<a href='edit_resep.php?id=" . $row['id'] . "' class='action-btn edit'>Edit</a>";
                    echo "<a href='crud.php?aksi=hapus&id=" . $row['id'] . "' onclick='return confirm(\"Hapus resep ini?\")' class='action-btn hapus'>Hapus</a>";
                echo "</div>";
                
            echo "</div>"; // Tutup recipe-card
        }
    } else {
        echo "<p>Belum ada resep yang dicatat. Mari tambahkan yang pertama!</p>";
    }
    ?>
</div>
    <script src="script.js"></script>
</body>
</html>